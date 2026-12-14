<div>
    <div class="bg-gradient-to-r from-indigo-600 to-violet-600 text-white rounded-2xl p-8 mb-8">
        <h1 class="text-3xl font-bold">Всё нужное — в одном месте</h1>
        <p class="mt-2 text-indigo-100">Демо-маркетплейс: поиск, фильтры и корзина работают на Livewire без перезагрузки страницы.</p>
    </div>

    <div class="grid lg:grid-cols-[240px_1fr] gap-8">
        <aside class="space-y-6">
            <div>
                <label class="text-sm font-semibold">Поиск</label>
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="Например, наушники"
                       class="mt-2 w-full rounded-lg border-slate-300 border px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <div class="text-sm font-semibold mb-2">Категория</div>
                <div class="flex flex-wrap lg:flex-col gap-2">
                    <button wire:click="$set('category', '')" class="text-left px-3 py-1.5 rounded-lg text-sm {{ $category === '' ? 'bg-indigo-600 text-white' : 'bg-white border hover:border-indigo-400' }}">Все</button>
                    @foreach ($categories as $key => $label)
                        <button wire:click="$set('category', '{{ $key }}')" class="text-left px-3 py-1.5 rounded-lg text-sm {{ $category === $key ? 'bg-indigo-600 text-white' : 'bg-white border hover:border-indigo-400' }}">{{ $label }}</button>
                    @endforeach
                </div>
            </div>
            <div>
                <label class="text-sm font-semibold">Сортировка</label>
                <select wire:model.live="sort" class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2 bg-white">
                    <option value="popular">По популярности</option>
                    <option value="cheap">Сначала дешёвые</option>
                    <option value="expensive">Сначала дорогие</option>
                    <option value="rating">По рейтингу</option>
                </select>
            </div>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" wire:model.live="onlySale" class="rounded"> Только со скидкой
            </label>
            <button wire:click="resetFilters" class="text-sm text-indigo-600 hover:underline">Сбросить фильтры</button>
        </aside>

        <section>
            <div class="flex items-center justify-between mb-4">
                <div class="text-sm text-slate-500">Найдено товаров: <span class="font-semibold text-slate-800">{{ $products->count() }}</span></div>
                <div wire:loading class="text-sm text-indigo-600">Загрузка…</div>
            </div>

            @if ($products->isEmpty())
                <div class="bg-white border rounded-xl p-10 text-center text-slate-500">
                    Ничего не найдено. Попробуйте изменить запрос или фильтры.
                </div>
            @else
                <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-6">
                    @foreach ($products as $product)
                        <x-product-card :product="$product" wire:key="p-{{ $product['id'] }}" />
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</div>
