@extends('layouts.app')

@section('title', 'Laporan Pembelian Obat — Nadi Klinik')
@section('breadcrumb', 'Laporan pembelian')

@section('content')
    <div class="flex flex-col gap-1.5">
        <p class="font-bold text-[10px] leading-[13px] tracking-[1.5px] text-[#244ecb] uppercase">
            FARMASI / PELAPORAN
        </p>
        <h1 class="font-bold text-[28px] sm:text-[32px] leading-[1.25] tracking-[-0.025em] text-[#13233d]">
            Laporan pembelian obat
        </h1>
    </div>

    <div class="bg-white border border-[#dfe6f0] rounded-[13px] p-6 flex flex-col gap-4 text-[13px]">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#eef2f8] pb-3">
            <div>
                <h2 class="font-bold text-[18px] text-[#13233d]">{{ $purchase->purchase_code }}</h2>
                <p class="text-[#536780]">Pembeli: <strong>{{ $purchase->buyer_name }}</strong> ({{ $purchase->buyer_id_number }}) • {{ $purchase->buyer_phone }}</p>
            </div>
            <span class="px-3 py-1 rounded-[6px] text-[11px] font-semibold bg-[#dcfce7] text-[#15803d]">LUNAS • {{ strtoupper($purchase->payment?->method ?? 'CASH') }}</span>
        </div>

        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-[#f6f8fc] border-b border-[#e1e8f1] text-[11px] font-semibold text-[#536780] uppercase">
                    <th class="py-2.5 px-4">Obat</th>
                    <th class="py-2.5 px-4 text-right">Harga</th>
                    <th class="py-2.5 px-4 text-right">Qty</th>
                    <th class="py-2.5 px-4 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#eef2f8]">
                @foreach ($purchase->items as $item)
                    <tr>
                        <td class="py-3 px-4 font-semibold">{{ $item->medicine->name }}</td>
                        <td class="py-3 px-4 text-right">{{ format_rupiah($item->unit_price) }}</td>
                        <td class="py-3 px-4 text-right">{{ $item->quantity }}</td>
                        <td class="py-3 px-4 text-right font-semibold">{{ format_rupiah($item->subtotal) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="flex justify-end border-t border-[#eef2f8] pt-3">
            <div class="text-right">
                <span class="block text-[11px] text-[#536780] uppercase">Total Pembayaran</span>
                <span class="font-bold text-[22px] text-[#13233d]">{{ format_rupiah($purchase->total_amount) }}</span>
            </div>
        </div>

        <div class="pt-3 flex flex-wrap items-center justify-between gap-3 border-t border-[#eef2f8]">
            <a href="{{ route('medicines.index') }}" class="text-[13px] font-semibold text-[#536780] hover:text-[#13233d]">
                ← Menu Kembali (Stock Obat)
            </a>
            <a href="{{ route('medicines.purchase.pdf', $purchase) }}" target="_blank"
               class="bg-[#244ecb] hover:bg-[#1d42b3] text-white font-semibold text-[13px] px-5 py-2.5 rounded-[8px]">
                Cetak Struk Pembelian (PDF)
            </a>
        </div>
    </div>
@endsection
