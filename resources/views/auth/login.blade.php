<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Nadi Klinik</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f6f8fc] font-sans antialiased text-[#13233d] min-h-screen">
    <div class="min-h-screen flex flex-col lg:flex-row">
        {{-- Panel Identitas (Kiri) --}}
        <aside class="bg-[#111e34] relative overflow-hidden flex flex-col justify-between px-8 py-9 lg:px-[54px] lg:pt-[46px] lg:pb-[44px] lg:w-[650px] shrink-0">
            {{-- Motif lingkar medis --}}
            <div class="pointer-events-none hidden lg:block absolute right-0 top-[123px] w-[228px] h-[214px] overflow-hidden opacity-90">
                <img src="{{ asset('images/figma/motif-lingkar.svg') }}" alt="" class="w-[363px] h-[278px] max-w-none -mt-8 ml-1">
            </div>

            {{-- Brand Nadi Klinik --}}
            <div class="flex items-center gap-[11px] relative z-10">
                <div class="bg-[#315de4] p-2 rounded-[10px] flex items-center justify-center shrink-0">
                    <img src="{{ asset('images/figma/ikon-mark.svg') }}" alt="Nadi Klinik" class="w-[22px] h-[22px]">
                </div>
                <div class="flex flex-col gap-px">
                    <span class="font-bold text-[20px] leading-[26px] text-white">Nadi Klinik</span>
                    <span class="font-semibold text-[8px] leading-[11px] tracking-[0.8px] text-[#a5b6d1] uppercase">REKAM MEDIS ELEKTRONIK</span>
                </div>
            </div>

            {{-- Pengantar RME --}}
            <div class="flex flex-col gap-5 my-10 lg:my-0 relative z-10">
                <div class="inline-flex items-center gap-2 bg-[#1b2b46] px-2.5 py-2 rounded-[7px] w-fit">
                    <img src="{{ asset('images/figma/ikon-pulse.svg') }}" alt="" class="w-[15px] h-[15px]">
                    <span class="font-semibold text-[10px] leading-[13px] tracking-[1.35px] text-[#a5b6d1] uppercase">RUANG KERJA KLINIK</span>
                </div>

                <h1 class="font-bold text-[36px] sm:text-[46px] lg:text-[60px] leading-[1.08] tracking-[-0.045em] text-white">
                    Perawatan dimulai<br>
                    dari catatan yang<br>
                    tertata.
                </h1>

                <p class="text-[15px] lg:text-[16px] leading-[25px] text-[#bbcbe3] max-w-[490px]">
                    Kelola kunjungan, rekam medis, dan persediaan obat dalam satu ruang kerja.
                </p>
            </div>

            {{-- Modul yang tersedia --}}
            <div class="flex flex-col gap-8 relative z-10">
                <div class="grid grid-cols-3 gap-2.5">
                    <div class="bg-[#1b2b46] border border-[#334766] rounded-[10px] p-[13px] flex flex-col gap-2.5">
                        <div class="flex items-center justify-between">
                            <img src="{{ asset('images/figma/ikon-care.svg') }}" alt="" class="w-[18px] h-[18px]">
                            <span class="font-semibold text-[10px] leading-[13px] text-[#a5b6d1]">01</span>
                        </div>
                        <span class="font-semibold text-[11px] leading-[15px] text-white">Layanan pasien</span>
                    </div>
                    <div class="bg-[#1b2b46] border border-[#334766] rounded-[10px] p-[13px] flex flex-col gap-2.5">
                        <div class="flex items-center justify-between">
                            <img src="{{ asset('images/figma/ikon-med.svg') }}" alt="" class="w-[18px] h-[18px]">
                            <span class="font-semibold text-[10px] leading-[13px] text-[#a5b6d1]">02</span>
                        </div>
                        <span class="font-semibold text-[11px] leading-[15px] text-white">Inventaris obat</span>
                    </div>
                    <div class="bg-[#1b2b46] border border-[#334766] rounded-[10px] p-[13px] flex flex-col gap-2.5">
                        <div class="flex items-center justify-between">
                            <img src="{{ asset('images/figma/ikon-hist.svg') }}" alt="" class="w-[18px] h-[18px]">
                            <span class="font-semibold text-[10px] leading-[13px] text-[#a5b6d1]">03</span>
                        </div>
                        <span class="font-semibold text-[11px] leading-[15px] text-white">Riwayat pasien</span>
                    </div>
                </div>

                <div class="flex flex-col gap-3">
                    <div class="bg-[#334766] h-px w-full"></div>
                    <p class="font-semibold text-[10px] leading-[13px] tracking-[1.35px] text-[#a5b6d1]">
                        AKSES INTERNAL &nbsp;/&nbsp; PETUGAS KLINIK
                    </p>
                </div>
            </div>
        </aside>

        {{-- Panel Masuk (Kanan) --}}
        <main class="bg-white flex-1 flex flex-col items-center justify-center px-6 py-12 lg:px-12">
            <div class="w-full max-w-[428px] flex flex-col gap-6">
                <div class="flex flex-col gap-[9px]">
                    <p class="font-bold text-[11px] leading-[15px] tracking-[1.4px] text-[#244ecb] uppercase">
                        PORTAL PETUGAS KLINIK
                    </p>
                    <h2 class="font-bold text-[30px] sm:text-[35px] leading-[1.25] text-[#13233d]">
                        Masuk ke Nadi Klinik
                    </h2>
                    <p class="text-[14px] leading-[18px] text-[#536780]">
                        Gunakan akun petugas untuk mengakses ruang kerja klinik.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="bg-[#fef2f2] border border-[#fecaca] text-[#b91c1c] rounded-[9px] px-4 py-3 text-[13px]">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.submit') }}" class="flex flex-col gap-5">
                    @csrf

                    <div class="flex flex-col gap-[7px]">
                        <label for="email" class="font-semibold text-[13px] leading-[17px] text-[#13233d]">
                            Email klinik
                        </label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            placeholder="nama@klinik.id"
                            class="w-full bg-white border border-[#e1e8f1] focus:border-[#244ecb] focus:ring-2 focus:ring-[#244ecb]/15 outline-none rounded-[9px] p-[14px] text-[14px] leading-[18px] text-[#13233d] placeholder:text-[#536780]"
                        >
                    </div>

                    <div class="flex flex-col gap-[7px]">
                        <label for="password" class="font-semibold text-[13px] leading-[17px] text-[#13233d]">
                            Kata sandi
                        </label>
                        <div class="relative flex items-center">
                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                placeholder="Masukkan kata sandi"
                                class="w-full bg-white border border-[#e1e8f1] focus:border-[#244ecb] focus:ring-2 focus:ring-[#244ecb]/15 outline-none rounded-[9px] p-[14px] pr-11 text-[14px] leading-[18px] text-[#13233d] placeholder:text-[#536780]"
                            >
                            <button
                                type="button"
                                onclick="const p = document.getElementById('password'); p.type = p.type === 'password' ? 'text' : 'password';"
                                class="absolute right-3.5 text-[#536780] hover:text-[#13233d] p-1"
                                aria-label="Tampilkan atau sembunyikan kata sandi"
                            >
                                <img src="{{ asset('images/figma/ikon-eye.svg') }}" alt="" class="w-[18px] h-[18px]">
                            </button>
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="w-full bg-[#244ecb] hover:bg-[#1d42b3] transition-colors text-white font-semibold text-[14px] leading-[18px] rounded-[9px] p-[14px] flex items-center justify-center gap-2.5 cursor-pointer"
                    >
                        <span>Masuk</span>
                        <img src="{{ asset('images/figma/ikon-arrow.svg') }}" alt="" class="w-[18px] h-[18px]">
                    </button>
                </form>

                <div class="bg-[#f6f8fc] rounded-[8px] p-[13px] flex items-center gap-[9px]">
                    <img src="{{ asset('images/figma/ikon-lock.svg') }}" alt="" class="w-4 h-4 shrink-0">
                    <p class="text-[12px] leading-[16px] text-[#536780]">
                        Jaga kerahasiaan akun dan data pasien.
                    </p>
                </div>

                {{-- Akun Demo Cepat --}}
                <div class="border border-[#e1e8f1] rounded-[9px] p-3.5 bg-[#fafcff]">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.8px] text-[#536780] mb-2">
                        Akun Demo (kata sandi: <code class="text-[#13233d]">password</code>)
                    </p>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach ([
                            ['Admin', 'admin@nadiklinik.id'],
                            ['Resepsionis', 'resepsionis@nadiklinik.id'],
                            ['Dokter', 'dokter@nadiklinik.id'],
                            ['Apoteker', 'apoteker@nadiklinik.id'],
                        ] as [$label, $demoEmail])
                            <button
                                type="button"
                                onclick="document.getElementById('email').value='{{ $demoEmail }}'; document.getElementById('password').value='password';"
                                class="text-left px-2.5 py-1.5 rounded-[7px] border border-[#e1e8f1] bg-white hover:border-[#244ecb] hover:bg-[#edf3ff] transition-colors cursor-pointer"
                            >
                                <span class="block text-[11px] font-semibold text-[#13233d]">{{ $label }}</span>
                                <span class="block text-[10px] text-[#536780] truncate">{{ $demoEmail }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
