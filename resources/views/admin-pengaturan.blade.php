<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <h2 class="text-xl font-bold leading-tight text-[#2C1810] flex items-center gap-2">
                <i class="fa-solid fa-gears text-[#2C1810]"></i>
                {{ __('Pengaturan Website') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12 bg-[#F9F5F0] min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            {{-- NOTIFIKASI SUKSES --}}
            @if(session('success'))
                <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show" x-transition class="flex items-center justify-between p-4 mb-6 text-white bg-green-600 shadow-lg rounded-xl">
                    <div class="flex items-center gap-3">
                        <i class="text-xl fa-solid fa-circle-check"></i>
                        <span class="font-bold">{{ session('success') }}</span>
                    </div>
                    <button @click="show = false" class="text-white hover:text-green-200"><i class="fa-solid fa-xmark"></i></button>
                </div>
            @endif

            {{-- ERROR LIST --}}
            @if ($errors->any())
                <div class="p-4 mb-6 text-red-700 border-l-4 border-red-500 rounded-r-lg bg-red-50">
                    <strong class="block mb-1 font-bold">Periksa kembali inputan:</strong>
                    <ul class="pl-5 text-sm list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white border-t-4 border[#C69C6D] p-8 shadow-xl rounded-[2rem] border border[#E5DACE]">
                
                <form action="{{ route('admin.pengaturan.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT') 

                    {{-- 1. BANNER UTAMA (HERO SECTION) --}}
                    <div class="mb-10">
                        <h3 class="flex items-center gap-2 mb-6 text-lg font-black text-[#2C1810] border-b border-[#E5DACE] pb-2">
                            <i class="fa-solid fa-image text-[#C69C6D]"></i> Banner Utama (Beranda)
                        </h3>

                        <div class="grid items-start grid-cols-1 gap-6 md:grid-cols-2">
                            <div>
                                <label class="block mb-2 text-xs font-bold text-[#7A6B63] uppercase">Upload Banner Baru</label>
                                <div class="relative border-2 border-dashed border-[#E5DACE] rounded-xl p-6 text-center hover:border-[#C69C6D] transition bg-[#F9F5F0]">
                                    <input type="file" name="banner_image" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="image/*">
                                    <div class="text-[#7A6B63]">
                                        <i class="fa-solid fa-cloud-arrow-up text-3xl mb-2 text-[#C69C6D]"></i>
                                        <p class="text-sm font-bold">Pilih Banner Baru</p>
                                        <p class="mt-1 text-xs">Rekomendasi 16:9 (Max 5MB)</p>
                                    </div>
                                </div>
                                @error('banner_image') <span class="block mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>

                            <div class="p-4 border border-[#E5DACE] rounded-xl bg-[#F9F5F0] text-center">
                                <p class="mb-3 text-xs font-bold text-[#7A6B63] uppercase">Preview Banner Saat Ini</p>
                                @if(isset($setting->banner_image) && $setting->banner_image)
                                    <img src="{{ asset('storage/' . $setting->banner_image) }}" alt="Banner" class="object-cover w-full h-auto border border-white rounded shadow-sm">
                                @else
                                    <div class="flex flex-col items-center justify-center h-32 text-[#9D887A]">
                                        <i class="mb-2 text-3xl fa-solid fa-ban"></i>
                                        <span class="text-xs">Tidak ada banner custom.</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- 2. LINK PEMESANAN ONLINE --}}
                    <div class="mb-10">
                        <h3 class="flex items-center gap-2 mb-6 text-lg font-black text-[#2C1810] border-b border-[#E5DACE] pb-2">
                            <i class="fa-solid fa-truck-fast text-[#C69C6D]"></i> Link Aplikasi Delivery
                        </h3>
                        
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div>
                                <label class="block mb-1 text-xs font-bold text-[#7A6B63] uppercase">Link GoFood</label>
                                <div class="relative">
                                    <i class="fa-solid fa-link absolute left-3 top-3.5 text-[#C69C6D]"></i>
                                    <input type="url" name="gofood_link" value="{{ $setting->gofood_link ?? '' }}" 
                                            class="pl-10 block w-full border-[#E5DACE] rounded-xl shadow-sm focus:border-[#C69C6D] focus:ring-[#C69C6D]"
                                            placeholder="https://gofood.co.id/...">
                                </div>
                            </div>

                            <div>
                                <label class="block mb-1 text-xs font-bold text-[#7A6B63] uppercase">Link GrabFood</label>
                                <div class="relative">
                                    <i class="fa-solid fa-link absolute left-3 top-3.5 text-[#C69C6D]"></i>
                                    <input type="url" name="grabfood_link" value="{{ $setting->grabfood_link ?? '' }}" 
                                            class="pl-10 block w-full border-[#E5DACE] rounded-xl shadow-sm focus:border-[#C69C6D] focus:ring-[#C69C6D]"
                                            placeholder="https://food.grab.com/...">
                                </div>
                            </div>

                            <div>
                                <label class="block mb-1 text-xs font-bold text-[#7A6B63] uppercase">Link ShopeeFood</label>
                                <div class="relative">
                                    <i class="fa-solid fa-link absolute left-3 top-3.5 text-[#C69C6D]"></i>
                                    <input type="url" name="shopeefood_link" value="{{ $setting->shopeefood_link ?? '' }}" 
                                            class="pl-10 block w-full border-[#E5DACE] rounded-xl shadow-sm focus:border-[#C69C6D] focus:ring-[#C69C6D]"
                                            placeholder="https://shopee.co.id/...">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 3. KONTAK & INFORMASI --}}
                    <div class="mb-10">
                        <h3 class="flex items-center gap-2 mb-6 text-lg font-black text-[#2C1810] border-b border-[#E5DACE] pb-2">
                            <i class="fa-solid fa-address-book text-[#C69C6D]"></i> Kontak & Info Perusahaan
                        </h3>

                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div>
                                <label class="block mb-1 text-xs font-bold text-[#7A6B63] uppercase">Nomor WhatsApp Admin</label>
                                <div class="relative">
                                    <i class="fa-brands fa-whatsapp absolute left-3 top-3.5 text-green-500"></i>
                                    <input type="number" name="whatsapp_number" value="{{ $setting->whatsapp_number ?? '' }}" 
                                            class="pl-10 block w-full border-[#E5DACE] rounded-xl shadow-sm focus:border-[#C69C6D] focus:ring-[#C69C6D]"
                                            placeholder="628123456789">
                                </div>
                                <p class="mt-1 text-xs text-[#7A6B63] italic">*Gunakan kode negara (contoh: 628...).</p>
                                @error('whatsapp_number') <span class="block mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label class="block mb-1 text-xs font-bold text-[#7A6B63] uppercase">Teks Tentang Kami (Footer)</label>
                                <textarea name="about_text" rows="4" class="block w-full border-[#E5DACE] rounded-xl shadow-sm focus:border-[#C69C6D] focus:ring-[#C69C6D]">{{ $setting->about_text ?? '' }}</textarea>
                                <p class="mt-1 text-xs text-[#7A6B63]">Teks ini muncul di halaman "Tentang Kami".</p>
                                @error('about_text') <span class="block mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    {{-- 4. METODE PEMBAYARAN (QRIS) --}}
                    <div class="mb-6">
                        <h3 class="flex items-center gap-2 mb-6 text-lg font-black text-[#2C1810] border-b border-[#E5DACE] pb-2">
                            <i class="fa-solid fa-qrcode text-[#C69C6D]"></i> Metode Pembayaran (QRIS)
                        </h3>

                        <div class="grid items-start grid-cols-1 gap-6 md:grid-cols-2">
                            <div>
                                <label class="block mb-2 text-xs font-bold text-[#7A6B63] uppercase">Upload Gambar QRIS Baru</label>
                                <div class="relative border-2 border-dashed border-[#E5DACE] rounded-xl p-6 text-center hover:border-[#C69C6D] transition bg-[#F9F5F0]">
                                    <input type="file" name="qris_image" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="image/*">
                                    <div class="text-[#7A6B63]">
                                        <i class="fa-solid fa-qrcode text-3xl mb-2 text-[#C69C6D]"></i>
                                        <p class="text-sm font-bold">Pilih Gambar QRIS</p>
                                        <p class="mt-1 text-xs">Hanya JPG/PNG (Max 2MB)</p>
                                    </div>
                                </div>
                                @error('qris_image') <span class="block mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>

                            <div class="p-4 border border-[#E5DACE] rounded-xl bg-[#F9F5F0] text-center">
                                <p class="mb-3 text-xs font-bold text-[#7A6B63] uppercase">Preview QRIS Saat Ini</p>
                                @if(isset($setting->qris_image) && $setting->qris_image)
                                    <img src="{{ asset('storage/' . $setting->qris_image) }}" alt="QRIS" class="object-contain w-auto h-32 mx-auto border border-white rounded shadow-md">
                                @else
                                    <div class="flex flex-col items-center justify-center h-32 text-[#9D887A]">
                                        <i class="mb-2 text-3xl fa-solid fa-credit-card"></i>
                                        <span class="text-xs">QRIS belum diatur.</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- TOMBOL SIMPAN --}}
                    <div class="flex justify-end pt-6 mt-8 border-t border-[#E5DACE]">
                        <button type="submit" class="px-8 py-3 font-bold text-white bg-[#2C1810] rounded-full shadow-lg hover:bg-[#C69C6D] hover:text-[#2C1810] transition transform hover:-translate-y-1 flex items-center gap-2">
                            <i class="fa-solid fa-floppy-disk"></i> Simpan Semua Pengaturan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>