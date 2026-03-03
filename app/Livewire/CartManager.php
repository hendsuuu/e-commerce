<?php

namespace App\Livewire;

use App\Models\Product;
use Livewire\Component;

class CartManager extends Component
{
    public array $cart = [];
    public int $cartCount = 0;

    protected $listeners = ['addToCart', 'cartUpdated' => 'loadCart'];

    public function mount(): void
    {
        $this->loadCart();
    }

    public function loadCart(): void
    {
        $this->cart = session('cart', []);
        $this->cartCount = collect($this->cart)->sum('qty');
    }

    public function addToCart(int $productId, int $qty = 1): void
    {
        $product = Product::find($productId);
        if (!$product) return;

        $cart = session('cart', []);
        $key = (string) $productId;

        if (isset($cart[$key])) {
            $cart[$key]['qty'] += $qty;
        } else {
            $cart[$key] = [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'price' => $product->final_price,
                'original_price' => (float) $product->price,
                'image' => $product->image_url,
                'qty' => $qty,
                'stock' => $product->stock,
            ];
        }

        // Ensure qty doesn't exceed stock
        if ($cart[$key]['qty'] > $product->stock) {
            $cart[$key]['qty'] = $product->stock;
        }

        session(['cart' => $cart]);
        $this->loadCart();
        
        $this->dispatch('cart-updated');
        $this->dispatch('show-notification', message: $product->name . ' ditambahkan ke keranjang!');
    }

    public function updateQty(string $key, int $qty): void
    {
        $cart = session('cart', []);
        
        if (isset($cart[$key])) {
            if ($qty <= 0) {
                unset($cart[$key]);
            } else {
                $cart[$key]['qty'] = min($qty, $cart[$key]['stock']);
            }
        }

        session(['cart' => $cart]);
        $this->loadCart();
        $this->dispatch('cart-updated');
    }

    public function removeItem(string $key): void
    {
        $cart = session('cart', []);
        unset($cart[$key]);
        session(['cart' => $cart]);
        $this->loadCart();
        $this->dispatch('cart-updated');
    }

    public function clearCart(): void
    {
        session()->forget('cart');
        $this->loadCart();
        $this->dispatch('cart-updated');
    }

    public function getCartTotal(): float
    {
        return collect($this->cart)->sum(fn($item) => $item['price'] * $item['qty']);
    }

    public function render()
    {
        return view('livewire.cart-manager', [
            'cartTotal' => $this->getCartTotal(),
        ]);
    }
}
