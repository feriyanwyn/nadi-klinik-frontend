@extends('layouts.app')

@section('title', 'Catatan Keuangan — Nadi Klinik')
@section('breadcrumb', 'Catatan keuangan')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-col gap-1.5">
            <p class="font-bold text-[10px] leading-[13px] tracking-[1.5px] text-[#244ecb] uppercase">
                KEUANGAN / PEMBUKUAN
            </p>
            <h1 class="font-bold text-[28px] sm:text-[32px] leading-[1.25] tracking-[-0.025em] text-[#13233d]">
                Catatan keuangan
            </h1>
            <p class="text-[14px] text-[#536780]">
                Dokumentasi pemasukan harian, bulanan, tahunan serta informasi piutang pasien.
            </p>
        </div>

        <form method="GET" action="{{ route('finance.index') }}" class="flex flex-wrap items-center gap-2 bg-white border border-[#dfe6f0] rounded-[10px] p-2">
            <select name="period" onchange="this.form.submit()" class="bg-[#f6f8fc] border border-[#e1e8f1] rounded-[7px] px-3 py-1.5 text-[12px] font-semibold">
                <option value="harian" {{ $period === 'harian' ? 'selected' : '' }}>Harian</option>
                <option value="bulanan" {{ $period === 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                <option value="tahunan" {{ $period === 'tahunan' ? 'selected' : '' }}>Tahunan</option>
            </select>
            @if ($period === 'harian')
                <input type="date" name="date" value="{{ $date }}" class="border border-[#e1e8f1] rounded-[7px] px-2.5 py-1.5 text-[12px]">
            @elseif ($period === 'bulanan')
                <input type="month" name="month" value="{{ $month }}" class="border border-[#e1e8f1] rounded-[7px] px-2.5 py-1.5 text-[12px]">
            @else
                <input type="number" name="year" value="{{ $year }}" min="2020" max="2035" class="border border-[#e1e8f1] rounded-[7px] px-2.5 py-1.5 text-[12px] w-24">
            @endif
            <button type="submit" class="bg-[#244ecb] text-white text-[12px] font-semibold px-3 py-1.5 rounded-[7px] cursor-pointer">Filter</button>
        </form>
    </div>

    {{-- Ringkasan Keuangan --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5">
        <div class="bg-white border border-[#dfe6f0] rounded-[13px] px-[17px] py-[15px] flex flex-col gap-1.5">
            <span class="font-semibold text-[12px] text-[#536780]">Total pemasukan ({{ ucfirst($period) }})</span>
            <p class="font-bold text-[26px] text-[#15803d]">{{ format_rupiah($totalIncome) }}</p>
            <span class="text-[11px] text-[#536780]">Dari {{ $transactionCount }} transaksi masuk</span>
        </div>
        <div class="bg-white border border-[#dfe6f0] rounded-[13px] px-[17px] py-[15px] flex flex-col gap-1.5">
            <span class="font-semibold text-[12px] text-[#536780]">Sisa piutang pasien</span>
            <p class="font-bold text-[26px] text-[#b45309]">{{ format_rupiah($totalReceivableRemaining) }}</p>
            <span class="text-[11px] text-[#536780]">Belum lunas / dalam cicilan</span>
        </div>
        <div class="bg-white border border-[#dfe6f0] rounded-[13px] px-[17px] py-[15px] flex flex-col gap-1.5">
            <span class="font-semibold text-[12px] text-[#536780]">Jumlah piutang aktif</span>
            <p class="font-bold text-[26px] text-[#13233d]">{{ $receivables->where('status', '!=', 'lunas')->count() }}</p>
            <span class="text-[11px] text-[#536780]">Rekening piutang pasien</span>
        </div>
    </div>

    {{-- Grafik Pemasukan --}}
    <div class="bg-white border border-[#dfe6f0] rounded-[13px] p-6">
        <h3 class="font-bold text-[16px] text-[#13233d] mb-4">
            Grafik Pemasukan ({{ $period === 'tahunan' ? 'Per Bulan Tahun ' . $year : '7 Hari Terakhir' }})
        </h3>
        @php
            $maxVal = max(1, collect($chartData)->max('value'));
        @endphp
        <div class="flex items-end gap-3 h-44 pt-4 border-b border-[#e1e8f1]">
            @foreach ($chartData as $bar)
                @php $pct = round(($bar['value'] / $maxVal) * 100); @endphp
                <div class="flex-1 flex flex-col items-center justify-end h-full gap-1.5">
                    <span class="text-[10px] font-semibold text-[#536780]">{{ $bar['value'] > 0 ? format_rupiah($bar['value']) : '' }}</span>
                    <div class="w-full max-w-[42px] bg-[#244ecb] rounded-t-[6px] transition-all" style="height: {{ max(4, $pct) }}%"></div>
                </div>
            @endforeach
        </div>
        <div class="flex items-center gap-3 pt-2">
            @foreach ($chartData as $bar)
                <div class="flex-1 text-center text-[11px] font-medium text-[#536780]">{{ $bar['label'] }}</div>
            @endforeach
        </div>
    </div>

    {{-- Tabel Dokumentasi Pemasukan --}}
    <div class="bg-white border border-[#dfe6f0] rounded-[13px] overflow-hidden">
        <div class="px-5 py-4 border-b border-[#e1e8f1]">
            <h3 class="font-bold text-[16px] text-[#13233d]">Dokumentasi Pemasukan</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#f6f8fc] border-b border-[#e1e8f1] text-[11px] font-semibold text-[#536780] uppercase">
                        <th class="py-3 px-5">No. Invoice</th>
                        <th class="py-3 px-4">Sumber / Pasien</th>
                        <th class="py-3 px-4">Metode</th>
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-5 text-right">Masuk</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#eef2f8] text-[13px]">
                    @forelse ($payments as $pay)
                        <tr>
                            <td class="py-3 px-5 font-semibold">{{ $pay->invoice_number }}</td>
                            <td class="py-3 px-4">
                                @if ($pay->visit)
                                    Kunjungan {{ ucfirst($pay->visit->type) }} — {{ $pay->visit->patient->name }}
                                @elseif ($pay->medicinePurchase)
                                    Pembelian Obat — {{ $pay->medicinePurchase->buyer_name }}
                                @endif
                            </td>
                            <td class="py-3 px-4 uppercase text-[11px] font-semibold text-[#536780]">{{ $pay->method }}</td>
                            <td class="py-3 px-4 text-[#536780]">{{ $pay->paid_at?->format('d/m/Y H:i') }}</td>
                            <td class="py-3 px-5 text-right font-bold text-[#15803d]">{{ format_rupiah($pay->paid_amount) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-[#536780]">Belum ada pemasukan pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Informasi Piutang Pasien --}}
    <div class="bg-white border border-[#dfe6f0] rounded-[13px] overflow-hidden">
        <div class="px-5 py-4 border-b border-[#e1e8f1]">
            <h3 class="font-bold text-[16px] text-[#13233d]">Informasi Piutang Pasien</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#f6f8fc] border-b border-[#e1e8f1] text-[11px] font-semibold text-[#536780] uppercase">
                        <th class="py-3 px-5">Pasien</th>
                        <th class="py-3 px-4">Total Tagihan</th>
                        <th class="py-3 px-4">Sisa Tagihan</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-5">Bayar Cicilan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#eef2f8] text-[13px]">
                    @forelse ($receivables as $rec)
                        <tr>
                            <td class="py-3.5 px-5">
                                <a href="{{ route('patients.show', $rec->patient) }}" class="font-semibold text-[#13233d] hover:text-[#244ecb]">
                                    {{ $rec->patient->name }}
                                </a>
                                <span class="block text-[11px] text-[#536780]">Jatuh tempo: {{ $rec->due_date?->format('d/m/Y') ?? '-' }}</span>
                            </td>
                            <td class="py-3.5 px-4">{{ format_rupiah($rec->total_debt) }}</td>
                            <td class="py-3.5 px-4 font-bold text-[#b45309]">{{ format_rupiah($rec->remaining_debt) }}</td>
                            <td class="py-3.5 px-4">
                                @if ($rec->status === 'lunas')
                                    <span class="px-2.5 py-1 rounded-[6px] text-[11px] font-semibold bg-[#dcfce7] text-[#15803d]">Lunas</span>
                                @elseif ($rec->status === 'nyicil')
                                    <span class="px-2.5 py-1 rounded-[6px] text-[11px] font-semibold bg-[#fef3c7] text-[#b45309]">Nyicil</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-[6px] text-[11px] font-semibold bg-[#fee2e2] text-[#b91c1c]">Belum Lunas</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-5">
                                @if ($rec->status !== 'lunas')
                                    <form method="POST" action="{{ route('finance.installment.store', $rec) }}" class="flex flex-wrap items-center gap-2">
                                        @csrf
                                        <input type="number" name="amount" min="1000" max="{{ (int)$rec->remaining_debt }}" value="{{ (int)$rec->remaining_debt }}" required
                                               class="border border-[#e1e8f1] rounded-[7px] px-2.5 py-1.5 text-[12px] w-28">
                                        <select name="payment_method" class="border border-[#e1e8f1] rounded-[7px] px-2 py-1.5 text-[12px]">
                                            <option value="cash">Cash</option>
                                            <option value="transfer">Transfer</option>
                                            <option value="qris">QRIS</option>
                                        </select>
                                        <button type="submit" class="bg-[#244ecb] text-white text-[12px] font-semibold px-3 py-1.5 rounded-[7px] cursor-pointer">
                                            Bayar
                                        </button>
                                    </form>
                                @else
                                    <span class="text-[12px] text-[#15803d] font-semibold">Terbayar penuh</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-[#536780]">Belum ada data piutang pasien.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
