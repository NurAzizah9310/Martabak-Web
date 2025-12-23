<x-guest-layout>
    {{-- BACKGROUND GELAP (COKELAT TUA) UNTUK ADMIN --}}
    <div class="min-h-screen flex flex-col justify-center items-center pt-6 sm:pt-0 bg-[#2C1810]">
        
        <div class="w-full sm:max-w-md mt-6 px-8 py-10 bg-[#F9F5F0] shadow-2xl overflow-hidden sm:rounded-3xl border-2 border-[#C69C6D] relative">
            
            {{-- Header Admin --}}
            <div class="flex flex-col items-center mb-8">
                <div class="p-3 bg-white rounded-full shadow-md mb-4 border border-[#E5DACE]">
                    <img src="{{ asset('images/logo-martabak.png') }}" class="w-16 h-16 rounded-full">
                </div>
                <h2 class="text-2xl font-black text-[#2C1810] uppercase tracking-widest border-b-2 border-[#C69C6D] pb-1">
                    Administrator
                </h2>
                <p class="text-[#7A6B63] text-xs mt-2 font-bold tracking-wide">PANEL PENGELOLA MARTABAK MURI</p>
            </div>

            <x-validation-errors class="mb-4" />

            @if (session('status'))
                <div class="mb-4 font-medium text-sm text-[#C69C6D]">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Form Login Admin --}}
            {{-- Pastikan route action mengarah ke 'admin.login.submit' sesuai web.php Anda --}}
            <form method="POST" action="{{ route('admin.login.submit') }}">
                @csrf

                <div>
                    <x-label for="email" value="{{ __('Email Admin') }}" class="text-[#2C1810] font-bold uppercase text-xs tracking-wider" />
                    <x-input id="email" 
                             class="block mt-2 w-full border-[#C69C6D] focus:border-[#2C1810] focus:ring-[#2C1810] rounded-xl shadow-sm bg-white py-3" 
                             type="email" name="email" :value="old('email')" required autofocus />
                </div>

                <div class="mt-6">
                    <x-label for="password" value="{{ __('Password') }}" class="text-[#2C1810] font-bold uppercase text-xs tracking-wider" />
                    <x-input id="password" 
                             class="block mt-2 w-full border-[#C69C6D] focus:border-[#2C1810] focus:ring-[#2C1810] rounded-xl shadow-sm bg-white py-3" 
                             type="password" name="password" required autocomplete="current-password" />
                </div>

                <div class="block mt-4">
                    <label for="remember_me" class="flex items-center">
                        <x-checkbox id="remember_me" name="remember" class="text-[#2C1810] focus:ring-[#2C1810] border-[#C69C6D]" />
                        <span class="ml-2 text-sm text-[#7A6B63] font-bold">{{ __('Ingat perangkat ini') }}</span>
                    </label>
                </div>

                <div class="flex items-center justify-end mt-8">
                    <x-button class="w-full justify-center bg-[#2C1810] hover:bg-[#C69C6D] hover:text-[#2C1810] text-white font-black py-4 rounded-xl transition transform hover:-translate-y-1 text-base shadow-lg">
                        {{ __('MASUK DASHBOARD') }}
                    </x-button>
                </div>
                
                <div class="mt-6 text-center">
                    <a href="{{ route('beranda') }}" class="text-xs text-[#9D887A] hover:text-[#2C1810] transition underline">
                        &larr; Kembali ke Halaman Utama
                    </a>
                </div>
            </form>
            
            {{-- Hiasan Sudut --}}
            <div class="absolute top-0 right-0 -mt-4 -mr-4 w-20 h-20 bg-[#C69C6D] opacity-20 rounded-full blur-xl"></div>
            <div class="absolute bottom-0 left-0 -mb-4 -ml-4 w-20 h-20 bg-[#2C1810] opacity-10 rounded-full blur-xl"></div>
        </div>
        
        <div class="mt-8 text-[#E5DACE] text-xs opacity-50">
            &copy; {{ date('Y') }} Martabak Bangka Muri System.
        </div>
    </div>
</x-guest-layout>