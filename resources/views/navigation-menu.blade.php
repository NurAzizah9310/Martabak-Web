<nav x-data="{ open: false }" class="bg-[#2C1810] border-b border-[#C69C6D] sticky top-0 z-50">
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="flex justify-between h-24">
            
            <div class="flex items-center">
                <div class="flex items-center shrink-0">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                        <img src="{{ asset('images/logo-martabak.png') }}" 
                             class="block w-auto h-10 rounded-full border border-[#C69C6D] group-hover:scale-105 transition duration-300" />
                        <span class="text-xl font-black tracking-tighter text-[#F9F5F0] font-serif hidden md:block">
                            MURI <span class="text-[#C69C6D]">ADMIN.</span>
                        </span>
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ml-16 sm:flex">
                    <x-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')" 
                        class="text-base font-medium tracking-wide transition-colors duration-300 border-none
                        {{ request()->routeIs('dashboard') ? '!text-[#C69C6D] font-bold' : 'text-[#E5DACE]/70 hover:text-[#E5DACE]' }}">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    
                    @if(Auth::user()->role === 'admin')
                        <x-nav-link href="{{ route('user.index') }}" :active="request()->routeIs('user.index')" 
                            class="text-base font-medium tracking-wide transition-colors duration-300 border-none
                            {{ request()->routeIs('user.index') ? '!text-[#C69C6D] font-bold' : 'text-[#E5DACE]/70 hover:text-[#E5DACE]' }}">
                            {{ __('User') }}
                        </x-nav-link>

                        <x-nav-link href="{{ route('admin.menu') }}" :active="request()->routeIs('admin.menu*')" 
                            class="text-base font-medium tracking-wide transition-colors duration-300 border-none
                            {{ request()->routeIs('admin.menu*') ? '!text-[#C69C6D] font-bold' : 'text-[#E5DACE]/70 hover:text-[#E5DACE]' }}">
                            {{ __('Menu') }}
                        </x-nav-link>

                        <x-nav-link href="{{ route('admin.lokasi') }}" :active="request()->routeIs('admin.lokasi*')" 
                            class="text-base font-medium tracking-wide transition-colors duration-300 border-none
                            {{ request()->routeIs('admin.lokasi*') ? '!text-[#C69C6D] font-bold' : 'text-[#E5DACE]/70 hover:text-[#E5DACE]' }}">
                            {{ __('Outlet') }}
                        </x-nav-link>

                        <x-nav-link href="{{ route('admin.promo') }}" :active="request()->routeIs('admin.promo*')" 
                            class="text-base font-medium tracking-wide transition-colors duration-300 border-none
                            {{ request()->routeIs('admin.promo*') ? '!text-[#C69C6D] font-bold' : 'text-[#E5DACE]/70 hover:text-[#E5DACE]' }}">
                            {{ __('Promo') }}
                        </x-nav-link>

                        <x-nav-link href="{{ route('admin.pengaturan') }}" :active="request()->routeIs('admin.pengaturan*')" 
                            class="text-base font-medium tracking-wide transition-colors duration-300 border-none
                            {{ request()->routeIs('admin.pengaturan*') ? '!text-[#C69C6D] font-bold' : 'text-[#E5DACE]/70 hover:text-[#E5DACE]' }}">
                            {{ __('Pengaturan') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden gap-6 sm:flex sm:items-center sm:ml-6">
                
                {{-- Link Website Simple --}}
                <a href="{{ route('beranda') }}" target="_blank" class="text-xs font-bold tracking-widest uppercase text-[#7A6B63] hover:text-[#C69C6D] transition">
                    Lihat Website ↗
                </a>

                <div class="relative ml-3">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            {{-- Tombol Profil "Pill Shape" (Tanpa Icon di Nama, hanya Foto/Avatar di kanan) --}}
                            <button class="flex items-center gap-3 pl-5 pr-1 py-1 bg-[#C69C6D] hover:bg-[#b58b5d] text-[#2C1810] rounded-full transition-all duration-300 group shadow-lg cursor-pointer border border-[#C69C6D]">
                                <span class="text-sm font-bold tracking-wide">
                                    {{ Auth::user()->name }}
                                </span>
                                
                                {{-- Lingkaran Foto Profile / Avatar --}}
                                <div class="w-9 h-9 bg-[#2C1810] rounded-full flex items-center justify-center text-[#C69C6D] overflow-hidden border-2 border-[#2C1810]">
                                    @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                                        <img class="object-cover w-full h-full" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                                    @else
                                        {{-- Inisial Nama (Jika tidak ada foto) --}}
                                        <span class="text-xs font-bold">{{ substr(Auth::user()->name, 0, 1) }}</span>
                                    @endif
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="block px-4 py-2 text-xs text-gray-400">
                                {{ __('Manage Account') }}
                            </div>

                            <x-dropdown-link href="{{ route('profile.show') }}">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                                <x-dropdown-link href="{{ route('api-tokens.index') }}">
                                    {{ __('API Tokens') }}
                                </x-dropdown-link>
                            @endif

                            <div class="border-t border-gray-200"></div>

                            <form method="POST" action="{{ route('logout') }}" x-data>
                                @csrf
                                <x-dropdown-link href="{{ route('logout') }}" @click.prevent="$root.submit();" class="font-bold text-red-600">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            </div>

            <div class="flex items-center -mr-2 sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-[#C69C6D] hover:text-white hover:bg-[#4A3B32] focus:outline-none transition duration-150 ease-in-out">
                    <svg class="w-6 h-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-[#23120b] border-t border-[#C69C6D]">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')" class="text-[#E5DACE] border-l-[#C69C6D]">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            
            @if(Auth::user()->role === 'admin')
                <x-responsive-nav-link href="{{ route('user.index') }}" :active="request()->routeIs('user.index')" class="text-[#E5DACE] border-l-[#C69C6D]">
                    {{ __('User') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link href="{{ route('admin.menu') }}" :active="request()->routeIs('admin.menu*')" class="text-[#E5DACE] border-l-[#C69C6D]">
                    {{ __('Menu') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link href="{{ route('admin.lokasi') }}" :active="request()->routeIs('admin.lokasi*')" class="text-[#E5DACE] border-l-[#C69C6D]">
                    {{ __('Outlet') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link href="{{ route('admin.promo') }}" :active="request()->routeIs('admin.promo*')" class="text-[#E5DACE] border-l-[#C69C6D]">
                    {{ __('Promo') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link href="{{ route('admin.pengaturan') }}" :active="request()->routeIs('admin.pengaturan*')" class="text-[#E5DACE] border-l-[#C69C6D]">
                    {{ __('Pengaturan') }}
                </x-responsive-nav-link>
            @endif
        </div>
        
        {{-- Mobile Profile --}}
        <div class="pt-4 pb-4 border-t border-[#C69C6D]">
            <div class="flex items-center px-4">
                <div class="shrink-0 me-3">
                    @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                        <img class="object-cover w-10 h-10 rounded-full border border-[#C69C6D]" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                    @else
                        <div class="w-10 h-10 rounded-full bg-[#C69C6D] flex items-center justify-center text-[#2C1810] font-bold">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    @endif
                </div>
                <div>
                    <div class="font-bold text-base text-[#E5DACE]">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-[#7A6B63]">{{ Auth::user()->email }}</div>
                </div>
            </div>
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link href="{{ route('profile.show') }}" class="text-[#E5DACE]">
                    {{ __('Profile') }}
                </x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}" x-data>
                    @csrf
                    <x-responsive-nav-link href="{{ route('logout') }}" @click.prevent="$root.submit();" class="text-red-400">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>