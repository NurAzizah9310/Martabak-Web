<x-guest-layout>
    <div class="min-h-screen flex flex-col justify-center items-center py-12 bg-[#F9F5F0]">
        
        <div class="w-full sm:max-w-md mt-6 px-8 py-10 bg-white shadow-2xl overflow-hidden sm:rounded-3xl border-2 border-[#C69C6D] relative">
            
            {{-- Header Member --}}
            <div class="flex flex-col items-center mb-8">
                <div class="p-3 bg-white rounded-full shadow-md mb-4 border border-[#E5DACE]">
                    <img src="{{ asset('images/logo-martabak.png') }}" class="object-cover w-16 h-16 rounded-full">
                </div>
                <h2 class="text-2xl font-black text-[#2C1810] uppercase tracking-widest border-b-2 border-[#C69C6D] pb-1">
                    LOGIN USER
                </h2>
                <p class="text-[#7A6B63] text-xs mt-2 font-bold tracking-wide">SELAMAT DATANG DI MARTABAK MURI</p>
            </div>

            <x-validation-errors class="mb-4" />

            @if (session('status'))
                <div class="mb-4 text-sm font-medium text-green-600">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email Input --}}
                <div class="mb-4">
                    <x-label for="email" value="{{ __('Email') }}" class="text-[#2C1810] font-bold uppercase text-xs tracking-wider" />
                    <x-input id="email" 
                             class="block mt-2 w-full border-[#C69C6D] focus:border-[#2C1810] focus:ring-[#2C1810] rounded-xl shadow-sm bg-white py-3" 
                             type="email" name="email" :value="old('email')" required autofocus placeholder="Masukkan alamat email Anda" />
                </div>

                {{-- Password Input --}}
                <div class="mt-6">
                    <x-label for="password" value="{{ __('Password') }}" class="text-[#2C1810] font-bold uppercase text-xs tracking-wider" />
                    <x-input id="password" 
                             class="block mt-2 w-full border-[#C69C6D] focus:border-[#2C1810] focus:ring-[#2C1810] rounded-xl shadow-sm bg-white py-3" 
                             type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
                </div>

                <div class="flex items-center justify-between mt-4">
                    {{-- Remember Me --}}
                    <label for="remember_me" class="flex items-center">
                        <x-checkbox id="remember_me" name="remember" class="text-[#2C1810] focus:ring-[#2C1810] border-[#C69C6D]" />
                        <span class="ml-2 text-sm text-[#7A6B63] font-bold">{{ __('Ingat perangkat ini') }}</span>
                    </label>

                    {{-- Lupa Password --}}
                    @if (Route::has('password.request'))
                        <a class="text-sm text-[#C69C6D] hover:text-[#2C1810] transition underline font-medium" href="{{ route('password.request') }}">
                            {{ __('Lupa Password?') }}
                        </a>
                    @endif
                </div>

                {{-- Button Masuk --}}
                <div class="flex items-center justify-end mt-8">
                    <button type="submit" class="w-full justify-center bg-[#2C1810] hover:bg-[#C69C6D] hover:text-[#2C1810] text-white font-black py-4 rounded-xl transition transform hover:-translate-y-1 text-base shadow-lg">
                        <i class="mr-2 fa-solid fa-right-to-bracket"></i> {{ __('MASUK') }}
                    </button>
                </div>
                
                {{-- Divider --}}
                <div class="relative flex items-center py-6">
                    <div class="flex-grow border-t border-[#E5DACE]"></div>
                    <span class="flex-shrink-0 mx-4 text-[#7A6B63] text-xs font-bold uppercase">Belum Punya Akun?</span>
                    <div class="flex-grow border-t border-[#E5DACE]"></div>
                </div>

                {{-- Link Daftar --}}
                <div class="text-center">
                    <a href="{{ route('register') }}" class="w-full py-2.5 block text-sm font-bold text-[#2C1810] bg-[#E5DACE] rounded-xl hover:bg-[#C69C6D]/50 transition-colors border border-[#E5DACE]">
                        {{ __('DAFTAR MEMBER BARU') }}
                    </a>
                </div>
            </form>
            
            {{-- Hiasan Sudut --}}
            <div class="absolute top-0 right-0 -mt-4 -mr-4 w-20 h-20 bg-[#C69C6D] opacity-20 rounded-full blur-xl"></div>
            <div class="absolute bottom-0 left-0 -mb-4 -ml-4 w-20 h-20 bg-[#2C1810] opacity-10 rounded-full blur-xl"></div>
        </div>
        
        <div class="mt-8 text-[#7A6B63] text-xs opacity-70">
            &copy; {{ date('Y') }} Martabak Bangka Muri.
        </div>
    </div>
</x-guest-layout>