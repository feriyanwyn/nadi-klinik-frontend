@extends('layouts.app')

@section('title', 'Dashboard Berobat — Nadi Klinik')
@section('breadcrumb', 'Berobat')

@section('content')
    {{-- Judul Halaman --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-col gap-1.5">
            <p class="font-bold text-[10px] leading-[13px] tracking-[1.5px] text-[#244ecb] uppercase">
                LAYANAN KLINIK
            </p>
            <h1 class="font-bold text-[28px] sm:text-[32px] leading-[1.25] tracking-[-0.025em] text-[#13233d]">
                Dashboard berobat
            </h1>
            <p class="text-[14px] leading-[19px] text-[#536780]">
                Pantau kunjungan dan mulai alur perawatan pasien hari ini.
            </p>
        </div>
        <span class="bg-white border border-[#e1e8f1] rounded-[6px] px-2.5 py-1.5 font-semibold text-[11px] text-[#536780]">
            {{ auth()->user()->role?->display_name }}
        </span>
    </div>

    {{-- Ringkasan Angka --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5">
        <div class="bg-white border border-[#dfe6f0] rounded-[13px] px-[17px] py-[15px] flex flex-col gap-2.5">
            <div class="flex items-center justify-between gap-3">
                <span class="font-semibold text-[12px] leading-[16px] text-[#536780]">Kunjungan hari ini</span>
                <div class="bg-[#eaf0ff] p-2.5 rounded-[10px]">
                    <img src="{{ asset('images/figma/ikon-people.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
            <p class="font-bold text-[28px] leading-[38px] text-[#13233d]">{{ $todayCount }}</p>
            <p class="text-[11px] leading-[15px] text-[#536780]">Seluruh layanan klinik</p>
        </div>

        <div class="bg-white border border-[#dfe6f0] rounded-[13px] px-[17px] py-[15px] flex flex-col gap-2.5">
            <div class="flex items-center justify-between gap-3">
                <span class="font-semibold text-[12px] leading-[16px] text-[#536780]">Menunggu pelayanan</span>
                <div class="bg-[#eaf0ff] p-2.5 rounded-[10px]">
                    <img src="{{ asset('images/figma/ikon-time.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
            <p class="font-bold text-[28px] leading-[38px] text-[#13233d]">{{ $waitingCount }}</p>
            <p class="text-[11px] leading-[15px] text-[#536780]">Siap dipanggil oleh petugas</p>
        </div>

        <div class="bg-white border border-[#dfe6f0] rounded-[13px] px-[17px] py-[15px] flex flex-col gap-2.5">
            <div class="flex items-center justify-between gap-3">
                <span class="font-semibold text-[12px] leading-[16px] text-[#536780]">Kunjungan selesai</span>
                <div class="bg-[#eaf0ff] p-2.5 rounded-[10px]">
                    <img src="{{ asset('images/figma/ikon-check.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
            <p class="font-bold text-[28px] leading-[38px] text-[#13233d]">{{ $doneTodayCount }}</p>
            <p class="text-[11px] leading-[15px] text-[#536780]">Sudah ditutup hari ini</p>
        </div>
    </div>

    {{-- Pilihan Layanan (Umum = Biru, Kecantikan = Pink) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
        <div class="bg-[#eaf0ff] rounded-[13px] p-5 flex flex-col gap-[13px]">
            <div class="flex items-center justify-between gap-3">
                <span class="font-bold text-[10px] leading-[13px] tracking-[1.5px] text-[#244ecb] uppercase">
                    01 &nbsp;/&nbsp; LAYANAN UMUM
                </span>
                <div class="bg-white p-2.5 rounded-[10px]">
                    <img src="{{ asset('images/figma/ikon-cross.svg') }}" alt="" class="w-5 h-5">
                </div>
            </div>
            <div class="flex flex-col gap-1">
                <h2 class="font-bold text-[22px] leading-[29px] text-[#13233d]">Berobat umum</h2>
                <p class="text-[13px] leading-[17px] text-[#536780]">
                    Registrasi pasien untuk pemeriksaan dan konsultasi umum.
                </p>
            </div>
            <a href="{{ route('berobat.umum.create') }}"
               class="inline-flex items-center gap-2 bg-[#244ecb] hover:bg-[#1d42b3] transition-colors text-white font-semibold text-[13px] leading-[17px] px-[15px] py-[11px] rounded-[8px] w-fit">
                <span>Mulai registrasi umum</span>
                <img src="{{ asset('images/figma/ikon-arrow-white.svg') }}" alt="" class="w-4 h-4">
            </a>
        </div>

        <div class="bg-[#fbeaf3] rounded-[13px] p-5 flex flex-col gap-[13px]">
            <div class="flex items-center justify-between gap-3">
                <span class="font-bold text-[10px] leading-[13px] tracking-[1.5px] text-[#9c245e] uppercase">
                    02 &nbsp;/&nbsp; LAYANAN KECANTIKAN
                </span>
                <div class="bg-white p-2.5 rounded-[10px]">
                    <img src="{{ asset('images/figma/ikon-spark.svg') }}" alt="" class="w-5 h-5">
                </div>
            </div>
            <div class="flex flex-col gap-1">
                <h2 class="font-bold text-[22px] leading-[29px] text-[#13233d]">Berobat kecantikan</h2>
                <p class="text-[13px] leading-[17px] text-[#536780]">
                    Registrasi pasien untuk konsultasi dan perawatan kulit.
                </p>
            </div>
            <a href="{{ route('berobat.kecantikan.create') }}"
               class="inline-flex items-center gap-2 bg-[#9c245e] hover:bg-[#821d4e] transition-colors text-white font-semibold text-[13px] leading-[17px] px-[15px] py-[11px] rounded-[8px] w-fit">
                <span>Mulai registrasi kecantikan</span>
                <img src="{{ asset('images/figma/ikon-arrow-white.svg') }}" alt="" class="w-4 h-4">
            </a>
        </div>
    </div>

    {{-- Kunjungan Terbaru --}}
    <div class="bg-white border border-[#dfe6f0] rounded-[13px] overflow-hidden">
        <div class="px-5 py-4 flex items-center justify-between gap-3 border-b border-[#e1e8f1]">
            <h3 class="font-bold text-[16px] text-[#13233d]">Kunjungan terbaru</h3>
            <a href="{{ route('patients.index') }}"
               class="inline-flex items-center gap-1.5 text-[12px] font-semibold text-[#244ecb] border border-[#dfe6f0] hover:bg-[#f6f8fc] px-3 py-1.5 rounded-[8px] transition-colors">
                <span>Lihat riwayat</span>
                <img src="{{ asset('images/figma/ikon-arrow-blue.svg') }}" alt="" class="w-3.5 h-3.5">
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#f6f8fc] border-b border-[#e1e8f1] text-[11px] font-semibold text-[#536780] uppercase tracking-[0.5px]">
                        <th class="py-3 px-5">Pasien</th>
                        <th class="py-3 px-4">No. RM</th>
                        <th class="py-3 px-4">Layanan</th>
                        <th class="py-3 px-4">Waktu</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#eef2f8] text-[13px]">
                    @forelse ($recentVisits as $visit)
                        <tr class="hover:bg-[#f9fbff]">
                            <td class="py-3.5 px-5 font-semibold text-[#13233d]">{{ $visit->patient->name }}</td>
                            <td class="py-3.5 px-4 text-[#536780]">{{ $visit->patient->medical_record_number }}</td>
                            <td class="py-3.5 px-4">
                                @if ($visit->type === 'umum')
                                    <span class="inline-flex px-2.5 py-1 rounded-[6px] text-[11px] font-semibold bg-[#eaf0ff] text-[#244ecb]">Umum</span>
                                @else
                                    <span class="inline-flex px-2.5 py-1 rounded-[6px] text-[11px] font-semibold bg-[#fbeaf3] text-[#9c245e]">Kecantikan</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-[#536780]">{{ $visit->visited_at->format('d/m H:i') }}</td>
                            <td class="py-3.5 px-4">
                                @if ($visit->status === 'selesai')
                                    <span class="inline-flex px-2.5 py-1 rounded-[6px] text-[11px] font-semibold bg-[#dcfce7] text-[#15803d]">Selesai</span>
                                @else
                                    <span class="inline-flex px-2.5 py-1 rounded-[6px] text-[11px] font-semibold bg-[#fef3c7] text-[#b45309]">{{ ucfirst($visit->status) }}</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 text-right">
                                @if ($visit->status === 'selesai')
                                    <a href="{{ route('berobat.resume', $visit) }}" class="text-[#244ecb] hover:underline font-semibold text-[12px]">Resume</a>
                                @else
                                    <a href="{{ route('berobat.continue', $visit) }}" class="text-[#244ecb] hover:underline font-semibold text-[12px]">Lanjutkan</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-[#536780]">Belum ada kunjungan tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
