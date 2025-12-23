@extends('layouts.public')
@section('title', 'Lokasi Outlet - Martabak Bangka Muri')

@section('content')
<div class="min-h-screen bg-[#F9F5F0] pb-20">
    
    {{-- ================= HEADER SECTION ================= --}}
    <section class="relative pt-16 pb-20 text-center overflow-hidden bg-gradient-to-b from-white to-[#F9F5F0]">
        {{-- Background Pattern --}}
        <div class="absolute top-0 left-0 w-full h-full pointer-events-none opacity-5">
            <i class="fa-solid fa-map-location-dot absolute top-10 left-10 text-9xl text-[#C69C6D] animate-bounce delay-700"></i>
            <i class="fa-solid fa-location-dot absolute bottom-10 right-10 text-9xl text-[#2C1810] animate-bounce"></i>
        </div>

        <div class="relative z-10 px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="inline-flex items-center justify-center p-3 mb-4 rounded-full bg-[#E5DACE]/50 text-[#C69C6D]">
                <i class="text-2xl fa-solid fa-store"></i>
            </div>
            <h1 class="text-4xl md:text-5xl font-black text-[#2C1810] mb-4 font-serif">
                Kunjungi Outlet Kami
            </h1>
            <p class="max-w-2xl mx-auto text-lg text-[#7A6B63]">
                Nikmati kehangatan Martabak Muri langsung dari dapur kami. <br class="hidden md:block">
                Temukan lokasi terdekat dari tempat tinggalmu.
            </p>
        </div>
    </section>

    {{-- ================= GRID LOKASI ================= --}}
    <div class="relative z-20 px-4 mx-auto -mt-10 max-w-7xl sm:px-6 lg:px-8">
        <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
            @foreach($semuaLokasi as $lokasi)
                <div class="group relative bg-white rounded-[2rem] shadow-lg border border-[#E5DACE] overflow-hidden hover:shadow-2xl hover:border-[#C69C6D] transition-all duration-300 transform hover:-translate-y-2 flex flex-col h-full">
                    
                    {{-- DEKORASI ATAS (MAP HEADER) --}}
                    <div class="h-28 bg-[#2C1810] relative overflow-hidden group-hover:bg-[#C69C6D] transition duration-500">
                        {{-- Pattern Overlay --}}
                        <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
                        
                        {{-- Icon Besar Transparan --}}
                        <div class="absolute text-white transition duration-500 transform -bottom-4 -right-4 opacity-10 rotate-12 group-hover:scale-110">
                            <i class="fa-solid fa-map text-9xl"></i>
                        </div>

                        {{-- STATUS BADGE --}}
                        <div class="absolute z-10 top-4 right-4">
                            @if($lokasi->status_toko == 'BUKA')
                                <div class="flex items-center px-3 py-1 border border-green-400 rounded-full shadow-lg bg-green-500/90 backdrop-blur-sm">
                                    <span class="relative flex w-2 h-2 mr-2">
                                        <span class="absolute inline-flex w-full h-full bg-white rounded-full opacity-75 animate-ping"></span>
                                        <span class="relative inline-flex w-2 h-2 bg-white rounded-full"></span>
                                    </span>
                                    <span class="text-xs font-bold tracking-wider text-white">BUKA</span>
                                </div>
                            @else
                                <div class="flex items-center px-3 py-1 border border-red-400 rounded-full shadow-lg bg-red-500/90 backdrop-blur-sm">
                                    <i class="fa-solid fa-lock text-white text-[10px] mr-2"></i>
                                    <span class="text-xs font-bold tracking-wider text-white">TUTUP</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- ISI KARTU --}}
                    <div class="relative flex flex-col flex-1 p-6 pt-8">
                        {{-- Logo Icon Floating --}}
                        <div class="absolute -top-10 left-6 w-16 h-16 bg-white rounded-2xl shadow-lg border border-[#E5DACE] flex items-center justify-center text-[#2C1810] group-hover:text-[#C69C6D] transition-colors duration-300">
                            <i class="text-3xl fa-solid fa-shop"></i>
                        </div>

                        <h2 class="text-xl font-black text-[#2C1810] mb-4 mt-2 group-hover:text-[#C69C6D] transition">
                            {{ $lokasi->nama_cabang }}
                        </h2>
                        
                        <div class="flex-1 mb-6 space-y-4">
                            {{-- Alamat --}}
                            <div class="flex items-start group/item">
                                <div class="flex-shrink-0 w-8 h-8 rounded-lg bg-[#F9F5F0] flex items-center justify-center text-[#C69C6D] mt-0.5 group-hover/item:bg-[#2C1810] group-hover/item:text-white transition">
                                    <i class="text-sm fa-solid fa-location-dot"></i>
                                </div>
                                <p class="ml-3 text-sm text-[#7A6B63] leading-relaxed font-medium">
                                    {{ $lokasi->alamat }}
                                </p>
                            </div>

                            {{-- Jam Operasional --}}
                            <div class="flex items-center group/item">
                                <div class="flex-shrink-0 w-8 h-8 rounded-lg bg-[#F9F5F0] flex items-center justify-center text-[#C69C6D] group-hover/item:bg-[#2C1810] group-hover/item:text-white transition">
                                    <i class="text-sm fa-solid fa-clock"></i>
                                </div>
                                <div class="ml-3">
                                    <p class="text-xs text-[#7A6B63] uppercase font-bold tracking-wider">Jam Operasional</p>
                                    <p class="text-sm font-bold text-[#2C1810]">
                                        {{ $lokasi->jam_buka }} WIB
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Tombol Maps --}}
                        <a href="{{ $lokasi->link_gmaps }}" target="_blank" 
                           class="relative flex items-center justify-center w-full py-3.5 px-4 text-sm font-bold text-white bg-[#2C1810] rounded-xl overflow-hidden group/btn hover:shadow-lg hover:shadow-[#C69C6D]/40 transition-all duration-300">
                            
                            {{-- Hover Effect Background --}}
                            <div class="absolute inset-0 w-full h-full bg-gradient-to-r from-[#C69C6D] to-[#B08658] translate-x-[-100%] group-hover/btn:translate-x-0 transition-transform duration-300 ease-out"></div>
                            
                            <span class="relative flex items-center gap-2 group-hover/btn:text-[#2C1810]">
                                <i class="fa-solid fa-diamond-turn-right"></i>
                                Petunjuk Arah (Maps)
                            </span>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- ================= FOOTER CTA ================= --}}
        <div class="mt-20">
            <div class="bg-white rounded-3xl p-8 md:p-12 border border-[#E5DACE] shadow-xl text-center relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-[#C69C6D] opacity-10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
                <div class="absolute bottom-0 left-0 w-64 h-64 bg-[#2C1810] opacity-5 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2"></div>

                <div class="relative z-10">
                    <i class="fa-solid fa-handshake text-5xl text-[#C69C6D] mb-4"></i>
                    <h3 class="text-2xl md:text-3xl font-black text-[#2C1810] mb-3">Tertarik Membuka Cabang?</h3>
                    <p class="text-[#7A6B63] mb-8 max-w-xl mx-auto">
                        Jadilah bagian dari keluarga besar Martabak Muri. Hubungi manajemen kami untuk informasi kemitraan dan franchise.
                    </p>
                    <a href="https://wa.me/{{ \App\Models\Setting::first()->whatsapp_number ?? '' }}" target="_blank"
                       class="inline-flex items-center gap-2 px-8 py-3 bg-[#25D366] text-white font-bold rounded-full hover:bg-[#128C7E] hover:-translate-y-1 shadow-lg shadow-green-200 transition-all duration-300">
                        <i class="text-xl fa-brands fa-whatsapp"></i>
                        Hubungi Kemitraan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection