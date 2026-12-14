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

    #[Url(as: 'max', except: 0)]
    public int $maxPrice = 0;

    public function addToCart(int $id): void
    {
        Cart::add($id);
        $this->dispatch('cart-updated');
        $this->dispatch('toast', message: 'Товар добавлен в корзину');
    }

    public function resetFilters(): void
    {
        $this->reset('search', 'category', 'sort', 'onlySale', 'maxPrice');
    }

    public function render()
    {
        $products = Catalog::all()
            ->when($this->search !== '', fn ($c) => $c->filter(fn ($p) => mb_stripos($p['name'].' '.$p['description'].' '.$p['seller'], trim($this->search)) !== false))
            ->when($this->category !== '', fn ($c) => $c->where('category', $this->category))
            ->when($this->onlySale, fn ($c) => $c->whereNotNull('old_price'))
            ->when($this->maxPrice > 0, fn ($c) => $c->where('price', '<=', $this->maxPrice));

        $products = match ($this->sort) {
            'cheap' => $products->sortBy('price'),
            'expensive' => $products->sortByDesc('price'),
            'rating' => $products->sortByDesc('rating'),
            default => $products->sortBy('id'),
        };

        return view('livewire.product-catalog', [
            'products' => $products->values(),
            'categories' => Catalog::CATEGORIES,
            'icons' => Catalog::CATEGORY_ICONS,
            'counts' => Catalog::all()->countBy('category'),
            'priceCeiling' => (int) (ceil(Catalog::all()->max('price') / 1000) * 1000),
            'hasFilters' => $this->search !== '' || $this->category !== '' || $this->onlySale || $this->maxPrice > 0,
        ]);
    }
}
