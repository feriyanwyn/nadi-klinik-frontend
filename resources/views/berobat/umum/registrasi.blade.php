@extends('layouts.app')

@section('title', 'Registrasi Berobat Umum — Nadi Klinik')
@section('breadcrumb', 'Registrasi umum')

@section('content')
    <div class="flex flex-col gap-1.5">
        <p class="font-bold text-[10px] leading-[13px] tracking-[1.5px] text-[#244ecb] uppercase">
            BEROBAT / UMUM
        </p>
        <h1 class="font-bold text-[28px] sm:text-[32px] leading-[1.25] tracking-[-0.025em] text-[#13233d]">
            Registrasi pasien
        </h1>
        <p class="text-[14px] text-[#536780]">
            Isi identitas pasien atau pilih pasien terdaftar untuk membuka kunjungan umum.
        </p>
    </div>

    @include('berobat.partials.stepper', ['currentStep' => 1, 'visitType' => 'umum'])

    <form method="POST" action="{{ route('berobat.storeRegistration', 'umum') }}" class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
        @csrf

        <div class="lg:col-span-2 bg-white border border-[#dfe6f0] rounded-[13px] p-6 flex flex-col gap-5">
            <div>
                <h2 class="font-bold text-[18px] text-[#13233d]">Identitas pasien</h2>
                <p class="text-[13px] text-[#536780]">Pilih pasien lama atau daftarkan pasien baru.</p>
            </div>

            {{-- Pilihan Mode --}}
            <div class="grid grid-cols-2 gap-3">
                <label class="cursor-pointer">
                    <input type="radio" name="mode" value="new" class="peer hidden" {{ old('mode', 'new') === 'new' ? 'checked' : '' }} onchange="toggleUmumMode('new')">
                    <div class="border border-[#dfe6f0] peer-checked:border-[#244ecb] peer-checked:bg-[#eaf0ff] rounded-[10px] p-3.5 transition-colors">
                        <span class="block font-semibold text-[13px] text-[#13233d]">Pasien Baru</span>
                        <span class="block text-[11px] text-[#536780]">Buat nomor rekam medis baru</span>
                    </div>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="mode" value="existing" class="peer hidden" {{ old('mode') === 'existing' ? 'checked' : '' }} onchange="toggleUmumMode('existing')">
                    <div class="border border-[#dfe6f0] peer-checked:border-[#244ecb] peer-checked:bg-[#eaf0ff] rounded-[10px] p-3.5 transition-colors">
                        <span class="block font-semibold text-[13px] text-[#13233d]">Pasien Terdaftar</span>
                        <span class="block text-[11px] text-[#536780]">Pilih dari daftar pasien klinik</span>
                    </div>
                </label>
            </div>

            {{-- Pasien Terdaftar --}}
            <div id="umum-existing-box" class="{{ old('mode') === 'existing' ? '' : 'hidden' }} flex flex-col gap-1.5">
                <label class="font-semibold text-[13px] text-[#13233d]">Cari / Pilih Pasien</label>
                <select name="patient_id" class="w-full bg-white border border-[#e1e8f1] focus:border-[#244ecb] rounded-[9px] p-3 text-[14px] text-[#13233d]">
                    <option value="">— Pilih pasien —</option>
                    @foreach ($patients as $patient)
                        <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                            {{ $patient->medical_record_number }} — {{ $patient->name }} ({{ $patient->phone }})
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Pasien Baru --}}
            <div id="umum-new-box" class="{{ old('mode') === 'existing' ? 'hidden' : '' }} grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="font-semibold text-[13px] text-[#13233d]">Nama lengkap *</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Alya Pratama"
                           class="w-full bg-white border border-[#e1e8f1] focus:border-[#244ecb] rounded-[9px] p-3 text-[14px]">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="font-semibold text-[13px] text-[#13233d]">Nomor identitas (NIK)</label>
                    <input type="text" name="nik" value="{{ old('nik') }}" placeholder="16 digit NIK"
                           class="w-full bg-white border border-[#e1e8f1] focus:border-[#244ecb] rounded-[9px] p-3 text-[14px]">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="font-semibold text-[13px] text-[#13233d]">Tanggal lahir</label>
                    <input type="date" name="birth_date" value="{{ old('birth_date') }}"
                           class="w-full bg-white border border-[#e1e8f1] focus:border-[#244ecb] rounded-[9px] p-3 text-[14px]">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="font-semibold text-[13px] text-[#13233d]">Jenis kelamin</label>
                    <select name="gender" class="w-full bg-white border border-[#e1e8f1] focus:border-[#244ecb] rounded-[9px] p-3 text-[14px]">
                        <option value="L" {{ old('gender') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('gender', 'P') === 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="font-semibold text-[13px] text-[#13233d]">Nomor telepon *</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" placeholder="0812xxxxxxxx"
                           class="w-full bg-white border border-[#e1e8f1] focus:border-[#244ecb] rounded-[9px] p-3 text-[14px]">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="font-semibold text-[13px] text-[#13233d]">Riwayat alergi</label>
                    <input type="text" name="allergies" value="{{ old('allergies') }}" placeholder="Opsional (misal: Penisilin)"
                           class="w-full bg-white border border-[#e1e8f1] focus:border-[#244ecb] rounded-[9px] p-3 text-[14px]">
                </div>
                <div class="sm:col-span-2 flex flex-col gap-1.5">
                    <label class="font-semibold text-[13px] text-[#13233d]">Alamat</label>
                    <input type="text" name="address" value="{{ old('address') }}" placeholder="Alamat lengkap pasien"
                           class="w-full bg-white border border-[#e1e8f1] focus:border-[#244ecb] rounded-[9px] p-3 text-[14px]">
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="font-semibold text-[13px] text-[#13233d]">Dokter Pemeriksa</label>
                <select name="doctor_id" class="w-full bg-white border border-[#e1e8f1] focus:border-[#244ecb] rounded-[9px] p-3 text-[14px]">
                    @foreach ($doctors as $doctor)
                        <option value="{{ $doctor->id }}">{{ $doctor->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="pt-2 flex items-center justify-between border-t border-[#eef2f8]">
                <a href="{{ route('berobat.index') }}" class="text-[13px] font-semibold text-[#536780] hover:text-[#13233d]">
                    ← Kembali
                </a>
                <button type="submit" class="bg-[#244ecb] hover:bg-[#1d42b3] text-white font-semibold text-[13px] px-5 py-2.5 rounded-[8px] cursor-pointer">
                    Lanjut ke keluhan →
                </button>
            </div>
        </div>

        {{-- Ringkasan Kunjungan --}}
        <div class="bg-white border border-[#dfe6f0] rounded-[13px] p-5 flex flex-col gap-4">
            <h3 class="font-bold text-[16px] text-[#13233d]">Kunjungan baru</h3>
            <span class="inline-flex w-fit px-2.5 py-1 rounded-[6px] text-[11px] font-semibold bg-[#eaf0ff] text-[#244ecb]">
                Berobat umum
            </span>
            <div class="space-y-3 text-[13px]">
                <div class="flex justify-between border-b border-[#eef2f8] pb-2">
                    <span class="text-[#536780]">Tanggal</span>
                    <span class="font-semibold text-[#13233d]">{{ now()->locale('id')->translatedFormat('d F Y') }}</span>
                </div>
                <div class="flex justify-between border-b border-[#eef2f8] pb-2">
                    <span class="text-[#536780]">Status</span>
                    <span class="font-semibold text-[#13233d]">Registrasi</span>
                </div>
            </div>
            <div class="bg-[#eaf0ff] text-[#244ecb] rounded-[9px] p-3 text-[12px] leading-[18px]">
                Periksa identitas pasien sebelum melanjutkan ke pencatatan keluhan.
            </div>
        </div>
    </form>

    @push('scripts')
    <script>
        function toggleUmumMode(mode) {
            document.getElementById('umum-new-box').classList.toggle('hidden', mode === 'existing');
            document.getElementById('umum-existing-box').classList.toggle('hidden', mode !== 'existing');
        }
    </script>
    @endpush
@endsection
