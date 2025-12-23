<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold leading-tight text-[#2C1810] flex items-center gap-2">
                <i class="fa-solid fa-map-location-dot text-[#2C1810]"></i>
                {{ __('Manajemen Outlet') }}
            </h2>
            <span class="text-xs font-bold text-[#7A6B63] bg-white px-3 py-1 rounded-full border border-[#E5DACE]">
                Total: {{ $lokasis->count() }} Cabang
            </span>
        </div>
    </x-slot>

    <div class="py-12 bg-[#F9F5F0] min-h-screen" x-data="{ showForm: {{ $errors->any() ? 'true' : 'false' }} }">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            
            {{-- NOTIFIKASI --}}
            @if(session('success'))
                <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show" x-transition class="flex items-center justify-between p-4 mb-6 text-white bg-green-600 shadow-lg rounded-xl">
                    <div class="flex items-center gap-3">
                        <i class="text-xl fa-solid fa-circle-check"></i>
                        <span class="font-bold">{{ session('success') }}</span>
                    </div>
                    <button @click="show = false" class="text-white hover:text-green-200"><i class="fa-solid fa-xmark"></i></button>
                </div>
            @endif

            {{-- TOMBOL TAMBAH --}}
            <div class="flex justify-end mb-8">
                <button @click="showForm = !showForm" 
                        class="flex items-center gap-2 px-6 py-3 font-bold text-white transition-all transform bg-[#2C1810] rounded-full shadow-lg hover:bg-[#C69C6D] hover:text-[#2C1810] hover:-translate-y-1 active:scale-95">
                    <i class="fa-solid" :class="showForm ? 'fa-minus' : 'fa-plus'"></i>
                    <span x-text="showForm ? 'Tutup Form' : 'Tambah Outlet Baru'"></span>
                </button>
            </div>

            {{-- FORM TAMBAH LOKASI (SLIDE DOWN) --}}
            <div x-show="showForm" x-collapse x-cloak class="mb-10">
                <div class="bg-white border-t-4 border-[#C69C6D] rounded-2xl shadow-xl overflow-hidden">
                    <div class="p-6 border-b border-[#E5DACE] bg-[#FDF8F3] flex justify-between items-center">
                        <h3 class="text-lg font-black text-[#2C1810] flex items-center gap-2">
                            <i class="fa-solid fa-store text-[#C69C6D]"></i> Form Outlet Baru
                        </h3>
                        <button @click="showForm = false" class="text-gray-400 hover:text-red-500"><i class="text-xl fa-solid fa-xmark"></i></button>
                    </div>
                    
                    <div class="p-8">
                        <form action="{{ route('admin.lokasi.store') }}" method="POST">
                            @csrf 
                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                
                                {{-- Nama Cabang --}}
                                <div>
                                    <label class="block text-xs font-bold text-[#7A6B63] uppercase mb-1">Nama Cabang</label>
                                    <div class="relative">
                                        <i class="fa-solid fa-shop absolute left-3 top-3.5 text-[#C69C6D]"></i>
                                        <input type="text" name="nama_cabang" class="pl-10 block w-full border-[#E5DACE] rounded-xl focus:border-[#C69C6D] focus:ring-[#C69C6D]" placeholder="Contoh: Cabang Dipati Ukur" required>
                                    </div>
                                </div>

                                {{-- Jam Operasional --}}
                                <div>
                                    <label class="block text-xs font-bold text-[#7A6B63] uppercase mb-1">Jam Operasional</label>
                                    <div class="relative">
                                        <i class="fa-regular fa-clock absolute left-3 top-3.5 text-[#C69C6D]"></i>
                                        <input type="text" name="jam_buka" class="pl-10 block w-full border-[#E5DACE] rounded-xl focus:border-[#C69C6D] focus:ring-[#C69C6D]" placeholder="16.00 - 23.00 WIB" required>
                                    </div>
                                </div>

                                {{-- Link GMaps --}}
                                <div class="md:col-span-2">
                                    <label class="block text-xs font-bold text-[#7A6B63] uppercase mb-1">Link Google Maps</label>
                                    <div class="relative">
                                        <i class="fa-solid fa-map-pin absolute left-3 top-3.5 text-[#C69C6D]"></i>
                                        <input type="url" name="link_gmaps" class="pl-10 block w-full border-[#E5DACE] rounded-xl focus:border-[#C69C6D] focus:ring-[#C69C6D]" placeholder="https://goo.gl/maps/..." required>
                                    </div>
                                    <p class="text-[10px] text-[#9D887A] mt-1 ml-1">*Paste link 'Share' dari Google Maps di sini.</p>
                                </div>

                                {{-- Alamat Lengkap --}}
                                <div class="md:col-span-2">
                                    <label class="block text-xs font-bold text-[#7A6B63] uppercase mb-1">Alamat Lengkap</label>
                                    <textarea name="alamat" rows="2" class="block w-full border-[#E5DACE] rounded-xl focus:border-[#C69C6D] focus:ring-[#C69C6D]" placeholder="Jalan, Nomor, Kelurahan, Kecamatan..." required></textarea>
                                </div>

                                {{-- Status Toko --}}
                                <div>
                                    <label class="block text-xs font-bold text-[#7A6B63] uppercase mb-1">Status Toko</label>
                                    <select name="status_toko" class="block w-full border-[#E5DACE] rounded-xl focus:border-[#C69C6D] focus:ring-[#C69C6D]">
                                        <option value="BUKA">🟢 BUKA (OPEN)</option>
                                        <option value="TUTUP">🔴 TUTUP (CLOSED)</option>
                                    </select>
                                </div>

                            </div>

                            <div class="flex justify-end pt-6 mt-6 border-t border-[#E5DACE] gap-3">
                                <button type="button" @click="showForm = false" class="px-6 py-2.5 font-bold text-[#7A6B63] hover:text-[#2C1810] transition">Batal</button>
                                <button type="submit" class="px-8 py-2.5 font-bold text-white bg-[#2C1810] rounded-xl shadow-lg hover:bg-[#C69C6D] hover:text-[#2C1810] transition flex items-center gap-2">
                                    <i class="fa-solid fa-floppy-disk"></i> Simpan Lokasi
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            {{-- LIST LOKASI (GRID CARD LAYOUT) --}}
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($lokasis as $lokasi)
                    <div class="bg-white border border-[#E5DACE] rounded-[2rem] p-6 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group flex flex-col justify-between h-full">
                        
                        {{-- Header Card --}}
                        <div>
                            <div class="flex items-start justify-between mb-4">
                                <div class="w-12 h-12 rounded-full bg-[#F9F5F0] flex items-center justify-center text-[#2C1810] text-xl border border-[#E5DACE] group-hover:bg-[#2C1810] group-hover:text-[#C69C6D] transition-colors">
                                    <i class="fa-solid fa-shop"></i>
                                </div>
                                @if($lokasi->status_toko == 'BUKA')
                                    <span class="px-3 py-1 bg-green-100 text-green-700 text-[10px] font-bold uppercase tracking-wide rounded-full border border-green-200">
                                        <i class="fa-solid fa-circle text-[8px] mr-1"></i> Buka
                                    </span>
                                @else
                                    <span class="px-3 py-1 bg-red-100 text-red-700 text-[10px] font-bold uppercase tracking-wide rounded-full border border-red-200">
                                        <i class="fa-solid fa-circle text-[8px] mr-1"></i> Tutup
                                    </span>
                                @endif
                            </div>

                            <h3 class="text-xl font-black text-[#2C1810] mb-2 leading-tight">{{ $lokasi->nama_cabang }}</h3>
                            
                            <div class="flex items-start gap-2 mb-2 text-sm text-[#7A6B63]">
                                <i class="fa-solid fa-location-dot mt-1 text-[#C69C6D]"></i>
                                <p class="text-xs leading-relaxed line-clamp-2">{{ $lokasi->alamat }}</p>
                            </div>

                            <div class="flex items-center gap-2 text-xs font-bold text-[#2C1810] bg-[#F9F5F0] px-3 py-2 rounded-lg border border-[#E5DACE]">
                                <i class="fa-regular fa-clock text-[#C69C6D]"></i>
                                {{ $lokasi->jam_buka }}
                            </div>
                        </div>

                        {{-- Footer Actions --}}
                        <div class="flex items-center justify-between mt-6 pt-4 border-t border-[#F9F5F0]">
                            <a href="{{ $lokasi->link_gmaps }}" target="_blank" class="flex items-center gap-1 text-xs font-bold text-blue-600 hover:underline">
                                Maps <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            </a>

                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.lokasi.edit', $lokasi->id) }}" class="w-8 h-8 flex items-center justify-center text-[#7A6B63] hover:text-[#C69C6D] bg-white border border-[#E5DACE] rounded-full hover:border-[#C69C6D] transition" title="Edit">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                
                                <form action="{{ route('admin.lokasi.destroy', $lokasi->id) }}" method="POST" onsubmit="return confirm('⚠️ HAPUS LOKASI?\n\nYakin ingin menghapus outlet {{ $lokasi->nama_cabang }}?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="w-8 h-8 flex items-center justify-center text-red-400 hover:text-red-600 bg-white border border-[#E5DACE] rounded-full hover:border-red-300 transition" title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                    </div>
                @empty
                    <div class="col-span-full">
                        <div class="flex flex-col items-center justify-center py-16 bg-white border border-dashed border-[#E5DACE] rounded-3xl text-center">
                            <div class="w-16 h-16 bg-[#F9F5F0] rounded-full flex items-center justify-center text-[#C69C6D] text-2xl mb-4">
                                <i class="fa-solid fa-store-slash"></i>
                            </div>
                            <h3 class="text-lg font-bold text-[#2C1810]">Belum Ada Outlet</h3>
                            <p class="text-sm text-[#7A6B63] mt-1 mb-6">Mulai tambahkan lokasi toko pertama Anda.</p>
                            <button @click="showForm = true" class="text-sm font-bold text-[#C69C6D] hover:text-[#2C1810] underline">
                                + Tambah Sekarang
                            </button>
                        </div>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>