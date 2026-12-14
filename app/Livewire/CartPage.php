<?php

namespace App\Livewire;

use App\Support\Cart;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Корзина — Мини-Маркет')]
class CartPage extends Component
{
    public bool $ordered = false;

    public function setQty(int $id, int $qty): void
    {
        Cart::set($id, $qty);
        $this->dispatch('cart-updated');
    }

    public function remove(int $id): void
    {
        Cart::set($id, 0);
        $this->dispatch('cart-updated');
    }

    public function checkout(): void
    {
        if (Cart::count() === 0) {
            return;
        }
        Cart::clear();
        $this->ordered = true;
        $this->dispatch('cart-updated');
    }

    public function render()
    {
        return view('livewire.cart-page', [
            'lines' => Cart::lines(),
            'total' => Cart::total(),
        ]);
    }
}
