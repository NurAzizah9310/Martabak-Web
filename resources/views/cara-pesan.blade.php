@extends('layouts.public')
@section('title', 'Cara Pesan - Martabak Bangka Muri')

@section('content')
<div class="min-h-screen bg-[#F9F5F0] pb-24">
    
    {{-- ================= HEADER SECTION (DARK BROWN) ================= --}}
    {{-- Background diubah menjadi cokelat tua (#2C1810) --}}
    <section class="relative pt-20 pb-24 text-center overflow-hidden bg-[#2C1810] rounded-b-[3rem] shadow-xl mb-16">
        {{-- Pattern Hiasan (Opsional) --}}
        <div class="absolute top-0 left-0 w-full h-full opacity-10 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
        
        <div class="relative z-10 max-w-4xl px-6 mx-auto">
            <span class="inline-block px-4 py-1.5 mb-6 text-xs font-bold tracking-widest text-[#2C1810] uppercase bg-[#E5DACE] rounded-full shadow-md">
                Delivery & Take Away
            </span>
            <h1 class="text-4xl md:text-5xl font-black text-[#F9F5F0] mb-6 font-serif tracking-tight">
                Pesan Dari Rumah? <br> <span class="text-[#C69C6D]">Gampang Banget!</span>
            </h1>
            <p class="text-lg text-[#E5DACE]/80 leading-relaxed max-w-2xl mx-auto font-light">
                Lagi mager tapi pengen martabak anget? Tenang, Martabak Muri sudah tersedia di semua aplikasi favoritmu. Tinggal klik, martabak siap meluncur! 🛵💨
            </p>
        </div>
    </section>

    {{-- ================= GRID APLIKASI (OJEK ONLINE) ================= --}}
    <div class="container max-w-6xl px-4 mx-auto mb-24">
        
        <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
            
            {{-- 1. GoFood --}}
            @if(!empty($setting->gofood_link))
                <a href="{{ $setting->gofood_link }}" target="_blank" class="group relative bg-white rounded-[2rem] p-8 border border-[#E5DACE] shadow-lg hover:shadow-2xl hover:border-red-500 hover:-translate-y-2 transition-all duration-300 flex flex-col items-center h-full overflow-hidden">
                    <div class="absolute inset-0 transition duration-500 opacity-0 bg-gradient-to-br from-red-50 to-transparent group-hover:opacity-100"></div>
                    
                    <div class="relative z-10 flex flex-col items-center w-full h-full">
                        <div class="flex items-center justify-center w-full h-24 mb-6">
                            {{-- LOGO LOKAL --}}
                            <img src="{{ asset('images/gofood.png') }}" 
                                 alt="GoFood" 
                                 class="object-contain h-12 transition duration-300 filter grayscale group-hover:grayscale-0">
                        </div>
                        
                        <div class="w-full mt-auto text-center">
                            <button class="inline-flex items-center gap-2 px-6 py-3 text-sm font-bold text-red-600 transition-all bg-red-100 rounded-full shadow-sm group-hover:bg-red-600 group-hover:text-white">
                                Pesan Sekarang <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </a>
            @endif

            {{-- 2. GrabFood --}}
            @if(!empty($setting->grabfood_link))
                <a href="{{ $setting->grabfood_link }}" target="_blank" class="group relative bg-white rounded-[2rem] p-8 border border-[#E5DACE] shadow-lg hover:shadow-2xl hover:border-green-500 hover:-translate-y-2 transition-all duration-300 flex flex-col items-center h-full overflow-hidden">
                    <div class="absolute inset-0 transition duration-500 opacity-0 bg-gradient-to-br from-green-50 to-transparent group-hover:opacity-100"></div>
                    
                    <div class="relative z-10 flex flex-col items-center w-full h-full">
                        <div class="flex items-center justify-center w-full h-24 mb-6">
                            {{-- LOGO LOKAL --}}
                            <img src="{{ asset('images/grabfood.png') }}" 
                                 alt="GrabFood" 
                                 class="object-contain h-16 transition duration-300 filter grayscale group-hover:grayscale-0">
                        </div>
                        
                        <div class="w-full mt-auto text-center">
                            <button class="inline-flex items-center gap-2 px-6 py-3 text-sm font-bold text-green-600 transition-all bg-green-100 rounded-full shadow-sm group-hover:bg-green-600 group-hover:text-white">
                                Pesan Sekarang <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </a>
            @endif

            {{-- 3. ShopeeFood --}}
            @if(!empty($setting->shopeefood_link))
                <a href="{{ $setting->shopeefood_link }}" target="_blank" class="group relative bg-white rounded-[2rem] p-8 border border-[#E5DACE] shadow-lg hover:shadow-2xl hover:border-orange-500 hover:-translate-y-2 transition-all duration-300 flex flex-col items-center h-full overflow-hidden">
                    <div class="absolute inset-0 transition duration-500 opacity-0 bg-gradient-to-br from-orange-50 to-transparent group-hover:opacity-100"></div>
                    
                    <div class="relative z-10 flex flex-col items-center w-full h-full">
                        <div class="flex items-center justify-center w-full h-24 mb-6">
                            {{-- LOGO LOKAL --}}
                            <img src="{{ asset('images/shopeefood.png') }}" 
                                 alt="ShopeeFood" 
                                 class="object-contain transition duration-300 h-14 filter grayscale group-hover:grayscale-0">
                        </div>
                        
                        <div class="w-full mt-auto text-center">
                            <button class="inline-flex items-center gap-2 px-6 py-3 text-sm font-bold text-orange-600 transition-all bg-orange-100 rounded-full shadow-sm group-hover:bg-orange-600 group-hover:text-white">
                                Pesan Sekarang <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </a>
            @endif

        </div>
    </div>

    {{-- ================= SECTION CATERING / PESANAN BESAR ================= --}}
    <div class="container max-w-5xl px-4 mx-auto">
        <div class="relative bg-[#2C1810] rounded-[3rem] p-10 md:p-16 text-center overflow-hidden shadow-2xl group">
            
            {{-- Dekorasi Animasi --}}
            <div class="absolute top-0 right-0 w-64 h-64 bg-[#C69C6D] opacity-10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 group-hover:opacity-20 transition duration-700"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 -translate-x-1/2 translate-y-1/2 bg-white rounded-full opacity-5 blur-2xl"></div>

            <div class="relative z-10">
                <div class="inline-flex items-center justify-center w-16 h-16 mb-6 rounded-2xl bg-[#C69C6D]/20 text-[#C69C6D]">
                    <i class="text-3xl fa-solid fa-champagne-glasses"></i>
                </div>

                <h2 class="text-3xl md:text-4xl font-black text-[#F9F5F0] mb-4 font-serif">
                    Butuh Untuk Acara Spesial?
                </h2>
                <p class="text-[#E5DACE] mb-10 text-lg max-w-2xl mx-auto leading-relaxed">
                    Ulang tahun, meeting kantor, atau arisan keluarga? Kami siap melayani pesanan partai besar (Catering) dengan harga spesial.
                </p>
                
                @if(!empty($setting->whatsapp_number))
                    <a href="https://wa.me/{{ $setting->whatsapp_number }}" target="_blank" 
                       class="inline-flex items-center gap-3 px-8 py-4 bg-[#25D366] text-white font-bold rounded-full hover:bg-[#128C7E] hover:-translate-y-1 hover:shadow-lg hover:shadow-green-900/50 transition-all duration-300 text-lg">
                        <i class="text-2xl fa-brands fa-whatsapp"></i>
                        Hubungi Admin Catering
                    </a>
                @else
                    <p class="text-sm italic text-[#9D887A]">Nomor WhatsApp belum diatur oleh admin.</p>
                @endif
            </div>
        </div>
    </div>

    {{-- ================= LANGKAH PEMESANAN MANUAL ================= --}}
    <div class="container max-w-6xl px-4 mx-auto mt-24">
        <div class="mb-12 text-center">
            <h2 class="text-2xl font-bold text-[#2C1810] flex items-center justify-center gap-2">
                <i class="fa-solid fa-globe text-[#C69C6D]"></i> Atau Pesan Lewat Website?
            </h2>
            <p class="text-[#7A6B63] mt-2 text-sm md:text-base">Lebih hemat, bisa pilih varian sesuka hati, langsung terhubung ke WhatsApp.</p>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-4">
            {{-- Steps (Sama seperti sebelumnya) --}}
            <div class="bg-white p-6 rounded-2xl border border-[#E5DACE] text-center shadow-sm hover:shadow-lg hover:border-[#C69C6D] transition group">
                <div class="w-12 h-12 bg-[#F9F5F0] text-[#2C1810] rounded-full flex items-center justify-center font-black text-xl mx-auto mb-4 border border-[#C69C6D] group-hover:bg-[#2C1810] group-hover:text-white transition">1</div>
                <h3 class="font-bold text-[#2C1810] mb-2">Pilih Menu</h3>
                <p class="text-xs text-[#7A6B63]">Cari martabak favoritmu di halaman <a href="{{ route('menu') }}" class="text-[#C69C6D] font-bold underline">Menu</a>.</p>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-[#E5DACE] text-center shadow-sm hover:shadow-lg hover:border-[#C69C6D] transition group">
                <div class="w-12 h-12 bg-[#F9F5F0] text-[#2C1810] rounded-full flex items-center justify-center font-black text-xl mx-auto mb-4 border border-[#C69C6D] group-hover:bg-[#2C1810] group-hover:text-white transition">2</div>
                <h3 class="font-bold text-[#2C1810] mb-2">Masuk Keranjang</h3>
                <p class="text-xs text-[#7A6B63]">Klik tombol keranjang, pilih varian rasa atau toping.</p>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-[#E5DACE] text-center shadow-sm hover:shadow-lg hover:border-[#C69C6D] transition group">
                <div class="w-12 h-12 bg-[#F9F5F0] text-[#2C1810] rounded-full flex items-center justify-center font-black text-xl mx-auto mb-4 border border-[#C69C6D] group-hover:bg-[#2C1810] group-hover:text-white transition">3</div>
                <h3 class="font-bold text-[#2C1810] mb-2">Isi Data</h3>
                <p class="text-xs text-[#7A6B63]">Lengkapi nama & alamat pengiriman di form checkout.</p>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-[#E5DACE] text-center shadow-sm hover:shadow-lg hover:border-[#C69C6D] transition group">
                <div class="w-12 h-12 bg-[#F9F5F0] text-[#2C1810] rounded-full flex items-center justify-center font-black text-xl mx-auto mb-4 border border-[#C69C6D] group-hover:bg-[#2C1810] group-hover:text-white transition">4</div>
                <h3 class="font-bold text-[#2C1810] mb-2">Kirim WhatsApp</h3>
                <p class="text-xs text-[#7A6B63]">Pesanan otomatis terkirim ke admin via WA. Selesai!</p>
            </div>
        </div>
    </div>

</div>
@endsection