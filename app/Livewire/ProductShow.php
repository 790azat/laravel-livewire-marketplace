<?php

namespace App\Livewire;

use App\Support\Cart;
use App\Support\Catalog;
use Livewire\Component;

class ProductShow extends Component
{
    public array $product;

    public int $qty = 1;

    public function mount(string $slug): void
    {
        $this->product = Catalog::findBySlug($slug) ?? abort(404);
    }

    public function increment(): void
    {
        $this->qty = min(99, $this->qty + 1);
    }

    public function decrement(): void
    {
        $this->qty = max(1, $this->qty - 1);
    }

    public function addToCart(): void
    {
        Cart::add($this->product['id'], $this->qty);
        $this->dispatch('cart-updated');
        $this->dispatch('toast', message: "Добавлено в корзину: {$this->qty} шт.");
        $this->qty = 1;
    }

    public function render()
    {
        $related = Catalog::all()
            ->where('category', $this->product['category'])
            ->where('id', '!=', $this->product['id'])
            ->take(4);

        return view('livewire.product-show', ['related' => $related])
            ->title($this->product['name'].' — Мини-Маркет');
    }
}
