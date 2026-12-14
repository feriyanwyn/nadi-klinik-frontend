<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Nadi Klinik')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f6f8fc] font-sans antialiased text-[#13233d] min-h-screen">
    @php
        $user = auth()->user();
        $roleName = $user?->role?->name;
        $roleDisplay = $user?->role?->display_name ?? 'Petugas';
        $hariIndo = now()->locale('id')->translatedFormat('l, d F Y');
    @endphp

    <div class="min-h-screen flex">
        {{-- Mobile/Tablet Backdrop --}}
        <div id="sidebar-backdrop" onclick="toggleSidebar()" class="fixed inset-0 bg-[#111e34]/50 z-30 hidden lg:hidden"></div>

        {{-- Bilah Navigasi (Sidebar) --}}
        <aside id="app-sidebar" class="fixed lg:static inset-y-0 left-0 z-40 w-[238px] bg-[#111e34] flex flex-col justify-between px-5 pt-7 pb-[22px] shrink-0 transform -translate-x-full lg:translate-x-0 transition-transform duration-200">
            <div class="flex flex-col gap-[34px]">
                {{-- Brand --}}
                <a href="{{ route('berobat.index') }}" class="flex items-center gap-[11px]">
                    <div class="bg-[#315de4] p-2 rounded-[10px] flex items-center justify-center shrink-0">
                        <img src="{{ asset('images/figma/ikon-mark.svg') }}" alt="Nadi Klinik" class="w-[22px] h-[22px]">
                    </div>
                    <div class="flex flex-col gap-px">
                        <span class="font-bold text-[20px] leading-[26px] text-white">Nadi Klinik</span>
                        <span class="font-semibold text-[8px] leading-[11px] tracking-[0.8px] text-[#a5b6d1]">REKAM MEDIS ELEKTRONIK</span>
                    </div>
                </a>

                {{-- Navigasi Utama --}}
                <nav class="flex flex-col gap-[7px]">
                    <p class="font-semibold text-[10px] leading-[13px] tracking-[1.35px] text-[#a5b6d1] px-1 mb-1">
                        RUANG KERJA
                    </p>

                    @if (in_array($roleName, ['admin', 'resepsionis', 'dokter', 'apoteker']))
                        @php $isBerobat = request()->routeIs('berobat.*'); @endphp
                        <a href="{{ route('berobat.index') }}"
                           class="flex items-center gap-[11px] p-3 rounded-[9px] transition-colors {{ $isBerobat ? 'bg-[#2346a0] text-white font-semibold' : 'text-[#bbc9dc] font-medium hover:bg-[#1b2b46]' }}">
                            <img src="{{ asset('images/figma/ikon-care.svg') }}" alt="" class="w-[19px] h-[19px] shrink-0">
                            <span class="flex-1 text-[13px] leading-[17px]">Berobat</span>
                            @if ($isBerobat)
                                <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                            @endif
                        </a>
                    @endif

                    @if (in_array($roleName, ['admin', 'apoteker', 'resepsionis', 'dokter']))
                        @php $isMedicines = request()->routeIs('medicines.*'); @endphp
                        <a href="{{ route('medicines.index') }}"
                           class="flex items-center gap-[11px] p-3 rounded-[9px] transition-colors {{ $isMedicines ? 'bg-[#2346a0] text-white font-semibold' : 'text-[#bbc9dc] font-medium hover:bg-[#1b2b46]' }}">
                            <img src="{{ asset('images/figma/ikon-med.svg') }}" alt="" class="w-[19px] h-[19px] shrink-0">
                            <span class="flex-1 text-[13px] leading-[17px]">Stock Obat</span>
                            @if ($isMedicines)
                                <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                            @endif
                        </a>
                    @endif

                    @if (in_array($roleName, ['admin', 'resepsionis', 'dokter', 'apoteker']))
                        @php $isPatients = request()->routeIs('patients.*'); @endphp
                        <a href="{{ route('patients.index') }}"
                           class="flex items-center gap-[11px] p-3 rounded-[9px] transition-colors {{ $isPatients ? 'bg-[#2346a0] text-white font-semibold' : 'text-[#bbc9dc] font-medium hover:bg-[#1b2b46]' }}">
                            <img src="{{ asset('images/figma/ikon-hist.svg') }}" alt="" class="w-[19px] h-[19px] shrink-0">
                            <span class="flex-1 text-[13px] leading-[17px]">Riwayat Pasien</span>
                            @if ($isPatients)
                                <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                            @endif
                        </a>
                    @endif

                    @if (in_array($roleName, ['admin', 'resepsionis']))
                        @php $isFinance = request()->routeIs('finance.*'); @endphp
                        <a href="{{ route('finance.index') }}"
                           class="flex items-center gap-[11px] p-3 rounded-[9px] transition-colors {{ $isFinance ? 'bg-[#2346a0] text-white font-semibold' : 'text-[#bbc9dc] font-medium hover:bg-[#1b2b46]' }}">
                            <svg class="w-[19px] h-[19px] shrink-0 opacity-90" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                            </svg>
                            <span class="flex-1 text-[13px] leading-[17px]">Catatan Keuangan</span>
                            @if ($isFinance)
                                <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                            @endif
                        </a>
                    @endif

                    @php $isSettings = request()->routeIs('settings.*'); @endphp
                    <a href="{{ route('settings.index') }}"
                       class="flex items-center gap-[11px] p-3 rounded-[9px] transition-colors {{ $isSettings ? 'bg-[#2346a0] text-white font-semibold' : 'text-[#bbc9dc] font-medium hover:bg-[#1b2b46]' }}">
                        <img src="{{ asset('images/figma/ikon-gear.svg') }}" alt="" class="w-[19px] h-[19px] shrink-0">
                        <span class="flex-1 text-[13px] leading-[17px]">Pengaturan</span>
                        @if ($isSettings)
                            <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                        @endif
                    </a>
                </nav>
            </div>

            {{-- Sesi Pengguna / Keluar --}}
            <div class="flex flex-col gap-3.5">
                <div class="bg-[#30415d] h-px w-full"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-[11px] p-2.5 rounded-[9px] text-[#bbc9dc] hover:bg-[#1b2b46] hover:text-white transition-colors cursor-pointer">
                        <img src="{{ asset('images/figma/ikon-logout.svg') }}" alt="" class="w-[18px] h-[18px] shrink-0">
                        <span class="font-medium text-[13px] leading-[17px]">Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Area Kerja (Kanan) --}}
        <div class="flex-1 flex flex-col min-w-0">
            {{-- Bilah Atas --}}
            <header class="bg-white border-b border-[#e1e8f1] h-[72px] px-4 sm:px-8 flex items-center justify-between shrink-0">
                <div class="flex items-center gap-3">
                    <button type="button" onclick="toggleSidebar()" class="lg:hidden p-2 rounded-[8px] border border-[#e1e8f1] text-[#13233d]" aria-label="Buka menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <div class="flex items-center gap-2.5 text-[13px] leading-[17px]">
                        <span class="text-[#536780]">Ruang kerja</span>
                        <span class="text-[#536780]">/</span>
                        <span class="font-semibold text-[#13233d]">@yield('breadcrumb', 'Berobat')</span>
                    </div>
                </div>

                <div class="flex items-center gap-4 sm:gap-[22px]">
                    <div class="hidden sm:flex items-center gap-2 text-[12px] leading-[16px] font-medium text-[#536780]">
                        <img src="{{ asset('images/figma/ikon-cal.svg') }}" alt="" class="w-[17px] h-[17px]">
                        <span>{{ $hariIndo }}</span>
                    </div>
                    <div class="flex items-center gap-[9px]">
                        <div class="bg-[#edf3ff] p-2 rounded-[9px] flex items-center justify-center">
                            <img src="{{ asset('images/figma/ikon-user.svg') }}" alt="" class="w-[17px] h-[17px]">
                        </div>
                        <div class="flex flex-col gap-px">
                            <span class="font-semibold text-[12px] leading-[16px] text-[#13233d]">{{ $user?->name }}</span>
                            <span class="text-[10px] leading-[13px] text-[#536780]">{{ $roleDisplay }}</span>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Isi Halaman --}}
            <main class="flex-1 px-4 sm:px-8 pt-7 pb-8 flex flex-col gap-5 max-w-[1280px] w-full mx-auto">
                @if (session('success'))
                    <div class="bg-[#ecfdf5] border border-[#a7f3d0] text-[#065f46] px-4 py-3 rounded-[10px] text-[13px] font-medium">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="bg-[#fef2f2] border border-[#fecaca] text-[#b91c1c] px-4 py-3 rounded-[10px] text-[13px] font-medium">
                        {{ session('error') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="bg-[#fef2f2] border border-[#fecaca] text-[#b91c1c] px-4 py-3 rounded-[10px] text-[13px]">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('app-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }
    </script>
    @stack('scripts')
</body>
</html>
