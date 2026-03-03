@props(['product'])

<a href="{{ route('product.show', $product) }}" class="group block bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 hover:border-indigo-100">
    <div class="relative aspect-square overflow-hidden bg-gray-100">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
        @if($product->discount && $product->discount > 0)
            <span class="absolute top-2 left-2 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-lg">-{{ $product->discount_percent }}%</span>
        @endif
        @if($product->best_seller)
            <span class="absolute top-2 right-2 bg-amber-500 text-white text-xs font-bold px-2 py-1 rounded-lg">🔥 Terlaris</span>
        @endif
        @if($product->stock <= 0)
            <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                <span class="bg-white text-gray-900 font-bold text-sm px-3 py-1 rounded-full">Stok Habis</span>
            </div>
        @endif
    </div>
    <div class="p-3 sm:p-4">
        <span class="text-xs text-indigo-600 font-medium">{{ $product->category->name ?? '' }}</span>
        <h3 class="font-semibold text-gray-900 mt-1 text-sm sm:text-base line-clamp-2 group-hover:text-indigo-600 transition">{{ $product->name }}</h3>
        <div class="mt-2">
            @if($product->discount && $product->discount > 0)
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="font-bold text-indigo-600 text-sm sm:text-base">Rp {{ number_format($product->final_price, 0, ',', '.') }}</span>
                    <span class="text-xs text-gray-400 line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                </div>
            @else
                <span class="font-bold text-indigo-600 text-sm sm:text-base">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
            @endif
        </div>
        @if($product->sold_count > 0)
            <p class="text-xs text-gray-400 mt-1">{{ $product->sold_count }} terjual</p>
        @endif
    </div>
</a>
