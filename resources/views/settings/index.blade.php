@extends('layouts.app')

@section('title', 'Pengaturan — Nadi Klinik')
@section('breadcrumb', 'Pengaturan')

@section('content')
    <div class="flex flex-col gap-1.5">
        <p class="font-bold text-[10px] leading-[13px] tracking-[1.5px] text-[#244ecb] uppercase">
            SISTEM / KONFIGURASI
        </p>
        <h1 class="font-bold text-[28px] sm:text-[32px] leading-[1.25] tracking-[-0.025em] text-[#13233d]">
            Pengaturan klinik & akun
        </h1>
        <p class="text-[14px] text-[#536780]">
            Kelola profil akun, informasi klinik untuk struk PDF, manajemen user/role, dan daftar promo.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 items-start">
        {{-- Profil Akun --}}
        <div class="bg-white border border-[#dfe6f0] rounded-[13px] p-6">
            <h2 class="font-bold text-[17px] text-[#13233d] mb-4">Profil Akun Saya</h2>
            <form method="POST" action="{{ route('settings.profile') }}" class="flex flex-col gap-3.5">
                @csrf
                <div class="flex flex-col gap-1">
                    <label class="font-semibold text-[12px] text-[#13233d]">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="border border-[#e1e8f1] rounded-[9px] p-2.5 text-[13px]">
                </div>
                <div class="flex flex-col gap-1">
                    <label class="font-semibold text-[12px] text-[#13233d]">Nomor Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="border border-[#e1e8f1] rounded-[9px] p-2.5 text-[13px]">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="flex flex-col gap-1">
                        <label class="font-semibold text-[12px] text-[#13233d]">Kata Sandi Baru (Opsional)</label>
                        <input type="password" name="password" class="border border-[#e1e8f1] rounded-[9px] p-2.5 text-[13px]">
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="font-semibold text-[12px] text-[#13233d]">Konfirmasi Kata Sandi</label>
                        <input type="password" name="password_confirmation" class="border border-[#e1e8f1] rounded-[9px] p-2.5 text-[13px]">
                    </div>
                </div>
                <button type="submit" class="bg-[#244ecb] text-white font-semibold text-[13px] px-4 py-2.5 rounded-[8px] w-fit cursor-pointer">
                    Simpan Profil
                </button>
            </form>
        </div>

        {{-- Data Klinik --}}
        <div class="bg-white border border-[#dfe6f0] rounded-[13px] p-6">
            <h2 class="font-bold text-[17px] text-[#13233d] mb-4">Data Klinik (Header & Footer Struk PDF)</h2>
            <form method="POST" action="{{ route('settings.clinic') }}" class="flex flex-col gap-3.5">
                @csrf
                <div class="flex flex-col gap-1">
                    <label class="font-semibold text-[12px] text-[#13233d]">Nama Klinik</label>
                    <input type="text" name="name" value="{{ old('name', $clinic->name) }}" {{ auth()->user()->hasRole('admin') ? '' : 'disabled' }} class="border border-[#e1e8f1] rounded-[9px] p-2.5 text-[13px]">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="flex flex-col gap-1">
                        <label class="font-semibold text-[12px] text-[#13233d]">Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone', $clinic->phone) }}" {{ auth()->user()->hasRole('admin') ? '' : 'disabled' }} class="border border-[#e1e8f1] rounded-[9px] p-2.5 text-[13px]">
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="font-semibold text-[12px] text-[#13233d]">Email</label>
                        <input type="email" name="email" value="{{ old('email', $clinic->email) }}" {{ auth()->user()->hasRole('admin') ? '' : 'disabled' }} class="border border-[#e1e8f1] rounded-[9px] p-2.5 text-[13px]">
                    </div>
                </div>
                <div class="flex flex-col gap-1">
                    <label class="font-semibold text-[12px] text-[#13233d]">Alamat Klinik</label>
                    <input type="text" name="address" value="{{ old('address', $clinic->address) }}" {{ auth()->user()->hasRole('admin') ? '' : 'disabled' }} class="border border-[#e1e8f1] rounded-[9px] p-2.5 text-[13px]">
                </div>
                <div class="flex flex-col gap-1">
                    <label class="font-semibold text-[12px] text-[#13233d]">Catatan Footer Struk</label>
                    <input type="text" name="receipt_footer" value="{{ old('receipt_footer', $clinic->receipt_footer) }}" {{ auth()->user()->hasRole('admin') ? '' : 'disabled' }} class="border border-[#e1e8f1] rounded-[9px] p-2.5 text-[13px]">
                </div>
                @if (auth()->user()->hasRole('admin'))
                    <button type="submit" class="bg-[#244ecb] text-white font-semibold text-[13px] px-4 py-2.5 rounded-[8px] w-fit cursor-pointer">
                        Simpan Data Klinik
                    </button>
                @endif
            </form>
        </div>
    </div>

    {{-- Daftar Promo --}}
    <div class="bg-white border border-[#dfe6f0] rounded-[13px] p-6 flex flex-col gap-4">
        <h2 class="font-bold text-[17px] text-[#13233d]">Daftar Promo Klinik</h2>

        @if (auth()->user()->hasRole(['admin', 'resepsionis']))
            <form method="POST" action="{{ route('settings.promo.store') }}" class="grid grid-cols-1 sm:grid-cols-6 gap-3 bg-[#f6f8fc] p-4 rounded-[10px]">
                @csrf
                <input type="text" name="code" placeholder="KODE (mis: SEHAT15)" required class="bg-white border border-[#e1e8f1] rounded-[8px] p-2 text-[12px]">
                <input type="text" name="name" placeholder="Nama Promo" required class="sm:col-span-2 bg-white border border-[#e1e8f1] rounded-[8px] p-2 text-[12px]">
                <select name="discount_type" class="bg-white border border-[#e1e8f1] rounded-[8px] p-2 text-[12px]">
                    <option value="percent">Persen (%)</option>
                    <option value="fixed">Nominal (Rp)</option>
                </select>
                <input type="number" name="discount_value" placeholder="Nilai" required min="1" class="bg-white border border-[#e1e8f1] rounded-[8px] p-2 text-[12px]">
                <div class="flex gap-2">
                    <select name="applicable_to" class="bg-white border border-[#e1e8f1] rounded-[8px] p-2 text-[12px] flex-1">
                        <option value="all">Semua</option>
                        <option value="umum">Umum</option>
                        <option value="kecantikan">Kecantikan</option>
                    </select>
                    <button type="submit" class="bg-[#244ecb] text-white font-semibold text-[12px] px-3 py-2 rounded-[8px] cursor-pointer">Tambah</button>
                </div>
            </form>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-[13px]">
                <thead>
                    <tr class="bg-[#f6f8fc] border-b border-[#e1e8f1] text-[11px] font-semibold text-[#536780] uppercase">
                        <th class="py-2.5 px-4">Kode</th>
                        <th class="py-2.5 px-4">Nama Promo</th>
                        <th class="py-2.5 px-4">Diskon</th>
                        <th class="py-2.5 px-4">Berlaku Untuk</th>
                        <th class="py-2.5 px-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#eef2f8]">
                    @foreach ($promos as $promo)
                        <tr>
                            <td class="py-2.5 px-4 font-bold text-[#244ecb]">{{ $promo->code }}</td>
                            <td class="py-2.5 px-4">{{ $promo->name }}</td>
                            <td class="py-2.5 px-4">{{ $promo->discount_type === 'percent' ? (int)$promo->discount_value.'%' : format_rupiah($promo->discount_value) }}</td>
                            <td class="py-2.5 px-4 uppercase text-[11px]">{{ $promo->applicable_to }}</td>
                            <td class="py-2.5 px-4">
                                @if (auth()->user()->hasRole(['admin', 'resepsionis']))
                                    <form method="POST" action="{{ route('settings.promo.toggle', $promo) }}">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 rounded text-[11px] font-semibold cursor-pointer {{ $promo->is_active ? 'bg-[#dcfce7] text-[#15803d]' : 'bg-[#f1f5f9] text-[#64748b]' }}">
                                            {{ $promo->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="px-2.5 py-1 rounded text-[11px] font-semibold {{ $promo->is_active ? 'bg-[#dcfce7] text-[#15803d]' : 'bg-[#f1f5f9] text-[#64748b]' }}">
                                        {{ $promo->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Manajemen User & Role (Admin Only) --}}
    @if (auth()->user()->hasRole('admin'))
        <div class="bg-white border border-[#dfe6f0] rounded-[13px] p-6 flex flex-col gap-4">
            <h2 class="font-bold text-[17px] text-[#13233d]">Manajemen User & Role</h2>

            <form method="POST" action="{{ route('settings.users.store') }}" class="grid grid-cols-1 sm:grid-cols-5 gap-3 bg-[#f6f8fc] p-4 rounded-[10px]">
                @csrf
                <input type="text" name="name" placeholder="Nama lengkap" required class="bg-white border border-[#e1e8f1] rounded-[8px] p-2 text-[12px]">
                <input type="email" name="email" placeholder="Email klinik" required class="bg-white border border-[#e1e8f1] rounded-[8px] p-2 text-[12px]">
                <select name="role_id" class="bg-white border border-[#e1e8f1] rounded-[8px] p-2 text-[12px]">
                    @foreach ($roles as $r)
                        <option value="{{ $r->id }}">{{ $r->display_name }}</option>
                    @endforeach
                </select>
                <input type="password" name="password" placeholder="Kata sandi (min 6)" required class="bg-white border border-[#e1e8f1] rounded-[8px] p-2 text-[12px]">
                <button type="submit" class="bg-[#244ecb] text-white font-semibold text-[12px] px-3 py-2 rounded-[8px] cursor-pointer">Tambah User</button>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-[13px]">
                    <thead>
                        <tr class="bg-[#f6f8fc] border-b border-[#e1e8f1] text-[11px] font-semibold text-[#536780] uppercase">
                            <th class="py-2.5 px-4">Nama</th>
                            <th class="py-2.5 px-4">Email</th>
                            <th class="py-2.5 px-4">Role</th>
                            <th class="py-2.5 px-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#eef2f8]">
                        @foreach ($users as $u)
                            <tr>
                                <td class="py-2.5 px-4 font-semibold">{{ $u->name }}</td>
                                <td class="py-2.5 px-4 text-[#536780]">{{ $u->email }}</td>
                                <td class="py-2.5 px-4">{{ $u->role?->display_name }}</td>
                                <td class="py-2.5 px-4">
                                    <form method="POST" action="{{ route('settings.users.toggle', $u) }}">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 rounded text-[11px] font-semibold cursor-pointer {{ $u->is_active ? 'bg-[#dcfce7] text-[#15803d]' : 'bg-[#fee2e2] text-[#b91c1c]' }}">
                                            {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
