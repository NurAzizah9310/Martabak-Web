<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.lokasi') }}" class="w-8 h-8 flex items-center justify-center bg-white rounded-full border border-[#E5DACE] text-[#7A6B63] hover:text-[#2C1810] hover:border-[#2C1810] transition-colors">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <h2 class="text-xl font-bold leading-tight text-[#2C1810]">
                Edit Outlet: <span class="text-[#2C1810]">{{ $lokasi->nama_cabang }}</span>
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
                        <i class="fa-solid fa-map-pin text-[#C69C6D]"></i> Perbarui Data Outlet
                    </h3>
                    <span class="text-xs font-mono text-[#7A6B63]">ID: #{{ $lokasi->id }}</span>
                </div>
                
                <form action="{{ route('admin.lokasi.update', $lokasi->id) }}" method="POST">
                    @csrf 
                    @method('PUT') 

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        
                        {{-- 1. Nama Cabang --}}
                        <div>
                            <label class="block text-xs font-bold text-[#7A6B63] uppercase mb-1">Nama Cabang</label>
                            <div class="relative">
                                <i class="fa-solid fa-shop absolute left-3 top-3.5 text-[#C69C6D]"></i>
                                <input type="text" name="nama_cabang" value="{{ old('nama_cabang', $lokasi->nama_cabang) }}" 
                                        class="pl-10 block w-full border-[#E5DACE] rounded-xl shadow-sm focus:border-[#C69C6D] focus:ring-[#C69C6D]" required>
                                @error('nama_cabang') <span class="block mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        {{-- 2. Jam Operasional --}}
                        <div>
                            <label class="block text-xs font-bold text-[#7A6B63] uppercase mb-1">Jam Operasional</label>
                            <div class="relative">
                                <i class="fa-regular fa-clock absolute left-3 top-3.5 text-[#C69C6D]"></i>
                                <input type="text" name="jam_buka" value="{{ old('jam_buka', $lokasi->jam_buka) }}" 
                                        class="pl-10 block w-full border-[#E5DACE] rounded-xl shadow-sm focus:border-[#C69C6D] focus:ring-[#C69C6D]" 
                                        placeholder="Contoh: 16.00 - 23.00 WIB" required>
                                @error('jam_buka') <span class="block mt-1 text-xs font-bold text-red-500">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        {{-- 3. Link Google Maps (Full Width) --}}
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-[#7A6B63] uppercase mb-1">Link Google Maps</label>
                            <div class="relative">
                                <i class="fa-solid fa-link absolute left-3 top-3.5 text-[#C69C6D]"></i>
                                <input type="url" name="link_gmaps" value="{{ old('link_gmaps', $lokasi->link_gmaps) }}" 
                                        class="pl-10 block w-full border-[#E5DACE] rounded-xl shadow-sm focus:border-[#C69C6D] focus:ring-[#C69C6D] sm:text-sm"
                                        placeholder="https://goo.gl/maps/..." required>
                                @error('link_gmaps') <span class="block mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        {{-- 4. Alamat Lengkap (Full Width) --}}
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-[#7A6B63] uppercase mb-1">Alamat Lengkap</label>
                            <div class="relative">
                                <i class="fa-solid fa-road absolute left-3 top-3.5 text-[#C69C6D]"></i>
                                <textarea name="alamat" rows="3" 
                                            class="pl-10 block w-full border-[#E5DACE] rounded-xl shadow-sm focus:border-[#C69C6D] focus:ring-[#C69C6D]" required>{{ old('alamat', $lokasi->alamat) }}</textarea>
                                @error('alamat') <span class="block mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        {{-- 5. Status Toko --}}
                        <div>
                            <label class="block text-xs font-bold text-[#7A6B63] uppercase mb-1">Status Toko</label>
                            <div class="relative">
                                <i class="fa-solid fa-toggle-on absolute left-3 top-3.5 text-[#C69C6D]"></i>
                                <select name="status_toko" class="pl-10 block w-full border-[#E5DACE] rounded-xl shadow-sm focus:border-[#C69C6D] focus:ring-[#C69C6D]">
                                    <option value="BUKA" {{ $lokasi->status_toko == 'BUKA' ? 'selected' : '' }}>🟢 BUKA (OPEN)</option>
                                    <option value="TUTUP" {{ $lokasi->status_toko == 'TUTUP' ? 'selected' : '' }}>🔴 TUTUP (CLOSED)</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="flex justify-end pt-6 mt-8 border-t border-[#E5DACE] gap-3">
                        <a href="{{ route('admin.lokasi') }}" class="px-6 py-2.5 font-bold text-[#7A6B63] hover:text-[#2C1810] transition">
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