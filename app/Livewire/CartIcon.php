<?php

namespace App\Livewire;

use Livewire\Component;

class CartIcon extends Component
{
    public int $count = 0;

    protected $listeners = ['cart-updated' => 'updateCount'];

    public function mount(): void
    {
        $this->updateCount();
    }

    public function updateCount(): void
    {
        $this->count = collect(session('cart', []))->sum('qty');
    }

    public function render()
    {
        return view('livewire.cart-icon');
    }
}
