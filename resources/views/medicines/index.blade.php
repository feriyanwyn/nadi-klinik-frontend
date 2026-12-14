@extends('layouts.app')

@section('title', 'Stock Obat — Nadi Klinik')
@section('breadcrumb', 'Stok obat')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-col gap-1.5">
            <p class="font-bold text-[10px] leading-[13px] tracking-[1.5px] text-[#244ecb] uppercase">
                FARMASI / INVENTARIS
            </p>
            <h1 class="font-bold text-[28px] sm:text-[32px] leading-[1.25] tracking-[-0.025em] text-[#13233d]">
                Stok & harga obat
            </h1>
            <p class="text-[14px] text-[#536780]">
                Kelola persediaan obat generik, produk kecantikan, dan pembelian obat bebas.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <button type="button" onclick="document.getElementById('add-stock-panel').classList.toggle('hidden')"
                    class="bg-white border border-[#dfe6f0] hover:bg-[#f6f8fc] text-[#13233d] font-semibold text-[13px] px-4 py-2.5 rounded-[8px] cursor-pointer">
                + Tambah Stok / Obat
            </button>
            <a href="{{ route('medicines.purchase.create') }}"
               class="bg-[#244ecb] hover:bg-[#1d42b3] text-white font-semibold text-[13px] px-4 py-2.5 rounded-[8px]">
                Pembelian Obat-obatan →
            </a>
        </div>
    </div>

    {{-- Ringkasan --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5">
        <div class="bg-white border border-[#dfe6f0] rounded-[13px] px-[17px] py-[15px] flex flex-col gap-2">
            <span class="font-semibold text-[12px] text-[#536780]">Item tercatat</span>
            <p class="font-bold text-[28px] text-[#13233d]">{{ $totalItems }}</p>
            <p class="text-[11px] text-[#536780]">Obat dan produk aktif</p>
        </div>
        <div class="bg-white border border-[#dfe6f0] rounded-[13px] px-[17px] py-[15px] flex flex-col gap-2">
            <span class="font-semibold text-[12px] text-[#536780]">Stok rendah</span>
            <p class="font-bold text-[28px] {{ $lowStockCount > 0 ? 'text-[#b45309]' : 'text-[#13233d]' }}">{{ $lowStockCount }}</p>
            <p class="text-[11px] text-[#536780]">Mendekati batas minimum</p>
        </div>
        <div class="bg-white border border-[#dfe6f0] rounded-[13px] px-[17px] py-[15px] flex flex-col gap-2">
            <span class="font-semibold text-[12px] text-[#536780]">Kategori</span>
            <p class="font-bold text-[28px] text-[#13233d]">2</p>
            <p class="text-[11px] text-[#536780]">Generik dan kecantikan</p>
        </div>
    </div>

    {{-- Panel Tambah Stok / Obat Baru --}}
    <div id="add-stock-panel" class="hidden bg-white border border-[#dfe6f0] rounded-[13px] p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-[17px] text-[#13233d]">Tambah Stok Obat (Umum & Kecantikan)</h2>
            <button type="button" onclick="document.getElementById('add-stock-panel').classList.add('hidden')" class="text-[12px] text-[#536780] hover:text-[#13233d] cursor-pointer">Tutup</button>
        </div>

        <form method="POST" action="{{ route('medicines.stock.store') }}" class="flex flex-col gap-4">
            @csrf
            <div class="grid grid-cols-2 gap-3 max-w-md">
                <label class="cursor-pointer">
                    <input type="radio" name="mode" value="restock" class="peer hidden" checked onchange="toggleStockMode('restock')">
                    <div class="border border-[#dfe6f0] peer-checked:border-[#244ecb] peer-checked:bg-[#eaf0ff] rounded-[9px] p-2.5 text-center text-[13px] font-semibold">
                        Tambah Stok Obat Ada
                    </div>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="mode" value="new" class="peer hidden" onchange="toggleStockMode('new')">
                    <div class="border border-[#dfe6f0] peer-checked:border-[#244ecb] peer-checked:bg-[#eaf0ff] rounded-[9px] p-2.5 text-center text-[13px] font-semibold">
                        Input Obat Baru
                    </div>
                </label>
            </div>

            <div id="restock-fields" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="font-semibold text-[12px] text-[#13233d]">Pilih Obat *</label>
                    <select name="medicine_id" class="bg-white border border-[#e1e8f1] rounded-[9px] p-2.5 text-[13px]">
                        <option value="">— Pilih obat —</option>
                        @foreach ($allMedicines as $m)
                            <option value="{{ $m->id }}">[{{ ucfirst($m->category) }}] {{ $m->name }} (Stok: {{ $m->stock }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="font-semibold text-[12px] text-[#13233d]">Jumlah Tambahan Stok *</label>
                    <input type="number" name="add_stock" min="1" value="10" class="bg-white border border-[#e1e8f1] rounded-[9px] p-2.5 text-[13px]">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="font-semibold text-[12px] text-[#13233d]">Update Harga (Opsional)</label>
                    <input type="number" name="new_price" min="0" placeholder="Kosongkan jika tetap" class="bg-white border border-[#e1e8f1] rounded-[9px] p-2.5 text-[13px]">
                </div>
            </div>

            <div id="new-medicine-fields" class="hidden grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="font-semibold text-[12px] text-[#13233d]">Kode Obat *</label>
                    <input type="text" name="code" placeholder="OBT-031" class="bg-white border border-[#e1e8f1] rounded-[9px] p-2.5 text-[13px]">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="font-semibold text-[12px] text-[#13233d]">Nama Obat *</label>
                    <input type="text" name="name" placeholder="Nama obat / produk" class="bg-white border border-[#e1e8f1] rounded-[9px] p-2.5 text-[13px]">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="font-semibold text-[12px] text-[#13233d]">Kategori *</label>
                    <select name="category" class="bg-white border border-[#e1e8f1] rounded-[9px] p-2.5 text-[13px]">
                        <option value="generik">Obat Generik</option>
                        <option value="kecantikan">Obat Kecantikan</option>
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="font-semibold text-[12px] text-[#13233d]">Satuan *</label>
                    <input type="text" name="unit" value="strip" class="bg-white border border-[#e1e8f1] rounded-[9px] p-2.5 text-[13px]">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="font-semibold text-[12px] text-[#13233d]">Stok Awal *</label>
                    <input type="number" name="stock" value="25" min="0" class="bg-white border border-[#e1e8f1] rounded-[9px] p-2.5 text-[13px]">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="font-semibold text-[12px] text-[#13233d]">Harga Satuan (Rp) *</label>
                    <input type="number" name="price" value="15000" min="0" class="bg-white border border-[#e1e8f1] rounded-[9px] p-2.5 text-[13px]">
                </div>
            </div>

            <div>
                <button type="submit" class="bg-[#244ecb] hover:bg-[#1d42b3] text-white font-semibold text-[13px] px-5 py-2.5 rounded-[8px] cursor-pointer">
                    Simpan ke Daftar Stok
                </button>
            </div>
        </form>
    </div>

    {{-- Daftar Persediaan & Harga Obat --}}
    <div class="bg-white border border-[#dfe6f0] rounded-[13px] overflow-hidden">
        <div class="px-5 py-4 flex flex-wrap items-center justify-between gap-3 border-b border-[#e1e8f1]">
            <h3 class="font-bold text-[16px] text-[#13233d]">Persediaan & harga obat</h3>

            <form method="GET" action="{{ route('medicines.index') }}" class="flex flex-wrap items-center gap-2">
                <select name="category" onchange="this.form.submit()" class="bg-[#f6f8fc] border border-[#e1e8f1] rounded-[8px] px-3 py-2 text-[12px]">
                    <option value="">Semua kategori</option>
                    <option value="generik" {{ $category === 'generik' ? 'selected' : '' }}>Obat Generik</option>
                    <option value="kecantikan" {{ $category === 'kecantikan' ? 'selected' : '' }}>Obat Kecantikan</option>
                </select>
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama atau kode obat..."
                       class="bg-white border border-[#e1e8f1] rounded-[8px] px-3 py-2 text-[12px] w-56">
                <button type="submit" class="bg-[#111e34] text-white text-[12px] font-semibold px-3 py-2 rounded-[8px] cursor-pointer">Cari</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#f6f8fc] border-b border-[#e1e8f1] text-[11px] font-semibold text-[#536780] uppercase">
                        <th class="py-3 px-5">Nama obat / produk</th>
                        <th class="py-3 px-4">Kode</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4">Stok tersisa</th>
                        <th class="py-3 px-4">Harga satuan</th>
                        <th class="py-3 px-5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#eef2f8] text-[13px]">
                    @forelse ($medicines as $med)
                        <tr class="hover:bg-[#f9fbff]">
                            <td class="py-3.5 px-5 font-semibold text-[#13233d]">{{ $med->name }}</td>
                            <td class="py-3.5 px-4 text-[#536780]">{{ $med->code }}</td>
                            <td class="py-3.5 px-4">
                                @if ($med->category === 'generik')
                                    <span class="inline-flex px-2.5 py-1 rounded-[6px] text-[11px] font-semibold bg-[#eaf0ff] text-[#244ecb]">Generik</span>
                                @else
                                    <span class="inline-flex px-2.5 py-1 rounded-[6px] text-[11px] font-semibold bg-[#fbeaf3] text-[#9c245e]">Kecantikan</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 font-medium">{{ $med->stock }} {{ $med->unit }}</td>
                            <td class="py-3.5 px-4 font-semibold text-[#13233d]">{{ format_rupiah($med->price) }}</td>
                            <td class="py-3.5 px-5">
                                @if ($med->isLowStock())
                                    <span class="inline-flex px-2.5 py-1 rounded-[6px] text-[11px] font-semibold bg-[#fef3c7] text-[#b45309]">Stok rendah</span>
                                @else
                                    <span class="inline-flex px-2.5 py-1 rounded-[6px] text-[11px] font-semibold bg-[#dcfce7] text-[#15803d]">Tersedia</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-[#536780]">Tidak ada data obat yang cocok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
    <script>
        function toggleStockMode(mode) {
            document.getElementById('restock-fields').classList.toggle('hidden', mode !== 'restock');
            document.getElementById('new-medicine-fields').classList.toggle('hidden', mode !== 'new');
        }
    </script>
    @endpush
@endsection
