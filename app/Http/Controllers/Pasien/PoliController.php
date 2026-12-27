<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PoliController extends Controller
{
    public function get()
    {
        $user = Auth::user();
        $polis = Poli::all();
        $jadwal = JadwalPeriksa::with('dokter', 'dokter.poli')->get();

        return view('pasien.daftar', [
            'user' => $user,
            'polis' => $polis,
            'jadwals' => $jadwal,
        ]);
    }

    public function submit(Request $request)
    {
        $request->validate([
            'id_poli' => 'required|exists:poli,id',
            'id_jadwal' => 'required|exists:jadwal_periksa,id',
            'keluhan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            $jadwal = JadwalPeriksa::with('dokter')
                ->whereKey($request->id_jadwal)
                ->lockForUpdate()
                ->firstOrFail();

            if ((int) $jadwal->dokter?->id_poli !== (int) $request->id_poli) {
                throw ValidationException::withMessages([
                    'id_jadwal' => 'Jadwal tidak sesuai dengan poli yang dipilih.',
                ]);
            }

            $antrianTerakhir = DaftarPoli::where('id_jadwal', $jadwal->id)
                ->max('no_antrian') ?? 0;

            DaftarPoli::create([
                'id_pasien' => Auth::id(),
                'id_jadwal' => $jadwal->id,
                'keluhan' => $request->keluhan,
                'no_antrian' => $antrianTerakhir + 1,
            ]);
        });

        return redirect()
            ->back()
            ->with('message', 'Berhasil Mendaftar ke Poli')
            ->with('type', 'success');
    }

    public function riwayat()
    {
        $riwayat = DaftarPoli::with([
            'jadwalPeriksa.dokter.poli',
            'periksas.detailPeriksas.obat',
        ])
            ->where('id_pasien', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pasien.riwayat.index', compact('riwayat'));
    }

    public function detail($id)
    {
        $daftarPoli = DaftarPoli::with([
            'jadwalPeriksa.dokter.poli',
            'periksas.detailPeriksas.obat',
        ])
            ->where('id_pasien', Auth::id())
            ->findOrFail($id);

        $periksa = $daftarPoli->periksas->sortByDesc('id')->first();

        if (! $periksa) {
            return redirect()
                ->route('pasien.riwayat')
                ->with('message', 'Pendaftaran ini belum memiliki hasil pemeriksaan.')
                ->with('type', 'danger');
        }

        return view('pasien.riwayat.detail', compact('daftarPoli', 'periksa'));
    }
}