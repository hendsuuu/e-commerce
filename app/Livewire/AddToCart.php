<?php

namespace App\Livewire;

use App\Models\Product;
use Livewire\Component;

class AddToCart extends Component
{
    public Product $product;
    public int $qty = 1;

    public function mount(Product $product): void
    {
        $this->product = $product;
    }

    public function increment(): void
    {
        if ($this->qty < $this->product->stock) {
            $this->qty++;
        }
    }

    public function decrement(): void
    {
        if ($this->qty > 1) {
            $this->qty--;
        }
    }

    public function addToCart(): void
    {
        $product = $this->product;
        $cart = session('cart', []);
        $key = (string) $product->id;

        if (isset($cart[$key])) {
            $cart[$key]['qty'] += $this->qty;
        } else {
            $cart[$key] = [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'price' => $product->final_price,
                'original_price' => (float) $product->price,
                'image' => $product->image_url,
                'qty' => $this->qty,
                'stock' => $product->stock,
            ];
        }

        // Ensure qty doesn't exceed stock
        if ($cart[$key]['qty'] > $product->stock) {
            $cart[$key]['qty'] = $product->stock;
        }

        session(['cart' => $cart]);
        $this->qty = 1;

        $this->dispatch('cart-updated');
        $this->dispatch('show-notification', message: $product->name . ' ditambahkan ke keranjang!');
    }

    public function render()
    {
        return view('livewire.add-to-cart');
    }
}
