@extends('layouts.app')

@section('title', 'Resume Pengobatan — Nadi Klinik')
@section('breadcrumb', 'Resume pengobatan')

@section('content')
    @php
        $isBeauty = $visit->type === 'kecantikan';
        $accentText = $isBeauty ? 'text-[#9c245e]' : 'text-[#244ecb]';
        $accentBtn = $isBeauty ? 'bg-[#9c245e] hover:bg-[#821d4e]' : 'bg-[#244ecb] hover:bg-[#1d42b3]';
    @endphp

    <div class="flex flex-col gap-1.5">
        <p class="font-bold text-[10px] leading-[13px] tracking-[1.5px] {{ $accentText }} uppercase">
            BEROBAT / PELAPORAN
        </p>
        <h1 class="font-bold text-[28px] sm:text-[32px] leading-[1.25] tracking-[-0.025em] text-[#13233d]">
            Resume pengobatan
        </h1>
        <p class="text-[14px] text-[#536780]">
            Ringkasan kunjungan tersimpan otomatis ke Riwayat Pasien dan siap dicetak sebagai Struk PDF.
        </p>
    </div>

    @include('berobat.partials.stepper', ['currentStep' => 5, 'visitType' => $visit->type])

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
        <div class="lg:col-span-2 bg-white border border-[#dfe6f0] rounded-[13px] p-6 flex flex-col gap-4 text-[13px]">
            <div class="flex items-center justify-between border-b border-[#eef2f8] pb-3">
                <h2 class="font-bold text-[18px] text-[#13233d]">Kunjungan {{ $visit->visit_code }}</h2>
                <span class="px-2.5 py-1 rounded-[6px] text-[11px] font-semibold bg-[#dcfce7] text-[#15803d]">
                    {{ strtoupper($visit->payment?->status ?? 'SELESAI') }}
                </span>
            </div>

            <div class="divide-y divide-[#eef2f8]">
                <div class="py-3 flex justify-between gap-4">
                    <span class="text-[#536780]">Keluhan / Catatan</span>
                    <span class="font-semibold text-[#13233d] text-right">{{ $visit->complaint?->complaint_text ?? '-' }}</span>
                </div>
                <div class="py-3 flex justify-between gap-4">
                    <span class="text-[#536780]">Diagnosis</span>
                    <span class="font-semibold text-[#13233d] text-right">{{ $visit->complaint?->diagnosis ?? '-' }}</span>
                </div>
                <div class="py-3 flex justify-between gap-4">
                    <span class="text-[#536780]">Tindakan</span>
                    <span class="font-semibold text-[#13233d] text-right">
                        {{ $visit->treatments->pluck('action_name')->join(', ') ?: '-' }}
                    </span>
                </div>
                @if ($visit->referral)
                    <div class="py-3 flex justify-between gap-4">
                        <span class="text-[#536780]">Rujukan RS</span>
                        <span class="font-semibold text-[#13233d] text-right">
                            {{ $visit->referral->hospital_name }} ({{ $visit->referral->department ?? 'Umum' }})
                        </span>
                    </div>
                @endif
                @if ($visit->prescription && $visit->prescription->items->isNotEmpty())
                    <div class="py-3">
                        <span class="block text-[#536780] mb-2">Resep Obat</span>
                        <ul class="space-y-1 bg-[#f6f8fc] p-3 rounded-[8px]">
                            @foreach ($visit->prescription->items as $item)
                                <li class="flex justify-between">
                                    <span>{{ $item->medicine->name }} ({{ $item->quantity }}x) — <em class="text-[#536780]">{{ $item->dosage }}</em></span>
                                    <span class="font-semibold">{{ format_rupiah($item->subtotal) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="py-3 flex justify-between gap-4">
                    <span class="text-[#536780]">Dokter</span>
                    <span class="font-semibold text-[#13233d]">{{ $visit->doctor?->name ?? '-' }}</span>
                </div>
                <div class="py-3 flex justify-between gap-4">
                    <span class="text-[#536780]">Pembayaran</span>
                    <span class="font-bold text-[#13233d]">
                        {{ format_rupiah($visit->payment?->total_amount ?? 0) }} • {{ strtoupper($visit->payment?->method ?? '-') }}
                    </span>
                </div>
            </div>

            <div class="pt-3 flex flex-wrap items-center justify-between gap-3 border-t border-[#eef2f8]">
                <a href="{{ route('berobat.index') }}" class="text-[13px] font-semibold text-[#536780] hover:text-[#13233d]">
                    ← Menu Kembali (Dashboard Berobat)
                </a>
                <div class="flex items-center gap-2.5">
                    <a href="{{ route('berobat.pdf', $visit) }}" target="_blank"
                       class="{{ $accentBtn }} text-white font-semibold text-[13px] px-5 py-2.5 rounded-[8px]">
                        Cetak Struk Pasien (PDF)
                    </a>
                </div>
            </div>
        </div>

        <div class="bg-white border border-[#dfe6f0] rounded-[13px] p-5 flex flex-col gap-3 text-[13px]">
            <h3 class="font-bold text-[16px] text-[#13233d]">Ringkasan pasien</h3>
            <div class="flex justify-between border-b border-[#eef2f8] pb-2">
                <span class="text-[#536780]">Nama pasien</span>
                <span class="font-semibold text-[#13233d]">{{ $visit->patient->name }}</span>
            </div>
            <div class="flex justify-between border-b border-[#eef2f8] pb-2">
                <span class="text-[#536780]">No. rekam medis</span>
                <span class="font-semibold text-[#13233d]">{{ $visit->patient->medical_record_number }}</span>
            </div>
            <div class="flex justify-between border-b border-[#eef2f8] pb-2">
                <span class="text-[#536780]">No. kunjungan</span>
                <span class="font-semibold text-[#13233d]">{{ $visit->visit_code }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-[#536780]">Tanggal</span>
                <span class="font-semibold text-[#13233d]">{{ $visit->visited_at->locale('id')->translatedFormat('d F Y H:i') }}</span>
            </div>
        </div>
    </div>
@endsection
