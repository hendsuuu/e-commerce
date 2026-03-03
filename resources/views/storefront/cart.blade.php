<x-storefront-layout title="Keranjang - {{ config('shop.name') }}">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-8">Keranjang Belanja</h1>
        @livewire('cart-manager')
    </div>
</x-storefront-layout>
