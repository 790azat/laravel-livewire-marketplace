<?php

namespace App\Livewire\Admin;

use App\Support\Catalog;
use App\Support\Store\Store;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts::admin')]
#[Title('Товары — Админ-панель')]
class Products extends Component
{
    use AdminOnly;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $category = '';

    public function toggle(int $id): void
    {
        $this->save(fn ($p) => $p['id'] === $id ? ['active' => ! ($p['active'] ?? true)] + $p : $p);
    }

    public function delete(int $id): void
    {
        Store::put('products', Catalog::records()->reject(fn ($p) => $p['id'] === $id)->values()->all());
        $this->dispatch('toast', message: 'Товар удалён');
    }

    private function save(callable $map): void
    {
        Store::put('products', Catalog::records()->map($map)->values()->all());
    }

    public function render()
    {
        $products = Catalog::records()
            ->when($this->search !== '', fn ($c) => $c->filter(fn ($p) => mb_stripos($p['name'].' '.$p['seller'], trim($this->search)) !== false))
            ->when($this->category !== '', fn ($c) => $c->where('category', $this->category))
            ->sortByDesc('id')->values();

        return view('livewire.admin.products', [
            'products' => $products,
            'categories' => Catalog::categories(),
            'total' => Catalog::records()->count(),
        ]);
    }
}
