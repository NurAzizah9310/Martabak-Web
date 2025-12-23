<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold leading-tight text-[#2C1810] flex items-center gap-2">
                <i class="fa-solid fa-tags text-[#C69C6D]"></i>
                {{ __('Manajemen Promo & Diskon') }}
            </h2>
            <span class="text-xs font-bold text-[#7A6B63] bg-white px-3 py-1 rounded-full border border-[#E5DACE]">
                Total: {{ $promos->count() }} Promo
            </span>
        </div>
    </x-slot>

    <div class="py-12 bg-[#F9F5F0] min-h-screen" x-data="{ showForm: {{ $errors->any() ? 'true' : 'false' }} }">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            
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

            {{-- TOMBOL BUAT PROMO --}}
            <div class="flex justify-end mb-8">
                <button @click="showForm = !showForm" 
                        class="flex items-center gap-2 px-6 py-3 font-bold text-white transition-all transform bg-[#2C1810] rounded-full shadow-lg hover:bg-[#C69C6D] hover:text-[#2C1810] hover:-translate-y-1 active:scale-95">
                    <i class="fa-solid" :class="showForm ? 'fa-minus' : 'fa-plus'"></i>
                    <span x-text="showForm ? 'Tutup Form' : 'Buat Promo Baru'"></span>
                </button>
            </div>

            {{-- FORM TAMBAH PROMO (SLIDE DOWN) --}}
            <div x-show="showForm" x-collapse x-cloak class="mb-10">
                <div class="bg-white border-t-4 border-[#C69C6D] rounded-2xl shadow-xl overflow-hidden">
                    <div class="p-6 border-b border-[#E5DACE] bg-[#FDF8F3] flex justify-between items-center">
                        <h3 class="text-lg font-black text-[#2C1810] flex items-center gap-2">
                            <i class="fa-solid fa-fire text-[#C69C6D]"></i> Form Promo Baru
                        </h3>
                        <button @click="showForm = false" class="text-gray-400 hover:text-red-500"><i class="text-xl fa-solid fa-xmark"></i></button>
                    </div>
                    
                    <div class="p-8">
                        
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

                        <form action="{{ route('admin.promo.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf 
                            <div class="grid grid-cols-1 gap-8 md:grid-cols-2">
                                
                                {{-- KOLOM KIRI: INFO DASAR & DISKON --}}
                                <div class="space-y-6">
                                    <div>
                                        <label class="block text-xs font-bold text-[#7A6B63] uppercase mb-1">Judul Promo</label>
                                        <div class="relative">
                                            <i class="fa-solid fa-pen-nib absolute left-3 top-3.5 text-[#C69C6D]"></i>
                                            <input type="text" name="judul" value="{{ old('judul') }}" class="pl-10 block w-full border-[#E5DACE] rounded-xl shadow-sm focus:border-[#C69C6D] focus:ring-[#C69C6D]" placeholder="Contoh: Diskon Kemerdekaan" required>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-bold text-[#7A6B63] uppercase mb-1">Status</label>
                                        <div class="relative">
                                            <i class="fa-solid fa-toggle-on absolute left-3 top-3.5 text-[#C69C6D]"></i>
                                            <select name="status" class="pl-10 block w-full border-[#E5DACE] rounded-xl shadow-sm focus:border-[#C69C6D] focus:ring-[#C69C6D]">
                                                <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>✅ Aktif (Tampilkan di Web)</option>
                                                <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>❌ Nonaktif (Simpan Saja)</option>
                                            </select>
                                        </div>
                                    </div>

                                    {{-- SETTING DISKON --}}
                                    <div class="p-5 bg-[#F9F5F0] rounded-xl border border-[#E5DACE] space-y-4">
                                        <h4 class="text-xs font-bold text-[#C69C6D] uppercase tracking-wider flex items-center gap-2">
                                            <i class="fa-solid fa-percentage"></i> Pengaturan Potongan Harga
                                        </h4>
                                        
                                        <div class="grid grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-xs font-bold text-[#7A6B63] uppercase mb-1">Tipe Potongan</label>
                                                <select name="tipe_diskon" class="block w-full text-sm border-[#E5DACE] rounded-xl focus:ring-[#C69C6D]">
                                                    <option value="nominal" {{ old('tipe_diskon') == 'nominal' ? 'selected' : '' }}>Rupiah (Rp)</option>
                                                    <option value="persen" {{ old('tipe_diskon') == 'persen' ? 'selected' : '' }}>Persen (%)</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-xs font-bold text-[#7A6B63] uppercase mb-1">Nilai Potongan</label>
                                                <input type="number" name="nilai_diskon" value="{{ old('nilai_diskon', 0) }}" class="block w-full text-sm border-[#E5DACE] rounded-xl focus:ring-[#C69C6D]" placeholder="Contoh: 5000" required>
                                            </div>
                                        </div>

                                        <div>
                                            <label class="block text-xs font-bold text-[#7A6B63] uppercase mb-1">Minimal Belanja (Opsional)</label>
                                            <div class="relative">
                                                <span class="absolute left-3 top-3 text-[#C69C6D] font-bold">Rp</span>
                                                <input type="number" name="minimal_belanja" value="{{ old('minimal_belanja', 0) }}" class="pl-10 block w-full text-sm border-[#E5DACE] rounded-xl focus:ring-[#C69C6D]" placeholder="Contoh: 50000">
                                            </div>
                                            <p class="mt-1 text-[10px] text-[#9D887A]">*Isi 0 jika tidak ada minimal belanja.</p>
                                        </div>
                                    </div>
                                </div>

                                {{-- KOLOM KANAN: MEDIA & KETERANGAN --}}
                                <div class="space-y-6">
                                    <div>
                                        <label class="block text-xs font-bold text-[#7A6B63] uppercase mb-1">Banner Promo (Wajib)</label>
                                        <div class="relative border-2 border-dashed border-[#E5DACE] rounded-xl p-6 text-center hover:border-[#C69C6D] transition bg-[#F9F5F0]">
                                            <input type="file" name="foto" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="image/*" required>
                                            <div class="text-[#7A6B63]">
                                                <i class="fa-solid fa-cloud-arrow-up text-3xl mb-2 text-[#C69C6D]"></i>
                                                <p class="text-sm font-bold">Klik untuk upload Banner</p>
                                                <p class="mt-1 text-xs">Rekomendasi: Landscape (16:9), Max 2MB.</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-bold text-[#7A6B63] uppercase mb-1">Keterangan Promo</label>
                                        <textarea name="keterangan" rows="5" class="block w-full border-[#E5DACE] rounded-xl shadow-sm focus:border-[#C69C6D] focus:ring-[#C69C6D]" placeholder="Jelaskan detail, syarat, dan ketentuan promonya..." required>{{ old('keterangan') }}</textarea>
                                    </div>
                                </div>

                            </div>

                            <div class="flex justify-end pt-6 mt-8 border-t border-[#E5DACE] gap-3">
                                <button type="button" @click="showForm = false" class="px-6 py-2.5 font-bold text-[#7A6B63] hover:text-[#2C1810] transition">Batal</button>
                                <button type="submit" class="px-8 py-2.5 font-bold text-white bg-[#2C1810] rounded-xl shadow-lg hover:bg-[#C69C6D] hover:text-[#2C1810] transition flex items-center gap-2">
                                    <i class="fa-solid fa-floppy-disk"></i> Simpan Promo
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            {{-- TABEL DATA PROMO --}}
            <div x-show="!showForm" class="bg-white border border-[#E5DACE] shadow-xl rounded-[2rem] overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#2C1810] text-[#E5DACE] text-xs uppercase tracking-wider">
                                <th class="p-5 font-bold border-b border-[#4A3B32]">Banner</th>
                                <th class="p-5 font-bold border-b border-[#4A3B32] max-w-lg">Info Promo</th>
                                <th class="p-5 font-bold border-b border-[#4A3B32] text-center">Diskon</th>
                                <th class="p-5 font-bold border-b border-[#4A3B32] text-center">Status</th>
                                <th class="p-5 font-bold border-b border-[#4A3B32] text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E5DACE]">
                            @forelse ($promos as $promo)
                                <tr class="hover:bg-[#F9F5F0] transition-colors duration-200 group">
                                    {{-- Kolom Banner --}}
                                    <td class="px-6 py-4">
                                        <div class="h-16 w-24 rounded-lg overflow-hidden border border-[#E5DACE] shadow-sm flex-shrink-0 bg-white">
                                            @if($promo->foto)
                                                <img src="{{ asset('storage/' . $promo->foto) }}" class="object-cover w-full h-full transition duration-500 group-hover:scale-110">
                                            @else
                                                <div class="flex items-center justify-center w-full h-full text-gray-300 bg-gray-50"><i class="text-xl fa-solid fa-image"></i></div>
                                            @endif
                                        </div>
                                    </td>
                                    
                                    {{-- Kolom Info Promo (FIX: Multiline + Tooltip) --}}
                                    <td class="max-w-xs px-6 py-4">
                                        <div class="font-black text-[#2C1810] text-sm">{{ $promo->judul }}</div>
                                        
                                        <div class="text-xs text-[#7A6B63] overflow-hidden relative" style="max-height: 48px;">
                                            {{ $promo->keterangan }}
                                            
                                            {{-- Tooltip Trigger: Menampilkan teks lengkap saat di-hover --}}
                                            <span title="{{ $promo->keterangan }}" class="text-[#C69C6D] cursor-help font-bold text-[10px] block mt-1 hover:underline">
                                                Baca Selengkapnya
                                            </span>
                                        </div>
                                    </td>

                                    {{-- Kolom Diskon --}}
                                    <td class="px-6 py-4 text-center">
                                        <div class="inline-block p-2 bg-[#E5DACE] rounded-xl border border-[#C69C6D]/50">
                                            @if($promo->tipe_diskon == 'persen')
                                                <span class="text-lg font-black text-[#2C1810]">{{ $promo->nilai_diskon }}%</span>
                                            @else
                                                <span class="text-sm font-black text-[#2C1810]">Rp {{ number_format($promo->nilai_diskon, 0, ',', '.') }}</span>
                                            @endif
                                        </div>
                                        @if($promo->minimal_belanja > 0)
                                            <div class="text-[10px] text-[#7A6B63] mt-1">Min. Rp {{ number_format($promo->minimal_belanja, 0, ',', '.') }}</div>
                                        @endif
                                    </td>

                                    {{-- Kolom Status --}}
                                    <td class="px-6 py-4 text-center">
                                        @if($promo->status)
                                            <span class="inline-flex items-center gap-1 px-3 py-1 text-[10px] font-bold tracking-wide text-green-800 bg-green-100 border border-green-200 rounded-full">
                                                <i class="fa-solid fa-circle text-[8px]"></i> AKTIF
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-3 py-1 text-[10px] font-bold tracking-wide text-gray-500 bg-gray-100 border border-gray-200 rounded-full">
                                                <i class="fa-solid fa-circle text-[8px]"></i> NONAKTIF
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Kolom Aksi --}}
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex items-center justify-center gap-2 transition-opacity opacity-80 group-hover:opacity-100">
                                            <a href="{{ route('admin.promo.edit', $promo->id) }}" class="w-8 h-8 flex items-center justify-center text-[#C69C6D] bg-[#2C1810] rounded-lg hover:bg-[#C69C6D] hover:text-[#2C1810] transition-colors" title="Edit">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                            
                                            <form action="{{ route('admin.promo.destroy', $promo->id) }}" method="POST" onsubmit="return confirm('⚠️ HAPUS PROMO?\n\nYakin ingin menghapus promo {{ $promo->judul }}?');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="flex items-center justify-center w-8 h-8 text-red-500 transition-colors border border-red-200 rounded-lg hover:bg-red-50 hover:text-red-700" title="Hapus">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-10 text-center text-[#9D887A] italic bg-[#F9F5F0]">
                                        <div class="mb-2"><i class="text-4xl opacity-50 fa-solid fa-gift"></i></div>
                                        <p class="text-sm">Belum ada promo yang terdaftar. Klik tombol di atas untuk membuat promo baru.</p>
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