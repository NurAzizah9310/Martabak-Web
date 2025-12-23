<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold leading-tight text-[#2C1810] flex items-center gap-2">
                <i class="fa-solid fa-utensils text-[#2C1810]"></i>
                {{ __('Manajemen Menu') }}
            </h2>
            <span class="text-xs font-bold text-[#7A6B63] bg-white px-3 py-1 rounded-full border border-[#E5DACE]">
                Total: {{ $menus->count() }} Menu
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

            {{-- HEADER ACTIONS --}}
            <div class="flex justify-end mb-6">
                <button @click="showForm = !showForm" 
                        class="flex items-center gap-2 px-6 py-3 font-bold text-white transition-all transform bg-[#2C1810] rounded-full shadow-lg hover:bg-[#C69C6D] hover:text-[#2C1810] hover:-translate-y-1 active:scale-95">
                    <i class="fa-solid" :class="showForm ? 'fa-minus' : 'fa-plus'"></i>
                    <span x-text="showForm ? 'Tutup Form' : 'Tambah Menu Baru'"></span>
                </button>
            </div>

            {{-- FORM TAMBAH MENU (SLIDE DOWN) --}}
            <div x-show="showForm" x-collapse x-cloak class="mb-10">
                <div class="bg-white border-t-4 border-[#C69C6D] rounded-2xl shadow-xl overflow-hidden">
                    <div class="p-6 border-b border-[#E5DACE] bg-[#FDF8F3] flex justify-between items-center">
                        <h3 class="text-lg font-black text-[#2C1810] flex items-center gap-2">
                            <i class="fa-solid fa-pen-to-square text-[#C69C6D]"></i> Form Menu Baru
                        </h3>
                        <button @click="showForm = false" class="text-gray-400 hover:text-red-500"><i class="text-xl fa-solid fa-xmark"></i></button>
                    </div>
                    
                    <div class="p-8">
                        {{-- Error Handling --}}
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

                        <form action="{{ route('admin.menu.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf 
                            <div class="grid grid-cols-1 gap-8 md:grid-cols-2">
                                
                                {{-- KIRI: INFO DASAR --}}
                                <div class="space-y-5">
                                    <div>
                                        <label class="block text-xs font-bold text-[#7A6B63] uppercase mb-1">Nama Menu</label>
                                        <div class="relative">
                                            <i class="fa-solid fa-utensils absolute left-3 top-3.5 text-[#C69C6D]"></i>
                                            <input type="text" name="nama" value="{{ old('nama') }}" class="pl-10 w-full border-[#E5DACE] rounded-xl focus:border-[#C69C6D] focus:ring-[#C69C6D]" placeholder="Contoh: Martabak Cokelat Keju" required>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-xs font-bold text-[#7A6B63] uppercase mb-1">Harga (Rp)</label>
                                            <div class="relative">
                                                <span class="absolute left-3 top-3 text-[#C69C6D] font-bold">Rp</span>
                                                <input type="number" name="harga" value="{{ old('harga') }}" class="pl-10 w-full border-[#E5DACE] rounded-xl focus:border-[#C69C6D] focus:ring-[#C69C6D]" placeholder="50000" required>
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-[#7A6B63] uppercase mb-1">Kategori</label>
                                            <div class="relative">
                                                <i class="fa-solid fa-layer-group absolute left-3 top-3.5 text-[#C69C6D]"></i>
                                                <select name="kategori" class="pl-10 w-full border-[#E5DACE] rounded-xl focus:border-[#C69C6D] focus:ring-[#C69C6D]" required>
                                                    <option value="manis">🍫 Martabak Manis</option>
                                                    <option value="telor">🍳 Martabak Telor</option>
                                                    <option value="minuman">🥤 Minuman</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-bold text-[#7A6B63] uppercase mb-1">Deskripsi</label>
                                        <textarea name="deskripsi" rows="3" class="w-full border-[#E5DACE] rounded-xl focus:border-[#C69C6D] focus:ring-[#C69C6D]" placeholder="Jelaskan rasa, tekstur, dan toppingnya..." required>{{ old('deskripsi') }}</textarea>
                                    </div>
                                    
                                    {{-- Foto Utama --}}
                                    <div>
                                        <label class="block text-xs font-bold text-[#7A6B63] uppercase mb-1">Foto Utama</label>
                                        <div class="relative border-2 border-dashed border-[#E5DACE] rounded-xl p-6 text-center hover:border-[#C69C6D] transition bg-[#F9F5F0]">
                                            <input type="file" name="gambar" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="image/*" required>
                                            <div class="text-[#7A6B63]">
                                                <i class="fa-solid fa-camera text-3xl mb-2 text-[#C69C6D]"></i>
                                                <p class="text-sm font-bold">Klik untuk upload Foto Utama</p>
                                                <p class="mt-1 text-xs">*Max: 10MB (JPG/PNG)</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- KANAN: GALERI & VARIAN --}}
                                <div class="space-y-5">
                                    
                                    {{-- Galeri Foto Tambahan --}}
                                    <div class="bg-[#Fdf8f3] p-4 rounded-xl border border-[#E5DACE]">
                                        <label class="block text-xs font-bold text-[#2C1810] uppercase mb-1">Galeri Foto Tambahan (Opsional)</label>
                                        <p class="text-[10px] text-[#7A6B63] mb-3">Upload beberapa foto sekaligus untuk halaman detail menu. (Max 10MB per file)</p>
                                        <div class="relative border-2 border-dashed border-[#E5DACE] rounded-xl p-4 text-center hover:border-[#C69C6D] transition bg-white">
                                            <input type="file" name="gallery_images[]" multiple class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="image/*">
                                            <div class="text-[#7A6B63]">
                                                <i class="fa-solid fa-images text-3xl mb-2 text-[#C69C6D]"></i>
                                                <p class="text-sm font-bold">Pilih File Galeri</p>
                                                <p class="mt-1 text-xs">Pilih banyak file sekaligus.</p>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Dynamic Variants --}}
                                    <div x-data="{ variants: [] }" class="bg-[#Fdf8f3] p-4 rounded-xl border border-[#E5DACE]">
                                        <div class="flex items-center justify-between mb-3">
                                            <label class="text-xs font-bold text-[#2C1810] uppercase">Varian Rasa/Ukuran</label>
                                            <button type="button" @click="variants.push({nama: '', harga: ''})" class="text-xs font-bold text-[#C69C6D] hover:text-[#2C1810] flex items-center gap-1">
                                                <i class="fa-solid fa-circle-plus"></i> Tambah
                                            </button>
                                        </div>
                                        
                                        <template x-for="(varian, index) in variants" :key="index">
                                            <div class="flex gap-2 mb-2">
                                                <input type="text" name="variants_nama[]" placeholder="Nama Varian" class="flex-1 text-xs border-[#E5DACE] rounded-lg focus:ring-[#C69C6D]" required>
                                                <input type="number" name="variants_harga[]" placeholder="Harga" class="w-24 text-xs border-[#E5DACE] rounded-lg focus:ring-[#C69C6D]" required>
                                                <button type="button" @click="variants.splice(index, 1)" class="px-2 text-red-400 hover:text-red-600">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </div>
                                        </template>
                                        <div x-show="variants.length === 0" class="py-2 text-xs italic text-center text-gray-400">Tidak ada varian tambahan.</div>
                                    </div>
                                </div>
                            </div>

                            <div class="flex justify-end gap-3 pt-6 mt-6 border-t border-[#E5DACE]">
                                <button type="button" @click="showForm = false" class="px-6 py-2.5 font-bold text-[#7A6B63] hover:text-[#2C1810] transition">Batal</button>
                                <button type="submit" class="px-8 py-2.5 font-bold text-white bg-[#2C1810] rounded-xl shadow-lg hover:bg-[#C69C6D] hover:text-[#2C1810] transition flex items-center gap-2">
                                    <i class="fa-solid fa-save"></i> Simpan Menu
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            {{-- TABEL MENU --}}
            <div class="bg-white border border-[#E5DACE] shadow-xl rounded-[2rem] overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#2C1810] text-[#E5DACE] text-xs uppercase tracking-wider">
                                <th class="p-5 font-bold border-b border-[#4A3B32]">Produk</th>
                                <th class="p-5 font-bold border-b border-[#4A3B32]">Kategori</th>
                                <th class="p-5 font-bold border-b border-[#4A3B32]">Harga Dasar</th>
                                <th class="p-5 font-bold border-b border-[#4A3B32] text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E5DACE]">
                            @forelse ($menus as $menu)
                                <tr class="hover:bg-[#F9F5F0] transition-colors duration-200 group">
                                    {{-- Kolom Produk (Foto & Deskripsi) --}}
                                    <td class="p-5">
                                        <div class="flex items-center gap-4">
                                            {{-- Foto Utama --}}
                                            <div class="w-16 h-16 rounded-xl overflow-hidden border border-[#E5DACE] shadow-sm flex-shrink-0 bg-white">
                                                @if($menu->gambar)
                                                    <img src="{{ asset('storage/' . $menu->gambar) }}" class="object-cover w-full h-full transition duration-500 group-hover:scale-110">
                                                @else
                                                    <div class="flex items-center justify-center w-full h-full text-gray-300 bg-gray-50"><i class="text-xl fa-solid fa-image"></i></div>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="font-bold text-[#2C1810] text-sm">{{ $menu->nama }}</div>
                                                <div class="text-xs text-[#7A6B63] line-clamp-1 max-w-[250px]">{{ $menu->deskripsi }}</div>
                                                {{-- Indikator Galeri --}}
                                                @if($menu->images->count() > 0)
                                                    <div class="text-[10px] font-bold text-[#C69C6D] mt-1 flex items-center gap-1">
                                                        <i class="fa-solid fa-camera"></i> {{ $menu->images->count() }} Foto Galeri
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Kolom Kategori --}}
                                    <td class="p-5">
                                        @if($menu->kategori == 'manis')
                                            <span class="inline-flex items-center gap-1 px-3 py-1 text-[10px] font-bold tracking-wide text-[#C69C6D] bg-[#2C1810] rounded-full">
                                                <i class="text-xs fa-solid fa-cookie-bite"></i> MANIS
                                            </span>
                                        @elseif($menu->kategori == 'telor')
                                            <span class="inline-flex items-center gap-1 px-3 py-1 text-[10px] font-bold tracking-wide text-yellow-800 bg-yellow-100 border border-yellow-200 rounded-full">
                                                <i class="text-xs fa-solid fa-egg"></i> TELOR
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-3 py-1 text-[10px] font-bold tracking-wide text-blue-800 bg-blue-100 border border-blue-200 rounded-full">
                                                <i class="text-xs fa-solid fa-mug-hot"></i> MINUMAN
                                            </span>
                                        @endif
                                        {{-- Indikator Varian --}}
                                        @if($menu->variants->count() > 0)
                                            <div class="text-[10px] text-[#7A6B63] mt-1">
                                                ({{ $menu->variants->count() }} Varian Harga)
                                            </div>
                                        @endif
                                    </td>

                                    {{-- Kolom Harga --}}
                                    <td class="p-5 font-mono font-bold text-[#2C1810]">
                                        Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                    </td>

                                    {{-- Kolom Aksi --}}
                                    <td class="p-5 text-center">
                                        <div class="flex items-center justify-center gap-2 transition-opacity opacity-80 group-hover:opacity-100">
                                            <a href="{{ route('admin.menu.edit', $menu->id) }}" class="w-8 h-8 flex items-center justify-center text-[#C69C6D] bg-[#2C1810] rounded-lg hover:bg-[#C69C6D] hover:text-[#2C1810] transition-colors" title="Edit">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                            <form action="{{ route('admin.menu.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('⚠️ HAPUS MENU?\n\nYakin ingin menghapus menu ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="flex items-center justify-center w-8 h-8 text-red-500 transition-colors border border-red-200 rounded-lg hover:bg-red-50 hover:text-red-700" title="Hapus">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-10 text-center text-[#9D887A]">
                                        <div class="mb-2"><i class="text-4xl opacity-50 fa-solid fa-box-open"></i></div>
                                        <p class="text-sm">Belum ada menu. Klik tombol tambah di atas.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>