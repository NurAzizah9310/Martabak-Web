<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.promo') }}" class="w-8 h-8 flex items-center justify-center bg-white rounded-full border border-[#E5DACE] text-[#7A6B63] hover:text-[#2C1810] hover:border-[#2C1810] transition-colors">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <h2 class="text-xl font-bold leading-tight text-[#2C1810]">
                Edit Promo: <span class="text-[#2C1810]">{{ $promo->judul }}</span>
            </h2>
        </div>
    </x-slot>

    <div class="py-12 bg-[#F9F5F0] min-h-screen">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            
            {{-- NOTIFIKASI SUKSES (Tambahkan notif seperti di file lain) --}}
            @if(session('success'))
                <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show" class="flex items-center justify-between p-4 mb-6 text-white bg-green-600 shadow-lg rounded-xl">
                    <div class="flex items-center gap-3">
                        <i class="text-xl fa-solid fa-circle-check"></i>
                        <span class="font-bold">{{ session('success') }}</span>
                    </div>
                    <button @click="show = false" class="text-white hover:text-green-200"><i class="fa-solid fa-xmark"></i></button>
                </div>
            @endif

            <div class="bg-white border-t-4 border[#C69C6D] p-8 shadow-xl rounded-[2rem] border border[#E5DACE]">
                
                <div class="flex items-center justify-between mb-8 border-b border-[#E5DACE] pb-4">
                    <h3 class="text-lg font-black text-[#2C1810] flex items-center gap-2">
                        <i class="fa-solid fa-fire text-[#C69C6D]"></i> Perbarui Data Promo
                    </h3>
                    <span class="text-xs font-mono text-[#7A6B63]">ID: #{{ $promo->id }}</span>
                </div>
                
                <form action="{{ route('admin.promo.update', $promo->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf 
                    @method('PUT') 

                    <div class="grid grid-cols-1 gap-8 md:grid-cols-2">
                        
                        {{-- KOLOM KIRI: INFO UTAMA & DISKON --}}
                        <div class="space-y-6">
                            <div>
                                <label class="block text-xs font-bold text-[#7A6B63] uppercase mb-1">Judul Promo</label>
                                <div class="relative">
                                    <i class="fa-solid fa-pen-nib absolute left-3 top-3.5 text-[#C69C6D]"></i>
                                    <input type="text" name="judul" value="{{ old('judul', $promo->judul) }}" 
                                            class="pl-10 block w-full border-[#E5DACE] rounded-xl shadow-sm focus:border-[#C69C6D] focus:ring-[#C69C6D]" required>
                                    @error('judul') <span class="block mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-[#7A6B63] uppercase mb-1">Status</label>
                                <div class="relative">
                                    <i class="fa-solid fa-toggle-on absolute left-3 top-3.5 text-[#C69C6D]"></i>
                                    <select name="status" class="pl-10 block w-full border-[#E5DACE] rounded-xl shadow-sm focus:border-[#C69C6D] focus:ring-[#C69C6D]">
                                        <option value="1" {{ $promo->status == 1 ? 'selected' : '' }}>✅ Aktif (Tampilkan)</option>
                                        <option value="0" {{ $promo->status == 0 ? 'selected' : '' }}>🚫 Nonaktif (Sembunyikan)</option>
                                    </select>
                                    @error('status') <span class="block mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            {{-- PENGATURAN DISKON --}}
                            <div class="p-5 bg-[#F9F5F0] rounded-xl border border-[#E5DACE] space-y-4">
                                <h4 class="text-xs font-bold text-[#C69C6D] uppercase tracking-wider flex items-center gap-2">
                                    <i class="fa-solid fa-percentage"></i> Pengaturan Potongan Harga
                                </h4>
                                
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-[#7A6B63] uppercase mb-1">Tipe Potongan</label>
                                        <select name="tipe_diskon" class="block w-full text-sm border-[#E5DACE] rounded-xl focus:ring-[#C69C6D]">
                                            <option value="nominal" {{ old('tipe_diskon', $promo->tipe_diskon) == 'nominal' ? 'selected' : '' }}>Rupiah (Rp)</option>
                                            <option value="persen" {{ old('tipe_diskon', $promo->tipe_diskon) == 'persen' ? 'selected' : '' }}>Persen (%)</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-[#7A6B63] uppercase mb-1">Nilai Potongan</label>
                                        <input type="number" name="nilai_diskon" value="{{ old('nilai_diskon', $promo->nilai_diskon) }}" class="block w-full text-sm border-[#E5DACE] rounded-xl focus:ring-[#C69C6D]" placeholder="Contoh: 5000">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-[#7A6B63] uppercase mb-1">Minimal Belanja (Opsional)</label>
                                    <div class="relative">
                                        <span class="absolute left-3 top-3 text-[#C69C6D] font-bold">Rp</span>
                                        <input type="number" name="minimal_belanja" value="{{ old('minimal_belanja', $promo->minimal_belanja) }}" class="pl-10 block w-full text-sm border-[#E5DACE] rounded-xl focus:ring-[#C69C6D]" placeholder="Contoh: 50000">
                                    </div>
                                    <p class="mt-1 text-[10px] text-[#9D887A]">*Isi 0 jika tidak ada minimal belanja.</p>
                                </div>
                            </div>
                        </div>

                        {{-- KOLOM KANAN: MEDIA & KETERANGAN --}}
                        <div class="space-y-6">
                            <div>
                                <label class="block text-xs font-bold text-[#7A6B63] uppercase mb-1">Keterangan Promo</label>
                                <textarea name="keterangan" rows="4" 
                                            class="block w-full border-[#E5DACE] rounded-xl shadow-sm focus:border-[#C69C6D] focus:ring-[#C69C6D]" required>{{ old('keterangan', $promo->keterangan) }}</textarea>
                                @error('keterangan') <span class="block mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>

                            <div class="p-5 bg-[#F9F5F0] rounded-xl border border-[#E5DACE]">
                                <h3 class="text-xs font-bold text-[#2C1810] uppercase mb-4 tracking-wider flex items-center gap-2">
                                    <i class="fa-solid fa-image"></i> Banner Promo
                                </h3>
                                
                                <div class="flex flex-col items-start gap-4 md:flex-row">
                                    {{-- Preview Banner Lama --}}
                                    @if($promo->foto)
                                        <div class="flex-shrink-0">
                                            <p class="mb-2 text-[10px] font-bold text-[#7A6B63] uppercase">Banner Saat Ini</p>
                                            <img src="{{ asset('storage/' . $promo->foto) }}" class="object-cover w-40 h-24 border-2 border-white rounded-lg shadow-md">
                                        </div>
                                    @endif

                                    {{-- Input File Baru --}}
                                    <div class="flex-1 w-full">
                                        <label class="block mb-2 text-xs font-bold text-[#2C1810] uppercase">Ganti Banner Baru (Opsional)</label>
                                        <div class="relative border-2 border-dashed border-[#E5DACE] rounded-xl p-4 text-center hover:border-[#C69C6D] transition bg-white">
                                            <input type="file" name="foto" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="image/*">
                                            <div class="text-[#7A6B63]">
                                                <i class="fa-solid fa-cloud-arrow-up text-xl mb-1 text-[#C69C6D]"></i>
                                                <p class="text-xs font-bold">Klik untuk memilih file baru</p>
                                            </div>
                                        </div>
                                        <p class="mt-2 text-[10px] text-[#9D887A] italic">*Biarkan kosong jika tidak ingin mengubah banner.</p>
                                        @error('foto') <span class="block mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="flex justify-end pt-6 mt-8 border-t border-[#E5DACE] gap-3">
                        <a href="{{ route('admin.promo') }}" class="px-6 py-2.5 font-bold text-[#7A6B63] hover:text-[#2C1810] transition">
                            Batal
                        </a>

                        <button type="submit" class="px-8 py-2.5 font-bold text-white bg-[#2C1810] rounded-xl shadow-lg hover:bg-[#C69C6D] hover:text-[#2C1810] transition transform hover:-translate-y-1 flex items-center gap-2">
                            <i class="fa-solid fa-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>