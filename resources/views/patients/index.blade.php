@extends('layouts.app')

@section('title', 'Riwayat Pasien — Nadi Klinik')
@section('breadcrumb', 'Riwayat pasien')

@section('content')
    <div class="flex flex-col gap-1.5">
        <p class="font-bold text-[10px] leading-[13px] tracking-[1.5px] text-[#244ecb] uppercase">
            REKAM MEDIS / PENCARIAN
        </p>
        <h1 class="font-bold text-[28px] sm:text-[32px] leading-[1.25] tracking-[-0.025em] text-[#13233d]">
            Riwayat pasien
        </h1>
        <p class="text-[14px] text-[#536780]">
            Cari pasien berdasarkan nama atau nomor rekam medis, lihat riwayat kunjungan, dan cek status pembayaran.
        </p>
    </div>

    <div class="bg-white border border-[#dfe6f0] rounded-[13px] overflow-hidden">
        <div class="px-5 py-4 flex flex-wrap items-center justify-between gap-3 border-b border-[#e1e8f1]">
            <h3 class="font-bold text-[16px] text-[#13233d]">Daftar riwayat kunjungan</h3>

            <form method="GET" action="{{ route('patients.index') }}" class="flex flex-wrap items-center gap-2">
                <select name="payment_status" onchange="this.form.submit()" class="bg-[#f6f8fc] border border-[#e1e8f1] rounded-[8px] px-3 py-2 text-[12px]">
                    <option value="">Semua status bayar</option>
                    <option value="lunas" {{ $paymentStatus === 'lunas' ? 'selected' : '' }}>Lunas</option>
                    <option value="nyicil" {{ $paymentStatus === 'nyicil' ? 'selected' : '' }}>Nyicil</option>
                    <option value="tidak_lunas" {{ $paymentStatus === 'tidak_lunas' ? 'selected' : '' }}>Tidak Lunas</option>
                </select>
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, telepon, atau No. RM..."
                       class="bg-white border border-[#e1e8f1] rounded-[8px] px-3 py-2 text-[12px] w-64">
                <button type="submit" class="bg-[#111e34] text-white text-[12px] font-semibold px-3.5 py-2 rounded-[8px] cursor-pointer">Cari</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#f6f8fc] border-b border-[#e1e8f1] text-[11px] font-semibold text-[#536780] uppercase">
                        <th class="py-3 px-5">Pasien</th>
                        <th class="py-3 px-4">No. RM</th>
                        <th class="py-3 px-4">Kunjungan terakhir</th>
                        <th class="py-3 px-4">Layanan</th>
                        <th class="py-3 px-4">Status bayar</th>
                        <th class="py-3 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#eef2f8] text-[13px]">
                    @forelse ($patients as $patient)
                        @php
                            $lastVisit = $patient->visits->first();
                            $payStatus = $lastVisit?->payment?->status;
                        @endphp
                        <tr class="hover:bg-[#f9fbff]">
                            <td class="py-3.5 px-5">
                                <a href="{{ route('patients.show', $patient) }}" class="font-semibold text-[#13233d] hover:text-[#244ecb]">
                                    {{ $patient->name }}
                                </a>
                                @if ($patient->isActiveMember())
                                    <span class="ml-1.5 px-2 py-0.5 rounded text-[10px] font-bold bg-[#fef9c3] text-[#854d0e]">MEMBER</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-[#536780]">{{ $patient->medical_record_number }}</td>
                            <td class="py-3.5 px-4 text-[#536780]">
                                {{ $lastVisit ? $lastVisit->visited_at->locale('id')->translatedFormat('d F Y') : 'Belum ada kunjungan' }}
                            </td>
                            <td class="py-3.5 px-4">
                                @if ($lastVisit)
                                    @if ($lastVisit->type === 'umum')
                                        <span class="inline-flex px-2.5 py-1 rounded-[6px] text-[11px] font-semibold bg-[#eaf0ff] text-[#244ecb]">Umum</span>
                                    @else
                                        <span class="inline-flex px-2.5 py-1 rounded-[6px] text-[11px] font-semibold bg-[#fbeaf3] text-[#9c245e]">Kecantikan</span>
                                    @endif
                                @else
                                    <span class="text-[#94a3b8]">—</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                @if ($payStatus === 'lunas' || $payStatus === 'gratis')
                                    <span class="inline-flex px-2.5 py-1 rounded-[6px] text-[11px] font-semibold bg-[#dcfce7] text-[#15803d]">{{ ucfirst($payStatus) }}</span>
                                @elseif ($payStatus === 'nyicil')
                                    <span class="inline-flex px-2.5 py-1 rounded-[6px] text-[11px] font-semibold bg-[#fef3c7] text-[#b45309]">Nyicil</span>
                                @elseif ($payStatus === 'tidak_lunas')
                                    <span class="inline-flex px-2.5 py-1 rounded-[6px] text-[11px] font-semibold bg-[#fee2e2] text-[#b91c1c]">Tidak Lunas</span>
                                @else
                                    <span class="text-[#94a3b8]">—</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 text-right">
                                <a href="{{ route('patients.show', $patient) }}" class="text-[#244ecb] hover:underline font-semibold text-[12px]">
                                    Informasi Data Pasien →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-[#536780]">Pasien tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($patients->hasPages())
            <div class="px-5 py-3 border-t border-[#e1e8f1]">
                {{ $patients->links() }}
            </div>
        @endif
    </div>
@endsection
