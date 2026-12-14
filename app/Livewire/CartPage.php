<?php

namespace App\Livewire;

use App\Support\Cart;
use App\Support\Orders;
use Livewire\Attributes\Validate;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Корзина — Мини-Маркет')]
class CartPage extends Component
{
    public bool $ordered = false;

    public ?string $orderNumber = null;

    #[Validate('required|string|min:2|max:80', as: 'имя')]
    public string $name = '';

    #[Validate('required|string|min:6|max:30', as: 'телефон')]
    public string $phone = '';

    #[Validate('required|string|min:5|max:200', as: 'адрес')]
    public string $address = '';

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
        $this->validate();

        $subtotal = Cart::total();
        $order = Orders::create(
            ['name' => trim($this->name), 'phone' => trim($this->phone), 'address' => trim($this->address)],
            Cart::lines(),
            $subtotal,
            $this->promoDiscount($subtotal),
            $this->appliedPromo,
        );

        Cart::clear();
        $this->ordered = true;
        $this->orderNumber = $order['number'];
        $this->reset('name', 'phone', 'address');
        $this->removePromo();
        $this->dispatch('cart-updated');
    }

    protected function messages(): array
    {
        return [
            'required' => 'Заполните поле «:attribute»',
            'min' => 'Поле «:attribute» слишком короткое',
            'max' => 'Поле «:attribute» слишком длинное',
        ];
    }

    private function promoDiscount(int $subtotal): int
    {
        return $this->appliedPromo ? (int) round($subtotal * self::PROMO_CODES[$this->appliedPromo] / 100) : 0;
    }

    public function render()
    {
        $subtotal = Cart::total();
        $discount = $this->promoDiscount($subtotal);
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
