<div>
    @if(count($cart) > 0)
        <div class="space-y-4">
            @foreach($cart as $key => $item)
            <div class="bg-white rounded-xl border border-gray-200 p-4 flex gap-4" wire:key="cart-{{ $key }}">
                <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-lg overflow-hidden bg-gray-100 flex-shrink-0">
                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                </div>
                <div class="flex-1 min-w-0">
                    <a href="{{ route('product.show', $item['slug']) }}" class="font-semibold text-gray-900 hover:text-indigo-600 transition text-sm sm:text-base line-clamp-2">{{ $item['name'] }}</a>
                    <p class="text-indigo-600 font-bold mt-1 text-sm sm:text-base">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                    @if($item['original_price'] > $item['price'])
                        <p class="text-xs text-gray-400 line-through">Rp {{ number_format($item['original_price'], 0, ',', '.') }}</p>
                    @endif
                    <div class="flex items-center justify-between mt-3">
                        <div class="flex items-center border border-gray-200 rounded-lg">
                            <button wire:click="updateQty('{{ $key }}', {{ $item['qty'] - 1 }})" class="px-3 py-1.5 text-gray-500 hover:text-indigo-600 hover:bg-gray-50 rounded-l-lg transition text-sm font-medium">−</button>
                            <span class="px-3 py-1.5 text-sm font-medium border-x border-gray-200 min-w-[40px] text-center">{{ $item['qty'] }}</span>
                            <button wire:click="updateQty('{{ $key }}', {{ $item['qty'] + 1 }})" class="px-3 py-1.5 text-gray-500 hover:text-indigo-600 hover:bg-gray-50 rounded-r-lg transition text-sm font-medium" {{ $item['qty'] >= $item['stock'] ? 'disabled' : '' }}>+</button>
                        </div>
                        <button wire:click="removeItem('{{ $key }}')" wire:confirm="Hapus item ini dari keranjang?" class="text-red-500 hover:text-red-700 transition p-1">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                </div>
                <div class="hidden sm:flex items-center">
                    <span class="font-bold text-gray-900">Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</span>
                </div>
            </div>
            @endforeach

            {{-- Summary --}}
            <div class="bg-white rounded-xl border border-gray-200 p-6 mt-6">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-gray-600">Total ({{ collect($cart)->sum('qty') }} item)</span>
                    <span class="text-xl font-bold text-gray-900">Rp {{ number_format($cartTotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex flex-col sm:flex-row gap-3">
                    <button wire:click="clearCart" wire:confirm="Kosongkan semua keranjang?" class="flex-1 px-4 py-3 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition text-sm font-medium">
                        Kosongkan Keranjang
                    </button>
                    <a href="{{ route('checkout') }}" class="flex-1 px-4 py-3 bg-indigo-600 text-white text-center rounded-xl hover:bg-indigo-700 transition text-sm font-medium">
                        Checkout via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-16">
            <svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Keranjang Kosong</h3>
            <p class="text-gray-500 mb-6">Belum ada produk di keranjang belanja kamu.</p>
            <a href="{{ route('home') }}#products" class="inline-flex items-center gap-2 bg-indigo-600 text-white px-6 py-3 rounded-xl hover:bg-indigo-700 transition font-medium text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"/></svg>
                Mulai Belanja
            </a>
        </div>
    @endif
</div>
