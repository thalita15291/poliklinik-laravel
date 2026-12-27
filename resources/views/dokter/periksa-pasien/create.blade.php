<x-layouts.app title="Periksa Pasien">

    {{-- Header --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('periksa-pasien.index') }}" class="inline-flex items-center justify-center w-9 h-9
                  rounded-lg bg-slate-100 text-slate-500
                  hover:bg-slate-200 transition">
            <i class="fas fa-arrow-left text-sm"></i>
        </a>
        <h2 class="text-2xl font-bold text-slate-800">
            Periksa Pasien
        </h2>
    </div>

    {{-- Pesan Error Validasi --}}
    @if ($errors->any())
        <div class="mb-6 rounded-2xl border border-red-500 bg-red-50 px-5 py-4 text-sm text-red-600">
            <p class="font-semibold mb-1">
                <i class="fas fa-exclamation-circle mr-1"></i> Pemeriksaan belum bisa disimpan:
            </p>
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Card --}}
    <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
        <div class="card-body p-8">

            <form action="{{ route('periksa-pasien.store') }}" method="POST">
                @csrf
                <input type="hidden" name="id_daftar_poli" value="{{ old('id_daftar_poli', $id) }}">

                {{-- Pilih Obat --}}
                <div class="form-control mb-5">
                    <label for="select-obat" class="label pb-1">
                        <span class="text-sm font-semibold text-gray-700">
                            Pilih Obat <span class="text-slate-400 font-normal">(Opsional)</span>
                        </span>
                    </label>
                    <select id="select-obat" class="select select-bordered w-full rounded-lg border-2 px-4">
                        <option value="">-- Pilih Obat --</option>
                        @foreach ($obats as $obat)
                            @php
                                $stok = (int) ($obat->stok ?? 0);
                                $harga = (int) $obat->harga;
                                $kemasan = filled($obat->kemasan) ? " ({$obat->kemasan})" : '';
                            @endphp
                            <option value="{{ $obat->id }}"
                                data-nama="{{ $obat->nama_obat }}"
                                data-kemasan="{{ $obat->kemasan ?? '' }}"
                                data-harga="{{ $harga }}"
                                data-stok="{{ $stok }}"
                                {{ $stok <= 0 ? 'disabled' : '' }}>
                                {{ $obat->nama_obat }}{{ $kemasan }} - Rp {{ number_format($harga, 0, ',', '.') }}
                                [Stok: {{ $stok }}{{ $stok <= 0 ? ' - HABIS' : '' }}]
                            </option>
                        @endforeach
                    </select>
                    <p id="obat-warning" class="hidden text-xs text-red-500 font-medium mt-2"></p>
                    @error('obat_json')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Obat Terpilih --}}
                <div class="form-control mb-5">
                    <label class="label pb-1">
                        <span class="text-sm font-semibold text-gray-700">Obat Terpilih</span>
                    </label>

                    <ul id="obat-terpilih" class="flex flex-col gap-2 mb-2 min-h-[48px]"></ul>

                    <input type="hidden" name="biaya_periksa" id="biaya_periksa" value="{{ old('biaya_periksa', 0) }}">
                    <input type="hidden" name="obat_json" id="obat_json" value="{{ old('obat_json', '[]') }}">
                </div>

                {{-- Ringkasan Total Harga --}}
                <div class="form-control mb-5">
                    <label class="label pb-1">
                        <span class="text-sm font-semibold text-gray-700">Rincian Biaya Periksa</span>
                    </label>
                    <div class="rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm space-y-2">
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Biaya Jasa Dokter</span>
                            <span class="font-semibold">Rp 150.000</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Subtotal Obat</span>
                            <span class="font-semibold" id="subtotal-obat">Rp 0</span>
                        </div>
                        <div class="border-t border-slate-200 pt-2 flex items-center justify-between text-slate-800 font-bold text-base">
                            <span>Total Biaya Periksa</span>
                            <span id="total-harga">Rp 150.000</span>
                        </div>
                    </div>
                </div>

                {{-- Catatan --}}
                <div class="form-control mb-8">
                    <label for="catatan" class="label pb-1">
                        <span class="text-sm font-semibold text-gray-700">
                            Catatan <span class="text-slate-400 font-normal">(Opsional)</span>
                        </span>
                    </label>
                    <textarea name="catatan" id="catatan" rows="4"
                        placeholder="Masukkan catatan..."
                        class="textarea textarea-bordered w-full border-2 px-4 py-2 rounded-lg resize-none @error('catatan') border-red-500 @enderror">{{ old('catatan') }}</textarea>
                    @error('catatan')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Buttons --}}
                <div class="flex gap-3">
                    <button type="submit"
                        class="btn bg-[#2d4499] hover:bg-[#1e2d6b] text-white border-none rounded-lg px-6">
                        <i class="fas fa-save"></i>
                        Simpan
                    </button>
                    <a href="{{ route('periksa-pasien.index') }}"
                        class="btn btn-ghost bg-slate-100 hover:bg-slate-200 text-slate-500 rounded-lg px-6">
                        Batal
                    </a>
                </div>

            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const BIAYA_JASA = 150000;
            const selectObat = document.getElementById('select-obat');
            const listObat = document.getElementById('obat-terpilih');
            const inputBiaya = document.getElementById('biaya_periksa');
            const inputObatJson = document.getElementById('obat_json');
            const subtotalObatEl = document.getElementById('subtotal-obat');
            const totalHargaEl = document.getElementById('total-harga');
            const warningEl = document.getElementById('obat-warning');

            const formatRupiah = (angka) => 'Rp ' + Number(angka || 0).toLocaleString('id-ID');

            const showWarning = (pesan) => {
                if (!pesan) {
                    warningEl.textContent = '';
                    warningEl.classList.add('hidden');
                    return;
                }
                warningEl.textContent = pesan;
                warningEl.classList.remove('hidden');
            };

            const catalog = new Map();
            Array.from(selectObat.options).forEach((opt) => {
                if (!opt.value) return;
                catalog.set(Number(opt.value), {
                    id: Number(opt.value),
                    nama: opt.dataset.nama || '',
                    kemasan: opt.dataset.kemasan || '',
                    harga: Number(opt.dataset.harga || 0),
                    stok: Number(opt.dataset.stok || 0),
                });
            });

            const daftarObat = [];

            selectObat.addEventListener('change', () => {
                const selectedOption = selectObat.options[selectObat.selectedIndex];
                if (!selectedOption || !selectedOption.value) return;

                const id = Number(selectedOption.value);
                const obat = catalog.get(id);
                selectObat.selectedIndex = 0;

                if (!obat) return;

                if (obat.stok <= 0) {
                    showWarning(`Stok ${obat.nama} sedang habis.`);
                    return;
                }

                const existing = daftarObat.find((o) => o.id === id);
                if (existing) {
                    if (existing.qty >= obat.stok) {
                        showWarning(`Stok ${obat.nama} hanya tersedia ${obat.stok}.`);
                        return;
                    }
                    existing.qty += 1;
                } else {
                    daftarObat.push({ ...obat, qty: 1 });
                }

                showWarning('');
                renderObat();
            });

            function renderObat() {
                listObat.replaceChildren();
                let totalObat = 0;
                const obatIds = [];

                if (daftarObat.length === 0) {
                    const empty = document.createElement('li');
                    empty.className = 'px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-400';
                    empty.textContent = 'Belum ada obat dipilih (kosongkan jika tanpa resep).';
                    listObat.appendChild(empty);
                }

                daftarObat.forEach((obat, index) => {
                    const subtotal = obat.harga * obat.qty;
                    totalObat += subtotal;

                    for (let i = 0; i < obat.qty; i++) {
                        obatIds.push(obat.id);
                    }

                    const item = document.createElement('li');
                    item.className = 'flex items-center justify-between gap-3 px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-700';

                    const info = document.createElement('div');
                    const title = document.createElement('p');
                    title.className = 'font-semibold text-slate-800';
                    title.textContent = obat.kemasan ? `${obat.nama} (${obat.kemasan})` : obat.nama;

                    const meta = document.createElement('p');
                    meta.className = 'text-xs text-slate-500';
                    meta.textContent = `${formatRupiah(obat.harga)} / unit • Stok: ${obat.stok}`;
                    info.append(title, meta);

                    const controls = document.createElement('div');
                    controls.className = 'flex items-center gap-2';

                    const btnMinus = document.createElement('button');
                    btnMinus.type = 'button';
                    btnMinus.className = 'btn btn-sm bg-slate-200 hover:bg-slate-300 text-slate-700 border-none rounded-lg px-2.5';
                    btnMinus.textContent = '−';
                    btnMinus.addEventListener('click', () => {
                        showWarning('');
                        if (obat.qty <= 1) {
                            daftarObat.splice(index, 1);
                        } else {
                            obat.qty -= 1;
                        }
                        renderObat();
                    });

                    const qtyLabel = document.createElement('span');
                    qtyLabel.className = 'w-6 text-center font-semibold text-slate-800';
                    qtyLabel.textContent = String(obat.qty);

                    const btnPlus = document.createElement('button');
                    btnPlus.type = 'button';
                    btnPlus.className = 'btn btn-sm bg-slate-200 hover:bg-slate-300 text-slate-700 border-none rounded-lg px-2.5 disabled:opacity-40';
                    btnPlus.textContent = '+';
                    btnPlus.disabled = obat.qty >= obat.stok;
                    btnPlus.addEventListener('click', () => {
                        if (obat.qty >= obat.stok) {
                            showWarning(`Stok ${obat.nama} hanya tersedia ${obat.stok}.`);
                            return;
                        }
                        showWarning('');
                        obat.qty += 1;
                        renderObat();
                    });

                    const subtotalEl = document.createElement('span');
                    subtotalEl.className = 'font-semibold text-slate-700 w-24 text-right';
                    subtotalEl.textContent = formatRupiah(subtotal);

                    const btnDelete = document.createElement('button');
                    btnDelete.type = 'button';
                    btnDelete.title = 'Hapus obat';
                    btnDelete.className = 'btn btn-sm bg-red-500 hover:bg-red-600 text-white border-none rounded-lg px-3';
                    btnDelete.addEventListener('click', () => {
                        showWarning('');
                        daftarObat.splice(index, 1);
                        renderObat();
                    });

                    const iconTrash = document.createElement('i');
                    iconTrash.className = 'fas fa-trash';
                    btnDelete.appendChild(iconTrash);

                    controls.append(btnMinus, qtyLabel, btnPlus, subtotalEl, btnDelete);
                    item.append(info, controls);
                    listObat.appendChild(item);
                });

                inputBiaya.value = totalObat;
                subtotalObatEl.textContent = formatRupiah(totalObat);
                totalHargaEl.textContent = formatRupiah(BIAYA_JASA + totalObat);
                inputObatJson.value = JSON.stringify(obatIds);
            }

            // Pulihkan pilihan obat jika validasi server gagal
            try {
                const oldIds = JSON.parse(inputObatJson.value || '[]');
                if (Array.isArray(oldIds) && oldIds.length > 0) {
                    const counts = new Map();
                    oldIds.forEach((raw) => {
                        const id = Number(raw);
                        if (catalog.has(id)) {
                            counts.set(id, (counts.get(id) || 0) + 1);
                        }
                    });

                    let adjusted = false;
                    counts.forEach((qty, id) => {
                        const obat = catalog.get(id);
                        if (obat.stok <= 0) {
                            adjusted = true;
                            return;
                        }
                        if (qty > obat.stok) {
                            adjusted = true;
                            daftarObat.push({ ...obat, qty: obat.stok });
                        } else {
                            daftarObat.push({ ...obat, qty });
                        }
                    });

                    if (adjusted) {
                        showWarning('Sebagian pilihan obat disesuaikan dengan stok tersedia saat ini.');
                    }
                }
            } catch (e) {
                inputObatJson.value = '[]';
            }

            renderObat();
        });
    </script>

</x-layouts.app>