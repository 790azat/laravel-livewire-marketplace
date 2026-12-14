@php($money = fn ($v) => \App\Support\Catalog::money($v))
<div>
    {{-- Hero --}}
    @unless ($hasFilters)
        <section class="relative overflow-hidden bg-zinc-950 text-white">
            <div class="absolute inset-0 bg-grid [mask-image:radial-gradient(ellipse_at_center,black_30%,transparent_75%)]"></div>
            <div class="absolute -top-40 -left-32 h-[520px] w-[520px] rounded-full bg-brand-600/40 blur-[120px]"></div>
            <div class="absolute -bottom-48 right-0 h-[480px] w-[480px] rounded-full bg-fuchsia-500/30 blur-[120px]"></div>

            <div class="relative max-w-7xl mx-auto px-4 py-16 lg:py-24 grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3 py-1.5 text-xs text-zinc-300 backdrop-blur">
                        <span class="rounded-full bg-gradient-to-r from-brand-500 to-fuchsia-500 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white">Новое</span>
                        Зимняя распродажа уже началась
                    </span>
                    <h1 class="mt-6 font-display text-4xl sm:text-5xl lg:text-6xl font-bold leading-[1.05] tracking-tight">
                        Всё нужное.<br><span class="text-gradient">В одном месте.</span>
                    </h1>
                    <p class="mt-6 max-w-lg text-lg text-zinc-400">Тысячи покупателей и проверенные продавцы. Мгновенный поиск, умные фильтры и корзина, которые работают без перезагрузки.</p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="#catalog" class="inline-flex items-center gap-2 h-12 px-6 rounded-2xl bg-white text-zinc-900 font-semibold hover:bg-brand-100 transition">
                            Смотреть каталог
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                        </a>
                        <button wire:click="$set('onlySale', true)" class="inline-flex items-center gap-2 h-12 px-6 rounded-2xl border border-white/15 bg-white/5 font-semibold backdrop-blur hover:bg-white/10 transition">
                            🔥 Только скидки
                        </button>
                    </div>
                    <dl class="mt-12 grid grid-cols-3 gap-6 max-w-md">
                        <div><dt class="text-xs text-zinc-500">Товаров</dt><dd class="mt-1 font-display text-2xl">14+</dd></div>
                        <div><dt class="text-xs text-zinc-500">Продавцов</dt><dd class="mt-1 font-display text-2xl">7</dd></div>
                        <div><dt class="text-xs text-zinc-500">Рейтинг</dt><dd class="mt-1 font-display text-2xl">4.8★</dd></div>
                    </dl>
                </div>

                @php($featured = \App\Support\Catalog::find(1))
                <div class="relative hidden lg:block">
                    <div class="absolute -inset-6 rounded-[40px] bg-gradient-to-tr from-brand-600/30 to-fuchsia-500/20 blur-2xl"></div>
                    <a href="{{ route('product', $featured['slug']) }}" wire:navigate class="group relative block overflow-hidden rounded-[32px] ring-1 ring-white/15">
                        <img src="{{ $featured['image'] }}" alt="{{ $featured['name'] }}" class="aspect-[5/4] w-full object-cover transition duration-700 group-hover:scale-105">
                        <div class="absolute inset-x-4 bottom-4 flex items-center justify-between rounded-2xl bg-white/10 p-4 backdrop-blur-xl ring-1 ring-white/20">
                            <div>
                                <div class="text-xs text-zinc-300">Хит недели · −{{ $featured['discount'] }}%</div>
                                <div class="mt-0.5 font-semibold">{{ $featured['name'] }}</div>
                            </div>
                            <div class="text-right">
                                <div class="text-xs text-zinc-400 line-through">{{ $money($featured['old_price']) }}</div>
                                <div class="text-xl font-extrabold">{{ $money($featured['price']) }}</div>
                            </div>
                        </div>
                    </a>
                    <div class="absolute -left-10 top-10 flex items-center gap-3 rounded-2xl bg-white p-3 pr-5 text-zinc-900 shadow-2xl animate-[bounce_4s_ease-in-out_infinite]">
                        <span class="grid h-10 w-10 place-items-center rounded-xl bg-emerald-100 text-lg">🚚</span>
                        <div><div class="text-xs text-zinc-500">Доставка</div><div class="text-sm font-semibold">Завтра, бесплатно</div></div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Perks --}}
        <section class="max-w-7xl mx-auto px-4 -mt-px">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 py-8">
                @foreach ([['🚚', 'Быстрая доставка', 'От 1 дня по всей стране'], ['🛡️', 'Безопасная оплата', 'Деньги защищены до получения'], ['↩️', 'Лёгкий возврат', '30 дней на возврат товара'], ['⭐', 'Проверенные продавцы', 'Рейтинг и реальные отзывы']] as [$icon, $title, $text])
                    <div class="flex items-center gap-3 rounded-2xl bg-white p-4 shadow-soft ring-1 ring-zinc-200/60">
                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-zinc-100 text-xl">{{ $icon }}</span>
                        <div><div class="text-sm font-semibold">{{ $title }}</div><div class="text-xs text-zinc-500">{{ $text }}</div></div>
                    </div>
                @endforeach
            </div>
        </section>
    @endunless

    <section id="catalog" class="max-w-7xl mx-auto px-4 {{ $hasFilters ? 'pt-10' : 'pt-4' }} scroll-mt-24">
        {{-- Categories --}}
        <div class="flex items-end justify-between gap-4">
            <div>
                <h2 class="font-display text-2xl sm:text-3xl font-bold tracking-tight">{{ $category ? $categories[$category] : 'Популярные товары' }}</h2>
                <p class="mt-1 text-sm text-zinc-500">
                    @if ($search !== '') Результаты по запросу «{{ $search }}» · @endif
                    Найдено <span class="font-semibold text-zinc-900">{{ $products->count() }}</span> {{ \App\Support\Catalog::plural($products->count(), 'товар', 'товара', 'товаров') }}
                </p>
            </div>
        </div>

        <div class="mt-6 flex gap-2 overflow-x-auto pb-2 -mx-4 px-4 [scrollbar-width:none]">
            <button wire:click="$set('category', '')"
                    class="shrink-0 inline-flex items-center gap-2 h-11 pl-2 pr-4 rounded-2xl text-sm font-medium transition {{ $category === '' ? 'bg-zinc-900 text-white shadow-lg' : 'bg-white ring-1 ring-zinc-200 hover:ring-zinc-300' }}">
                <span class="grid h-7 w-7 place-items-center rounded-xl {{ $category === '' ? 'bg-white/15' : 'bg-zinc-100' }}">✨</span> Все
            </button>
            @foreach ($categories as $key => $label)
                <button wire:click="$set('category', '{{ $key }}')"
                        class="shrink-0 inline-flex items-center gap-2 h-11 pl-2 pr-4 rounded-2xl text-sm font-medium transition {{ $category === $key ? 'bg-zinc-900 text-white shadow-lg' : 'bg-white ring-1 ring-zinc-200 hover:ring-zinc-300' }}">
                    <span class="grid h-7 w-7 place-items-center rounded-xl {{ $category === $key ? 'bg-white/15' : 'bg-zinc-100' }}">{{ $icons[$key] }}</span>
                    {{ $label }}
                    <span class="text-xs {{ $category === $key ? 'text-zinc-400' : 'text-zinc-400' }}">{{ $counts[$key] ?? 0 }}</span>
                </button>
            @endforeach
        </div>

        <div class="mt-6 grid lg:grid-cols-[260px_1fr] gap-8 items-start">
            {{-- Filters --}}
            <aside class="lg:sticky lg:top-24 space-y-5 rounded-3xl bg-white p-5 shadow-soft ring-1 ring-zinc-200/60">
                <div class="flex items-center justify-between">
                    <div class="font-semibold">Фильтры</div>
                    @if ($hasFilters || $sort !== 'popular')
                        <button wire:click="resetFilters" class="text-xs font-medium text-brand-600 hover:text-brand-700">Сбросить</button>
                    @endif
                </div>

                <div>
                    <label class="text-xs font-medium uppercase tracking-wider text-zinc-400">Поиск</label>
                    <div class="relative mt-2">
                        <svg class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-zinc-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                        <input type="search" wire:model.live.debounce.300ms="search" placeholder="Например, наушники"
                               class="w-full h-10 rounded-xl bg-zinc-100 pl-9 pr-3 text-sm outline-none border border-transparent focus:bg-white focus:border-brand-400 focus:ring-4 focus:ring-brand-100 transition">
                    </div>
                </div>

                <div>
                    <label class="text-xs font-medium uppercase tracking-wider text-zinc-400">Сортировка</label>
                    <select wire:model.live="sort" class="mt-2 w-full h-10 rounded-xl bg-zinc-100 px-3 text-sm outline-none border border-transparent focus:bg-white focus:border-brand-400">
                        <option value="popular">По популярности</option>
                        <option value="cheap">Сначала дешёвые</option>
                        <option value="expensive">Сначала дорогие</option>
                        <option value="rating">По рейтингу</option>
                    </select>
                </div>

                <div x-data="{ v: @entangle('maxPrice').live }">
                    <div class="flex items-center justify-between">
                        <label class="text-xs font-medium uppercase tracking-wider text-zinc-400">Цена до</label>
                        <span class="text-sm font-semibold" x-text="v > 0 ? Number(v).toLocaleString('ru-RU') + ' ₽' : 'Любая'"></span>
                    </div>
                    <input type="range" min="0" max="{{ $priceCeiling }}" step="500" x-model.number.debounce.250ms="v" class="mt-3 w-full">
                    <div class="mt-1 flex justify-between text-[11px] text-zinc-400"><span>0 ₽</span><span>{{ $money($priceCeiling) }}</span></div>
                </div>

                <label class="flex items-center justify-between gap-3 rounded-2xl bg-rose-50 p-3 cursor-pointer">
                    <span class="text-sm font-medium text-rose-700">🔥 Только со скидкой</span>
                    <span class="relative">
                        <input type="checkbox" wire:model.live="onlySale" class="peer sr-only">
                        <span class="block h-6 w-11 rounded-full bg-zinc-300 transition peer-checked:bg-rose-500"></span>
                        <span class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow transition peer-checked:translate-x-5"></span>
                    </span>
                </label>
            </aside>

            {{-- Grid --}}
            <div class="relative">
                <div wire:loading.delay class="absolute inset-0 z-10 rounded-3xl bg-zinc-50/60 backdrop-blur-[2px]">
                    <div class="sticky top-40 mx-auto mt-24 h-10 w-10 animate-spin rounded-full border-4 border-brand-200 border-t-brand-600"></div>
                </div>

                @if ($products->isEmpty())
                    <div class="rounded-3xl bg-white p-16 text-center shadow-soft ring-1 ring-zinc-200/60">
                        <div class="text-5xl">🔍</div>
                        <div class="mt-4 font-display text-xl font-bold">Ничего не нашлось</div>
                        <p class="mt-2 text-sm text-zinc-500">Попробуйте изменить запрос или сбросить фильтры.</p>
                        <button wire:click="resetFilters" class="mt-6 h-11 px-6 rounded-2xl bg-zinc-900 text-white text-sm font-semibold hover:bg-brand-600 transition">Сбросить фильтры</button>
                    </div>
                @else
                    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach ($products as $product)
                            <x-product-card :product="$product" wire:key="p-{{ $product['id'] }}" />
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
</div>
