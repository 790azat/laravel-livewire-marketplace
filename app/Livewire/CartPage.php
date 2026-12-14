<?php

namespace App\Livewire;

use App\Support\Cart;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Корзина — Мини-Маркет')]
class CartPage extends Component
{
    public bool $ordered = false;

    public string $promo = '';

    public ?string $appliedPromo = null;

    public ?string $promoError = null;

    public const PROMO_CODES = ['DEMO10' => 10, 'LARAVEL' => 15];

    public function applyPromo(): void
    {
        $code = mb_strtoupper(trim($this->promo));
        if (isset(self::PROMO_CODES[$code])) {
            $this->appliedPromo = $code;
            $this->promoError = null;
        } else {
            $this->appliedPromo = null;
            $this->promoError = 'Промокод не найден. Попробуйте DEMO10';
        }
    }

    public function removePromo(): void
    {
        $this->reset('promo', 'appliedPromo', 'promoError');
    }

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
        $this->removePromo();
        $this->dispatch('cart-updated');
    }

    public function render()
    {
        $subtotal = Cart::total();
        $discount = $this->appliedPromo ? (int) round($subtotal * self::PROMO_CODES[$this->appliedPromo] / 100) : 0;
        $savings = Cart::lines()->sum(fn ($l) => $l['old_price'] ? ($l['old_price'] - $l['price']) * $l['qty'] : 0);

        return view('livewire.cart-page', [
            'lines' => Cart::lines(),
            'subtotal' => $subtotal,
            'discount' => $discount,
            'savings' => $savings,
            'total' => $subtotal - $discount,
        ]);
    }
}
