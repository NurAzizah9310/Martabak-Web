<x-app-layout>
    {{-- LOGIKA DATA (Bisa dipindah ke Controller) --}}
    @php
        $totalMenu = \App\Models\Menu::count();
        $totalLokasi = \App\Models\Lokasi::count();
        $totalPromo = \App\Models\Promo::count();
    @endphp

    <div class="py-12 bg-[#F9F5F0] min-h-screen">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            
            {{-- 1. STATISTICS CARDS --}}
            <div class="grid grid-cols-1 gap-6 mb-12 md:grid-cols-3">
                
                {{-- CARD 1: MENU ITEM --}}
                <div class="flex flex-col justify-between p-6 bg-white shadow-sm rounded-3xl border border-[#E5DACE]">
                    <div class="flex items-start justify-between mb-4">
                        {{-- Icon Box (Kuning) --}}
                        <div class="flex items-center justify-center w-12 h-12 text-orange-600 bg-orange-100 rounded-xl">
                            <i class="text-xl fa-solid fa-utensils"></i>
                        </div>
                        {{-- Label --}}
                        <span class="px-3 py-1 text-[10px] font-bold tracking-wider text-[#7A6B63] uppercase bg-[#F9F5F0] rounded-lg">
                            MENU ITEM
                        </span>
                    </div>
                    
                    {{-- Angka Besar --}}
                    <h3 class="mb-6 text-5xl font-black text-[#2C1810]">{{ $totalMenu }}</h3>

                    <div class="flex items-center justify-between pt-4 border-t border-[#F9F5F0]">
                        <span class="text-xs text-[#7A6B63]">Total varian menu</span>
                        <a href="{{ route('admin.menu') }}" class="text-sm font-bold text-orange-600 hover:underline">
                            Kelola
                        </a>
                    </div>
                </div>

                {{-- CARD 2: OUTLET --}}
                <div class="flex flex-col justify-between p-6 bg-white shadow-sm rounded-3xl border border-[#E5DACE]">
                    <div class="flex items-start justify-between mb-4">
                        {{-- Icon Box (Biru) --}}
                        <div class="flex items-center justify-center w-12 h-12 text-blue-600 bg-blue-100 rounded-xl">
                            <i class="text-xl fa-solid fa-store"></i>
                        </div>
                        <span class="px-3 py-1 text-[10px] font-bold tracking-wider text-[#7A6B63] uppercase bg-[#F9F5F0] rounded-lg">
                            OUTLET
                        </span>
                    </div>
                    
                    <h3 class="mb-6 text-5xl font-black text-[#2C1810]">{{ $totalLokasi }}</h3>

                    <div class="flex items-center justify-between pt-4 border-t border-[#F9F5F0]">
                        <span class="text-xs text-[#7A6B63]">Cabang aktif</span>
                        <a href="{{ route('admin.lokasi') }}" class="text-sm font-bold text-blue-600 hover:underline">
                            Kelola
                        </a>
                    </div>
                </div>

                {{-- CARD 3: PROMO --}}
                <div class="flex flex-col justify-between p-6 bg-white shadow-sm rounded-3xl border border-[#E5DACE]">
                    <div class="flex items-start justify-between mb-4">
                        {{-- Icon Box (Merah) --}}
                        <div class="flex items-center justify-center w-12 h-12 text-red-600 bg-red-100 rounded-xl">
                            <i class="text-xl fa-solid fa-ticket"></i>
                        </div>
                        <span class="px-3 py-1 text-[10px] font-bold tracking-wider text-[#7A6B63] uppercase bg-[#F9F5F0] rounded-lg">
                            PROMO
                        </span>
                    </div>
                    
                    <h3 class="mb-6 text-5xl font-black text-[#2C1810]">{{ $totalPromo }}</h3>

                    <div class="flex items-center justify-between pt-4 border-t border-[#F9F5F0]">
                        <span class="text-xs text-[#7A6B63]">Promo sedang berjalan</span>
                        <a href="{{ route('admin.promo') }}" class="text-sm font-bold text-red-600 hover:underline">
                            Kelola
                        </a>
                    </div>
                </div>

            </div>

            {{-- 2. AKSES CEPAT (QUICK ACCESS) --}}
            <h3 class="mb-6 text-lg font-bold text-[#2C1810]">Akses Cepat</h3>
            
            <div class="grid grid-cols-2 gap-6 md:grid-cols-4">
                
                {{-- Menu 1 --}}
                <a href="{{ route('admin.menu') }}" class="flex flex-col items-center justify-center py-10 transition bg-white shadow-sm rounded-3xl border border-[#E5DACE] hover:shadow-lg hover:border-[#C69C6D] group">
                    <div class="flex items-center justify-center w-16 h-16 mb-4 transition bg-[#F9F5F0] rounded-full group-hover:bg-[#2C1810] group-hover:text-white text-[#2C1810]">
                        <i class="text-2xl fa-solid fa-burger"></i>
                    </div>
                    <span class="text-sm font-bold text-[#2C1810] group-hover:text-[#C69C6D]">Daftar Menu</span>
                    <span class="text-[10px] text-[#7A6B63] mt-1">Tambah/Edit Produk</span>
                </a>

                {{-- Menu 2 --}}
                <a href="{{ route('admin.lokasi') }}" class="flex flex-col items-center justify-center py-10 transition bg-white shadow-sm rounded-3xl border border-[#E5DACE] hover:shadow-lg hover:border-[#C69C6D] group">
                    <div class="flex items-center justify-center w-16 h-16 mb-4 transition bg-[#F9F5F0] rounded-full group-hover:bg-[#2C1810] group-hover:text-white text-[#2C1810]">
                        <i class="text-2xl fa-solid fa-map-location-dot"></i>
                    </div>
                    <span class="text-sm font-bold text-[#2C1810] group-hover:text-[#C69C6D]">Lokasi Outlet</span>
                    <span class="text-[10px] text-[#7A6B63] mt-1">Atur Alamat Cabang</span>
                </a>

                {{-- Menu 3 --}}
                <a href="{{ route('admin.promo') }}" class="flex flex-col items-center justify-center py-10 transition bg-white shadow-sm rounded-3xl border border-[#E5DACE] hover:shadow-lg hover:border-[#C69C6D] group">
                    <div class="flex items-center justify-center w-16 h-16 mb-4 transition bg-[#F9F5F0] rounded-full group-hover:bg-[#2C1810] group-hover:text-white text-[#2C1810]">
                        <i class="text-2xl fa-solid fa-percent"></i>
                    </div>
                    <span class="text-sm font-bold text-[#2C1810] group-hover:text-[#C69C6D]">Kelola Promo</span>
                    <span class="text-[10px] text-[#7A6B63] mt-1">Diskon & Banner</span>
                </a>

                {{-- Menu 4 --}}
                <a href="{{ route('admin.pengaturan') }}" class="flex flex-col items-center justify-center py-10 transition bg-white shadow-sm rounded-3xl border border-[#E5DACE] hover:shadow-lg hover:border-[#C69C6D] group">
                    <div class="flex items-center justify-center w-16 h-16 mb-4 transition bg-[#F9F5F0] rounded-full group-hover:bg-[#2C1810] group-hover:text-white text-[#2C1810]">
                        <i class="text-2xl fa-solid fa-gears"></i>
                    </div>
                    <span class="text-sm font-bold text-[#2C1810] group-hover:text-[#C69C6D]">Pengaturan</span>
                    <span class="text-[10px] text-[#7A6B63] mt-1">Info Web & Kontak</span>
                </a>

            </div>

        </div>
    </div>
</x-app-layout>