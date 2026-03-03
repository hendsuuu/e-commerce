<x-storefront-layout title="{{ $product->name }} - {{ config('shop.name') }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
            <a href="{{ route('home') }}" class="hover:text-indigo-600 transition">Beranda</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ route('home') }}#products" class="hover:text-indigo-600 transition">Produk</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-gray-900 font-medium">{{ $product->name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">
            {{-- Image Gallery --}}
            <div x-data="{ activeImage: '{{ $product->image_url }}' }">
                <div class="aspect-square bg-gray-100 rounded-2xl overflow-hidden mb-4">
                    <img :src="activeImage" alt="{{ $product->name }}" class="w-full h-full object-cover">
                </div>
                @if($product->images->count() > 0)
                <div class="flex gap-3 overflow-x-auto pb-2">
                    <button @click="activeImage = '{{ $product->image_url }}'" class="flex-shrink-0 w-20 h-20 rounded-lg overflow-hidden border-2 transition" :class="activeImage === '{{ $product->image_url }}' ? 'border-indigo-600' : 'border-gray-200 hover:border-gray-400'">
                        <img src="{{ $product->image_url }}" alt="Main" class="w-full h-full object-cover">
                    </button>
                    @foreach($product->images as $img)
                    <button @click="activeImage = '{{ $img->image_url }}'" class="flex-shrink-0 w-20 h-20 rounded-lg overflow-hidden border-2 transition" :class="activeImage === '{{ $img->image_url }}' ? 'border-indigo-600' : 'border-gray-200 hover:border-gray-400'">
                        <img src="{{ $img->image_url }}" alt="Gallery" class="w-full h-full object-cover">
                    </button>
                    @endforeach
                </div>
                @endif
            </div>

            {{-- Product Info --}}
            <div>
                <div class="mb-4">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-indigo-50 text-indigo-700">
                        {{ $product->category->name }}
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-4">{{ $product->name }}</h1>

                {{-- Price --}}
                <div class="mb-6">
                    @if($product->discount && $product->discount > 0)
                        <div class="flex items-center gap-3">
                            <span class="text-3xl font-bold text-indigo-600">Rp {{ number_format($product->final_price, 0, ',', '.') }}</span>
                            <span class="text-lg text-gray-400 line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            <span class="bg-red-100 text-red-700 text-xs font-semibold px-2 py-1 rounded-full">-{{ $product->discount_percent }}%</span>
                        </div>
                    @else
                        <span class="text-3xl font-bold text-indigo-600">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    @endif
                </div>

                {{-- Stock & Sold --}}
                <div class="flex items-center gap-4 mb-6 text-sm">
                    <div class="flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full {{ $product->stock > 0 ? 'bg-green-500' : 'bg-red-500' }}"></span>
                        <span class="{{ $product->stock > 0 ? 'text-green-700' : 'text-red-700' }}">
                            {{ $product->stock > 0 ? 'Stok: ' . $product->stock : 'Stok Habis' }}
                        </span>
                    </div>
                    @if($product->sold_count > 0)
                    <span class="text-gray-500">{{ $product->sold_count }} terjual</span>
                    @endif
                </div>

                {{-- Description --}}
                <div class="prose prose-sm max-w-none text-gray-600 mb-8">
                    {!! nl2br(e($product->description)) !!}
                </div>

                {{-- Add to Cart --}}
                @if($product->stock > 0)
                    @livewire('add-to-cart', ['product' => $product])
                @else
                    <div class="bg-gray-100 rounded-xl p-4 text-center text-gray-500">
                        <p class="font-medium">Produk sedang tidak tersedia</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Related Products --}}
        @if($relatedProducts->count() > 0)
        <section class="mt-16">
            <h3 class="text-xl font-bold text-gray-900 mb-6">Produk Terkait</h3>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
                @foreach($relatedProducts as $related)
                    <x-product-card :product="$related" />
                @endforeach
            </div>
        </section>
        @endif
    </div>
</x-storefront-layout>
