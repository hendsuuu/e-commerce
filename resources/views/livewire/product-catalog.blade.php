<div>
    {{-- Search & Filters --}}
    <div class="space-y-4 mb-8">
        {{-- Search --}}
        <div class="relative">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari produk..." class="w-full pl-12 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition text-sm">
            <div wire:loading wire:target="search" class="absolute right-4 top-1/2 -translate-y-1/2">
                <svg class="animate-spin h-5 w-5 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
            </div>
        </div>

        {{-- Category Pills --}}
        <div class="flex flex-wrap gap-2">
            <button wire:click="setCategory('')"
                    class="px-4 py-2 rounded-full text-sm font-medium transition-all {{ $category === '' ? 'bg-indigo-600 text-white shadow-md' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                Semua
            </button>
            @foreach($categories as $cat)
            <button wire:click="setCategory('{{ $cat->slug }}')"
                    class="px-4 py-2 rounded-full text-sm font-medium transition-all {{ $category === $cat->slug ? 'bg-indigo-600 text-white shadow-md' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                {{ $cat->name }}
            </button>
            @endforeach
        </div>

        {{-- Sort --}}
        <div class="flex items-center gap-2">
            <span class="text-sm text-gray-500">Urutkan:</span>
            <select wire:model.live="sort" class="text-sm border border-gray-200 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                <option value="latest">Terbaru</option>
                <option value="price_low">Harga Termurah</option>
                <option value="price_high">Harga Termahal</option>
                <option value="best_seller">Terlaris</option>
            </select>
        </div>
    </div>

    {{-- Loading Overlay --}}
    <div wire:loading.delay wire:target="search, category, sort, setCategory, gotoPage, previousPage, nextPage" class="fixed inset-0 bg-white/50 z-40 flex items-center justify-center">
        <div class="bg-white rounded-xl shadow-lg p-4 flex items-center gap-3">
            <svg class="animate-spin h-5 w-5 text-indigo-600" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
            <span class="text-sm text-gray-600">Memuat...</span>
        </div>
    </div>

    {{-- Products Grid --}}
    @if($products->count() > 0)
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6" wire:loading.class="opacity-50" wire:target="search, category, sort, setCategory">
            @foreach($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-8">
            {{ $products->links() }}
        </div>
    @else
        <div class="text-center py-16">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Produk Tidak Ditemukan</h3>
            <p class="text-gray-500 text-sm">Coba ubah kata kunci pencarian atau filter kategori.</p>
            @if($search || $category)
                <button wire:click="$set('search', ''); $set('category', '')" class="mt-4 text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                    Reset Filter
                </button>
            @endif
        </div>
    @endif
</div>
