@extends('layouts.app')

@section('title', 'Rujukan ke Rumah Sakit — Nadi Klinik')
@section('breadcrumb', 'Rujukan rumah sakit')

@section('content')
    <div class="flex flex-col gap-1.5">
        <p class="font-bold text-[10px] leading-[13px] tracking-[1.5px] text-[#244ecb] uppercase">
            BEROBAT / UMUM / RUJUKAN
        </p>
        <h1 class="font-bold text-[28px] sm:text-[32px] leading-[1.25] tracking-[-0.025em] text-[#13233d]">
            Rujukan ke rumah sakit
        </h1>
        <p class="text-[14px] text-[#536780]">
            Lengkapi tujuan rujukan dan lampirkan surat rujukan dokter (PDF/JPG/PNG).
        </p>
    </div>

    @include('berobat.partials.stepper', ['currentStep' => 3, 'visitType' => 'umum'])

    <form method="POST" action="{{ route('berobat.referral.store', $visit) }}" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
        @csrf

        <div class="lg:col-span-2 bg-white border border-[#dfe6f0] rounded-[13px] p-6 flex flex-col gap-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="font-semibold text-[13px] text-[#13233d]">Rumah sakit tujuan *</label>
                    <input type="text" name="hospital_name" required value="{{ old('hospital_name', $visit->referral?->hospital_name) }}"
                           placeholder="Contoh: RSUD Pasar Minggu"
                           class="w-full bg-white border border-[#e1e8f1] rounded-[9px] p-3 text-[14px]">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="font-semibold text-[13px] text-[#13233d]">Poli / Departemen tujuan</label>
                    <input type="text" name="department" value="{{ old('department', $visit->referral?->department) }}"
                           placeholder="Contoh: Poli Penyakit Dalam"
                           class="w-full bg-white border border-[#e1e8f1] rounded-[9px] p-3 text-[14px]">
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="font-semibold text-[13px] text-[#13233d]">Alasan rujukan *</label>
                <textarea name="reason" rows="3" required placeholder="Indikasi medis dan catatan untuk rumah sakit tujuan"
                          class="w-full bg-white border border-[#e1e8f1] rounded-[9px] p-3 text-[14px]">{{ old('reason', $visit->referral?->reason) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="font-semibold text-[13px] text-[#13233d]">Lampirkan surat rujukan dokter (PDF/JPG/PNG) *</label>
                    <input type="file" name="letter_file" accept=".pdf,.jpg,.jpeg,.png" required
                           class="w-full bg-[#f6f8fc] border border-dashed border-[#cbd5e1] rounded-[9px] p-3 text-[13px]">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="font-semibold text-[13px] text-[#13233d]">Biaya konsultasi / administrasi (Rp)</label>
                    <input type="number" name="admin_fee" min="0" step="500" value="{{ old('admin_fee', 50000) }}"
                           class="w-full bg-white border border-[#e1e8f1] rounded-[9px] p-3 text-[14px]">
                </div>
            </div>

            <div class="pt-2 flex items-center justify-between border-t border-[#eef2f8]">
                <a href="{{ route('berobat.complaint', $visit) }}" class="text-[13px] font-semibold text-[#536780] hover:text-[#13233d]">
                    ← Kembali
                </a>
                <button type="submit" class="bg-[#244ecb] hover:bg-[#1d42b3] text-white font-semibold text-[13px] px-5 py-2.5 rounded-[8px] cursor-pointer">
                    Simpan rujukan & lanjut ke pembayaran →
                </button>
            </div>
        </div>

        <div class="bg-white border border-[#dfe6f0] rounded-[13px] p-5 flex flex-col gap-3 text-[13px]">
            <h3 class="font-bold text-[16px] text-[#13233d]">Pasien dirujuk</h3>
            <div class="flex justify-between border-b border-[#eef2f8] pb-2">
                <span class="text-[#536780]">Nama</span>
                <span class="font-semibold text-[#13233d]">{{ $visit->patient->name }}</span>
            </div>
            <div class="flex justify-between border-b border-[#eef2f8] pb-2">
                <span class="text-[#536780]">No. RM</span>
                <span class="font-semibold text-[#13233d]">{{ $visit->patient->medical_record_number }}</span>
            </div>
            <div class="bg-[#eaf0ff] text-[#244ecb] rounded-[9px] p-3 text-[12px]">
                Surat rujukan yang diunggah akan tersimpan di arsip kunjungan dan riwayat pasien.
            </div>
        </div>
    </form>
@endsection
