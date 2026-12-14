<?php

namespace App\Livewire;

use App\Support\Cart;
use App\Support\Catalog;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Title('Каталог — Мини-Маркет')]
class ProductCatalog extends Component
{
    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $category = '';

    #[Url(except: 'popular')]
    public string $sort = 'popular';

    #[Url(as: 'sale', except: false)]
    public bool $onlySale = false;

    public function addToCart(int $id): void
    {
        Cart::add($id);
        $this->dispatch('cart-updated');
        $this->dispatch('toast', message: 'Товар добавлен в корзину');
    }

    public function resetFilters(): void
    {
        $this->reset('search', 'category', 'sort', 'onlySale');
    }

    public function render()
    {
        $products = Catalog::all()
            ->when($this->search !== '', fn ($c) => $c->filter(fn ($p) => mb_stripos($p['name'].' '.$p['description'].' '.$p['seller'], trim($this->search)) !== false))
            ->when($this->category !== '', fn ($c) => $c->where('category', $this->category))
            ->when($this->onlySale, fn ($c) => $c->whereNotNull('old_price'));

        $products = match ($this->sort) {
            'cheap' => $products->sortBy('price'),
            'expensive' => $products->sortByDesc('price'),
            'rating' => $products->sortByDesc('rating'),
            default => $products->sortBy('id'),
        };

        return view('livewire.product-catalog', [
            'products' => $products->values(),
            'categories' => Catalog::CATEGORIES,
        ]);
    }
}
