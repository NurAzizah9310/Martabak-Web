<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.menu') }}" class="w-8 h-8 flex items-center justify-center bg-white rounded-full border border-[#E5DACE] text-[#7A6B63] hover:text-[#2C1810] hover:border-[#2C1810] transition-colors">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <h2 class="text-xl font-bold leading-tight text-[#2C1810]">
                    Edit Menu: <span class="text-[#2C1810]">{{ $menu->nama }}</span>
                </h2>
            </div>
            <span class="text-xs font-mono text-[#2C1810]">ID: #{{ $menu->id }}</span>
        </div>
    </x-slot>

    <div class="py-12 bg-[#F9F5F0] min-h-screen">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            
            {{-- NOTIFIKASI --}}
            @if(session('success'))
                <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show" class="flex items-center justify-between p-4 mb-6 text-white bg-green-600 shadow-lg rounded-xl">
                    <div class="flex items-center gap-3">
                        <i class="text-xl fa-solid fa-circle-check"></i>
                        <span class="font-bold">{{ session('success') }}</span>
                    </div>
                    <button @click="show = false" class="text-white hover:text-green-200"><i class="fa-solid fa-xmark"></i></button>
                </div>
            @endif

            <form action="{{ route('admin.menu.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
                @csrf 
                @method('PUT') 

                <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
                    
                    {{-- KOLOM KIRI: INFO UTAMA --}}
                    <div class="space-y-8 lg:col-span-2">
                        
                        {{-- Card Informasi Dasar --}}
                        <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-[#E5DACE]">
                            <h3 class="text-lg font-black text-[#2C1810] mb-6 flex items-center gap-2">
                                <i class="fa-solid fa-circle-info text-[#C69C6D]"></i> Informasi Dasar
                            </h3>
                            
                            <div class="space-y-5">
                                <div>
                                    <label class="block text-xs font-bold text-[#7A6B63] uppercase mb-1">Nama Menu</label>
                                    <input type="text" name="nama" value="{{ old('nama', $menu->nama) }}" class="w-full border-[#E5DACE] rounded-xl focus:border-[#C69C6D] focus:ring-[#C69C6D]" required>
                                </div>

                                <div class="grid grid-cols-2 gap-5">
                                    <div>
                                        <label class="block text-xs font-bold text-[#7A6B63] uppercase mb-1">Harga Dasar</label>
                                        <div class="relative">
                                            <span class="absolute left-3 top-2.5 text-[#C69C6D] font-bold">Rp</span>
                                            <input type="number" name="harga" value="{{ old('harga', $menu->harga) }}" class="pl-10 w-full border-[#E5DACE] rounded-xl focus:border-[#C69C6D] focus:ring-[#C69C6D]" required>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-[#7A6B63] uppercase mb-1">Kategori</label>
                                        <select name="kategori" class="w-full border-[#E5DACE] rounded-xl focus:border-[#C69C6D] focus:ring-[#C69C6D]">
                                            <option value="manis" {{ $menu->kategori == 'manis' ? 'selected' : '' }}>🍫 Martabak Manis</option>
                                            <option value="telor" {{ $menu->kategori == 'telor' ? 'selected' : '' }}>🍳 Martabak Telor</option>
                                            <option value="minuman" {{ $menu->kategori == 'minuman' ? 'selected' : '' }}>🥤 Minuman</option>
                                        </select>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-[#7A6B63] uppercase mb-1">Deskripsi</label>
                                    <textarea name="deskripsi" rows="5" class="w-full border-[#E5DACE] rounded-xl focus:border-[#C69C6D] focus:ring-[#C69C6D]">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
                                </div>
                            </div>
                        </div>

                        {{-- Card Varian --}}
                        <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-[#E5DACE]" x-data="{ newVariants: [] }">
                            <h3 class="text-lg font-black text-[#2C1810] mb-6 flex items-center gap-2">
                                <i class="fa-solid fa-list-ul text-[#C69C6D]"></i> Varian Rasa / Ukuran
                            </h3>

                            {{-- List Varian Lama --}}
                            @if($menu->variants->count() > 0)
                                <div class="mb-6 space-y-3 bg-[#F9F5F0] p-4 rounded-xl border border-[#E5DACE]">
                                    <p class="text-[10px] font-bold text-[#C69C6D] uppercase tracking-wider mb-3">Varian Tersedia (Edit/Hapus):</p>
                                    @foreach($menu->variants as $variant)
                                        <div class="flex items-center gap-3 group">
                                            <input type="hidden" name="existing_variant_id[]" value="{{ $variant->id }}">
                                            
                                            <div class="flex-1">
                                                <input type="text" name="existing_variant_nama[]" value="{{ $variant->nama_varian }}" class="w-full text-sm border-0 border-b border-[#E5DACE] bg-transparent focus:ring-0 focus:border-[#C69C6D] px-0 py-1" placeholder="Nama Varian">
                                            </div>
                                            
                                            <div class="relative w-28">
                                                <span class="absolute left-0 text-xs text-gray-400 top-1">Rp</span>
                                                <input type="number" name="existing_variant_harga[]" value="{{ $variant->harga }}" class="w-full text-sm border-0 border-b border-[#E5DACE] bg-transparent focus:ring-0 focus:border-[#C69C6D] px-0 py-1 pl-6 text-right">
                                            </div>
                                            
                                            <button type="button" onclick="if(confirm('Hapus varian {{ $variant->nama_varian }}?')) document.getElementById('delete-variant-{{ $variant->id }}').submit();" 
                                                    class="flex items-center justify-center w-8 h-8 text-red-400 transition-colors rounded-full hover:text-red-600 hover:bg-red-50" title="Hapus Varian">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            {{-- Input Varian Baru --}}
                            <div>
                                <p class="text-[10px] font-bold text-[#2C1810] uppercase tracking-wider mb-2">Tambah Varian Baru:</p>
                                <template x-for="(varian, index) in newVariants" :key="index">
                                    <div class="flex gap-3 mb-3 animate-fade-in-up">
                                        <input type="text" name="new_variant_nama[]" placeholder="Nama Varian Baru" class="flex-1 text-sm border-[#E5DACE] rounded-lg focus:border-[#C69C6D] focus:ring-[#C69C6D]" required>
                                        <input type="number" name="new_variant_harga[]" placeholder="Harga" class="w-32 text-sm border-[#E5DACE] rounded-lg focus:border-[#C69C6D] focus:ring-[#C69C6D]" required>
                                        <button type="button" @click="newVariants.splice(index, 1)" class="px-2 text-red-400 hover:text-red-600">
                                            <i class="text-lg fa-solid fa-circle-minus"></i>
                                        </button>
                                    </div>
                                </template>

                                <button type="button" @click="newVariants.push({})" class="mt-2 text-sm font-bold text-[#C69C6D] hover:text-[#2C1810] flex items-center gap-2 transition">
                                    <i class="fa-solid fa-circle-plus"></i> Tambah Baris
                                </button>
                            </div>
                        </div>

                    </div>

                    {{-- KOLOM KANAN: MEDIA --}}
                    <div class="space-y-8">
                        
                        {{-- Foto Utama --}}
                        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-[#E5DACE]">
                            <h3 class="text-sm font-black text-[#2C1810] mb-4 uppercase tracking-wider">Foto Utama</h3>
                            
                            <div class="relative group rounded-xl overflow-hidden mb-4 border border-[#E5DACE] bg-[#F9F5F0]">
                                @if($menu->gambar)
                                    <img src="{{ asset('storage/' . $menu->gambar) }}" class="object-cover w-full h-48 transition duration-500 group-hover:scale-105">
                                @else
                                    <div class="flex flex-col items-center justify-center w-full h-48 text-gray-400">
                                        <i class="mb-2 text-4xl fa-solid fa-image"></i>
                                        <span class="text-xs">Belum ada foto</span>
                                    </div>
                                @endif
                                
                                <label class="absolute inset-0 flex flex-col items-center justify-center text-white transition-opacity opacity-0 cursor-pointer bg-black/60 group-hover:opacity-100">
                                    <i class="mb-1 text-2xl fa-solid fa-camera"></i>
                                    <span class="text-xs font-bold">Ganti Foto</span>
                                    <input type="file" name="gambar" class="hidden" accept="image/*">
                                </label>
                            </div>
                            <p class="text-[10px] text-center text-[#9D887A]">Klik gambar untuk mengganti. Max 2MB.</p>
                        </div>

                        {{-- Galeri Foto --}}
                        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-[#E5DACE]">
                            <h3 class="text-sm font-black text-[#2C1810] mb-4 uppercase tracking-wider">Galeri Tambahan</h3>
                            
                            @if($menu->images->count() > 0)
                                <div class="grid grid-cols-3 gap-2 mb-4">
                                    @foreach($menu->images as $img)
                                        <div class="relative group aspect-square rounded-lg overflow-hidden border border-[#E5DACE]">
                                            <img src="{{ asset('storage/' . $img->image_path) }}" class="object-cover w-full h-full">
                                            
                                            <div class="absolute inset-0 flex items-center justify-center transition-opacity opacity-0 bg-red-600/80 group-hover:opacity-100">
                                                <button type="button" onclick="if(confirm('Hapus foto ini?')) document.getElementById('delete-img-{{ $img->id }}').submit();" class="text-white transition-transform hover:scale-110">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-6 bg-[#F9F5F0] rounded-xl border border-dashed border-[#E5DACE] mb-4">
                                    <p class="text-xs text-[#9D887A] italic">Galeri kosong.</p>
                                </div>
                            @endif

                            <div class="relative">
                                <label class="flex items-center justify-center gap-2 w-full py-2 border-2 border-dashed border-[#C69C6D] rounded-xl text-xs font-bold text-[#C69C6D] hover:bg-[#F9F5F0] hover:text-[#2C1810] transition cursor-pointer">
                                    <i class="fa-solid fa-plus"></i> Upload Foto Galeri
                                    <input type="file" name="gallery_images[]" multiple class="hidden" accept="image/*">
                                </label>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="sticky bottom-6">
                            <button type="submit" class="w-full py-4 bg-[#2C1810] text-white font-bold rounded-2xl shadow-xl hover:bg-[#C69C6D] hover:text-[#2C1810] transition-all transform hover:-translate-y-1 flex items-center justify-center gap-2">
                                <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                            </button>
                            <a href="{{ route('admin.menu') }}" class="block text-center mt-3 text-xs font-bold text-[#7A6B63] hover:text-[#2C1810]">
                                Batalkan
                            </a>
                        </div>

                    </div>
                </div>
            </form>

            {{-- HIDDEN DELETE FORMS --}}
            @foreach($menu->images as $img)
                <form id="delete-img-{{ $img->id }}" action="{{ route('admin.menu.image.destroy', $img->id) }}" method="POST" style="display: none;">
                    @csrf @method('DELETE')
                </form>
            @endforeach

            @foreach($menu->variants as $variant)
                <form id="delete-variant-{{ $variant->id }}" action="{{ route('admin.menu.variant.destroy', $variant->id) }}" method="POST" style="display: none;">
                    @csrf @method('DELETE')
                </form>
            @endforeach

        </div>
    </div>
</x-app-layout>