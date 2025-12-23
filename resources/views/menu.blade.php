@extends('layouts.public')
@section('title', 'Pesan Menu Online')

@section('content')

{{-- DATA PROMO UNTUK JS --}}
<input type="hidden" id="promo-data" value="{{ json_encode($promos ?? []) }}">

<div x-data="menuApp()">
    
    {{-- ================= HEADER ================= --}}
    <section class="pt-12 pb-16 text-center bg-gradient-to-b from-[#F9F5F0] to-white relative overflow-hidden">
        {{-- Decoration --}}
        <div class="absolute top-0 left-0 w-full h-full bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>
        
        <div class="relative z-10">
            <span class="inline-block mb-3 text-sm font-bold tracking-widest text-[#C69C6D] uppercase">
                Order Online
            </span>
            <h1 class="mb-4 text-4xl font-black text-[#2C1810] md:text-5xl font-serif">
                Pilih Menu Favoritmu
            </h1>
            <p class="max-w-2xl mx-auto text-lg text-[#7A6B63]">
                Martabak Bangka otentik sejak 1988. Pesan langsung dari sini.
            </p>
        </div>
    </section>

    {{-- ================= CONTENT ================= --}}
    <div class="px-4 pb-40 mx-auto max-w-7xl">

        {{-- ================= MARTABAK MANIS ================= --}}
        <section class="mb-16">
            <div class="flex items-center gap-4 mb-8">
                <h2 class="text-2xl font-black text-[#2C1810] uppercase tracking-wide flex items-center">
                    <div class="w-10 h-10 rounded-full bg-[#2C1810] text-[#C69C6D] flex items-center justify-center mr-3 text-sm">
                        <i class="fa-solid fa-cookie-bite"></i>
                    </div>
                    Martabak Manis
                </h2>
                <div class="flex-1 h-[2px] bg-[#E5DACE] rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach($menuManis as $menu)
                    <div class="group bg-white rounded-3xl border border-[#E5DACE] overflow-hidden shadow-sm hover:shadow-xl hover:border-[#C69C6D] transition duration-300 flex flex-col h-full">
                        {{-- IMAGE --}}
                        <a href="{{ route('menu.detail', $menu->id) }}" class="relative block h-48 overflow-hidden bg-[#F9F5F0]">
                            @if($menu->gambar)
                                <img src="{{ asset('storage/'.$menu->gambar) }}" class="object-cover w-full h-full transition duration-500 group-hover:scale-110">
                            @else
                                <div class="flex items-center justify-center h-full text-sm font-bold text-[#C69C6D]">No Image</div>
                            @endif
                            {{-- Overlay --}}
                            <div class="absolute inset-0 transition bg-black/0 group-hover:bg-black/10"></div>
                        </a>

                        {{-- CONTENT --}}
                        <div class="flex flex-col flex-1 p-5">
                            <a href="{{ route('menu.detail', $menu->id) }}">
                                <h3 class="mb-1 text-lg font-bold text-[#2C1810] group-hover:text-[#C69C6D] transition leading-tight">
                                    {{ $menu->nama_menu }}
                                </h3>
                            </a>
                            <p class="mb-4 text-xs text-[#7A6B63] line-clamp-2 leading-relaxed">
                                {{ $menu->deskripsi }}
                            </p>

                            <div class="flex items-center justify-between pt-4 mt-auto border-t border-[#F9F5F0]">
                                <span class="text-lg font-black text-[#C69C6D]">
                                    Rp {{ number_format($menu->harga,0,',','.') }}
                                </span>

                                {{-- LOGIKA TOMBOL: Punya Varian vs Tidak --}}
                                @if($menu->variants->count() > 0)
                                    {{-- Ke Detail --}}
                                    <a href="{{ route('menu.detail', $menu->id) }}" 
                                       class="flex items-center gap-2 px-4 py-2 text-xs font-bold text-[#2C1810] bg-[#E5DACE] rounded-full hover:bg-[#C69C6D] hover:text-white transition">
                                        <span>Pilih Varian</span>
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                @else
                                    {{-- Direct Add To Cart --}}
                                    <button @click="addToCart({{ $menu->id }}, '{{ $menu->nama_menu }}', {{ $menu->harga }}, '{{ $menu->gambar }}')"
                                            class="flex items-center gap-2 px-4 py-2 text-xs font-bold text-white bg-[#2C1810] rounded-full hover:bg-[#C69C6D] hover:text-[#2C1810] transition shadow-md active:scale-95">
                                        <i class="fa-solid fa-cart-plus"></i>
                                        <span>Add</span>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ================= MARTABAK TELOR ================= --}}
        <section class="mb-16">
            <div class="flex items-center gap-4 mb-8">
                <h2 class="text-2xl font-black text-[#2C1810] uppercase tracking-wide flex items-center">
                    <div class="w-10 h-10 rounded-full bg-[#2C1810] text-[#C69C6D] flex items-center justify-center mr-3 text-sm">
                        <i class="fa-solid fa-egg"></i>
                    </div>
                    Martabak Telor
                </h2>
                <div class="flex-1 h-[2px] bg-[#E5DACE] rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach($menuTelor as $menu)
                    <div class="group bg-white rounded-3xl border border-[#E5DACE] overflow-hidden shadow-sm hover:shadow-xl hover:border-[#C69C6D] transition duration-300 flex flex-col h-full">
                        <a href="{{ route('menu.detail', $menu->id) }}" class="relative block h-48 overflow-hidden bg-[#F9F5F0]">
                            @if($menu->gambar)
                                <img src="{{ asset('storage/'.$menu->gambar) }}" class="object-cover w-full h-full transition duration-500 group-hover:scale-110">
                            @else
                                <div class="flex items-center justify-center h-full text-sm font-bold text-[#C69C6D]">No Image</div>
                            @endif
                        </a>
                        <div class="flex flex-col flex-1 p-5">
                            <a href="{{ route('menu.detail', $menu->id) }}">
                                <h3 class="mb-1 text-lg font-bold text-[#2C1810] group-hover:text-[#C69C6D] transition leading-tight">
                                    {{ $menu->nama_menu }}
                                </h3>
                            </a>
                            <p class="mb-4 text-xs text-[#7A6B63] line-clamp-2 leading-relaxed">
                                {{ $menu->deskripsi }}
                            </p>
                            <div class="flex items-center justify-between pt-4 mt-auto border-t border-[#F9F5F0]">
                                <span class="text-lg font-black text-[#C69C6D]">
                                    Rp {{ number_format($menu->harga,0,',','.') }}
                                </span>
                                @if($menu->variants->count() > 0)
                                    <a href="{{ route('menu.detail', $menu->id) }}" class="flex items-center gap-2 px-4 py-2 text-xs font-bold text-[#2C1810] bg-[#E5DACE] rounded-full hover:bg-[#C69C6D] hover:text-white transition">
                                        <span>Pilih Varian</span>
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                @else
                                    <button @click="addToCart({{ $menu->id }}, '{{ $menu->nama_menu }}', {{ $menu->harga }}, '{{ $menu->gambar }}')" class="flex items-center gap-2 px-4 py-2 text-xs font-bold text-white bg-[#2C1810] rounded-full hover:bg-[#C69C6D] hover:text-[#2C1810] transition shadow-md active:scale-95">
                                        <i class="fa-solid fa-cart-plus"></i>
                                        <span>Add</span>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ================= MINUMAN ================= --}}
        @if($menuMinuman->count())
        <section>
            <div class="flex items-center gap-4 mb-8">
                <h2 class="text-2xl font-black text-[#2C1810] uppercase tracking-wide flex items-center">
                    <div class="w-10 h-10 rounded-full bg-[#2C1810] text-[#C69C6D] flex items-center justify-center mr-3 text-sm">
                        <i class="fa-solid fa-mug-hot"></i>
                    </div>
                    Minuman
                </h2>
                <div class="flex-1 h-[2px] bg-[#E5DACE] rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach($menuMinuman as $menu)
                    <div class="group bg-white rounded-3xl border border-[#E5DACE] overflow-hidden shadow-sm hover:shadow-xl hover:border-[#C69C6D] transition duration-300 flex flex-col h-full">
                        <a href="{{ route('menu.detail', $menu->id) }}" class="relative block h-48 overflow-hidden bg-[#F9F5F0]">
                            @if($menu->gambar)
                                <img src="{{ asset('storage/'.$menu->gambar) }}" class="object-cover w-full h-full transition duration-500 group-hover:scale-110">
                            @else
                                <div class="flex items-center justify-center h-full text-sm font-bold text-[#C69C6D]">No Image</div>
                            @endif
                        </a>
                        <div class="flex flex-col flex-1 p-5">
                            <a href="{{ route('menu.detail', $menu->id) }}">
                                <h3 class="mb-1 text-lg font-bold text-[#2C1810] group-hover:text-[#C69C6D] transition leading-tight">
                                    {{ $menu->nama_menu }}
                                </h3>
                            </a>
                            <p class="mb-4 text-xs text-[#7A6B63] line-clamp-2 leading-relaxed">
                                {{ $menu->deskripsi }}
                            </p>
                            <div class="flex items-center justify-between pt-4 mt-auto border-t border-[#F9F5F0]">
                                <span class="text-lg font-black text-[#C69C6D]">
                                    Rp {{ number_format($menu->harga,0,',','.') }}
                                </span>
                                @if($menu->variants->count() > 0)
                                    <a href="{{ route('menu.detail', $menu->id) }}" class="flex items-center gap-2 px-4 py-2 text-xs font-bold text-[#2C1810] bg-[#E5DACE] rounded-full hover:bg-[#C69C6D] hover:text-white transition">
                                        <span>Pilih Varian</span>
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                @else
                                    <button @click="addToCart({{ $menu->id }}, '{{ $menu->nama_menu }}', {{ $menu->harga }}, '{{ $menu->gambar }}')" class="flex items-center gap-2 px-4 py-2 text-xs font-bold text-white bg-[#2C1810] rounded-full hover:bg-[#C69C6D] hover:text-[#2C1810] transition shadow-md active:scale-95">
                                        <i class="fa-solid fa-cart-plus"></i>
                                        <span>Add</span>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
        @endif
    </div>

    {{-- ================= FLOATING CART BAR ================= --}}
    <div x-show="cart.length > 0" style="display: none;" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="translate-y-full"
         x-transition:enter-end="translate-y-0"
         class="fixed bottom-0 left-0 right-0 z-40 px-4 pt-2 pb-4">
        
        <div class="max-w-4xl mx-auto bg-[#2C1810]/95 backdrop-blur-md border border-[#C69C6D]/30 rounded-3xl shadow-[0_-8px_30px_rgba(44,24,16,0.3)] p-4 text-white">
            <div class="flex items-center justify-between">
                <div @click="showCartDetail = !showCartDetail" class="flex flex-col pl-2 cursor-pointer group">
                    <div class="flex items-center gap-2 text-[#E5DACE] text-xs font-bold uppercase tracking-wider">
                        <span x-text="cart.length + ' Item'"></span>
                        <i class="fa-solid fa-chevron-up text-[10px] transition-transform duration-300" :class="{'rotate-180': showCartDetail}"></i>
                    </div>
                    <span class="text-xl font-black text-white group-hover:text-[#C69C6D] transition" x-text="rupiah(grandTotal)"></span>
                </div>

                {{-- Tombol Lanjut (Fixed Icon) --}}
                <button @click="showCheckoutModal = true" 
                        class="flex items-center gap-3 px-6 py-2.5 bg-gradient-to-r from-[#C69C6D] to-[#B08658] text-[#2C1810] font-bold rounded-2xl shadow-lg hover:shadow-[#C69C6D]/50 hover:scale-105 transition-all duration-300 text-sm">
                    <span>Checkout</span>
                    <div class="flex items-center justify-center w-5 h-5 rounded-full bg-[#2C1810]">
                        <i class="fa-solid fa-arrow-right text-[#C69C6D] text-[10px]"></i>
                    </div>
                </button>
            </div>

            {{-- Detail Cart Slide Up --}}
            <div x-show="showCartDetail" style="display: none;" class="pt-4 mt-4 overflow-y-auto border-t border-white/10 max-h-60 custom-scrollbar">
                <template x-for="(item, index) in cart" :key="index">
                    <div class="flex items-center justify-between p-3 mb-3 transition bg-white/5 rounded-xl hover:bg-white/10">
                        <div class="flex items-center gap-3">
                            <div class="flex-shrink-0 w-10 h-10 overflow-hidden bg-white rounded-lg">
                                <template x-if="item.foto">
                                    <img :src="'/storage/'+item.foto" class="object-cover w-full h-full">
                                </template>
                                <template x-if="!item.foto">
                                    <div class="w-full h-full flex items-center justify-center text-[#2C1810] text-xs"><i class="fa-solid fa-utensils"></i></div>
                                </template>
                            </div>
                            <div>
                                <h4 class="font-bold text-sm text-[#E5DACE]" x-text="item.nama"></h4>
                                <div class="text-xs text-[#C69C6D]"><span x-text="rupiah(item.harga)"></span></div>
                            </div>
                        </div>
                        <div class="flex items-center bg-[#2C1810] rounded-lg border border-[#C69C6D]/30 p-1">
                            <button @click="updateQty(index, 'kurang')" class="w-6 h-6 flex items-center justify-center text-[#C69C6D] hover:bg-[#C69C6D] hover:text-[#2C1810] rounded transition"><i class="fa-solid fa-minus text-[10px]"></i></button>
                            <span x-text="item.qty" class="w-8 text-xs font-bold text-center"></span>
                            <button @click="updateQty(index, 'tambah')" class="w-6 h-6 flex items-center justify-center text-[#C69C6D] hover:bg-[#C69C6D] hover:text-[#2C1810] rounded transition"><i class="fa-solid fa-plus text-[10px]"></i></button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    {{-- ================= CHECKOUT MODAL ================= --}}
    <div x-show="showCheckoutModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-[#2C1810]/90 backdrop-blur-sm p-4">
        <div class="bg-[#F9F5F0] w-full max-w-lg rounded-3xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
            <div class="bg-white p-5 border-b border-[#E5DACE] flex items-center justify-between sticky top-0 z-10">
                <div>
                    <h3 class="text-lg font-black text-[#2C1810]">Konfirmasi Pesanan</h3>
                    <p class="text-[10px] text-[#7A6B63]">Lengkapi data untuk memesan via WhatsApp</p>
                </div>
                <button @click="showCheckoutModal = false" class="w-8 h-8 rounded-full bg-[#F9F5F0] text-[#2C1810] hover:bg-red-100 hover:text-red-600 transition flex items-center justify-center">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="p-6 overflow-y-auto custom-scrollbar">
                {{-- Ringkasan --}}
                <div class="bg-white rounded-xl border border-[#E5DACE] p-4 mb-6 shadow-sm">
                    <div class="flex items-center gap-2 mb-3 pb-2 border-b border-dashed border-[#E5DACE]">
                        <i class="fa-solid fa-receipt text-[#C69C6D]"></i>
                        <span class="text-xs font-bold text-[#2C1810] uppercase tracking-wider">Ringkasan Menu</span>
                    </div>
                    <ul class="pr-2 mb-4 space-y-3 overflow-y-auto max-h-40">
                        <template x-for="item in cart" :key="item.id">
                            <li class="flex items-start justify-between text-sm group">
                                <div class="flex gap-2">
                                    <span class="font-bold text-[#2C1810] bg-[#F9F5F0] px-2 py-0.5 rounded text-xs border border-[#E5DACE]" x-text="item.qty + 'x'"></span>
                                    <span class="text-[#4A3B32] font-medium leading-tight" x-text="item.nama"></span>
                                </div>
                                <span class="font-bold text-[#2C1810] whitespace-nowrap" x-text="rupiah(item.harga * item.qty)"></span>
                            </li>
                        </template>
                    </ul>
                    {{-- Promo --}}
                    <div class="bg-[#F9F5F0] p-3 rounded-lg border border-dashed border-[#C69C6D]">
                        <label class="flex items-center gap-2 text-sm font-bold text-[#2C1810] mb-2"><i class="fa-solid fa-ticket text-[#C69C6D]"></i> Kode Promo</label>
                        <select x-model="selectedPromoId" class="w-full p-2 text-sm border border-[#E5DACE] rounded-lg bg-white focus:ring-2 focus:ring-[#C69C6D] outline-none">
                            <option value="">-- Pilih Promo Tersedia --</option>
                            @foreach($promos as $promo)
                                <option value="{{ $promo->id }}">{{ $promo->judul }} ({{ $promo->tipe_diskon == 'persen' ? $promo->nilai_diskon . '%' : 'Rp ' . number_format($promo->nilai_diskon, 0,',','.') }})</option>
                            @endforeach
                        </select>
                        <div x-show="discountAmount > 0" class="flex justify-between p-2 mt-2 text-sm font-bold text-green-700 rounded bg-green-50">
                            <span>Diskon:</span><span>- <span x-text="rupiah(discountAmount)"></span></span>
                        </div>
                    </div>
                    <div class="flex justify-between items-center mt-4 pt-3 border-t border-[#E5DACE]">
                        <span class="text-[#7A6B63] font-medium">Total Akhir</span>
                        <span class="text-xl font-black text-[#2C1810]" x-text="rupiah(grandTotal)"></span>
                    </div>
                </div>

                {{-- Form Fields --}}
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-[#7A6B63] uppercase tracking-wider mb-1">Pilih Cabang</label>
                        <select x-model="customer.cabang" class="block w-full border-[#E5DACE] rounded-xl shadow-sm focus:border-[#C69C6D] focus:ring-[#C69C6D] py-3 bg-white text-sm text-[#2C1810]">
                            <option value="">-- Pilih Cabang --</option>
                            @foreach(\App\Models\Lokasi::all() as $cabang)
                                <option value="{{ $cabang->nama_cabang }}">{{ $cabang->nama_cabang }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#7A6B63] uppercase tracking-wider mb-1">Nama Anda</label>
                        <input type="text" x-model="customer.nama" class="block w-full border-[#E5DACE] rounded-xl shadow-sm focus:border-[#C69C6D] focus:ring-[#C69C6D] py-3 bg-white text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#7A6B63] uppercase tracking-wider mb-2">Metode Pengiriman</label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="cursor-pointer">
                                <input type="radio" x-model="customer.metode" value="ambil" class="hidden peer">
                                <div class="flex flex-col items-center justify-center p-3 border-2 rounded-xl peer-checked:bg-[#2C1810] peer-checked:text-white peer-checked:border-[#2C1810] bg-white border-[#E5DACE] text-[#7A6B63] transition hover:border-[#C69C6D]">
                                    <i class="mb-1 fa-solid fa-bag-shopping"></i><span class="text-xs font-bold">Ambil Sendiri</span>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" x-model="customer.metode" value="antar" class="hidden peer">
                                <div class="flex flex-col items-center justify-center p-3 border-2 rounded-xl peer-checked:bg-[#2C1810] peer-checked:text-white peer-checked:border-[#2C1810] bg-white border-[#E5DACE] text-[#7A6B63] transition hover:border-[#C69C6D]">
                                    <i class="mb-1 fa-solid fa-motorcycle"></i><span class="text-xs font-bold">Delivery</span>
                                </div>
                            </label>
                        </div>
                    </div>
                    <div x-show="customer.metode == 'antar'" x-transition>
                        <label class="block text-xs font-bold text-[#7A6B63] uppercase tracking-wider mb-1">Alamat Lengkap</label>
                        <textarea x-model="customer.alamat" rows="2" class="block w-full border-[#E5DACE] rounded-xl shadow-sm focus:border-[#C69C6D] focus:ring-[#C69C6D] py-3 bg-white text-sm"></textarea>
                        <button type="button" @click="getLocation()" class="mt-2 text-xs font-bold text-[#C69C6D] hover:text-[#2C1810] flex items-center gap-1"><i class="fa-solid fa-crosshairs" :class="{'animate-spin': loadingLokasi}"></i> Ambil Lokasi Saya (GPS)</button>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#7A6B63] uppercase tracking-wider mb-2">Pembayaran</label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="cursor-pointer">
                                <input type="radio" x-model="customer.pembayaran" value="tunai" class="hidden peer">
                                <div class="flex items-center justify-center p-3 border rounded-xl peer-checked:bg-[#C69C6D] peer-checked:text-white peer-checked:border-[#C69C6D] bg-white border-[#E5DACE] text-[#7A6B63] font-bold text-sm"><i class="mr-2 fa-solid fa-money-bill-wave"></i> Tunai</div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" x-model="customer.pembayaran" value="qris" class="hidden peer">
                                <div class="flex items-center justify-center p-3 border rounded-xl peer-checked:bg-[#C69C6D] peer-checked:text-white peer-checked:border-[#C69C6D] bg-white border-[#E5DACE] text-[#7A6B63] font-bold text-sm"><i class="mr-2 fa-solid fa-qrcode"></i> QRIS</div>
                            </label>
                        </div>
                        <div x-show="customer.pembayaran == 'qris'" x-transition class="mt-3 p-4 bg-white border-2 border-dashed border-[#C69C6D] rounded-xl text-center">
                            @if(!empty($setting->qris_image))
                                <p class="text-xs font-bold text-[#2C1810] mb-2">Scan QRIS:</p>
                                <img src="{{ asset('storage/' . $setting->qris_image) }}" class="object-contain w-32 h-32 p-1 mx-auto border rounded">
                            @else
                                <div class="py-4 text-xs font-bold text-gray-500">QRIS Belum Tersedia</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-4 bg-white border-t border-[#E5DACE] flex items-center justify-end gap-3 sticky bottom-0">
                <button @click="showCheckoutModal = false" class="px-5 py-2.5 font-bold text-[#7A6B63] hover:text-[#2C1810] text-sm">Batal</button>
                <button @click="processCheckout()" class="flex items-center gap-2 px-6 py-2.5 font-bold text-white bg-[#25D366] hover:bg-[#20bd5a] rounded-xl shadow-lg hover:-translate-y-1 transition text-sm">
                    <i class="text-lg fa-brands fa-whatsapp"></i><span>Pesan Sekarang</span>
                </button>
            </div>
        </div>
    </div>

    {{-- TOAST --}}
    <div x-show="showNotif" style="display: none;" 
         x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-10 scale-90" x-transition:enter-end="opacity-100 translate-y-0 scale-100" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 translate-y-0 scale-100" x-transition:leave-end="opacity-0 translate-y-10 scale-90"
         class="fixed bottom-28 right-5 z-50 flex items-center gap-4 px-6 py-4 bg-[#2C1810] text-white rounded-2xl shadow-2xl border border-[#C69C6D]">
        <div class="flex items-center justify-center w-8 h-8 bg-[#C69C6D] rounded-full text-[#2C1810]"><i class="fa-solid fa-check"></i></div>
        <div><h4 class="font-bold text-[#C69C6D]">Berhasil!</h4><p class="text-xs text-gray-300">Menu ditambahkan.</p></div>
    </div>

</div>

<script>
function menuApp() {
    return {
        cart: JSON.parse(localStorage.getItem('keranjang_martabak')) || [],
        availablePromos: JSON.parse(document.getElementById('promo-data').value),
        
        showNotif: false,
        showCartDetail: false,
        showCheckoutModal: false,
        loadingLokasi: false,
        selectedPromoId: '',
        
        customer: { nama: '', metode: 'ambil', alamat: '', cabang: '', maps_link: '', pembayaran: 'tunai' },

        // Quick Add untuk Menu Tanpa Varian
        addToCart(id, nama, harga, foto) {
            let existingItem = this.cart.find(i => i.id === id);
            if (existingItem) {
                existingItem.qty++;
            } else {
                this.cart.push({
                    id: id,
                    nama: nama,
                    harga: harga,
                    foto: foto,
                    qty: 1
                });
            }
            this.saveToStorage();
            this.showNotif = true;
            setTimeout(() => this.showNotif = false, 2000);
        },

        get subTotal() { return this.cart.reduce((a, b) => a + (b.harga * b.qty), 0); },
        get discountAmount() {
            if (!this.selectedPromoId) return 0;
            const promo = this.availablePromos.find(p => p.id == this.selectedPromoId);
            if (!promo) return 0;
            if (this.subTotal < promo.minimal_belanja) return 0;
            return promo.tipe_diskon === 'persen' ? Math.round(this.subTotal * (promo.nilai_diskon / 100)) : parseInt(promo.nilai_diskon);
        },
        get grandTotal() { let total = this.subTotal - this.discountAmount; return total < 0 ? 0 : total; },

        saveToStorage() { localStorage.setItem('keranjang_martabak', JSON.stringify(this.cart)); },
        
        updateQty(index, action) {
            if (action === 'tambah') { this.cart[index].qty++; } 
            else { if (this.cart[index].qty > 1) { this.cart[index].qty--; } else { this.cart.splice(index, 1); } }
            this.saveToStorage();
        },

        rupiah(angka) { return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(angka); },

        getLocation() {
            if (!navigator.geolocation) { alert("Browser tidak mendukung GPS."); return; }
            this.loadingLokasi = true;
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    const lat = pos.coords.latitude;
                    const long = pos.coords.longitude;
                    this.customer.maps_link = `https://www.google.com/maps?q=${lat},${long}`;
                    if(!this.customer.alamat) this.customer.alamat = "Lokasi GPS Terdeteksi";
                    this.loadingLokasi = false;
                    alert("✅ Lokasi ditemukan!");
                },
                (err) => { this.loadingLokasi = false; alert("❌ Gagal ambil lokasi."); }
            );
        },

        processCheckout() {
            if(!this.customer.nama || !this.customer.cabang) { alert('Lengkapi Nama & Cabang!'); return; }
            if(this.customer.metode == 'antar' && !this.customer.alamat) { alert('Alamat wajib diisi!'); return; }

            let nomorWA = '{{ $setting->whatsapp_number ?? "6281545987214" }}';
            let pesan = `Halo Martabak Muri (%2A${this.customer.cabang}%2A),%0A`;
            pesan += `Saya *${this.customer.nama}* mau pesan:%0A%0A`;
            
            this.cart.forEach(item => { pesan += `- ${item.nama} (${item.qty}x) : ${this.rupiah(item.harga * item.qty)}%0A`; });

            pesan += `%0A--------------------------------%0A`;
            pesan += `Subtotal: ${this.rupiah(this.subTotal)}%0A`;
            
            if (this.discountAmount > 0) {
                const promo = this.availablePromos.find(p => p.id == this.selectedPromoId);
                pesan += `Promo (${promo.judul}): - ${this.rupiah(this.discountAmount)}%0A`;
            }

            pesan += `*TOTAL BAYAR: ${this.rupiah(this.grandTotal)}*%0A`;
            pesan += `--------------------------------%0A`;

            let statusBayar = this.customer.pembayaran == 'qris' ? 'QRIS / Transfer' : 'Tunai (Cash)';
            pesan += `%0A💰 *Metode:* ${statusBayar}`;
            if(this.customer.pembayaran == 'qris'){ pesan += `%0A_(Bukti bayar terlampir)_`; }
            
            if(this.customer.metode == 'antar') {
                pesan += `%0A%0A🚚 *Kirim ke:* ${this.customer.alamat}`;
                if(this.customer.maps_link) pesan += `%0A📍 Maps: ${this.customer.maps_link}`;
                pesan += `%0A(Mohon info ongkirnya)`;
            } else { pesan += `%0A%0A(Saya ambil sendiri)`; }

            window.open(`https://wa.me/${6281545987214}?text=${pesan}`, '_blank');
            localStorage.removeItem('keranjang_martabak');
            this.showCheckoutModal = false;
            this.cart = [];
        }
    }
}
</script>
@endsection