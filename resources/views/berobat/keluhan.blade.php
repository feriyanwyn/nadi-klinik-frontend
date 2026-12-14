@extends('layouts.app')

@section('title', ($visit->type === 'kecantikan' ? 'Pencatatan Perawatan' : 'Pencatatan Keluhan') . ' — Nadi Klinik')
@section('breadcrumb', $visit->type === 'kecantikan' ? 'Pencatatan perawatan' : 'Pencatatan keluhan')

@section('content')
    @php
        $isBeauty = $visit->type === 'kecantikan';
        $accentText = $isBeauty ? 'text-[#9c245e]' : 'text-[#244ecb]';
        $accentBtn = $isBeauty ? 'bg-[#9c245e] hover:bg-[#821d4e]' : 'bg-[#244ecb] hover:bg-[#1d42b3]';
    @endphp

    <div class="flex flex-col gap-1.5">
        <p class="font-bold text-[10px] leading-[13px] tracking-[1.5px] {{ $accentText }} uppercase">
            BEROBAT / {{ strtoupper($visit->type) }}
        </p>
        <h1 class="font-bold text-[28px] sm:text-[32px] leading-[1.25] tracking-[-0.025em] text-[#13233d]">
            {{ $isBeauty ? 'Pencatatan perawatan' : 'Pencatatan keluhan pasien' }}
        </h1>
        <p class="text-[14px] text-[#536780]">
            {{ $isBeauty ? 'Catat kondisi kulit dan keluhan perawatan pasien.' : 'Catat keluhan, tanda vital, diagnosis, dan tentukan tindak lanjut.' }}
        </p>
    </div>

    @include('berobat.partials.stepper', ['currentStep' => 2, 'visitType' => $visit->type])

    <form method="POST" action="{{ route('berobat.complaint.store', $visit) }}" class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
        @csrf

        <div class="lg:col-span-2 bg-white border border-[#dfe6f0] rounded-[13px] p-6 flex flex-col gap-5">
            <div class="flex flex-col gap-1.5">
                <label class="font-semibold text-[13px] text-[#13233d]">
                    {{ $isBeauty ? 'Catatan keluhan & kebutuhan perawatan *' : 'Keluhan utama pasien *' }}
                </label>
                <textarea name="complaint_text" rows="3" required
                          placeholder="{{ $isBeauty ? 'Misal: Kulit kusam, bekas jerawat, ingin brightening facial...' : 'Misal: Demam sejak 2 hari lalu, batuk kering, sakit kepala...' }}"
                          class="w-full bg-white border border-[#e1e8f1] focus:border-[#244ecb] rounded-[9px] p-3 text-[14px]">{{ old('complaint_text', $visit->complaint?->complaint_text) }}</textarea>
            </div>

            @if ($isBeauty)
                <div class="flex flex-col gap-1.5">
                    <label class="font-semibold text-[13px] text-[#13233d]">Jenis / Kondisi Kulit</label>
                    <input type="text" name="jenis_kulit" value="{{ old('jenis_kulit', $visit->complaint?->vital_signs['jenis_kulit'] ?? '') }}"
                           placeholder="Normal / Berminyak / Kering / Kombinasi / Sensitif"
                           class="w-full bg-white border border-[#e1e8f1] rounded-[9px] p-3 text-[14px]">
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="font-semibold text-[13px] text-[#13233d]">Tekanan Darah</label>
                        <input type="text" name="tensi" value="{{ old('tensi', $visit->complaint?->vital_signs['tensi'] ?? '') }}" placeholder="120/80 mmHg"
                               class="w-full bg-white border border-[#e1e8f1] rounded-[9px] p-3 text-[14px]">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="font-semibold text-[13px] text-[#13233d]">Suhu Tubuh (°C)</label>
                        <input type="text" name="suhu" value="{{ old('suhu', $visit->complaint?->vital_signs['suhu'] ?? '') }}" placeholder="36.8"
                               class="w-full bg-white border border-[#e1e8f1] rounded-[9px] p-3 text-[14px]">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="font-semibold text-[13px] text-[#13233d]">Berat Badan (kg)</label>
                        <input type="text" name="bb" value="{{ old('bb', $visit->complaint?->vital_signs['bb'] ?? '') }}" placeholder="65"
                               class="w-full bg-white border border-[#e1e8f1] rounded-[9px] p-3 text-[14px]">
                    </div>
                </div>
            @endif

            <div class="flex flex-col gap-1.5">
                <label class="font-semibold text-[13px] text-[#13233d]">Diagnosis / Kesimpulan Awal</label>
                <input type="text" name="diagnosis" value="{{ old('diagnosis', $visit->complaint?->diagnosis) }}"
                       placeholder="Diagnosis dokter"
                       class="w-full bg-white border border-[#e1e8f1] rounded-[9px] p-3 text-[14px]">
            </div>

            @if (! $isBeauty)
                <div class="flex flex-col gap-2">
                    <label class="font-semibold text-[13px] text-[#13233d]">Pilih Tindak Lanjut</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="cursor-pointer">
                            <input type="radio" name="next_action" value="tindakan" class="peer hidden" checked>
                            <div class="border border-[#dfe6f0] peer-checked:border-[#244ecb] peer-checked:bg-[#eaf0ff] rounded-[10px] p-3.5">
                                <span class="block font-semibold text-[13px] text-[#13233d]">Tindakan Pengobatan</span>
                                <span class="block text-[11px] text-[#536780]">Lanjut ke tindakan, resep obat & catatan akhir</span>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="next_action" value="rujukan" class="peer hidden">
                            <div class="border border-[#dfe6f0] peer-checked:border-[#244ecb] peer-checked:bg-[#eaf0ff] rounded-[10px] p-3.5">
                                <span class="block font-semibold text-[13px] text-[#13233d]">Rujukan ke Rumah Sakit</span>
                                <span class="block text-[11px] text-[#536780]">Lampirkan surat rujukan dokter</span>
                            </div>
                        </label>
                    </div>
                </div>
            @endif

            <div class="pt-2 flex items-center justify-between border-t border-[#eef2f8]">
                <a href="{{ route('berobat.index') }}" class="text-[13px] font-semibold text-[#536780] hover:text-[#13233d]">
                    ← Kembali
                </a>
                <button type="submit" class="{{ $accentBtn }} text-white font-semibold text-[13px] px-5 py-2.5 rounded-[8px] cursor-pointer">
                    Lanjut ke tindakan →
                </button>
            </div>
        </div>

        <div class="bg-white border border-[#dfe6f0] rounded-[13px] p-5 flex flex-col gap-3 text-[13px]">
            <h3 class="font-bold text-[16px] text-[#13233d]">Data pasien</h3>
            <div class="flex justify-between border-b border-[#eef2f8] pb-2">
                <span class="text-[#536780]">Nama</span>
                <span class="font-semibold text-[#13233d]">{{ $visit->patient->name }}</span>
            </div>
            <div class="flex justify-between border-b border-[#eef2f8] pb-2">
                <span class="text-[#536780]">No. RM</span>
                <span class="font-semibold text-[#13233d]">{{ $visit->patient->medical_record_number }}</span>
            </div>
            <div class="flex justify-between border-b border-[#eef2f8] pb-2">
                <span class="text-[#536780]">No. Kunjungan</span>
                <span class="font-semibold text-[#13233d]">{{ $visit->visit_code }}</span>
            </div>
            @if ($visit->patient->allergies)
                <div class="bg-[#fef2f2] text-[#b91c1c] rounded-[8px] p-3 text-[12px]">
                    <strong>Alergi:</strong> {{ $visit->patient->allergies }}
                </div>
            @endif
        </div>
    </form>
@endsection
