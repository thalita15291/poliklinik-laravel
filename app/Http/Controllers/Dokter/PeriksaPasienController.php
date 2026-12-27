<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PeriksaPasienController extends Controller
{
    public function index()
    {
        $dokterId = Auth::id();

        $daftarPasien = DaftarPoli::with(['pasien', 'jadwalPeriksa', 'periksas'])
            ->whereHas('jadwalPeriksa', function ($query) use ($dokterId) {
                $query->where('id_dokter', $dokterId);
            })
            ->orderBy('no_antrian')
            ->get();

        return view('dokter.periksa-pasien.index', compact('daftarPasien'));
    }

    public function create($id)
    {
        $daftarPoli = DaftarPoli::with('jadwalPeriksa')->findOrFail($id);

        abort_if(
            !$daftarPoli->jadwalPeriksa || (int) $daftarPoli->jadwalPeriksa->id_dokter !== (int) Auth::id(),
            403
        );

        if ($daftarPoli->periksas()->exists()) {
            return redirect()
                ->route('periksa-pasien.index')
                ->withErrors(['id_daftar_poli' => 'Pasien ini sudah diperiksa sebelumnya.']);
        }

        $obats = Obat::orderBy('nama_obat')->get();

        return view('dokter.periksa-pasien.create', compact('obats', 'id'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_daftar_poli' => 'required|integer',
            'obat_json' => 'required|string',
            'catatan' => 'nullable|string',
        ]);

        $decoded = json_decode($request->obat_json, true);

        if (!is_array($decoded)) {
            throw ValidationException::withMessages([
                'obat_json' => 'Format data obat tidak valid.',
            ]);
        }

        $obatIds = [];
        foreach ($decoded as $item) {
            if ((!is_int($item) && !(is_string($item) && ctype_digit($item))) || (int) $item <= 0) {
                throw ValidationException::withMessages([
                    'obat_json' => 'Format daftar obat tidak valid.',
                ]);
            }
            $obatIds[] = (int) $item;
        }

        DB::transaction(function () use ($request, $obatIds) {
            $daftarPoli = DaftarPoli::with('jadwalPeriksa')
                ->whereKey($request->id_daftar_poli)
                ->lockForUpdate()
                ->firstOrFail();

            abort_if(
                !$daftarPoli->jadwalPeriksa || (int) $daftarPoli->jadwalPeriksa->id_dokter !== (int) Auth::id(),
                403
            );

            if ($daftarPoli->periksas()->exists()) {
                throw ValidationException::withMessages([
                    'id_daftar_poli' => 'Pasien ini sudah diperiksa sebelumnya.',
                ]);
            }

            $counts = array_count_values($obatIds);
            $obats = empty($counts)
                ? collect()
                : Obat::whereIn('id', array_keys($counts))
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

            $totalHargaObat = 0;

            foreach ($counts as $idObat => $qty) {
                $obat = $obats->get($idObat);

                if (!$obat) {
                    throw ValidationException::withMessages([
                        'obat_json' => 'Salah satu obat yang dipilih tidak ditemukan.',
                    ]);
                }

                if ((int) $obat->stok < $qty) {
                    throw ValidationException::withMessages([
                        'obat_json' => "Stok obat {$obat->nama_obat} tidak mencukupi (tersisa {$obat->stok}).",
                    ]);
                }

                $totalHargaObat += (int) $obat->harga * $qty;
            }

            $periksa = Periksa::create([
                'id_daftar_poli' => $daftarPoli->id,
                'tgl_periksa' => now(),
                'catatan' => $request->catatan,
                'biaya_periksa' => $totalHargaObat + 150000,
            ]);

            foreach ($counts as $idObat => $qty) {
                for ($i = 0; $i < $qty; $i++) {
                    DetailPeriksa::create([
                        'id_periksa' => $periksa->id,
                        'id_obat' => $idObat,
                    ]);
                }

                $obats->get($idObat)->decrement('stok', $qty);
            }
        });

        return redirect()
            ->route('periksa-pasien.index')
            ->with('success', 'Data periksa berhasil disimpan dan stok obat diperbarui.');
    }
}