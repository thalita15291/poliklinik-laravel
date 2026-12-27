<x-layouts.app title="Detail Pemeriksaan">

    @php
        $jadwal =$daftarPoli->jadwalPeriksa;
        $jamMulai = $jadwal?->jam_mulai ? substr($jadwal->jam_mulai, 0, 5) : '';
        $jamSelesai =$jadwal?->jam_selesai ? substr($jadwal->jam_selesai, 0, 5) : '';$groupedObats = $periksa->detailPeriksas->groupBy('id_obat');$subtotalObat = $groupedObats->sum(function ($details) {
            return ($details->first()?->obat?->harga ?? 0) * $details->count();
        });
        $jasaDokter = 150000;
        $rincianCocok = ($jasaDokter + $subtotalObat) === (int) ($periksa->biaya_periksa ?? 0);
    @endphp

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">
                Detail Hasil Pemeriksaan
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                No. Antrian <span class="font-semibold text-slate-700">#{{ $daftarPoli->no_antrian }}</span>
                &middot; Tanggal Periksa: <span class="font-semibold text-slate-700">{{ $periksa->tgl_periksa ?? '-' }}</span>
            </p>
        </div>

        <a href="{{ route('pasien.riwayat') }}"
            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-lg transition whitespace-nowrap">
            <i class="fas fa-arrow-left text-xs"></i>
            Kembali ke Riwayat
        </a>
    </div>

    <div class="space-y-5">

        {{-- Info Pendaftaran --}}
        <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200">
            <div class="card-body p-6">
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-400 mb-4">
                    Informasi Kunjungan
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
                    <div>
                        <p class="text-xs text-slate-400">Poli</p>
                        <p class="font-semibold text-slate-800 mt-0.5">
                            {{ $jadwal?->dokter?->poli?->nama_poli ?? '-' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">Dokter</p>
                        <p class="font-semibold text-slate-800 mt-0.5">
                            Dr. {{ $jadwal?->dokter?->nama ?? '-' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">Jadwal Praktik</p>
                        <p class="font-semibold text-slate-800 mt-0.5">
                            {{ $jadwal?->hari ?? '-' }}
                            @if ($jadwal)
                                ({{ $jamMulai }} - {{$jamSelesai }})
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">Tanggal Daftar</p>
                        <p class="font-semibold text-slate-800 mt-0.5">
                            {{ $daftarPoli->created_at?->format('d/m/Y H:i') ?? '-' }}
                        </p>
                    </div>
                </div>

                <div class="mt-4 pt-4 border-t border-slate-100 text-sm">
                    <p class="text-xs text-slate-400">Keluhan Awal</p>
                    <p class="text-slate-700 mt-1">{{ $daftarPoli->keluhan ?: '-' }}</p>
                </div>
            </div>
        </div>

        {{-- Catatan Dokter --}}
        <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200">
            <div class="card-body p-6">
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-400 mb-3">
                    Catatan Dokter
                </h3>
                <p class="text-sm text-slate-700 whitespace-pre-line leading-relaxed">
                    {{ $periksa->catatan ?: '-' }}
                </p>
            </div>
        </div>

        {{-- Daftar Obat & Total Biaya --}}
        <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200 overflow-hidden">
            <div class="card-body p-6">
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-400 mb-4">
                    Daftar Obat yang Diresepkan
                </h3>

                @if ($groupedObats->isNotEmpty())
                    <div class="overflow-x-auto border border-slate-200 rounded-xl">
                        <table class="table w-full text-sm">
                            <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider">
                                <tr>
                                    <th class="px-4 py-3 text-center w-12">No</th>
                                    <th class="px-4 py-3">Nama Obat</th>
                                    <th class="px-4 py-3">Kemasan</th>
                                    <th class="px-4 py-3 text-center">Jumlah</th>
                                    @if ($rincianCocok)
                                        <th class="px-4 py-3 text-right">Harga Satuan</th>
                                        <th class="px-4 py-3 text-right">Subtotal</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($groupedObats as$details)
                                    @php
                                        $obat =$details->first()?->obat;
                                        $qty =$details->count();
                                        $harga =$obat?->harga ?? 0;
                                    @endphp
                                    <tr>
                                        <td class="px-4 py-3 text-center text-slate-500">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-3 font-medium text-slate-800">{{ $obat?->nama_obat ?? '-' }}</td>
                                        <td class="px-4 py-3 text-slate-600">{{ $obat?->kemasan ?? '-' }}</td>
                                        <td class="px-4 py-3 text-center font-semibold text-slate-700">{{ $qty }}</td>
                                        @if ($rincianCocok)
                                            <td class="px-4 py-3 text-right text-slate-600 whitespace-nowrap">
                                                Rp {{ number_