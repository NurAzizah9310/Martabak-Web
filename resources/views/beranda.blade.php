@extends('layouts.public')
@section('title', 'Beranda - Martabak Bangka Muri')

@section('content')

    @php
        $hasMainBanner = isset($setting->banner_image) && $setting->banner_image;
        $totalSlides = ($hasMainBanner ? 1 : 0) + $promos->count();
    @endphp
    
    {{-- ================= HERO SLIDER SECTION (COMPACT & ROUNDED) ================= --}}
    @if($totalSlides > 0)
        
        {{-- PERUBAHAN DI SINI: Menambahkan class `rounded-3xl` agar banner melengkung --}}
        <div x-data="{
                activeSlide: 0,
                total: {{ $totalSlides }},
                loop: null,
                startLoop() { this.loop = setInterval(() => { this.next() }, 5000) },
                stopLoop() { clearInterval(this.loop) },
                next() { this.activeSlide = (this.activeSlide + 1) % this.total },
                prev() { this.activeSlide = (this.activeSlide === 0) ? (this.total - 1) : (this.activeSlide - 1) },
                goTo(index) { this.activeSlide = index }
             }"
             x-init="startLoop()"
             @mouseenter="stopLoop()" 
             @mouseleave="startLoop()"
             class="relative w-full overflow-hidden shadow-xl bg-[#2C1810] group h-[380px] md:h-[480px] rounded-3xl">

            {{-- TRACK SLIDER --}}
            <div class="flex w-full h-full transition-transform duration-700 ease-out"
                 :style="'transform: translateX(-' + (activeSlide * 100) + '%)'">

                {{-- SLIDE 1: BANNER UTAMA --}}
                @if($hasMainBanner)
                    <div class="relative flex-shrink-0 w-full h-full">
                        <img src="{{ asset('storage/' . $setting->banner_image) }}" class="object-cover w-full h-full">
                        {{-- Gradient Overlay --}}
                        <div class="absolute inset-0 flex items-center px-6 bg-gradient-to-r from-black/80 via-black/40 to-transparent md:px-16">
                            <div class="max-w-xl space-y-4 animate-fade-in-up">
                                <div class="inline-flex items-center gap-2 px-3 py-1 bg-[#C69C6D] text-[#2C1810] rounded-full text-xs font-bold uppercase tracking-wider shadow-md">
                                    <i class="fa-solid fa-crown text-[10px]"></i> Sejak 1988
                                </div>
                                <h1 class="text-3xl md:text-5xl font-black text-[#F9F5F0] leading-tight drop-shadow-md font-serif">
                                    Martabak Muri <br> 
                                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#C69C6D] to-[#E5DACE]">Asli Bangka.</span>
                                </h1>
                                <p class="text-[#E5DACE] text-sm md:text-base font-light leading-relaxed max-w-md">
                                    Tekstur bersarang sempurna, legit menggigit, dan tetap empuk sampai besok pagi.
                                </p>
                                <div class="pt-2">
                                    <a href="{{ route('menu') }}" class="px-6 py-2.5 bg-[#C69C6D] text-[#2C1810] font-bold rounded-full hover:bg-white hover:scale-105 transition-all duration-300 shadow-lg text-sm flex w-fit items-center gap-2">
                                        <span>Pesan Sekarang</span>
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- SLIDE PROMO --}}
                @foreach($promos as $promo)
                    <div class="relative flex-shrink-0 w-full h-full">
                        @if($promo->foto)
                            <img src="{{ asset('storage/' . $promo->foto) }}" class="object-cover w-full h-full">
                        @else
                            <div class="w-full h-full bg-[#2C1810] flex items-center justify-center text-[#C69C6D]"><i class="fa-solid fa-image text-8xl opacity-20"></i></div>
                        @endif
                        
                        <div class="absolute inset-0 flex items-end p-6 pb-12 bg-gradient-to-t from-black/90 via-black/30 to-transparent md:bg-gradient-to-r md:from-black/90 md:via-black/50 md:to-transparent md:items-center md:px-16 md:pb-0">
                            <div class="max-w-2xl">
                                <span class="inline-flex items-center gap-2 px-2 py-1 mb-2 text-[10px] font-bold tracking-widest text-white uppercase bg-red-600 rounded animate-pulse shadow-md">
                                    <i class="fa-solid fa-fire"></i> Promo Spesial
                                </span>
                                <h2 class="mb-2 text-2xl font-black leading-tight text-white md:text-4xl drop-shadow-md">
                                    {{ $promo->judul }}
                                </h2>
                                <p class="max-w-lg mb-6 text-sm text-gray-200 md:text-base line-clamp-2">
                                    {{ $promo->keterangan }}
                                </p>
                                <a href="{{ route('menu', ['promo_id' => $promo->id]) }}" class="inline-flex items-center gap-2 px-6 py-2.5 border border-white text-white font-bold text-sm rounded-full hover:bg-white hover:text-[#2C1810] transition-all duration-300">
                                    <i class="fa-solid fa-ticket"></i> Ambil Promo
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- NAVIGATION BUTTONS --}}
            <button @click="prev()" class="absolute left-4 top-1/2 -translate-y-1/2 bg-white/10 hover:bg-[#C69C6D] text-white p-3 rounded-full backdrop-blur-md transition-all duration-300 opacity-0 group-hover:opacity-100 hover:scale-105">
                <i class="text-base fa-solid fa-chevron-left"></i>
            </button>
            <button @click="next()" class="absolute right-4 top-1/2 -translate-y-1/2 bg-white/10 hover:bg-[#C69C6D] text-white p-3 rounded-full backdrop-blur-md transition-all duration-300 opacity-0 group-hover:opacity-100 hover:scale-105">
                <i class="text-base fa-solid fa-chevron-right"></i>
            </button>

            {{-- INDICATORS --}}
            <div class="absolute flex space-x-2 transform -translate-x-1/2 bottom-6 left-1/2">
                <template x-for="i in total">
                    <button @click="goTo(i-1)" 
                            class="h-1 transition-all duration-500 rounded-full shadow-sm"
                            :class="activeSlide === (i-1) ? 'bg-[#C69C6D] w-8' : 'bg-white/30 hover:bg-white w-2'">
                    </button>
                </template>
            </div>
        </div>

    @else
        {{-- FALLBACK HERO (Compact & Rounded) --}}
        {{-- PERUBAHAN DI SINI JUGA: Menambahkan class `rounded-3xl` --}}
        <div class="relative overflow-hidden bg-[#2C1810] py-16 lg:py-24 rounded-3xl shadow-xl">
            <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
            <div class="relative z-10 px-4 mx-auto text-center max-w-7xl sm:px-6 lg:px-8">
                <div class="inline-block p-3 rounded-full bg-[#C69C6D]/10 mb-4 animate-bounce">
                    <i class="fa-solid fa-crown text-2xl text-[#C69C6D]"></i>
                </div>
                <h1 class="text-3xl md:text-5xl font-black text-[#F9F5F0] mb-4 font-serif tracking-tight">
                    Martabak Bangka <br> <span class="text-[#C69C6D]">Muri Asli.</span>
                </h1>
                <p class="text-base md:text-lg text-[#E5DACE] max-w-xl mx-auto mb-8 leading-relaxed">
                    Nikmati kelezatan resep legendaris sejak 1988. Martabak manis dengan sarang sempurna.
                </p>
                <a href="{{ route('menu') }}" class="inline-flex items-center gap-2 px-8 py-3 text-sm font-bold text-[#2C1810] bg-[#C69C6D] rounded-full shadow-lg hover:bg-white hover:scale-105 transition-all duration-300">
                    <i class="fa-solid fa-utensils"></i> Lihat Menu
                </a>
            </div>
        </div>
    @endif

    <div class="max-w-6xl px-4 pb-16 mx-auto sm:px-6 lg:px-8">
        
        {{-- ================= PROMO SECTION (MEDIUM) ================= --}}
        @if($promos->count() > 0)
            <div class="relative mt-16">
                {{-- Header Section --}}
                <div class="flex items-end justify-between mb-6 border-b border-[#E5DACE] pb-3">
                    <div>
                        <span class="text-[#C69C6D] font-bold tracking-widest uppercase text-[10px] mb-1 block">Special Offers</span>
                        <h2 class="text-2xl md:text-3xl font-black text-[#2C1810] flex items-center gap-2">
                            <i class="fa-solid fa-tags text-[#C69C6D] text-xl"></i> Promo Hari Ini
                        </h2>
                    </div>
                    <a href="{{ route('menu') }}" class="hidden md:flex items-center gap-2 text-[#7A6B63] hover:text-[#C69C6D] font-bold text-xs transition">
                        Lihat Semua <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
                
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    @foreach($promos as $promo)
                        <div class="group relative bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 border border-[#E5DACE]">
                            <div class="absolute z-20 top-3 right-3">
                                <span class="px-3 py-1 bg-red-600 text-white text-[10px] font-bold rounded-full shadow-md flex items-center gap-1">
                                    <i class="fa-solid fa-clock"></i> Terbatas
                                </span>
                            </div>

                            {{-- Gambar Promo (Lebih Kecil) --}}
                            <div class="relative h-48 overflow-hidden">
                                <div class="absolute inset-0 z-10 transition bg-black/10 group-hover:bg-transparent"></div>
                                @if($promo->foto)
                                    <img src="{{ asset('storage/' . $promo->foto) }}" class="object-cover w-full h-full transition duration-500 group-hover:scale-105">
                                @else
                                    <div class="w-full h-full bg-[#F9F5F0] flex items-center justify-center text-[#C69C6D] font-bold"><i class="text-3xl opacity-50 fa-regular fa-image"></i></div>
                                @endif
                            </div>

                            <div class="relative p-6">
                                <div class="absolute -top-6 right-6 w-12 h-12 bg-[#C69C6D] rounded-xl flex items-center justify-center shadow-lg transform rotate-3 group-hover:rotate-6 transition-all z-20">
                                    <i class="text-lg text-white fa-solid fa-percent"></i>
                                </div>

                                <h3 class="mb-2 text-lg font-black text-[#2C1810] group-hover:text-[#C69C6D] transition">{{ $promo->judul }}</h3>
                                <p class="text-xs text-[#7A6B63] mb-4 leading-relaxed line-clamp-2">
                                    {{ $promo->keterangan }}
                                </p>
                                
                                <a href="{{ route('menu', ['promo_id' => $promo->id]) }}" class="block w-full py-2.5 text-center text-sm font-bold text-[#C69C6D] border border-[#C69C6D] rounded-lg hover:bg-[#C69C6D] hover:text-[#2C1810] transition-all">
                                    Gunakan Promo
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            
            {{-- DIVIDER --}}
            <div class="flex items-center justify-center my-12 opacity-50">
                <div class="w-16 h-0.5 bg-[#E5DACE] rounded-full"></div>
                <i class="fa-solid fa-star text-[#C69C6D] mx-4 text-sm animate-spin-slow"></i>
                <div class="w-16 h-0.5 bg-[#E5DACE] rounded-full"></div>
            </div>
        @endif

        {{-- ================= MENU UNGGULAN SECTION (COMPACT) ================= --}}
        <div class="relative">
            <div class="mb-8 text-center">
                <span class="text-[#C69C6D] font-bold tracking-widest uppercase text-[10px] mb-1 block">Customer Favorites</span>
                <h2 class="text-3xl font-black text-[#2C1810] mb-3 font-serif">Paling Laris Minggu Ini</h2>
                <div class="w-16 h-1 bg-[#C69C6D] mx-auto rounded-full"></div>
            </div>

            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach($menuUnggulan as $menu)
                    <div class="bg-white rounded-2xl p-3 shadow-md border border-[#E5DACE]/60 hover:border-[#C69C6D] hover:shadow-xl transition-all duration-300 group flex flex-col h-full">
                        
                        {{-- GAMBAR (Lebih Pendek) --}}
                        <div class="relative h-40 mb-3 overflow-hidden rounded-xl bg-[#F9F5F0]">
                            <div class="absolute z-10 top-2 left-2">
                                <span class="px-2 py-0.5 bg-[#2C1810]/80 backdrop-blur-sm text-[#C69C6D] text-[9px] font-bold rounded uppercase tracking-wider border border-[#C69C6D]/30">
                                    Favorit
                                </span>
                            </div>
                            @if($menu->gambar)
                                <img src="{{ asset('storage/' . $menu->gambar) }}" 
                                     alt="{{ $menu->nama_menu }}" 
                                     class="object-cover w-full h-full transition duration-500 group-hover:scale-105">
                            @else
                                <div class="flex items-center justify-center h-full text-[#C69C6D]/30">
                                    <i class="text-2xl fa-solid fa-utensils"></i>
                                </div>
                            @endif
                            
                            {{-- Quick Action Overlay --}}
                            <div class="absolute inset-0 flex items-center justify-center transition-opacity duration-300 opacity-0 bg-black/40 group-hover:opacity-100">
                                <a href="{{ route('menu.detail', $menu->id) }}" class="px-4 py-1.5 bg-white text-[#2C1810] text-xs font-bold rounded-full transform scale-90 group-hover:scale-100 transition hover:bg-[#C69C6D]">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>

                        {{-- INFO --}}
                        <div class="flex flex-col flex-1 px-1">
                            <h3 class="text-lg font-bold text-[#2C1810] group-hover:text-[#C69C6D] transition leading-tight line-clamp-1 mb-1">
                                {{ $menu->nama_menu }}
                            </h3>
                            
                            <p class="text-xs text-[#7A6B63] mb-3 line-clamp-2 leading-relaxed">
                                {{ $menu->deskripsi }}
                            </p>
                            
                            <div class="mt-auto pt-3 border-t border-[#F9F5F0] flex items-center justify-between">
                                <span class="text-base font-black text-[#C69C6D]">
                                    Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                </span>
                                <a href="{{ route('menu.detail', $menu->id) }}" class="w-8 h-8 rounded-full bg-[#2C1810] text-white flex items-center justify-center hover:bg-[#C69C6D] hover:text-[#2C1810] transition shadow-md transform active:scale-95 text-xs">
                                    <i class="fa-solid fa-plus"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-10 text-center">
                <a href="{{ route('menu') }}" class="inline-flex items-center gap-2 px-6 py-2.5 text-sm text-[#2C1810] font-bold bg-[#E5DACE] rounded-full hover:bg-[#C69C6D] hover:text-white transition-all shadow-sm">
                    <i class="fa-solid fa-book-open"></i> Lihat Semua Menu
                </a>
            </div>
        </div>
    </div>

@endsection