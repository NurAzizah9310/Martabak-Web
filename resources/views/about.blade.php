@extends('layouts.public')
@section('title', 'Tentang Martabak Muri')

@section('content')
<div class="min-h-screen bg-[#F9F5F0] pb-24">
    
    {{-- ================= HEADER HERO ================= --}}
    <section class="relative pt-20 pb-32 overflow-hidden bg-[#2C1810] rounded-b-[3rem] shadow-xl mb-16">
        <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
        <div class="relative z-10 max-w-4xl px-6 mx-auto text-center">
            <span class="inline-block px-4 py-1.5 mb-6 text-xs font-bold tracking-widest text-[#2C1810] uppercase bg-[#E5DACE] rounded-full shadow-md">
                Est. 1988
            </span>
            <h1 class="text-4xl md:text-5xl font-black text-[#F9F5F0] mb-6 font-serif tracking-tight leading-tight">
                Lebih Dari Sekadar <br> <span class="text-[#C69C6D]">Martabak Biasa.</span>
            </h1>
            <p class="text-lg text-[#E5DACE]/80 leading-relaxed max-w-2xl mx-auto font-light">
                Sebuah perjalanan rasa yang dimulai dari resep keluarga sederhana, kini menjadi kehangatan di setiap gigitan untuk ribuan pelanggan setia.
            </p>
        </div>
    </section>

    <div class="relative z-20 px-6 mx-auto -mt-20 max-w-7xl sm:px-8">
        
        {{-- ================= SECTION 1: STORY & IMAGE ================= --}}
        <div class="bg-white rounded-[2.5rem] shadow-xl border border-[#E5DACE] overflow-hidden mb-20">
            <div class="grid grid-cols-1 lg:grid-cols-2">
                
                {{-- KOLOM KIRI: FOTO & LOGO --}}
                <div class="relative bg-[#F9F5F0] p-10 flex flex-col items-center justify-center border-b lg:border-b-0 lg:border-r border-[#E5DACE]">
                    {{-- Dekorasi Circle --}}
                    <div class="absolute w-96 h-96 bg-[#C69C6D]/10 rounded-full blur-3xl"></div>
                    
                    <div class="relative z-10 text-center group">
                        <div class="relative inline-block">
                            <div class="absolute inset-0 bg-[#2C1810] rounded-full blur opacity-20 transform scale-90 translate-y-4 group-hover:scale-100 transition duration-500"></div>
                            <img src="{{ asset('images/logo-martabak.png') }}" 
                                 alt="Martabak Muri" 
                                 class="relative z-10 w-64 h-auto mx-auto mb-6 transition duration-500 transform drop-shadow-2xl group-hover:scale-105 group-hover:-rotate-3">
                        </div>
                        
                        <div class="flex justify-center gap-4 mt-8">
                            <div class="text-center px-4 py-2 border-r border-[#E5DACE]">
                                <span class="block text-2xl font-black text-[#2C1810]">30+</span>
                                <span class="text-xs font-bold text-[#7A6B63] uppercase tracking-wider">Tahun Berdiri</span>
                            </div>
                            <div class="px-4 py-2 text-center">
                                <span class="block text-2xl font-black text-[#2C1810]">100%</span>
                                <span class="text-xs font-bold text-[#7A6B63] uppercase tracking-wider">Bangka Asli</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- KOLOM KANAN: NARASI --}}
                <div class="flex flex-col justify-center p-10 lg:p-14">
                    <span class="text-[#C69C6D] font-bold tracking-[0.2em] uppercase text-xs mb-3 block">Our Story</span>
                    <h2 class="text-3xl font-black text-[#2C1810] mb-6 font-serif leading-tight">
                        Menjaga Keaslian Resep <br> Warisan Leluhur.
                    </h2>
                    
                    <div class="prose prose-lg text-[#7A6B63] leading-relaxed mb-8 text-justify">
                        {!! nl2br(e($setting->about_text ?? 'Martabak Muri adalah pelopor martabak Bangka asli yang mengutamakan kualitas bahan dan resep turun-temurun. Kami percaya bahwa rasa yang otentik berasal dari kesabaran dalam proses fermentasi adonan dan pemilihan topping terbaik.')) !!}
                    </div>

                    {{-- Quote Box --}}
                    <div class="bg-[#F9F5F0] rounded-2xl p-6 border-l-4 border-[#C69C6D] relative">
                        <i class="fa-solid fa-quote-left text-[#C69C6D]/20 text-4xl absolute top-4 left-4"></i>
                        <p class="italic text-[#4A3B32] font-medium relative z-10 pl-2">
                            "Kami tidak hanya menjual martabak, kami menyajikan kehangatan untuk keluarga Anda di rumah."
                        </p>
                        <div class="flex items-center gap-3 mt-4">
                            <div class="w-8 h-px bg-[#C69C6D]"></div>
                            <span class="text-xs font-bold text-[#2C1810] uppercase tracking-wider">Founder Martabak Muri</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ================= SECTION 2: CORE VALUES ================= --}}
        <div class="mb-20">
            <div class="mb-10 text-center">
                <h2 class="text-2xl font-black text-[#2C1810] mb-2 font-serif">Kenapa Harus Martabak Muri?</h2>
                <div class="w-16 h-1 bg-[#C69C6D] mx-auto rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                {{-- Value 1 --}}
                <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-[#E5DACE] text-center hover:shadow-xl hover:-translate-y-1 hover:border-[#C69C6D] transition duration-300 group">
                    <div class="w-16 h-16 mx-auto bg-[#F9F5F0] rounded-2xl flex items-center justify-center text-[#C69C6D] text-3xl mb-6 group-hover:bg-[#2C1810] group-hover:text-white transition">
                        <i class="fa-solid fa-wheat-awn"></i>
                    </div>
                    <h3 class="text-xl font-black text-[#2C1810] mb-3 group-hover:text-[#C69C6D] transition">Bahan Premium</h3>
                    <p class="text-sm text-[#7A6B63] leading-relaxed">
                        Menggunakan mentega Wijsman asli, tepung pilihan, dan keju berkualitas tinggi tanpa kompromi rasa.
                    </p>
                </div>
                
                {{-- Value 2 --}}
                <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-[#E5DACE] text-center hover:shadow-xl hover:-translate-y-1 hover:border-[#C69C6D] transition duration-300 group">
                    <div class="w-16 h-16 mx-auto bg-[#F9F5F0] rounded-2xl flex items-center justify-center text-[#C69C6D] text-3xl mb-6 group-hover:bg-[#2C1810] group-hover:text-white transition">
                        <i class="fa-solid fa-fire-burner"></i>
                    </div>
                    <h3 class="text-xl font-black text-[#2C1810] mb-3 group-hover:text-[#C69C6D] transition">Resep Otentik</h3>
                    <p class="text-sm text-[#7A6B63] leading-relaxed">
                        Adonan didiamkan (fermentasi) dengan waktu yang pas untuk menghasilkan tekstur bersarang yang sempurna.
                    </p>
                </div>

                {{-- Value 3 --}}
                <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-[#E5DACE] text-center hover:shadow-xl hover:-translate-y-1 hover:border-[#C69C6D] transition duration-300 group">
                    <div class="w-16 h-16 mx-auto bg-[#F9F5F0] rounded-2xl flex items-center justify-center text-[#C69C6D] text-3xl mb-6 group-hover:bg-[#2C1810] group-hover:text-white transition">
                        <i class="fa-solid fa-certificate"></i>
                    </div>
                    <h3 class="text-xl font-black text-[#2C1810] mb-3 group-hover:text-[#C69C6D] transition">Dijamin Halal</h3>
                    <p class="text-sm text-[#7A6B63] leading-relaxed">
                        Seluruh bahan baku dan proses pembuatan terjamin kehalalan dan kebersihannya (No Pork, No Lard).
                    </p>
                </div>
            </div>
        </div>

        {{-- ================= SECTION 3: CTA KONTAK ================= --}}
        <div class="bg-[#2C1810] rounded-[2.5rem] p-10 md:p-16 text-center shadow-2xl relative overflow-hidden group">
            {{-- Background Animation --}}
            <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
            <div class="absolute top-0 right-0 w-64 h-64 bg-[#C69C6D] opacity-20 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 group-hover:opacity-30 transition duration-700"></div>
            
            <div class="relative z-10">
                <div class="inline-flex items-center justify-center w-14 h-14 mb-6 rounded-full bg-[#C69C6D]/20 text-[#C69C6D]">
                    <i class="text-2xl fa-solid fa-handshake"></i>
                </div>
                
                <h2 class="text-3xl md:text-4xl font-black text-[#F9F5F0] mb-4 font-serif">
                    Ingin Menjadi Mitra Kami?
                </h2>
                <p class="text-[#E5DACE] mb-8 text-lg max-w-2xl mx-auto font-light">
                    Kami membuka peluang kerjasama franchise atau pesanan catering untuk acara besar Anda. Mari tumbuh bersama Martabak Muri.
                </p>
                
                <div class="flex flex-col items-center justify-center gap-4 sm:flex-row">
                    @if($setting->whatsapp_number)
                        <a href="https://wa.me/{{ $setting->whatsapp_number }}" target="_blank" 
                           class="inline-flex items-center gap-2 px-8 py-3.5 bg-[#C69C6D] text-[#2C1810] font-bold rounded-full hover:bg-white transition transform hover:-translate-y-1 shadow-lg hover:shadow-[#C69C6D]/50">
                            <i class="text-xl fa-brands fa-whatsapp"></i>
                            Hubungi Kemitraan
                        </a>
                    @endif
                    <a href="{{ route('lokasi') }}" class="inline-flex items-center gap-2 px-8 py-3.5 border border-[#C69C6D] text-[#C69C6D] font-bold rounded-full hover:bg-[#C69C6D] hover:text-[#2C1810] transition">
                        Cek Lokasi Outlet
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection