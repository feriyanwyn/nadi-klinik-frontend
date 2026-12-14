@extends('layouts.app')

@section('title', 'Informasi Data Pasien — ' . $patient->name)
@section('breadcrumb', 'Informasi data pasien')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-col gap-1.5">
            <p class="font-bold text-[10px] leading-[13px] tracking-[1.5px] text-[#244ecb] uppercase">
                REKAM MEDIS / DETAIL PASIEN
            </p>
            <h1 class="font-bold text-[28px] sm:text-[32px] leading-[1.25] tracking-[-0.025em] text-[#13233d]">
                {{ $patient->name }}
            </h1>
            <p class="text-[14px] text-[#536780]">
                No. Rekam Medis: <strong>{{ $patient->medical_record_number }}</strong>
                @if ($patient->isActiveMember())
                    • <span class="px-2 py-0.5 rounded bg-[#fef9c3] text-[#854d0e] text-[11px] font-bold">Member {{ strtoupper($patient->member->tier) }} ({{ $patient->member->member_code }})</span>
                @endif
            </p>
        </div>

        <a href="{{ route('patients.index') }}" class="text-[13px] font-semibold text-[#536780] hover:text-[#13233d]">
            ← Kembali ke Riwayat Pasien
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
        {{-- Profil Pasien --}}
        <div class="bg-white border border-[#dfe6f0] rounded-[13px] p-5 flex flex-col gap-3 text-[13px]">
            <h3 class="font-bold text-[16px] text-[#13233d]">Informasi Data Pasien</h3>
            <div class="flex justify-between border-b border-[#eef2f8] pb-2">
                <span class="text-[#536780]">NIK</span>
                <span class="font-semibold">{{ $patient->nik ?? '-' }}</span>
            </div>
            <div class="flex justify-between border-b border-[#eef2f8] pb-2">
                <span class="text-[#536780]">Jenis Kelamin</span>
                <span class="font-semibold">{{ $patient->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
            </div>
            <div class="flex justify-between border-b border-[#eef2f8] pb-2">
                <span class="text-[#536780]">Tanggal Lahir</span>
                <span class="font-semibold">{{ $patient->birth_date?->format('d/m/Y') ?? '-' }}</span>
            </div>
            <div class="flex justify-between border-b border-[#eef2f8] pb-2">
                <span class="text-[#536780]">Telepon</span>
                <span class="font-semibold">{{ $patient->phone }}</span>
            </div>
            <div>
                <span class="block text-[#536780] mb-1">Alamat</span>
                <p class="font-medium text-[#13233d]">{{ $patient->address ?? '-' }}</p>
            </div>
            @if ($patient->allergies)
                <div class="bg-[#fef2f2] text-[#b91c1c] rounded-[8px] p-3 text-[12px]">
                    <strong>Alergi:</strong> {{ $patient->allergies }}
                </div>
            @endif
        </div>

        {{-- Riwayat Kunjungan & Status Pembayaran --}}
        <div class="lg:col-span-2 flex flex-col gap-4">
            <div class="bg-white border border-[#dfe6f0] rounded-[13px] p-6">
                <h3 class="font-bold text-[17px] text-[#13233d] mb-4">Riwayat Kunjungan & Status Pembayaran</h3>

                <div class="flex flex-col gap-3">
                    @forelse ($patient->visits as $visit)
                        <div class="border border-[#e1e8f1] rounded-[10px] p-4 flex flex-col gap-2 text-[13px]">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-[#13233d]">{{ $visit->visit_code }}</span>
                                    <span class="px-2 py-0.5 rounded text-[11px] font-semibold {{ $visit->type === 'umum' ? 'bg-[#eaf0ff] text-[#244ecb]' : 'bg-[#fbeaf3] text-[#9c245e]' }}">
                                        {{ ucfirst($visit->type) }}
                                    </span>
                                    <span class="text-[12px] text-[#536780]">{{ $visit->visited_at->format('d/m/Y H:i') }}</span>
                                </div>
                                <div>
                                    @php $st = $visit->payment?->status; @endphp
                                    @if ($st === 'lunas' || $st === 'gratis')
                                        <span class="px-2.5 py-1 rounded-[6px] text-[11px] font-semibold bg-[#dcfce7] text-[#15803d]">{{ ucfirst($st) }}</span>
                                    @elseif ($st === 'nyicil')
                                        <span class="px-2.5 py-1 rounded-[6px] text-[11px] font-semibold bg-[#fef3c7] text-[#b45309]">Nyicil</span>
                                    @elseif ($st === 'tidak_lunas')
                                        <span class="px-2.5 py-1 rounded-[6px] text-[11px] font-semibold bg-[#fee2e2] text-[#b91c1c]">Tidak Lunas</span>
                                    @endif
                                </div>
                            </div>

                            <p class="text-[#536780]"><strong>Keluhan:</strong> {{ $visit->complaint?->complaint_text ?? '-' }}</p>
                            @if ($visit->complaint?->diagnosis)
                                <p class="text-[#536780]"><strong>Diagnosis:</strong> {{ $visit->complaint->diagnosis }}</p>
                            @endif
                            @if ($visit->treatments->isNotEmpty())
                                <p class="text-[#536780]"><strong>Tindakan:</strong> {{ $visit->treatments->pluck('action_name')->join(', ') }}</p>
                            @endif

                            <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-[#eef2f8]">
                                <span class="font-semibold text-[#13233d]">
                                    Total: {{ format_rupiah($visit->payment?->total_amount ?? 0) }}
                                    (Dibayar: {{ format_rupiah($visit->payment?->paid_amount ?? 0) }})
                                </span>
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('berobat.resume', $visit) }}" class="text-[#244ecb] font-semibold text-[12px] hover:underline">Lihat Resume</a>
                                    @if ($visit->payment)
                                        <a href="{{ route('berobat.pdf', $visit) }}" target="_blank" class="text-[#244ecb] font-semibold text-[12px] hover:underline">Struk PDF</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-[#536780] text-center py-6">Pasien belum memiliki riwayat kunjungan.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
