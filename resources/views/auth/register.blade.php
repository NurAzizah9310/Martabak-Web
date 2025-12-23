<x-guest-layout>
    <div class="min-h-screen flex flex-col justify-center items-center py-12 bg-[#F9F5F0]">
        
        <div class="w-full sm:max-w-md mt-6 px-8 py-10 bg-white shadow-2xl overflow-hidden sm:rounded-3xl border-2 border-[#C69C6D] relative">
            
            {{-- Header Member --}}
            <div class="flex flex-col items-center mb-8">
                <div class="p-3 bg-white rounded-full shadow-md mb-4 border border-[#E5DACE]">
                    <img src="{{ asset('images/logo-martabak.png') }}" class="object-cover w-16 h-16 rounded-full">
                </div>
                <h2 class="text-2xl font-black text-[#2C1810] uppercase tracking-widest border-b-2 border-[#C69C6D] pb-1">
                    DAFTAR MEMBER
                </h2>
                <p class="text-[#7A6B63] text-xs mt-2 font-bold tracking-wide">BUAT AKUN BARU MARTABAK MURI</p>
            </div>

            <x-validation-errors class="mb-4" />

            <form method="POST" action="{{ route('register') }}">
                @csrf

                {{-- Nama Lengkap --}}
                <div class="mb-4">
                    <x-label for="name" value="{{ __('Nama Lengkap') }}" class="text-[#2C1810] font-bold uppercase text-xs tracking-wider" />
                    <x-input id="name" 
                             class="block mt-2 w-full border-[#C69C6D] focus:border-[#2C1810] focus:ring-[#2C1810] rounded-xl shadow-sm bg-white py-3" 
                             type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Masukkan nama lengkap Anda" />
                </div>

                {{-- Email --}}
                <div class="mt-6 mb-4">
                    <x-label for="email" value="{{ __('Email') }}" class="text-[#2C1810] font-bold uppercase text-xs tracking-wider" />
                    <x-input id="email" 
                             class="block mt-2 w-full border-[#C69C6D] focus:border-[#2C1810] focus:ring-[#2C1810] rounded-xl shadow-sm bg-white py-3" 
                             type="email" name="email" :value="old('email')" required placeholder="Masukkan alamat email aktif" />
                </div>

                {{-- Password --}}
                <div class="mt-6 mb-4">
                    <x-label for="password" value="{{ __('Password') }}" class="text-[#2C1810] font-bold uppercase text-xs tracking-wider" />
                    <x-input id="password" 
                             class="block mt-2 w-full border-[#C69C6D] focus:border-[#2C1810] focus:ring-[#2C1810] rounded-xl shadow-sm bg-white py-3" 
                             type="password" name="password" required autocomplete="new-password" placeholder="Buat kata sandi baru" />
                </div>

                {{-- Konfirmasi Password --}}
                <div class="mt-6 mb-4">
                    <x-label for="password_confirmation" value="{{ __('Konfirmasi Password') }}" class="text-[#2C1810] font-bold uppercase text-xs tracking-wider" />
                    <x-input id="password_confirmation" 
                             class="block mt-2 w-full border-[#C69C6D] focus:border-[#2C1810] focus:ring-[#2C1810] rounded-xl shadow-sm bg-white py-3" 
                             type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi kata sandi" />
                </div>

                @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                    <div class="mt-6">
                        <x-label for="terms">
                            <div class="flex items-start">
                                <x-checkbox name="terms" id="terms" required class="text-[#2C1810] focus:ring-[#2C1810] border-[#C69C6D] mt-1" />

                                <div class="ml-2 text-sm text-[#7A6B63]">
                                    {!! __('Saya setuju dengan :terms_of_service dan :privacy_policy', [
                                            'terms_of_service' => '<a target="_blank" href="'.route('terms.show').'" class="underline text-[#2C1810] hover:text-[#C69C6D] font-bold">'.__('Ketentuan Layanan').'</a>',
                                            'privacy_policy' => '<a target="_blank" href="'.route('policy.show').'" class="underline text-[#2C1810] hover:text-[#C69C6D] font-bold">'.__('Kebijakan Privasi').'</a>',
                                    ]) !!}
                                </div>
                            </div>
                        </x-label>
                    </div>
                @endif

                <div class="flex flex-col items-center justify-center mt-8 space-y-4">
                    {{-- Button Daftar --}}
                    <button type="submit" class="w-full justify-center bg-[#2C1810] hover:bg-[#C69C6D] hover:text-[#2C1810] text-white font-black py-4 rounded-xl transition transform hover:-translate-y-1 text-base shadow-lg">
                        <i class="mr-2 fa-solid fa-user-plus"></i> {{ __('DAFTAR SEKARANG') }}
                    </button>
                    
                    {{-- Link Sudah Punya Akun --}}
                    <a class="text-sm text-[#7A6B63] hover:text-[#2C1810] underline transition font-medium" href="{{ route('login') }}">
                        {{ __('Sudah punya akun? Masuk di sini.') }}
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