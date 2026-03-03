<div>
    @if($product->stock > 0)
    <div class="flex items-center gap-3 mb-4">
        <div class="flex items-center border border-gray-200 rounded-xl">
            <button wire:click="decrement" class="px-4 py-3 text-gray-500 hover:text-indigo-600 hover:bg-gray-50 rounded-l-xl transition font-medium">−</button>
            <span class="px-4 py-3 font-medium border-x border-gray-200 min-w-[50px] text-center">{{ $qty }}</span>
            <button wire:click="increment" class="px-4 py-3 text-gray-500 hover:text-indigo-600 hover:bg-gray-50 rounded-r-xl transition font-medium" {{ $qty >= $product->stock ? 'disabled' : '' }}>+</button>
        </div>
        <span class="text-sm text-gray-500">Stok: {{ $product->stock }}</span>
    </div>
    <button wire:click="addToCart" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3.5 px-6 rounded-xl transition-all hover:shadow-lg hover:shadow-indigo-600/30 active:scale-[0.98] flex items-center justify-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
        Tambah ke Keranjang
    </button>
    @endif
</div>
