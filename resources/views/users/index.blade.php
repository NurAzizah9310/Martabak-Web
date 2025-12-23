<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold leading-tight text-[#2C1810] flex items-center gap-2">
                <i class="fa-solid fa-users-gear text-[#2C1810]"></i>
                {{ __('Manajemen Pengguna') }}
            </h2>
            <span class="text-xs font-bold text-[#7A6B63] bg-white px-3 py-1 rounded-full border border-[#E5DACE]">
                Total: {{ $users->count() }} User
            </span>
        </div>
    </x-slot>

    <div class="py-12 bg-[#F9F5F0] min-h-screen">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            
            {{-- NOTIFIKASI SUKSES --}}
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" class="flex items-center justify-between p-4 mb-6 text-white transition-all duration-500 transform bg-green-600 shadow-lg rounded-xl">
                    <div class="flex items-center gap-3">
                        <i class="text-xl fa-solid fa-circle-check"></i>
                        <span class="font-bold">{{ session('success') }}</span>
                    </div>
                    <button @click="show = false" class="text-white hover:text-green-200"><i class="fa-solid fa-xmark"></i></button>
                </div>
            @endif

            {{-- NOTIFIKASI ERROR --}}
            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" class="flex items-center justify-between p-4 mb-6 text-white transition-all duration-500 transform bg-red-600 shadow-lg rounded-xl">
                    <div class="flex items-center gap-3">
                        <i class="text-xl fa-solid fa-triangle-exclamation"></i>
                        <span class="font-bold">{{ session('error') }}</span>
                    </div>
                    <button @click="show = false" class="text-white hover:text-red-200"><i class="fa-solid fa-xmark"></i></button>
                </div>
            @endif

            {{-- TABEL USER --}}
            <div class="bg-white border border-[#E5DACE] shadow-xl rounded-[2rem] overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#2C1810] text-[#E5DACE] text-xs uppercase tracking-wider">
                                {{-- KOLOM ID --}}
                                <th class="p-5 font-bold border-b border-[#4A3B32] w-16 text-center">ID</th>
                                
                                <th class="p-5 font-bold border-b border-[#4A3B32]">User Info</th>
                                <th class="p-5 font-bold border-b border-[#4A3B32]">Role</th>
                                <th class="p-5 font-bold border-b border-[#4A3B32]">Bergabung</th>
                                <th class="p-5 font-bold text-center border-b border-[#4A3B32]">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E5DACE]">
                            @foreach ($users as $user)
                                <tr class="hover:bg-[#F9F5F0] transition-colors duration-200 group">
                                    
                                    {{-- DATA ID --}}
                                    <td class="p-5 text-center">
                                        <span class="font-mono text-xs font-bold text-[#C69C6D] bg-[#2C1810] px-2 py-1 rounded">
                                            #{{ $user->id }}
                                        </span>
                                    </td>

                                    {{-- Kolom Info User --}}
                                    <td class="p-5">
                                        <div class="flex items-center gap-4">
                                            <div class="relative w-12 h-12">
                                                <img class="object-cover w-full h-full rounded-full border-2 border-[#E5DACE] group-hover:border-[#C69C6D] transition-colors" 
                                                     src="{{ $user->profile_photo_url }}" 
                                                     alt="{{ $user->name }}" />
                                                @if($user->id === auth()->id())
                                                    <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 border-2 border-white rounded-full" title="Online (Anda)"></div>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="font-bold text-[#2C1810] text-sm">{{ $user->name }}</div>
                                                <div class="text-xs text-[#7A6B63]">{{ $user->email }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Kolom Role --}}
                                    <td class="p-5">
                                        @if($user->role === 'admin')
                                            <span class="inline-flex items-center gap-1 px-3 py-1 text-[10px] font-bold tracking-wide text-[#2C1810] uppercase bg-[#C69C6D] rounded-full shadow-sm">
                                                <i class="text-xs fa-solid fa-crown"></i> Admin
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-3 py-1 text-[10px] font-bold tracking-wide text-[#7A6B63] uppercase bg-[#E5DACE]/50 border border-[#E5DACE] rounded-full">
                                                <i class="text-xs fa-solid fa-user"></i> User
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Kolom Bergabung --}}
                                    <td class="p-5">
                                        <div class="text-xs font-bold text-[#2C1810]">
                                            {{ $user->created_at->format('d M Y') }}
                                        </div>
                                        <div class="text-[10px] text-[#7A6B63]">
                                            {{ $user->created_at->diffForHumans() }}
                                        </div>
                                    </td>

                                    {{-- Kolom Aksi --}}
                                    <td class="p-5 text-center">
                                        @if($user->id !== auth()->id())
                                            <div class="flex items-center justify-center gap-2 transition-opacity opacity-80 group-hover:opacity-100">
                                                
                                                {{-- Tombol Ganti Role --}}
                                                <form action="{{ route('user.update.role', $user->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit" 
                                                            class="w-8 h-8 flex items-center justify-center rounded-lg transition-all duration-200 border
                                                                   {{ $user->role === 'admin' 
                                                                      ? 'text-orange-600 border-orange-200 hover:bg-orange-50 hover:border-orange-400' 
                                                                      : 'text-blue-600 border-blue-200 hover:bg-blue-50 hover:border-blue-400' }}"
                                                            title="{{ $user->role === 'admin' ? 'Turunkan jadi User' : 'Angkat jadi Admin' }}">
                                                        <i class="fa-solid {{ $user->role === 'admin' ? 'fa-arrow-down' : 'fa-arrow-up' }}"></i>
                                                    </button>
                                                </form>

                                                {{-- Tombol Hapus --}}
                                                <form action="{{ route('user.destroy', $user->id) }}" method="POST" onsubmit="return confirm('⚠️ PERINGATAN:\n\nYakin ingin menghapus user {{ $user->name }}?\nTindakan ini PERMANEN!');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="flex items-center justify-center w-8 h-8 text-red-500 transition-all duration-200 border border-red-200 rounded-lg hover:bg-red-50 hover:text-red-700 hover:border-red-400"
                                                            title="Hapus User">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>

                                            </div>
                                        @else
                                            <span class="text-[10px] italic text-gray-400 bg-gray-50 px-2 py-1 rounded border border-gray-100">
                                                Akun Anda
                                            </span>
                                        @endif
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if(method_exists($users, 'links'))
                    <div class="px-6 py-4 bg-[#F9F5F0] border-t border-[#E5DACE]">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>