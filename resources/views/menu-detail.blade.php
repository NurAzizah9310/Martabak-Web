@extends('layouts.public')
@section('title', $menu->nama_menu)

@section('content')
    {{-- SIMPAN DATA PROMO UNTUK JS --}}
    <input type="hidden" id="promo-data" value="{{ json_encode($promos ?? []) }}">

    <div class="min-h-screen pb-32 bg-[#F9F5F0]" x-data="detailCartApp({{ $menu->variants->count() > 0 ? 'true' : 'false' }})">
        
        {{-- ================= HEADER BACKGROUND DECORATION ================= --}}
        <div class="absolute top-0 left-0 w-full h-64 bg-gradient-to-b from-[#E5DACE] to-[#F9F5F0] -z-0"></div>

        <div class="relative z-10 max-w-6xl px-4 pt-8 mx-auto sm:px-6 lg:px-8"> 
            
            {{-- ================= BREADCRUMB ================= --}}
            <nav class="flex mb-6" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('menu') }}" class="inline-flex items-center text-sm font-bold text-[#7A6B63] hover:text-[#2C1810] transition">
                            <i class="mr-2 fa-solid fa-arrow-left"></i>
                            Kembali ke Menu
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fa-solid fa-chevron-right text-[#C69C6D] mx-2 text-xs"></i>
                            <span class="text-sm font-medium text-[#C69C6D]">{{ $menu->nama_menu }}</span>
                        </div>
                    </li>
                </ol>
            </nav>

            {{-- ================= MAIN CARD ================= --}}
            <div class="bg-white rounded-3xl shadow-xl border border-[#E5DACE]/60 overflow-hidden">
                <div class="grid grid-cols-1 lg:grid-cols-12">
                    
                    {{-- KOLOM KIRI: GALERI FOTO --}}
                    <div class="lg:col-span-5 bg-[#FDFBF9] p-6 border-b lg:border-b-0 lg:border-r border-[#E5DACE]/60 flex flex-col justify-center">
                        <div x-data="{ 
                                activeImage: '{{ asset('storage/' . $menu->gambar) }}',
                                images: [
                                    '{{ asset('storage/' . $menu->gambar) }}',
                                    @foreach($menu->images as $img) 
                                        '{{ asset('storage/' . $img->image_path) }}', 
                                    @endforeach
                                ]
                             }" class="w-full">
                            
                            {{-- Foto Utama --}}
                            <div class="relative w-full aspect-square overflow-hidden rounded-2xl border border-[#E5DACE] bg-white shadow-sm mb-4 group">
                                <img :src="activeImage" 
                                     class="object-cover w-full h-full transition duration-500 group-hover:scale-110" 
                                     alt="{{ $menu->nama_menu }}">
                                
                                {{-- Badge Kategori --}}
                                <div class="absolute top-3 left-3 bg-[#2C1810] text-[#C69C6D] text-[10px] font-bold px-3 py-1 rounded-full shadow-lg uppercase tracking-wider">
                                    {{ ucfirst($menu->kategori) }}
                                </div>
                            </div>

                            {{-- Thumbnail Gallery --}}
                            @if($menu->images->count() > 0)
                                <div class="flex gap-2 pb-2 overflow-x-auto scrollbar-hide">
                                    <template x-for="img in images">
                                        <button @click="activeImage = img" 
                                                class="relative flex-shrink-0 w-16 h-16 overflow-hidden transition-all duration-300 border-2 rounded-lg"
                                                :class="activeImage === img ? 'border-[#C69C6D] ring-2 ring-[#C69C6D]/30 scale-95' : 'border-transparent opacity-60 hover:opacity-100 hover:border-[#E5DACE]'">
                                            <img :src="img" class="object-cover w-full h-full">
                                        </button>
                                    </template>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- KOLOM KANAN: DETAIL INFO & ORDER --}}
                    <div class="flex flex-col p-6 lg:col-span-7 lg:p-8">
                        
                        <div class="mb-4">
                            <h1 class="text-2xl lg:text-3xl font-black text-[#2C1810] mb-2 leading-tight font-serif">
                                {{ $menu->nama_menu }}
                            </h1>
                            
                            {{-- Estimasi Waktu (Rating Dihapus) --}}
                            <div class="flex items-center gap-4 text-xs font-bold text-[#7A6B63] mb-4">
                                <span class="bg-[#F9F5F0] px-2 py-1 rounded border border-[#E5DACE]">
                                    <i class="fa-solid fa-clock text-[#C69C6D] mr-1"></i> Estimasi 15-20 Menit
                                </span>
                            </div>
                            
                            <p class="text-[#7A6B63] leading-relaxed text-sm">
                                {{ $menu->deskripsi }}
                            </p>
                        </div>

                        <hr class="border-dashed border-[#E5DACE] my-4">

                        {{-- AREA PEMILIHAN VARIAN & HARGA --}}
                        <div class="mt-auto" x-data="{ basePrice: {{ $menu->harga }} }">
                            
                            @if($menu->variants->count() > 0)
                                <div class="mb-6">
                                    <label class="block mb-3 text-xs font-extrabold text-[#2C1810] uppercase tracking-widest">
                                        <i class="fa-solid fa-layer-group mr-1 text-[#C69C6D]"></i> Pilih Varian
                                    </label>
                                    
                                    {{-- Grid Card Varian Compact --}}
                                    <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                                        @foreach($menu->variants as $v)
                                            <label class="relative cursor-pointer group">
                                                <input type="radio" name="variant" x-model="selectedVariant" 
                                                       value="{{ $v->id }}|{{ $v->nama_varian }}|{{ $v->harga }}" class="hidden peer">
                                                
                                                <div class="flex items-center justify-between px-3 py-2.5 border rounded-xl transition-all duration-300
                                                            peer-checked:border-[#C69C6D] peer-checked:bg-[#FDF8F3]
                                                            border-[#E5DACE] hover:border-[#C69C6D] bg-white">
                                                    
                                                    <div>
                                                        <span class="block text-sm font-bold text-[#2C1810] group-hover:text-[#C69C6D] transition">{{ $v->nama_varian }}</span>
                                                        <span class="block text-xs font-medium text-[#7A6B63]">
                                                            Rp {{ number_format($v->harga, 0, ',', '.') }}
                                                        </span>
                                                    </div>

                                                    {{-- Radio Custom Icon --}}
                                                    <div class="w-4 h-4 rounded-full border flex items-center justify-center transition-colors
                                                                peer-checked:border-[#C69C6D] peer-checked:bg-[#C69C6D] border-[#E5DACE] text-white">
                                                        <i class="fa-solid fa-check text-[8px] transform scale-0 peer-checked:scale-100 transition-transform"></i>
                                                    </div>
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            {{-- ACTION BOX COMPACT --}}
                            <div class="bg-[#2C1810] rounded-2xl p-4 text-white shadow-lg flex flex-col sm:flex-row items-center justify-between gap-4">
                                
                                {{-- Harga --}}
                                <div class="text-center sm:text-left">
                                    <span class="block text-[#E5DACE] text-[10px] font-bold uppercase tracking-wider mb-1">Total Harga Menu</span>
                                    <div class="text-2xl font-black text-[#C69C6D] leading-none"
                                         x-text="selectedVariant ? 'Rp ' + new Intl.NumberFormat('id-ID').format(selectedVariant.split('|')[2]) : 'Rp {{ number_format($menu->harga, 0, ',', '.') }}'">
                                    </div>
                                </div>

                                {{-- Tombol --}}
                                <button @click="addToCartWithVariant({{ $menu->id }}, '{{ $menu->nama_menu }}', {{ $menu->harga }}, '{{ $menu->gambar }}')"
                                        class="w-full sm:w-auto px-6 py-3 bg-[#C69C6D] hover:bg-white hover:text-[#2C1810] text-[#2C1810] text-sm font-black rounded-xl transition-all duration-300 shadow-lg flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-cart-plus"></i>
                                    <span>TAMBAH PESANAN</span>
                                </button>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ================= FLOATING CART BAR (GLASSMORPHISM) ================= --}}
        <div x-show="cart.length > 0" style="display: none;" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             class="fixed bottom-0 left-0 right-0 z-40 px-4 pt-2 pb-4">
            
            <div class="max-w-4xl mx-auto bg-[#2C1810]/95 backdrop-blur-md border border-[#C69C6D]/30 rounded-3xl shadow-[0_-8px_30px_rgba(44,24,16,0.3)] p-4 text-white">
                <div class="flex items-center justify-between">
                    {{-- Info Total --}}
                    <div @click="showCartDetail = !showCartDetail" class="flex flex-col pl-2 cursor-pointer group">
                        <div class="flex items-center gap-2 text-[#E5DACE] text-xs font-bold uppercase tracking-wider">
                            <span x-text="cart.length + ' Item'"></span>
                            <i class="fa-solid fa-chevron-up text-[10px] transition-transform duration-300" :class="{'rotate-180': showCartDetail}"></i>
                        </div>
                        <span class="text-xl font-black text-white group-hover:text-[#C69C6D] transition" x-text="rupiah(grandTotal)"></span>
                    </div>

                    {{-- Tombol Lanjut --}}
                    <button @click="showCheckoutModal = true" 
                            class="flex items-center gap-3 px-6 py-2.5 bg-gradient-to-r from-[#C69C6D] to-[#B08658] text-[#2C1810] font-bold rounded-2xl shadow-lg hover:shadow-[#C69C6D]/50 hover:scale-105 transition-all duration-300 text-sm">
                        <span>Checkout</span>
                        <div class="flex items-center justify-center w-5 h-5 rounded-full bg-[#2C1810]">
                            <i class="fa-solid fa-arrow-right text-[#C69C6D] text-[10px]"></i>
                        </div>
                    </button>
                </div>

                {{-- Detail Item Slide Up --}}
                <div x-show="showCartDetail" style="display: none;" class="pt-4 mt-4 overflow-y-auto border-t border-white/10 max-h-60 custom-scrollbar">
                    <template x-for="(item, index) in cart" :key="index">
                        <div class="flex items-center justify-between p-3 mb-3 transition bg-white/5 rounded-xl hover:bg-white/10">
                            <div class="flex items-center gap-3">
                                <div class="flex-shrink-0 w-10 h-10 overflow-hidden bg-white rounded-lg">
                                    <template x-if="item.foto">
                                        <img :src="'/storage/'+item.foto" class="object-cover w-full h-full">
                                    </template>
                                    <template x-if="!item.foto">
                                        <div class="w-full h-full flex items-center justify-center text-[#2C1810] text-xs">
                                            <i class="fa-solid fa-utensils"></i>
                                        </div>
                                    </template>
                                </div>
                                <div>
                                    <h4 class="font-bold text-sm text-[#E5DACE]" x-text="item.nama"></h4>
                                    <div class="text-xs text-[#C69C6D]"><span x-text="rupiah(item.harga)"></span></div>
                                </div>
                            </div>
                            
                            {{-- Qty Control --}}
                            <div class="flex items-center bg-[#2C1810] rounded-lg border border-[#C69C6D]/30 p-1">
                                <button @click="updateQty(index, 'kurang')" class="w-6 h-6 flex items-center justify-center text-[#C69C6D] hover:bg-[#C69C6D] hover:text-[#2C1810] rounded transition">
                                    <i class="fa-solid fa-minus text-[10px]"></i>
                                </button>
                                <span x-text="item.qty" class="w-8 text-xs font-bold text-center"></span>
                                <button @click="updateQty(index, 'tambah')" class="w-6 h-6 flex items-center justify-center text-[#C69C6D] hover:bg-[#C69C6D] hover:text-[#2C1810] rounded transition">
                                    <i class="fa-solid fa-plus text-[10px]"></i>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        {{-- ================= MODAL CHECKOUT ================= --}}
        <div x-show="showCheckoutModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-[#2C1810]/90 backdrop-blur-sm p-4">
            <div class="bg-[#F9F5F0] w-full max-w-lg rounded-3xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
                
                {{-- Header Modal --}}
                <div class="bg-white p-5 border-b border-[#E5DACE] flex items-center justify-between sticky top-0 z-10">
                    <div>
                        <h3 class="text-lg font-black text-[#2C1810]">Konfirmasi Pesanan</h3>
                        <p class="text-[10px] text-[#7A6B63]">Lengkapi data untuk memesan via WhatsApp</p>
                    </div>
                    <button @click="showCheckoutModal = false" class="w-8 h-8 rounded-full bg-[#F9F5F0] text-[#2C1810] hover:bg-red-100 hover:text-red-600 transition flex items-center justify-center">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                {{-- Scrollable Content --}}
                <div class="p-6 overflow-y-auto custom-scrollbar">
                    
                    {{-- Summary Box --}}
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

                        {{-- Promo Section --}}
                        <div class="bg-[#F9F5F0] p-3 rounded-lg border border-dashed border-[#C69C6D]">
                            <label class="flex items-center gap-2 text-sm font-bold text-[#2C1810] mb-2">
                                <i class="fa-solid fa-ticket text-[#C69C6D]"></i> Kode Promo
                            </label>
                            <select x-model="selectedPromoId" class="w-full p-2 text-sm border border-[#E5DACE] rounded-lg bg-white focus:ring-2 focus:ring-[#C69C6D] focus:border-[#C69C6D] outline-none transition">
                                <option value="">-- Pilih Promo Tersedia --</option>
                                @foreach($promos as $promo)
                                    <option value="{{ $promo->id }}">
                                        {{ $promo->judul }} (Hemat {{ $promo->tipe_diskon == 'persen' ? $promo->nilai_diskon . '%' : 'Rp ' . number_format($promo->nilai_diskon, 0,',','.') }})
                                    </option>
                                @endforeach
                            </select>
                            <div x-show="discountAmount > 0" class="flex justify-between p-2 mt-2 text-sm font-bold text-green-700 rounded bg-green-50">
                                <span><i class="mr-1 fa-solid fa-check-circle"></i> Diskon:</span>
                                <span>- <span x-text="rupiah(discountAmount)"></span></span>
                            </div>
                        </div>

                        <div class="flex justify-between items-center mt-4 pt-3 border-t border-[#E5DACE]">
                            <span class="text-[#7A6B63] font-medium">Total Akhir</span>
                            <span class="text-xl font-black text-[#2C1810]" x-text="rupiah(grandTotal)"></span>
                        </div>
                    </div>
                    
                    {{-- Form Data --}}
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-[#7A6B63] uppercase tracking-wider mb-1">Pilih Cabang</label>
                            <div class="relative">
                                <i class="fa-solid fa-store absolute left-3 top-3.5 text-[#C69C6D]"></i>
                                <select x-model="customer.cabang" class="block w-full pl-10 pr-3 py-3 border-[#E5DACE] rounded-xl shadow-sm focus:border-[#C69C6D] focus:ring focus:ring-[#C69C6D] focus:ring-opacity-50 bg-white font-medium text-[#2C1810] text-sm">
                                    <option value="">-- Pilih Cabang Martabak Muri --</option>
                                    @foreach(\App\Models\Lokasi::all() as $cabang)
                                        <option value="{{ $cabang->nama_cabang }}">{{ $cabang->nama_cabang }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-[#7A6B63] uppercase tracking-wider mb-1">Nama Anda</label>
                            <div class="relative">
                                <i class="fa-solid fa-user absolute left-3 top-3.5 text-[#C69C6D]"></i>
                                <input type="text" x-model="customer.nama" placeholder="Contoh: Budi Santoso" class="block w-full pl-10 pr-3 py-3 border-[#E5DACE] rounded-xl shadow-sm focus:border-[#C69C6D] focus:ring focus:ring-[#C69C6D] focus:ring-opacity-50 bg-white font-medium text-sm">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-[#7A6B63] uppercase tracking-wider mb-2">Metode Pengiriman</label>
                            <div class="grid grid-cols-2 gap-3">
                                <label class="cursor-pointer">
                                    <input type="radio" x-model="customer.metode" value="ambil" class="hidden peer">
                                    <div class="flex flex-col items-center justify-center p-3 border-2 rounded-xl transition-all duration-300 peer-checked:border-[#2C1810] peer-checked:bg-[#2C1810] peer-checked:text-white bg-white border-[#E5DACE] text-[#7A6B63] hover:border-[#C69C6D]">
                                        <i class="mb-1 text-base fa-solid fa-bag-shopping"></i>
                                        <span class="text-xs font-bold">Ambil Sendiri</span>
                                    </div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" x-model="customer.metode" value="antar" class="hidden peer">
                                    <div class="flex flex-col items-center justify-center p-3 border-2 rounded-xl transition-all duration-300 peer-checked:border-[#2C1810] peer-checked:bg-[#2C1810] peer-checked:text-white bg-white border-[#E5DACE] text-[#7A6B63] hover:border-[#C69C6D]">
                                        <i class="mb-1 text-base fa-solid fa-motorcycle"></i>
                                        <span class="text-xs font-bold">Delivery</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div x-show="customer.metode == 'antar'" x-transition>
                            <label class="block text-xs font-bold text-[#7A6B63] uppercase tracking-wider mb-1">Alamat Lengkap</label>
                            <div class="relative">
                                <i class="fa-solid fa-map-location-dot absolute left-3 top-3.5 text-[#C69C6D]"></i>
                                <textarea x-model="customer.alamat" rows="2" placeholder="Jalan, Nomor Rumah, Patokan..." class="block w-full pl-10 pr-3 py-3 border-[#E5DACE] rounded-xl shadow-sm focus:border-[#C69C6D] focus:ring focus:ring-[#C69C6D] focus:ring-opacity-50 bg-white font-medium text-sm"></textarea>
                            </div>
                            <button type="button" @click="getLocation()" class="mt-2 flex items-center gap-1 text-xs font-bold text-[#C69C6D] hover:text-[#2C1810] transition">
                                <i class="fa-solid fa-crosshairs" :class="{'animate-spin': loadingLokasi}"></i>
                                <span>Ambil Lokasi Saya (GPS)</span>
                            </button>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-[#7A6B63] uppercase tracking-wider mb-2">Pembayaran</label>
                            <div class="grid grid-cols-2 gap-3">
                                <label class="cursor-pointer">
                                    <input type="radio" x-model="customer.pembayaran" value="tunai" class="hidden peer">
                                    <div class="flex items-center justify-center p-3 border rounded-xl peer-checked:bg-[#C69C6D] peer-checked:text-white peer-checked:border-[#C69C6D] bg-white border-[#E5DACE] text-[#7A6B63] font-bold text-sm transition">
                                        <i class="mr-2 fa-solid fa-money-bill-wave"></i> Tunai
                                    </div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" x-model="customer.pembayaran" value="qris" class="hidden peer">
                                    <div class="flex items-center justify-center p-3 border rounded-xl peer-checked:bg-[#C69C6D] peer-checked:text-white peer-checked:border-[#C69C6D] bg-white border-[#E5DACE] text-[#7A6B63] font-bold text-sm transition">
                                        <i class="mr-2 fa-solid fa-qrcode"></i> QRIS
                                    </div>
                                </label>
                            </div>
                            
                            {{-- QRIS BOX --}}
                            <div x-show="customer.pembayaran == 'qris'" x-transition class="mt-3 p-4 bg-white border-2 border-dashed border-[#C69C6D] rounded-xl text-center">
                                @if(!empty($setting->qris_image))
                                    <p class="text-xs font-bold text-[#2C1810] mb-2">Scan QRIS Berikut:</p>
                                    <img src="{{ asset('storage/' . $setting->qris_image) }}" class="object-contain w-40 h-40 p-1 mx-auto border rounded shadow-sm">
                                    <p class="text-[10px] text-gray-500 mt-2">*Lampirkan bukti bayar di WhatsApp nanti</p>
                                @else
                                    <div class="flex flex-col items-center justify-center py-4">
                                        <i class="mb-2 text-3xl text-gray-300 fa-regular fa-image"></i>
                                        <span class="text-xs font-bold text-gray-500">QRIS Belum Tersedia</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Footer Modal --}}
                <div class="p-4 bg-white border-t border-[#E5DACE] flex items-center justify-end gap-3 sticky bottom-0">
                    <button @click="showCheckoutModal = false" class="px-5 py-2.5 font-bold text-[#7A6B63] hover:text-[#2C1810] transition text-sm">
                        Batal
                    </button>
                    <button @click="processCheckout()" class="flex items-center gap-2 px-6 py-2.5 font-bold text-white bg-[#25D366] hover:bg-[#20bd5a] rounded-xl shadow-lg hover:shadow-green-200 hover:-translate-y-1 transition-all duration-300 text-sm">
                        <i class="text-lg fa-brands fa-whatsapp"></i>
                        <span>Pesan Sekarang</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- ================= TOAST NOTIFICATION ================= --}}
        <div x-show="showNotif" style="display: none;" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-10 scale-90"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 translate-y-10 scale-90"
             class="fixed bottom-28 right-5 z-50 flex items-center gap-4 px-6 py-4 bg-[#2C1810] text-white rounded-2xl shadow-2xl border border-[#C69C6D]">
            
            <div class="flex items-center justify-center w-10 h-10 bg-[#C69C6D] rounded-full text-[#2C1810]">
                <i class="text-lg fa-solid fa-check"></i>
            </div>
            <div>
                <h4 class="font-bold text-[#C69C6D]">Berhasil Masuk Keranjang!</h4>
                <p class="text-xs text-gray-300">Siap untuk dipesan.</p>
            </div>
        </div>

    </div>

    <script>
    function detailCartApp(punyaVarian) {
        return {
            cart: JSON.parse(localStorage.getItem('keranjang_martabak')) || [],
            availablePromos: JSON.parse(document.getElementById('promo-data').value),
            
            showNotif: false,
            showCartDetail: false,
            showCheckoutModal: false,
            loadingLokasi: false,
            
            selectedVariant: null, 
            selectedPromoId: '',
            
            customer: { nama: '', metode: 'ambil', alamat: '', cabang: '', maps_link: '', pembayaran: 'tunai' },

            addToCartWithVariant(id, nama, hargaDefault, foto) {
                if (punyaVarian && !this.selectedVariant) { 
                    alert('Harap pilih varian rasa/ukuran dulu kak!'); 
                    return; 
                }

                let finalId = id;
                let finalNama = nama;
                let finalHarga = hargaDefault;

                if (this.selectedVariant) {
                    let parts = this.selectedVariant.split('|');
                    finalId = id + '-' + parts[0]; 
                    finalNama = nama + ' (' + parts[1] + ')';
                    finalHarga = parseInt(parts[2]);
                }

                let existingItem = this.cart.find(i => i.id === finalId);
                if (existingItem) {
                    existingItem.qty++;
                } else {
                    this.cart.push({
                        id: finalId,
                        nama: finalNama,
                        harga: finalHarga,
                        foto: foto,
                        qty: 1
                    });
                }
                this.saveToStorage();
                this.showNotif = true;
                setTimeout(() => this.showNotif = false, 3000);
            },

            get subTotal() { return this.cart.reduce((a, b) => a + (b.harga * b.qty), 0); },

            get discountAmount() {
                if (!this.selectedPromoId) return 0;
                const promo = this.availablePromos.find(p => p.id == this.selectedPromoId);
                if (!promo) return 0;
                if (this.subTotal < promo.minimal_belanja) return 0;

                if (promo.tipe_diskon === 'persen') {
                    return Math.round(this.subTotal * (promo.nilai_diskon / 100));
                } else {
                    return parseInt(promo.nilai_diskon);
                }
            },

            get grandTotal() {
                let total = this.subTotal - this.discountAmount;
                return total < 0 ? 0 : total;
            },

            saveToStorage() { localStorage.setItem('keranjang_martabak', JSON.stringify(this.cart)); },
            
            updateQty(index, action) {
                if (action === 'tambah') { this.cart[index].qty++; } 
                else {
                    if (this.cart[index].qty > 1) { this.cart[index].qty--; } 
                    else { this.cart.splice(index, 1); }
                }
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
                } else {
                    pesan += `%0A%0A(Saya ambil sendiri)`;
                }

                window.open(`https://wa.me/${nomorWA}?text=${pesan}`, '_blank');
                localStorage.removeItem('keranjang_martabak');
                this.showCheckoutModal = false;
                this.cart = [];
            }
        }
    }
    </script>
@endsection