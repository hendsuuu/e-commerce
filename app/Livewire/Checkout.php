<?php

namespace App\Livewire;

use App\Helpers\WhatsAppHelper;
use Livewire\Component;

class Checkout extends Component
{
    public string $name = '';
    public string $phone = '';
    public string $address = '';
    public string $notes = '';
    public array $cart = [];

    protected $rules = [
        'name' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'address' => 'required|string|max:500',
        'notes' => 'nullable|string|max:500',
    ];

    protected $messages = [
        'name.required' => 'Nama wajib diisi.',
        'phone.required' => 'Nomor WhatsApp wajib diisi.',
        'address.required' => 'Alamat wajib diisi.',
    ];

    public function mount(): void
    {
        $this->cart = session('cart', []);
        
        if (empty($this->cart)) {
            return;
        }
    }

    public function getCartTotalProperty(): float
    {
        return collect($this->cart)->sum(fn($item) => $item['price'] * $item['qty']);
    }

    public function checkout(): void
    {
        $this->validate();

        if (empty($this->cart)) {
            session()->flash('error', 'Keranjang kosong!');
            return;
        }

        $url = WhatsAppHelper::generateCheckoutUrl($this->cart, [
            'name' => $this->name,
            'phone' => $this->phone,
            'address' => $this->address,
            'notes' => $this->notes,
        ]);

        // Clear cart after checkout
        session()->forget('cart');
        $this->dispatch('cart-updated');

        // Open WhatsApp in new tab via JS
        $this->js("window.open('" . str_replace("'", "\\'", $url) . "', '_blank')");

        session()->flash('success', 'Pesanan berhasil dikirim ke WhatsApp!');
        $this->cart = [];
    }

    public function render()
    {
        return view('livewire.checkout');
    }
}
