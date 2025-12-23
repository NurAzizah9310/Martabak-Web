<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Martabak Bangka Muri')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    @livewireStyles
</head>

<body class="font-sans antialiased bg-gradient-to-b from-[#F9F5F0] to-[#F3EDE6] text-[#2C1810] scroll-smooth">

@php
    $activeMenu = 'relative after:absolute after:-bottom-1 after:left-0 after:h-[2px] after:bg-[#C69C6D] after:w-full text-[#C69C6D]';
    $menuBase   = 'relative after:absolute after:-bottom-1 after:left-0 after:h-[2px] after:bg-[#C69C6D] after:w-0 hover:after:w-full after:transition-all after:duration-300';
@endphp

<div x-data="{ open: false, scrolled: false }" @scroll.window="scrolled = window.scrollY > 20">

    {{-- ================= HEADER ================= --}}
    <header
        :class="scrolled ? 'backdrop-blur bg-[#F9F5F0]/80 shadow-md' : 'bg-[#F9F5F0]'"
        class="sticky top-0 z-50 border-b border-[#E5DACE] transition-all duration-300">

        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">

                {{-- Logo --}}
                <a href="{{ route('beranda') }}"
                   class="flex items-center gap-3 text-2xl font-black tracking-tight">
                    <img src="{{ asset('images/logo-martabak.png') }}" class="w-10 h-10" alt="Logo">
                    <span>Martabak Muri</span>
                </a>

                {{-- Desktop Menu --}}
                <nav class="items-center hidden space-x-8 md:flex">
                    <a href="{{ route('beranda') }}"
                       class="text-sm font-bold uppercase {{ request()->routeIs('beranda') ? $activeMenu : $menuBase }}">
                        Beranda
                    </a>
                    <a href="{{ route('menu') }}"
                       class="text-sm font-bold uppercase {{ request()->routeIs('menu*') ? $activeMenu : $menuBase }}">
                        Menu
                    </a>
                    <a href="{{ route('lokasi') }}"
                       class="text-sm font-bold uppercase {{ request()->routeIs('lokasi') ? $activeMenu : $menuBase }}">
                        Lokasi
                    </a>
                    <a href="{{ route('cara_pesan') }}"
                       class="text-sm font-bold uppercase {{ request()->routeIs('cara_pesan') ? $activeMenu : $menuBase }}">
                        Cara Pesan
                    </a>
                    <a href="{{ route('about') }}"
                       class="text-sm font-bold uppercase {{ request()->routeIs('about') ? $activeMenu : $menuBase }}">
                        Tentang Kami
                    </a>
                </nav>

                {{-- Auth --}}
                <div class="items-center hidden space-x-4 md:flex">
                    @auth
                        <span class="text-sm">
                            Hai, <b>{{ Auth::user()->name }}</b>
                        </span>

                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('admin.menu') }}"
                               class="px-4 py-2 text-xs font-bold text-white bg-[#2C1810] rounded hover:bg-[#4A3B32] transition">
                                DASHBOARD
                            </a>
                        @endif

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="px-4 py-2 text-sm font-bold border-2 border-[#2C1810] rounded-full hover:bg-[#2C1810] hover:text-white transition">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="font-bold hover:text-[#C69C6D]">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           class="px-6 py-2.5 bg-gradient-to-r from-[#2C1810] to-[#4A3B32]
                           text-white rounded-full font-bold shadow-lg hover:scale-105 transition">
                            Daftar
                        </a>
                    @endauth
                </div>

                {{-- Mobile Button --}}
                <button @click="open = !open" class="md:hidden">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-width="2.5"
                              :d="open ? 'M6 18L18 6M6 6l12 12' : 'M4 6h16M4 12h16M4 18h16'"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="open"
             x-transition
             @click.away="open=false"
             class="md:hidden bg-[#F9F5F0] border-t border-[#E5DACE]">
            <div class="px-6 py-6 space-y-3 font-bold">
                <a href="{{ route('beranda') }}" class="block">Beranda</a>
                <a href="{{ route('menu') }}" class="block">Menu</a>
                <a href="{{ route('lokasi') }}" class="block">Lokasi</a>
                <a href="{{ route('cara_pesan') }}" class="block">Cara Pesan</a>
                <a href="{{ route('about') }}" class="block">Tentang Kami</a>
            </div>
        </div>
    </header>

    {{-- ================= CONTENT ================= --}}
    <main class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            @yield('content')
        </div>
    </main>

    {{-- ================= FOOTER ================= --}}
    <footer class="relative mt-16 text-white bg-gradient-to-b from-[#2C1810] to-[#1F110B] border-t-[10px] border-[#C69C6D] overflow-hidden">

        {{-- Soft Glow --}}
        <div class="absolute inset-x-0 -top-24 h-40 bg-gradient-to-b from-[#C69C6D]/20 to-transparent pointer-events-none"></div>

        <div class="relative px-4 pt-20 mx-auto max-w-7xl sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 mb-16 gap-14 md:grid-cols-3">

                {{-- BRAND --}}
                <div class="space-y-5">
                    <div class="flex items-center space-x-4">
                        <div class="flex items-center justify-center w-14 h-14 bg-[#F9F5F0] rounded-full p-2 shadow-lg">
                            <img src="{{ asset('images/logo-martabak.png') }}" alt="Logo" class="w-full h-auto">
                        </div>
                        <div>
                            <h3 class="text-xl font-bold tracking-widest text-[#C69C6D] uppercase">
                                Martabak Bangka
                            </h3>
                            <h4 class="text-3xl font-black leading-none text-white uppercase">
                                Muri
                            </h4>
                        </div>
                    </div>

                    <p class="text-sm leading-relaxed text-[#E5DACE] max-w-sm">
                        Legenda rasa sejak 1988. Menyajikan martabak manis dan telor
                        dengan resep otentik Bangka yang empuk dan lezat.
                    </p>

                    {{-- SOCIAL LEFT --}}
                    <div class="flex pt-2 space-x-4">
                        <a href="https://instagram.com/martabakmuri" target="_blank"
                        class="flex items-center justify-center w-10 h-10 rounded-full
                                bg-white/10 hover:bg-[#C69C6D]
                                text-[#E5DACE] hover:text-[#2C1810]
                                transition-all duration-300 hover:scale-110">
                            <i class="text-lg fa-brands fa-instagram"></i>
                        </a>
                    </div>
                </div>

                {{-- JELAJAHI --}}
                <div>
                    <h3 class="mb-6 text-lg font-bold text-[#C69C6D] uppercase tracking-widest">
                        Jelajahi
                    </h3>
                    <ul class="space-y-4">
                        <li>
                            <a href="{{ route('beranda') }}"
                            class="inline-flex items-center gap-3 text-[#E5DACE] hover:text-white transition group">
                                <i class="fa-solid fa-house text-[#C69C6D]"></i> Beranda
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('menu') }}"
                            class="inline-flex items-center gap-3 text-[#E5DACE] hover:text-white transition group">
                                <i class="fa-solid fa-burger text-[#C69C6D]"></i> Daftar Menu
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('lokasi') }}"
                            class="inline-flex items-center gap-3 text-[#E5DACE] hover:text-white transition group">
                                <i class="fa-solid fa-location-dot text-[#C69C6D]"></i> Lokasi Outlet
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('cara_pesan') }}"
                            class="inline-flex items-center gap-3 text-[#E5DACE] hover:text-white transition group">
                                <i class="fa-solid fa-motorcycle text-[#C69C6D]"></i> Cara Pesan
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- HUBUNGI KAMI --}}
                @php
                    $footerSetting = \App\Models\Setting::first();
                @endphp

                <div>
                    <h3 class="mb-6 text-lg font-bold text-[#C69C6D] uppercase tracking-widest">
                        Hubungi Kami
                    </h3>

                    <ul class="space-y-5 text-[#E5DACE] text-sm">
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-location-dot mt-1 text-[#C69C6D]"></i>
                            <span>Jl. Dipati Ukur & Jl. PHH. Mustofa, Bandung</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-phone text-[#C69C6D]"></i>
                            <span>{{ $footerSetting->whatsapp_number ?? '08xx-xxxx-xxxx' }}</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-regular fa-clock text-[#C69C6D]"></i>
                            <span>16.00 – 23.00 WIB</span>
                        </li>
                    </ul>

                    {{-- SOCIAL RIGHT --}}
                    <div class="pt-5">
                        <a href="https://instagram.com/martabakmuri" target="_blank"
                        class="inline-flex items-center gap-3 px-4 py-2 rounded-full
                                bg-white/10 hover:bg-[#C69C6D]
                                text-[#E5DACE] hover:text-[#2C1810]
                                transition-all duration-300 hover:scale-105">
                            <i class="text-lg fa-brands fa-instagram"></i>
                            <span class="text-sm font-semibold">@martabakmuri</span>
                        </a>
                    </div>
                </div>

            </div>
        </div>

        {{-- BOTTOM --}}
        <div class="relative">
            <div class="h-px bg-white/10"></div>
            <div class="py-6 text-center">
                <p class="text-xs text-[#9D887A] tracking-wide">
                    © {{ date('Y') }} <strong>Martabak Bangka Muri</strong>.
                    All Rights Reserved.
                    <span class="hidden sm:inline"> • Dibuat dengan ❤️ di Bandung</span>
                </p>
            </div>
        </div>

    </footer>

</div>

@livewireScripts
</body>
</html>
