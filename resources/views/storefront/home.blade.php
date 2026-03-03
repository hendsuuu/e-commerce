<x-storefront-layout title="Beranda - {{ config('shop.name') }}">
    {{-- Hero / Carousel --}}
    @if($carousels->count() > 0)
    <section x-data="{
        current: 0,
        total: {{ $carousels->count() }},
        autoplay: null,
        startAutoplay() {
            this.autoplay = setInterval(() => this.next(), 5000);
        },
        stopAutoplay() {
            clearInterval(this.autoplay);
        },
        next() {
            this.current = (this.current + 1) % this.total;
        },
        prev() {
            this.current = (this.current - 1 + this.total) % this.total;
        }
    }" x-init="startAutoplay()" @mouseenter="stopAutoplay()" @mouseleave="startAutoplay()" class="relative overflow-hidden bg-gray-900">
        <div class="relative h-[50vh] sm:h-[60vh] lg:h-[70vh]">
            @foreach($carousels as $index => $carousel)
            <div x-show="current === {{ $index }}"
                 x-transition:enter="transition ease-out duration-700"
                 x-transition:enter-start="opacity-0 scale-105"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-500"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="absolute inset-0">
                <div class="absolute inset-0 bg-gradient-to-r from-gray-900/80 via-gray-900/50 to-transparent z-10"></div>
                <img src="{{ $carousel->image_url }}" alt="{{ $carousel->title }}" class="w-full h-full object-cover">
                <div class="absolute inset-0 z-20 flex items-center">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                        <div class="max-w-lg">
                            @if($carousel->title)
                            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white leading-tight mb-4">{{ $carousel->title }}</h2>
                            @endif
                            @if($carousel->subtitle)
                            <p class="text-base sm:text-lg text-gray-200 mb-6">{{ $carousel->subtitle }}</p>
                            @endif
                            @if($carousel->cta_text && $carousel->cta_link)
                            <a href="{{ $carousel->cta_link }}" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-3 rounded-xl transition-all hover:shadow-lg hover:shadow-indigo-600/30 active:scale-95">
                                {{ $carousel->cta_text }}
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Navigation Arrows --}}
        <button @click="prev()" class="absolute left-3 top-1/2 -translate-y-1/2 z-30 bg-white/20 hover:bg-white/40 backdrop-blur-sm text-white p-2 rounded-full transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </button>
        <button @click="next()" class="absolute right-3 top-1/2 -translate-y-1/2 z-30 bg-white/20 hover:bg-white/40 backdrop-blur-sm text-white p-2 rounded-full transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </button>

        {{-- Dots --}}
        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 z-30 flex gap-2">
            @foreach($carousels as $index => $carousel)
            <button @click="current = {{ $index }}" :class="current === {{ $index }} ? 'bg-white w-8' : 'bg-white/50 w-2'" class="h-2 rounded-full transition-all duration-300"></button>
            @endforeach
        </div>
    </section>
    @endif

    {{-- Best Sellers --}}
    @if($bestSellers->count() > 0)
    <section class="py-12 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900">Produk Terlaris 🔥</h2>
                    <p class="text-gray-500 mt-1">Produk paling diminati pelanggan kami</p>
                </div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
                @foreach($bestSellers as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- All Products --}}
    <section id="products" class="py-12 sm:py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-900">Semua Produk</h2>
                <p class="text-gray-500 mt-2">Temukan produk yang kamu butuhkan</p>
            </div>
            @livewire('product-catalog')
        </div>
    </section>
</x-storefront-layout>
