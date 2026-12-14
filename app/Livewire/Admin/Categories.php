<?php

namespace App\Livewire\Admin;

use App\Support\Catalog;
use App\Support\Store\Store;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::admin')]
#[Title('Категории — Админ-панель')]
class Categories extends Component
{
    use AdminOnly;

    /** @var array<int, array{key: string, name: string, icon: string}> */
    public array $items = [];

    public string $newName = '';

    public string $newIcon = '🛍️';

    public function mount(): void
    {
        $this->items = Catalog::categoryList();
    }

    public function save(): void
    {
        $this->validate([
            'items.*.name' => 'required|string|max:40',
            'items.*.icon' => 'required|string|max:8',
        ], ['required' => 'Обязательное поле', 'max' => 'Слишком длинно']);

        Store::put('categories', array_values($this->items));
        $this->dispatch('toast', message: 'Категории сохранены');
    }

    public function add(): void
    {
        $this->validate(['newName' => 'required|string|max:40', 'newIcon' => 'required|string|max:8'],
            ['required' => 'Введите название', 'max' => 'Слишком длинно']);

        $key = Str::slug($this->newName) ?: 'cat';
        $existing = array_column($this->items, 'key');
        $base = $key;
        for ($i = 2; in_array($key, $existing, true); $i++) {
            $key = "{$base}-{$i}";
        }

        $this->items[] = ['key' => $key, 'name' => trim($this->newName), 'icon' => $this->newIcon];
        Store::put('categories', array_values($this->items));
        $this->reset('newName');
        $this->newIcon = '🛍️';
        $this->dispatch('toast', message: 'Категория добавлена');
    }

    public function remove(string $key): void
    {
        if (Catalog::records()->contains('category', $key)) {
            $this->dispatch('toast', message: 'Сначала перенесите или удалите товары этой категории', type: 'error');

            return;
        }
        $this->items = array_values(array_filter($this->items, fn ($c) => $c['key'] !== $key));
        Store::put('categories', $this->items);
        $this->dispatch('toast', message: 'Категория удалена');
    }

    public function render()
    {
        return view('livewire.admin.categories', [
            'counts' => Catalog::records()->countBy('category'),
        ]);
    }
}
