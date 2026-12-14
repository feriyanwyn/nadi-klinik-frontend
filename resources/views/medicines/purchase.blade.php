@extends('layouts.app')

@section('title', 'Pembelian Obat Bebas — Nadi Klinik')
@section('breadcrumb', 'Pembelian obat')

@section('content')
    <div class="flex flex-col gap-1.5">
        <p class="font-bold text-[10px] leading-[13px] tracking-[1.5px] text-[#244ecb] uppercase">
            FARMASI / TRANSAKSI
        </p>
        <h1 class="font-bold text-[28px] sm:text-[32px] leading-[1.25] tracking-[-0.025em] text-[#13233d]">
            Pembelian obat-obatan
        </h1>
        <p class="text-[14px] text-[#536780]">
            Pembelian obat tanpa berobat wajib melampirkan identitas pembeli.
        </p>
    </div>

    <form method="POST" action="{{ route('medicines.purchase.store') }}" class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
        @csrf

        <div class="lg:col-span-2 flex flex-col gap-5">
            <div class="bg-white border border-[#dfe6f0] rounded-[13px] p-6 flex flex-col gap-4">
                <h2 class="font-bold text-[18px] text-[#13233d]">Identitas pembeli (Wajib)</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="font-semibold text-[13px] text-[#13233d]">Nama pembeli *</label>
                        <input type="text" name="buyer_name" required value="{{ old('buyer_name') }}" placeholder="Nama lengkap pembeli"
                               class="bg-white border border-[#e1e8f1] rounded-[9px] p-3 text-[14px]">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="font-semibold text-[13px] text-[#13233d]">Nomor identitas (NIK / KTP) *</label>
                        <input type="text" name="buyer_id_number" required value="{{ old('buyer_id_number') }}" placeholder="16 digit NIK"
                               class="bg-white border border-[#e1e8f1] rounded-[9px] p-3 text-[14px]">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="font-semibold text-[13px] text-[#13233d]">Nomor telepon *</label>
                        <input type="text" name="buyer_phone" required value="{{ old('buyer_phone') }}" placeholder="0812xxxxxxxx"
                               class="bg-white border border-[#e1e8f1] rounded-[9px] p-3 text-[14px]">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="font-semibold text-[13px] text-[#13233d]">Alamat</label>
                        <input type="text" name="buyer_address" value="{{ old('buyer_address') }}" placeholder="Alamat pembeli"
                               class="bg-white border border-[#e1e8f1] rounded-[9px] p-3 text-[14px]">
                    </div>
                </div>
            </div>

            <div class="bg-white border border-[#dfe6f0] rounded-[13px] p-6 flex flex-col gap-4">
                <div class="flex items-center justify-between">
                    <h2 class="font-bold text-[18px] text-[#13233d]">Daftar pembelian obat</h2>
                    <button type="button" onclick="addPurchaseRow()"
                            class="text-[12px] font-semibold px-3 py-2 rounded-[8px] border border-[#dfe6f0] hover:bg-[#f6f8fc] cursor-pointer">
                        + Tambah Item
                    </button>
                </div>

                <div id="purchase-rows" class="flex flex-col gap-3">
                    <div class="purchase-row grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-center bg-[#f6f8fc] p-3 rounded-[9px]">
                        <div class="sm:col-span-8">
                            <select name="items[0][medicine_id]" required onchange="calcPurchaseTotal()" class="med-select w-full bg-white border border-[#e1e8f1] rounded-[8px] p-2.5 text-[13px]">
                                <option value="" data-price="0">— Pilih obat —</option>
                                @foreach ($medicines as $med)
                                    <option value="{{ $med->id }}" data-price="{{ (float)$med->price }}">
                                        [{{ ucfirst($med->category) }}] {{ $med->name }} — Stok: {{ $med->stock }} ({{ format_rupiah($med->price) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sm:col-span-3">
                            <input type="number" name="items[0][quantity]" min="1" value="1" required oninput="calcPurchaseTotal()"
                                   class="med-qty w-full bg-white border border-[#e1e8f1] rounded-[8px] p-2.5 text-[13px]">
                        </div>
                        <div class="sm:col-span-1 text-right">
                            <button type="button" onclick="this.closest('.purchase-row').remove(); calcPurchaseTotal();" class="text-[#b91c1c] text-[12px] font-semibold cursor-pointer">Hapus</button>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-2 pt-2">
                    <label class="font-semibold text-[13px] text-[#13233d]">Metode Pembayaran</label>
                    <div class="grid grid-cols-3 gap-3">
                        @foreach (['cash' => 'Cash / Tunai', 'transfer' => 'Transfer', 'qris' => 'QRIS'] as $k => $v)
                            <label class="cursor-pointer">
                                <input type="radio" name="method" value="{{ $k }}" class="peer hidden" {{ $k === 'cash' ? 'checked' : '' }}>
                                <div class="border border-[#dfe6f0] peer-checked:border-[#244ecb] peer-checked:bg-[#eaf0ff] rounded-[10px] p-3 text-center text-[13px] font-semibold">
                                    {{ $v }}
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="pt-2 flex items-center justify-between border-t border-[#eef2f8]">
                    <a href="{{ route('medicines.index') }}" class="text-[13px] font-semibold text-[#536780] hover:text-[#13233d]">← Kembali</a>
                    <button type="submit" class="bg-[#244ecb] hover:bg-[#1d42b3] text-white font-semibold text-[13px] px-5 py-2.5 rounded-[8px] cursor-pointer">
                        Proses pembayaran & cetak laporan →
                    </button>
                </div>
            </div>
        </div>

        <div class="bg-white border border-[#dfe6f0] rounded-[13px] p-5 flex flex-col gap-3 text-[13px]">
            <h3 class="font-bold text-[16px] text-[#13233d]">Ringkasan pembelian</h3>
            <div class="flex justify-between border-b border-[#eef2f8] pb-2">
                <span class="text-[#536780]">Tanggal</span>
                <span class="font-semibold text-[#13233d]">{{ now()->format('d/m/Y H:i') }}</span>
            </div>
            <div class="pt-1">
                <span class="block text-[10px] font-bold uppercase tracking-[1px] text-[#244ecb]">TOTAL PEMBELIAN</span>
                <p id="purchase-total" class="font-bold text-[26px] text-[#13233d]">Rp 0</p>
            </div>
        </div>
    </form>

    @push('scripts')
    <script>
        let rowIdx = 1;
        function addPurchaseRow() {
            const container = document.getElementById('purchase-rows');
            const options = `@foreach ($medicines as $med)<option value="{{ $med->id }}" data-price="{{ (float)$med->price }}">[{{ ucfirst($med->category) }}] {{ addslashes($med->name) }} — Stok: {{ $med->stock }} ({{ format_rupiah($med->price) }})</option>@endforeach`;
            const div = document.createElement('div');
            div.className = 'purchase-row grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-center bg-[#f6f8fc] p-3 rounded-[9px]';
            div.innerHTML = `
                <div class="sm:col-span-8">
                    <select name="items[${rowIdx}][medicine_id]" required onchange="calcPurchaseTotal()" class="med-select w-full bg-white border border-[#e1e8f1] rounded-[8px] p-2.5 text-[13px]">
                        <option value="" data-price="0">— Pilih obat —</option>
                        ${options}
                    </select>
                </div>
                <div class="sm:col-span-3">
                    <input type="number" name="items[${rowIdx}][quantity]" min="1" value="1" required oninput="calcPurchaseTotal()"
                           class="med-qty w-full bg-white border border-[#e1e8f1] rounded-[8px] p-2.5 text-[13px]">
                </div>
                <div class="sm:col-span-1 text-right">
                    <button type="button" onclick="this.closest('.purchase-row').remove(); calcPurchaseTotal();" class="text-[#b91c1c] text-[12px] font-semibold cursor-pointer">Hapus</button>
                </div>
            `;
            container.appendChild(div);
            rowIdx++;
        }

        function calcPurchaseTotal() {
            let total = 0;
            document.querySelectorAll('.purchase-row').forEach(row => {
                const sel = row.querySelector('.med-select');
                const qty = parseInt(row.querySelector('.med-qty').value || '0', 10);
                const price = parseFloat(sel.options[sel.selectedIndex]?.dataset.price || '0');
                total += price * qty;
            });
            document.getElementById('purchase-total').textContent = 'Rp ' + Math.round(total).toLocaleString('id-ID');
        }
    </script>
    @endpush
@endsection
