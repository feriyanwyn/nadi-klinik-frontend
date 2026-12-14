@extends('layouts.app')

@section('title', ($visit->type === 'kecantikan' ? 'Tindakan Perawatan Kecantikan' : 'Tindakan & Resep Obat') . ' — Nadi Klinik')
@section('breadcrumb', 'Tindakan & resep')

@section('content')
    @php
        $isBeauty = $visit->type === 'kecantikan';
        $accentText = $isBeauty ? 'text-[#9c245e]' : 'text-[#244ecb]';
        $accentBtn = $isBeauty ? 'bg-[#9c245e] hover:bg-[#821d4e]' : 'bg-[#244ecb] hover:bg-[#1d42b3]';
        $existingTreatment = $visit->treatments->first();
    @endphp

    <div class="flex flex-col gap-1.5">
        <p class="font-bold text-[10px] leading-[13px] tracking-[1.5px] {{ $accentText }} uppercase">
            BEROBAT / {{ strtoupper($visit->type) }}
        </p>
        <h1 class="font-bold text-[28px] sm:text-[32px] leading-[1.25] tracking-[-0.025em] text-[#13233d]">
            {{ $isBeauty ? 'Tindakan perawatan kecantikan' : 'Tindakan pengobatan & resep obat' }}
        </h1>
        <p class="text-[14px] text-[#536780]">
            Catat tindakan medis, resep obat/produk (stok berkurang otomatis), dan catatan akhir.
        </p>
    </div>

    @include('berobat.partials.stepper', ['currentStep' => 3, 'visitType' => $visit->type])

    <form method="POST" action="{{ route('berobat.treatment.store', $visit) }}" class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
        @csrf

        <div class="lg:col-span-2 flex flex-col gap-5">
            {{-- Tindakan --}}
            <div class="bg-white border border-[#dfe6f0] rounded-[13px] p-6 flex flex-col gap-4">
                <h2 class="font-bold text-[18px] text-[#13233d]">
                    {{ $isBeauty ? 'Tindakan Perawatan' : 'Tindakan Pengobatan' }}
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="font-semibold text-[13px] text-[#13233d]">Nama tindakan *</label>
                        <input type="text" name="action_name" required
                               value="{{ old('action_name', $existingTreatment?->action_name ?? ($isBeauty ? 'Facial Brightening & Perawatan Kulit' : 'Pemeriksaan & Konsultasi Dokter')) }}"
                               class="w-full bg-white border border-[#e1e8f1] rounded-[9px] p-3 text-[14px]">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="font-semibold text-[13px] text-[#13233d]">Biaya tindakan (Rp) *</label>
                        <input type="number" name="fee" min="0" step="500" required
                               value="{{ old('fee', $existingTreatment?->fee ?? ($isBeauty ? 250000 : 75000)) }}"
                               class="w-full bg-white border border-[#e1e8f1] rounded-[9px] p-3 text-[14px]">
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="font-semibold text-[13px] text-[#13233d]">Detail tindakan</label>
                    <textarea name="description" rows="2" placeholder="Keterangan prosedur yang dilakukan"
                              class="w-full bg-white border border-[#e1e8f1] rounded-[9px] p-3 text-[14px]">{{ old('description', $existingTreatment?->description) }}</textarea>
                </div>
            </div>

            {{-- Menu Resep Obat --}}
            <div class="bg-white border border-[#dfe6f0] rounded-[13px] p-6 flex flex-col gap-4">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h2 class="font-bold text-[18px] text-[#13233d]">
                            {{ $isBeauty ? 'Produk / Obat Perawatan (Opsional)' : 'Menu Resep Obat (Terintegrasi Stock Obat)' }}
                        </h2>
                        <p class="text-[12px] text-[#536780]">Stok obat akan otomatis berkurang saat resep disimpan.</p>
                    </div>
                    <button type="button" onclick="addMedicineRow()"
                            class="text-[12px] font-semibold px-3 py-2 rounded-[8px] border border-[#dfe6f0] hover:bg-[#f6f8fc] text-[#13233d] cursor-pointer">
                        + Tambah Obat
                    </button>
                </div>

                <div id="medicine-rows" class="flex flex-col gap-3">
                    <div class="medicine-row grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-center bg-[#f6f8fc] p-3 rounded-[9px]">
                        <div class="sm:col-span-5">
                            <select name="medicines[0][medicine_id]" class="w-full bg-white border border-[#e1e8f1] rounded-[8px] p-2.5 text-[13px]">
                                <option value="">— Tidak ada / Pilih obat —</option>
                                @foreach ($medicines as $med)
                                    <option value="{{ $med->id }}">
                                        [{{ ucfirst($med->category) }}] {{ $med->name }} — Stok: {{ $med->stock }} ({{ format_rupiah($med->price) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <input type="number" name="medicines[0][quantity]" min="1" placeholder="Qty"
                                   class="w-full bg-white border border-[#e1e8f1] rounded-[8px] p-2.5 text-[13px]">
                        </div>
                        <div class="sm:col-span-4">
                            <input type="text" name="medicines[0][dosage]" placeholder="Aturan pakai (mis: 3x1)"
                                   class="w-full bg-white border border-[#e1e8f1] rounded-[8px] p-2.5 text-[13px]">
                        </div>
                        <div class="sm:col-span-1 text-right">
                            <button type="button" onclick="this.closest('.medicine-row').remove()" class="text-[#b91c1c] text-[12px] font-semibold cursor-pointer">Hapus</button>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="font-semibold text-[13px] text-[#13233d]">Catatan Akhir / Instruksi Pasien</label>
                    <textarea name="final_notes" rows="2" placeholder="Catatan akhir untuk pasien setelah tindakan"
                              class="w-full bg-white border border-[#e1e8f1] rounded-[9px] p-3 text-[14px]">{{ old('final_notes', $existingTreatment?->final_notes) }}</textarea>
                </div>

                <div class="pt-2 flex items-center justify-between border-t border-[#eef2f8]">
                    <a href="{{ route('berobat.complaint', $visit) }}" class="text-[13px] font-semibold text-[#536780] hover:text-[#13233d]">
                        ← Kembali
                    </a>
                    <button type="submit" class="{{ $accentBtn }} text-white font-semibold text-[13px] px-5 py-2.5 rounded-[8px] cursor-pointer">
                        Simpan & lanjut ke pembayaran →
                    </button>
                </div>
            </div>
        </div>

        {{-- Ringkasan Keluhan --}}
        <div class="bg-white border border-[#dfe6f0] rounded-[13px] p-5 flex flex-col gap-3 text-[13px]">
            <h3 class="font-bold text-[16px] text-[#13233d]">Ringkasan Pemeriksaan</h3>
            <div class="flex justify-between border-b border-[#eef2f8] pb-2">
                <span class="text-[#536780]">Pasien</span>
                <span class="font-semibold text-[#13233d]">{{ $visit->patient->name }}</span>
            </div>
            <div>
                <span class="block text-[#536780] mb-1">Keluhan / Perawatan</span>
                <p class="text-[#13233d] bg-[#f6f8fc] p-2.5 rounded-[8px]">{{ $visit->complaint?->complaint_text ?? '-' }}</p>
            </div>
            @if ($visit->complaint?->diagnosis)
                <div>
                    <span class="block text-[#536780] mb-1">Diagnosis</span>
                    <p class="font-semibold text-[#13233d]">{{ $visit->complaint->diagnosis }}</p>
                </div>
            @endif
        </div>
    </form>

    @push('scripts')
    <script>
        let medIndex = 1;
        function addMedicineRow() {
            const container = document.getElementById('medicine-rows');
            const optionsHtml = `@foreach ($medicines as $med)<option value="{{ $med->id }}">[{{ ucfirst($med->category) }}] {{ addslashes($med->name) }} — Stok: {{ $med->stock }} ({{ format_rupiah($med->price) }})</option>@endforeach`;
            const row = document.createElement('div');
            row.className = 'medicine-row grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-center bg-[#f6f8fc] p-3 rounded-[9px]';
            row.innerHTML = `
                <div class="sm:col-span-5">
                    <select name="medicines[${medIndex}][medicine_id]" class="w-full bg-white border border-[#e1e8f1] rounded-[8px] p-2.5 text-[13px]">
                        <option value="">— Pilih obat —</option>
                        ${optionsHtml}
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <input type="number" name="medicines[${medIndex}][quantity]" min="1" value="1" placeholder="Qty"
                           class="w-full bg-white border border-[#e1e8f1] rounded-[8px] p-2.5 text-[13px]">
                </div>
                <div class="sm:col-span-4">
                    <input type="text" name="medicines[${medIndex}][dosage]" placeholder="Aturan pakai (mis: 3x1)"
                           class="w-full bg-white border border-[#e1e8f1] rounded-[8px] p-2.5 text-[13px]">
                </div>
                <div class="sm:col-span-1 text-right">
                    <button type="button" onclick="this.closest('.medicine-row').remove()" class="text-[#b91c1c] text-[12px] font-semibold cursor-pointer">Hapus</button>
                </div>
            `;
            container.appendChild(row);
            medIndex++;
        }
    </script>
    @endpush
@endsection
