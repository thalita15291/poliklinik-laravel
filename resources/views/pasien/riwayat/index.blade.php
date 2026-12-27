<x-layouts.app title="Riwayat Pendaftaran">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            Riwayat Pendaftaran Poli
        </h2>
        <a href="{{ route('pasien.daftar') }}"
            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-[#2d4499] hover:bg-[#1e2d6b] text-white text-sm font-semibold rounded-lg transition whitespace-nowrap">
            <i class="fas fa-plus text-xs"></i>
            Daftar Poli Baru
        </a>
    </div>

    {{-- Alert Flash Message --}}
    @if (session('message'))
        @php
            $isDanger = in_array(session('type'), ['danger', 'error'], true);
        @endphp
        <div class="alert mb-4 rounded-xl shadow-sm border {{ $isDanger ? 'border-red-200 bg-red-50 text-red-700' : 'border-green-200 bg-green-50 text-green-700' }}" role="alert">
            <i class="fas {{ $isDanger ? 'fa-circle-xmark' : 'fa-circle-check' }}"></i>
            <span>{{ session('message') }}</span>
        </div>
    @endif

    {{-- Card Tabel --}}
    <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200 overflow-hidden">
        <div class="card-body p-0">

            <div class="overflow-x-auto">
                <table class="table w-full">
                    <thead class="bg-slate-100 text-slate-600 text-xs uppercase tracking-wider border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3.5 text-center w-12">No</th>
                            <th class="px-4 py-3.5 whitespace-nowrap">Poli</th>
                            <th class="px-4 py-3.5 whitespace-nowrap">Dokter</th>
                            <th class="px-4 py-3.5 whitespace-nowrap">Jadwal &amp; Tanggal</th>
                            <th class="px-4 py-3.5 text-center whitespace-nowrap">Antrian</th>
                            <th class="px-4 py-3.5 min-w-[160px]">Keluhan</th>
                            <th class="px-4 py-3.5 text-center whitespace-nowrap">Status</th>
                            <th class="px-4 py-3.5 text-center whitespace-nowrap">Hasil Periksa</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($riwayat as $index => $item)
                            @php
                                $jadwal = $item->jadwalPeriksa;
                                $periksa = $item->periksas->sortByDesc('id')->first();
                                $jamMulai = $jadwal?->jam_mulai ? substr($jadwal->jam_mulai, 0, 5) : '';
                                $jamSelesai = $jadwal?->jam_selesai ? substr($jadwal->jam_selesai, 0, 5) : '';
                            @endphp
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-4 py-4 text-center text-slate-500 align-middle">
                                    {{ $index + 1 }}
                                </td>

                                <td class="px-4 py-4 font-semibold text-slate-800 whitespace-nowrap align-middle">
                                    {{ $jadwal?->dokter?->poli?->nama_poli ?? '-' }}
                                </td>

                                <td class="px-4 py-4 text-slate-700 whitespace-nowrap align-middle">
                                    Dr. {{ $jadwal?->dokter?->nama ?? '-' }}
                                </td>

                                <td class="px-4 py-4 whitespace-nowrap align-middle">
                                    <div class="font-medium text-slate-700">{{ $jadwal?->hari ?? '-' }}</div>
                                    @if ($jadwal)
                                        <div class="text-xs text-slate-500 mt-0.5">
                                            {{ $jamMulai }} - {{ $jamSelesai }}
                                        </div>
                                    @endif
                                    <div class="text-[11px] text-slate-400 mt-0.5">
                                        Daftar: {{ $item->created_at?->format('d/m/Y') ?? '-' }}
                                    </div>
                                </td>

                                <td class="px-4 py-4 text-center align-middle">
                                    <span class="inline-flex items-center justify-center min-w-[32px] h-8 px-2.5 rounded-lg bg-[#2d4499]/10 text-[#2d4499] font-bold text-sm">
                                        {{ $item->no_antrian }}
                                    </span>
                                </td>

                                <td class="px-4 py-4 text-slate-600 max-w-[260px] align-middle">
                                    {{ $item->keluhan ?: '-' }}
                                </td>

                                <td class="px-4 py-4 text-center whitespace-nowrap align-middle">
                                    @if ($periksa)
                                        <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full bg-green-100 text-green-700 border border-green-200 px-3 py-1 text-xs font-semibold">
                                            <i class="fas fa-circle-check"></i>
                                            Sudah Diperiksa
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full bg-amber-100 text-amber-800 border border-amber-200 px-3 py-1 text-xs font-semibold">
                                            <i class="fas fa-clock"></i>
                                            Menunggu Pemeriksaan
                                        </span>
                                    @endif
                                </td>

                                <td class="px-4 py-4 text-center whitespace-nowrap align-middle">
                                    @if ($periksa)
                                        <a href="{{ route('pasien.riwayat.detail', $item->id) }}"
                                            class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-lg bg-sky-500 hover:bg-sky-600 text-white px-3 py-1.5 text-xs font-semibold transition">
                                            <i class="fas fa-eye"></i>
                                            Detail
                                        </a>
                                    @else
                                        <span class="text-xs text-slate-400 whitespace-nowrap">Belum ada hasil</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-14 text-slate-400">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <i class="fas fa-notes-medical text-3xl"></i>
                                        <span>Belum ada riwayat pendaftaran poli.</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</x-layouts.app>