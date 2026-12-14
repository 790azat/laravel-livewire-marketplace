<?php

namespace App\Livewire\Admin;

use App\Support\Catalog;
use App\Support\Store\Store;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts::admin')]
class ProductForm extends Component
{
    use AdminOnly;

    public ?int $productId = null;

    public string $name = '';

    public string $slug = '';

    public string $category = '';

    public $price = '';

    public $old_price = '';

    public string $seller = '';

    public string $badge = '';

    public string $image = '';

    public string $description = '';

    public $rating = '4.5';

    public $reviews = '0';

    public bool $active = true;

    public function mount(?int $id = null): void
    {
        $this->category = array_key_first(Catalog::categories()) ?? '';

        if ($id === null) {
            return;
        }

        $p = Catalog::records()->firstWhere('id', $id);
        abort_if($p === null, 404);

        $this->productId = $id;
        $this->fill([
            'name' => $p['name'], 'slug' => $p['slug'], 'category' => $p['category'],
            'price' => (string) $p['price'], 'old_price' => (string) ($p['old_price'] ?? ''),
            'seller' => $p['seller'], 'badge' => (string) ($p['badge'] ?? ''), 'image' => $p['image'],
            'description' => $p['description'], 'rating' => (string) $p['rating'], 'reviews' => (string) $p['reviews'],
            'active' => $p['active'] ?? true,
        ]);
    }

    public function updatedName(string $value): void
    {
        if ($this->productId === null) {
            $this->slug = Str::slug($value);
        }
    }

    protected function rules(): array
    {
        $slugs = Catalog::records()->reject(fn ($p) => $p['id'] === $this->productId)->pluck('slug')->all();

        return [
            'name' => 'required|string|max:120',
            'slug' => ['required', 'string', 'max:120', 'regex:/^[a-z0-9-]+$/', Rule::notIn($slugs)],
            'category' => ['required', Rule::in(array_keys(Catalog::categories()))],
            'price' => 'required|integer|min:1|max:10000000',
            'old_price' => 'nullable|integer|gt:price|max:10000000',
            'seller' => 'required|string|max:60',
            'badge' => 'nullable|string|max:20',
            'image' => 'required|url:https|max:500',
            'description' => 'required|string|max:2000',
            'rating' => 'required|numeric|min:0|max:5',
            'reviews' => 'required|integer|min:0',
            'active' => 'boolean',
        ];
    }

    protected function messages(): array
    {
        return [
            'required' => 'Обязательное поле',
            'integer' => 'Введите целое число',
            'numeric' => 'Введите число',
            'min' => 'Слишком маленькое значение',
            'max' => 'Слишком большое значение',
            'url' => 'Нужна ссылка https://…',
            'slug.regex' => 'Только латиница, цифры и дефис',
            'slug.not_in' => 'Такой адрес уже занят',
            'old_price.gt' => 'Старая цена должна быть больше текущей',
        ];
    }

    public function save()
    {
        $data = $this->validate();
        $records = Catalog::records();

        $product = [
            'id' => $this->productId ?? (($records->max('id') ?? 0) + 1),
            'slug' => $data['slug'],
            'name' => trim($data['name']),
            'category' => $data['category'],
            'price' => (int) $data['price'],
            'old_price' => $data['old_price'] === '' || $data['old_price'] === null ? null : (int) $data['old_price'],
            'rating' => round((float) $data['rating'], 1),
            'reviews' => (int) $data['reviews'],
            'badge' => trim((string) $data['badge']) ?: null,
            'seller' => trim($data['seller']),
            'description' => trim($data['description']),
            'image' => $data['image'],
            'active' => (bool) $data['active'],
        ];

        $records = $this->productId
            ? $records->map(fn ($p) => $p['id'] === $this->productId ? $product : $p)
            : $records->push($product);

        Store::put('products', $records->values()->all());
        session()->flash('toast', $this->productId ? 'Товар сохранён' : 'Товар добавлен');

        return $this->redirectRoute('admin.products', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.product-form', [
            'categories' => Catalog::categories(),
        ])->title(($this->productId ? 'Редактирование товара' : 'Новый товар').' — Админ-панель');
    }
}
