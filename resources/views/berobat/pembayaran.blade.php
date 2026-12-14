@extends('layouts.app')

@section('title', 'Pembayaran Berobat — Nadi Klinik')
@section('breadcrumb', 'Pembayaran berobat')

@section('content')
    @php
        $isBeauty = $visit->type === 'kecantikan';
        $accentText = $isBeauty ? 'text-[#9c245e]' : 'text-[#244ecb]';
        $accentBtn = $isBeauty ? 'bg-[#9c245e] hover:bg-[#821d4e]' : 'bg-[#244ecb] hover:bg-[#1d42b3]';
        $methods = $isBeauty
            ? ['cash' => 'Cash / Tunai', 'transfer' => 'Transfer', 'qris' => 'QRIS', 'member' => 'Member', 'piutang' => 'Piutang']
            : ['cash' => 'Cash / Tunai', 'transfer' => 'Transfer', 'qris' => 'QRIS', 'gratis' => 'Gratis', 'piutang' => 'Piutang'];
        $memberDiscountPct = $visit->patient->isActiveMember() ? (float) $visit->patient->member->discount_percent : 0;
    @endphp

    <div class="flex flex-col gap-1.5">
        <p class="font-bold text-[10px] leading-[13px] tracking-[1.5px] {{ $accentText }} uppercase">
            BEROBAT / TRANSAKSI
        </p>
        <h1 class="font-bold text-[28px] sm:text-[32px] leading-[1.25] tracking-[-0.025em] text-[#13233d]">
            Pembayaran berobat
        </h1>
        <p class="text-[14px] text-[#536780]">
            Tinjau rincian tagihan, pilih metode pembayaran, dan tentukan apakah memakai promo.
        </p>
    </div>

    @include('berobat.partials.stepper', ['currentStep' => 4, 'visitType' => $visit->type])

    <form method="POST" action="{{ route('berobat.payment.store', $visit) }}" class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
        @csrf

        <div class="lg:col-span-2 bg-white border border-[#dfe6f0] rounded-[13px] p-6 flex flex-col gap-5">
            <div>
                <h2 class="font-bold text-[18px] text-[#13233d]">Metode pembayaran</h2>
                <p class="text-[13px] text-[#536780]">Pilihan pembayaran yang tersedia di klinik.</p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5">
                @foreach ($methods as $key => $label)
                    <label class="cursor-pointer">
                        <input type="radio" name="method" value="{{ $key }}" class="peer hidden"
                               {{ old('method', 'cash') === $key ? 'checked' : '' }}
                               onchange="recalcTotal()">
                        <div class="border border-[#dfe6f0] peer-checked:border-[#244ecb] peer-checked:bg-[#eaf0ff] rounded-[10px] p-3 text-center transition-colors">
                            <span class="font-semibold text-[13px] text-[#13233d]">{{ $label }}</span>
                        </div>
                    </label>
                @endforeach
            </div>

            {{-- Percabangan Promo? (Ya / Tidak) --}}
            <div class="bg-[#f6f8fc] border border-[#e1e8f1] rounded-[11px] p-4 flex flex-col gap-3">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <span class="font-semibold text-[13px] text-[#13233d]">Gunakan Promo?</span>
                    <div class="flex items-center gap-4">
                        <label class="inline-flex items-center gap-2 cursor-pointer text-[13px]">
                            <input type="radio" name="use_promo" value="tidak" {{ old('use_promo', 'tidak') === 'tidak' ? 'checked' : '' }} onchange="togglePromo(false)">
                            <span>Tidak</span>
                        </label>
                        <label class="inline-flex items-center gap-2 cursor-pointer text-[13px]">
                            <input type="radio" name="use_promo" value="ya" {{ old('use_promo') === 'ya' ? 'checked' : '' }} onchange="togglePromo(true)">
                            <span class="font-semibold text-[#244ecb]">Ya, pakai promo</span>
                        </label>
                    </div>
                </div>

                <div id="promo-select-box" class="{{ old('use_promo') === 'ya' ? '' : 'hidden' }}">
                    <select name="promo_id" id="promo_id" onchange="recalcTotal()" class="w-full bg-white border border-[#e1e8f1] rounded-[9px] p-3 text-[13px]">
                        <option value="" data-type="none" data-value="0">— Pilih promo aktif —</option>
                        @foreach ($promos as $promo)
                            <option value="{{ $promo->id }}"
                                    data-type="{{ $promo->discount_type }}"
                                    data-value="{{ $promo->discount_value }}"
                                    {{ old('promo_id') == $promo->id ? 'selected' : '' }}>
                                {{ $promo->code }} — {{ $promo->name }}
                                ({{ $promo->discount_type === 'percent' ? (int)$promo->discount_value.'%' : format_rupiah($promo->discount_value) }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Opsi Piutang --}}
            <div id="piutang-box" class="hidden bg-[#fff7ed] border border-[#fed7aa] rounded-[11px] p-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="font-semibold text-[13px] text-[#9a3412]">Uang Muka / DP Dibayar (Rp)</label>
                    <input type="number" name="paid_amount" id="paid_amount" min="0" value="{{ old('paid_amount', 0) }}"
                           class="w-full bg-white border border-[#fdba74] rounded-[9px] p-2.5 text-[14px]">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="font-semibold text-[13px] text-[#9a3412]">Jatuh Tempo</label>
                    <input type="date" name="due_date" value="{{ old('due_date', today()->addDays(14)->toDateString()) }}"
                           class="w-full bg-white border border-[#fdba74] rounded-[9px] p-2.5 text-[14px]">
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="font-semibold text-[13px] text-[#13233d]">Catatan Pembayaran (Opsional)</label>
                <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Nomor referensi transfer / catatan kasir"
                       class="w-full bg-white border border-[#e1e8f1] rounded-[9px] p-3 text-[14px]">
            </div>

            <div class="pt-2 flex items-center justify-between border-t border-[#eef2f8]">
                <a href="{{ route('berobat.index') }}" class="text-[13px] font-semibold text-[#536780] hover:text-[#13233d]">
                    ← Kembali
                </a>
                <button type="submit" class="{{ $accentBtn }} text-white font-semibold text-[13px] px-5 py-2.5 rounded-[8px] cursor-pointer">
                    Proses pembayaran & ke resume →
                </button>
            </div>
        </div>

        {{-- Rincian Tagihan --}}
        <div class="bg-white border border-[#dfe6f0] rounded-[13px] p-5 flex flex-col gap-3 text-[13px]">
            <h3 class="font-bold text-[16px] text-[#13233d]">Rincian tagihan</h3>
            <div class="flex justify-between border-b border-[#eef2f8] pb-2">
                <span class="text-[#536780]">Pasien</span>
                <span class="font-semibold text-[#13233d]">{{ $visit->patient->name }}</span>
            </div>
            <div class="flex justify-between border-b border-[#eef2f8] pb-2">
                <span class="text-[#536780]">Kunjungan</span>
                <span class="font-semibold text-[#13233d]">{{ $visit->visit_code }}</span>
            </div>
            <div class="flex justify-between border-b border-[#eef2f8] pb-2">
                <span class="text-[#536780]">Biaya Tindakan</span>
                <span class="font-semibold text-[#13233d]">{{ format_rupiah($visit->treatments->sum('fee')) }}</span>
            </div>
            <div class="flex justify-between border-b border-[#eef2f8] pb-2">
                <span class="text-[#536780]">Biaya Obat / Resep</span>
                <span class="font-semibold text-[#13233d]">{{ format_rupiah($visit->prescription?->items->sum('subtotal') ?? 0) }}</span>
            </div>
            <div class="flex justify-between border-b border-[#eef2f8] pb-2">
                <span class="text-[#536780]">Diskon / Promo</span>
                <span id="ui-discount" class="font-semibold text-[#15803d]">Rp 0</span>
            </div>
            <div class="pt-1">
                <span class="block text-[10px] font-bold uppercase tracking-[1px] text-[#244ecb]">TOTAL TAGIHAN</span>
                <p id="ui-total" class="font-bold text-[26px] text-[#13233d]">{{ format_rupiah($subtotal) }}</p>
            </div>
        </div>
    </form>

    @push('scripts')
    <script>
        const baseSubtotal = {{ (float) $subtotal }};
        const memberDiscountPct = {{ $memberDiscountPct }};

        function formatRp(num) {
            return 'Rp ' + Math.round(num).toLocaleString('id-ID');
        }

        function togglePromo(show) {
            document.getElementById('promo-select-box').classList.toggle('hidden', !show);
            if (!show) {
                document.getElementById('promo_id').value = '';
            }
            recalcTotal();
        }

        function recalcTotal() {
            const method = document.querySelector('input[name="method"]:checked')?.value || 'cash';
            document.getElementById('piutang-box').classList.toggle('hidden', method !== 'piutang');

            if (method === 'gratis') {
                document.getElementById('ui-discount').textContent = formatRp(baseSubtotal);
                document.getElementById('ui-total').textContent = 'Rp 0';
                return;
            }

            let discount = 0;
            const usePromo = document.querySelector('input[name="use_promo"]:checked')?.value === 'ya';
            if (usePromo) {
                const sel = document.getElementById('promo_id');
                const opt = sel.options[sel.selectedIndex];
                const dtype = opt?.dataset.type;
                const dval = parseFloat(opt?.dataset.value || '0');
                if (dtype === 'percent') {
                    discount += baseSubtotal * (dval / 100);
                } else if (dtype === 'fixed') {
                    discount += Math.min(baseSubtotal, dval);
                }
            }

            if (method === 'member' && memberDiscountPct > 0) {
                discount += Math.max(0, baseSubtotal - discount) * (memberDiscountPct / 100);
            }

            const total = Math.max(0, baseSubtotal - discount);
            document.getElementById('ui-discount').textContent = formatRp(discount);
            document.getElementById('ui-total').textContent = formatRp(total);
        }

        recalcTotal();
    </script>
    @endpush
@endsection
