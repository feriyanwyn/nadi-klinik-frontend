@extends('layouts.app')

@section('title', 'Registrasi Berobat Kecantikan — Nadi Klinik')
@section('breadcrumb', 'Registrasi kecantikan')

@section('content')
    <div class="flex flex-col gap-1.5">
        <p class="font-bold text-[10px] leading-[13px] tracking-[1.5px] text-[#9c245e] uppercase">
            BEROBAT / KECANTIKAN
        </p>
        <h1 class="font-bold text-[28px] sm:text-[32px] leading-[1.25] tracking-[-0.025em] text-[#13233d]">
            Registrasi pasien kecantikan
        </h1>
        <p class="text-[14px] text-[#536780]">
            Pilih kategori pasien: Member (Kuning), Non Member (Orange), atau Tambah Member Baru (Hijau).
        </p>
    </div>

    @include('berobat.partials.stepper', ['currentStep' => 1, 'visitType' => 'kecantikan'])

    <form method="POST" action="{{ route('berobat.storeRegistration', 'kecantikan') }}" class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
        @csrf

        <div class="lg:col-span-2 bg-white border border-[#dfe6f0] rounded-[13px] p-6 flex flex-col gap-5">
            <div>
                <h2 class="font-bold text-[18px] text-[#13233d]">Kategori Pasien Kecantikan</h2>
                <p class="text-[13px] text-[#536780]">Pilih salah satu jenis registrasi di bawah ini.</p>
            </div>

            {{-- 3 Pilihan Warna Sesuai Aturan Sistem: Member (Kuning), Non Member (Orange), Tambah Member (Hijau) --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <label class="cursor-pointer">
                    <input type="radio" name="mode" value="member" class="peer hidden" {{ old('mode', 'member') === 'member' ? 'checked' : '' }} onchange="toggleBeautyMode('member')">
                    <div class="bg-[#fef9c3] border-2 border-[#fde047] peer-checked:ring-2 peer-checked:ring-[#ca8a04] rounded-[11px] p-4 transition-all h-full">
                        <span class="inline-block px-2 py-0.5 rounded bg-[#eab308] text-white text-[10px] font-bold uppercase mb-1.5">KUNING</span>
                        <span class="block font-bold text-[14px] text-[#713f12]">Member</span>
                        <span class="block text-[11px] text-[#854d0e] mt-0.5">Pasien member aktif</span>
                    </div>
                </label>

                <label class="cursor-pointer">
                    <input type="radio" name="mode" value="non_member" class="peer hidden" {{ old('mode') === 'non_member' ? 'checked' : '' }} onchange="toggleBeautyMode('non_member')">
                    <div class="bg-[#ffedd5] border-2 border-[#fdba74] peer-checked:ring-2 peer-checked:ring-[#ea580c] rounded-[11px] p-4 transition-all h-full">
                        <span class="inline-block px-2 py-0.5 rounded bg-[#f97316] text-white text-[10px] font-bold uppercase mb-1.5">ORANGE</span>
                        <span class="block font-bold text-[14px] text-[#7c2d12]">Non Member</span>
                        <span class="block text-[11px] text-[#9a3412] mt-0.5">Pasien reguler baru</span>
                    </div>
                </label>

                <label class="cursor-pointer">
                    <input type="radio" name="mode" value="new_member" class="peer hidden" {{ old('mode') === 'new_member' ? 'checked' : '' }} onchange="toggleBeautyMode('new_member')">
                    <div class="bg-[#dcfce7] border-2 border-[#86efac] peer-checked:ring-2 peer-checked:ring-[#16a34a] rounded-[11px] p-4 transition-all h-full">
                        <span class="inline-block px-2 py-0.5 rounded bg-[#16a34a] text-white text-[10px] font-bold uppercase mb-1.5">HIJAU</span>
                        <span class="block font-bold text-[14px] text-[#14532d]">Tambah Member</span>
                        <span class="block text-[11px] text-[#166534] mt-0.5">Daftar & aktifkan member</span>
                    </div>
                </label>
            </div>

            {{-- Form Member (Kuning) --}}
            <div id="beauty-member-box" class="{{ old('mode', 'member') === 'member' ? '' : 'hidden' }} flex flex-col gap-2">
                <label class="font-semibold text-[13px] text-[#13233d]">Pilih Pasien Member *</label>
                <select name="patient_id" class="w-full bg-white border border-[#e1e8f1] focus:border-[#9c245e] rounded-[9px] p-3 text-[14px]">
                    <option value="">— Pilih member aktif —</option>
                    @foreach ($memberPatients as $mp)
                        <option value="{{ $mp->id }}" {{ old('patient_id') == $mp->id ? 'selected' : '' }}>
                            {{ $mp->member->member_code }} — {{ $mp->name }} (Tier {{ ucfirst($mp->member->tier) }} • Diskon {{ (int)$mp->member->discount_percent }}%)
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Form Non Member / Tambah Member --}}
            <div id="beauty-new-box" class="{{ old('mode', 'member') === 'member' ? 'hidden' : '' }} grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="font-semibold text-[13px] text-[#13233d]">Nama lengkap *</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama pasien"
                           class="w-full bg-white border border-[#e1e8f1] focus:border-[#9c245e] rounded-[9px] p-3 text-[14px]">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="font-semibold text-[13px] text-[#13233d]">Nomor telepon *</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" placeholder="0812xxxxxxxx"
                           class="w-full bg-white border border-[#e1e8f1] focus:border-[#9c245e] rounded-[9px] p-3 text-[14px]">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="font-semibold text-[13px] text-[#13233d]">Jenis kelamin</label>
                    <select name="gender" class="w-full bg-white border border-[#e1e8f1] focus:border-[#9c245e] rounded-[9px] p-3 text-[14px]">
                        <option value="P" {{ old('gender', 'P') === 'P' ? 'selected' : '' }}>Perempuan</option>
                        <option value="L" {{ old('gender') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="font-semibold text-[13px] text-[#13233d]">Tanggal lahir</label>
                    <input type="date" name="birth_date" value="{{ old('birth_date') }}"
                           class="w-full bg-white border border-[#e1e8f1] focus:border-[#9c245e] rounded-[9px] p-3 text-[14px]">
                </div>
                <div class="sm:col-span-2 flex flex-col gap-1.5">
                    <label class="font-semibold text-[13px] text-[#13233d]">Alamat</label>
                    <input type="text" name="address" value="{{ old('address') }}" placeholder="Alamat lengkap"
                           class="w-full bg-white border border-[#e1e8f1] focus:border-[#9c245e] rounded-[9px] p-3 text-[14px]">
                </div>
            </div>

            {{-- Opsi Tambah Member (Hijau) --}}
            <div id="beauty-member-tier-box" class="{{ old('mode') === 'new_member' ? '' : 'hidden' }} bg-[#f0fdf4] border border-[#bbf7d0] rounded-[10px] p-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="font-semibold text-[13px] text-[#14532d]">Tier Membership</label>
                    <select name="member_tier" class="w-full bg-white border border-[#86efac] rounded-[9px] p-2.5 text-[14px]">
                        <option value="silver">Silver (Diskon 10%)</option>
                        <option value="gold">Gold (Diskon 15%)</option>
                        <option value="platinum">Platinum (Diskon 20%)</option>
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="font-semibold text-[13px] text-[#14532d]">Diskon Khusus (%)</label>
                    <input type="number" name="member_discount" value="{{ old('member_discount', 10) }}" min="0" max="100"
                           class="w-full bg-white border border-[#86efac] rounded-[9px] p-2.5 text-[14px]">
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="font-semibold text-[13px] text-[#13233d]">Dokter / Terapis Estetika</label>
                <select name="doctor_id" class="w-full bg-white border border-[#e1e8f1] focus:border-[#9c245e] rounded-[9px] p-3 text-[14px]">
                    @foreach ($doctors as $doctor)
                        <option value="{{ $doctor->id }}">{{ $doctor->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="pt-2 flex items-center justify-between border-t border-[#eef2f8]">
                <a href="{{ route('berobat.index') }}" class="text-[13px] font-semibold text-[#536780] hover:text-[#13233d]">
                    ← Kembali
                </a>
                <button type="submit" class="bg-[#9c245e] hover:bg-[#821d4e] text-white font-semibold text-[13px] px-5 py-2.5 rounded-[8px] cursor-pointer">
                    Lanjut ke pencatatan perawatan →
                </button>
            </div>
        </div>

        <div class="bg-white border border-[#dfe6f0] rounded-[13px] p-5 flex flex-col gap-4">
            <h3 class="font-bold text-[16px] text-[#13233d]">Kunjungan baru</h3>
            <span class="inline-flex w-fit px-2.5 py-1 rounded-[6px] text-[11px] font-semibold bg-[#fbeaf3] text-[#9c245e]">
                Berobat kecantikan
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
            <div class="bg-[#fbeaf3] text-[#9c245e] rounded-[9px] p-3 text-[12px] leading-[18px]">
                Member aktif otomatis mendapatkan potongan khusus saat memilih metode pembayaran Member.
            </div>
        </div>
    </form>

    @push('scripts')
    <script>
        function toggleBeautyMode(mode) {
            document.getElementById('beauty-member-box').classList.toggle('hidden', mode !== 'member');
            document.getElementById('beauty-new-box').classList.toggle('hidden', mode === 'member');
            document.getElementById('beauty-member-tier-box').classList.toggle('hidden', mode !== 'new_member');
        }
    </script>
    @endpush
@endsection
