@props(['menu'])

<div class="flex flex-col h-full overflow-hidden transition-shadow duration-300 bg-white shadow-md rounded-xl hover:shadow-lg">
    
    <a href="{{ route('menu.show', $menu->id) }}" 
       x-data="{ 
            activeSlide: 0, 
            slides: [
                '{{ asset('storage/' . $menu->gambar) }}', 
                @foreach($menu->images as $img) 
                    '{{ asset('storage/' . $img->image_path) }}', 
                @endforeach
            ] 
        }" 
        class="relative block w-full h-48 bg-gray-200 cursor-pointer group">
        
        <template x-for="(slide, index) in slides" :key="index">
            <div x-show="activeSlide === index" 
                 x-transition:enter="transition opacity duration-500"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 class="absolute inset-0">
                <img :src="slide" alt="{{ $menu->nama }}" class="object-cover w-full h-full">
            </div>
        </template>

        <button x-show="slides.length > 1" @click.stop.prevent="activeSlide = activeSlide === 0 ? slides.length - 1 : activeSlide - 1" class="absolute z-10 p-1 text-white transition -translate-y-1/2 rounded-full opacity-0 left-2 top-1/2 bg-black/50 hover:bg-black/70 group-hover:opacity-100">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </button>

        <button x-show="slides.length > 1" @click.stop.prevent="activeSlide = activeSlide === slides.length - 1 ? 0 : activeSlide + 1" class="absolute z-10 p-1 text-white transition -translate-y-1/2 rounded-full opacity-0 right-2 top-1/2 bg-black/50 hover:bg-black/70 group-hover:opacity-100">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        </button>

        <div class="absolute left-0 right-0 z-10 flex justify-center space-x-1 bottom-2" x-show="slides.length > 1">
            <template x-for="(slide, index) in slides" :key="index">
                <div :class="{'bg-white scale-110': activeSlide === index, 'bg-white/50': activeSlide !== index}" class="w-1.5 h-1.5 rounded-full shadow-sm transition-all duration-300"></div>
            </template>
        </div>
        
        <span class="absolute top-0 right-0 px-2 py-1 m-2 text-xs font-bold text-white uppercase rounded bg-red-600/80 backdrop-blur-sm">
            {{ $menu->kategori }}
        </span>
    </a> <div class="flex flex-col flex-grow p-4">
        
        <div class="flex-grow">
            <h3 class="text-lg font-bold text-gray-800">
                <a href="{{ route('menu.show', $menu->id) }}" class="transition hover:text-green-600">
                    {{ $menu->nama }}
                </a>
            </h3>
            <p class="mt-1 text-sm text-gray-500 line-clamp-2">{{ $menu->deskripsi }}</p>
        </div>
        
        <div class="pt-4 mt-4 border-t border-gray-100" 
             x-data="{ 
                selectedVariant: null,
                basePrice: {{ $menu->harga }}
             }">
            
            @if($menu->variants->count() > 0)
                <div class="mb-3">
                    <label class="block mb-1 text-xs font-bold text-gray-500 uppercase">Pilih Varian:</label>
                    <select x-model="selectedVariant" class="w-full text-sm border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500">
                        <option value="">-- Pilih --</option>
                        @foreach($menu->variants as $v)
                            <option value="{{ $v->id }}|{{ $v->nama_varian }}|{{ $v->harga }}">
                                {{ $v->nama_varian }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-lg font-bold text-green-700" 
                          x-text="selectedVariant ? 'Rp ' + new Intl.NumberFormat('id-ID').format(selectedVariant.split('|')[2]) : 'Rp {{ number_format($menu->harga, 0, ',', '.') }}'">
                    </span>
                    
                    <button @click="
                        if(!selectedVariant) { alert('Harap pilih varian dulu!'); return; }
                        let data = selectedVariant.split('|');
                        $dispatch('add-to-cart', {
                            id: {{ $menu->id }} + '-' + data[0], 
                            nama: '{{ $menu->nama }} (' + data[1] + ')',
                            harga: parseInt(data[2]),
                            foto: '{{ $menu->gambar }}'
                        })" 
                        class="flex items-center gap-2 px-4 py-2 text-sm font-bold text-white transition bg-green-600 rounded-lg shadow-md hover:bg-green-700 active:scale-95">
                        <span>+ Keranjang</span>
                    </button>
                </div>

            @else
                <div class="flex items-center justify-between">
                    <span class="text-lg font-bold text-green-700">
                        Rp {{ number_format($menu->harga, 0, ',', '.') }}
                    </span>
                    
                    <button @click="$dispatch('add-to-cart', { 
                                id: {{ $menu->id }}, 
                                nama: '{{ $menu->nama }}', 
                                harga: {{ $menu->harga }},
                                foto: '{{ $menu->gambar }}' 
                            })" 
                            class="flex items-center gap-2 px-4 py-2 text-sm font-bold text-white transition bg-green-600 rounded-lg shadow-md hover:bg-green-700 active:scale-95">
                        <span>+ Keranjang</span>
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>