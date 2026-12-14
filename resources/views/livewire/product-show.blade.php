@php($money = fn ($v) => \App\Support\Catalog::money($v))
<div class="max-w-7xl mx-auto px-4 pt-8">
    <nav class="flex items-center gap-2 text-sm text-zinc-500">
        <a href="{{ route('home') }}" wire:navigate class="hover:text-zinc-900">Главная</a>
        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="m9 6 6 6-6 6"/></svg>
        <a href="{{ route('home', ['category' => $product['category']]) }}" wire:navigate class="hover:text-zinc-900">{{ $product['category_name'] }}</a>
        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="m9 6 6 6-6 6"/></svg>
        <span class="truncate text-zinc-900">{{ $product['name'] }}</span>
    </nav>

    <div class="mt-6 grid gap-8 lg:grid-cols-[1.1fr_1fr] items-start">
        {{-- Gallery --}}
        <div class="lg:sticky lg:top-24" x-data="{ zoom: false }">
            <div class="relative overflow-hidden rounded-[32px] bg-white shadow-soft ring-1 ring-zinc-200/60">
                <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}"
                     x-on:mouseenter="zoom = true" x-on:mouseleave="zoom = false"
                     :class="zoom ? 'scale-110' : 'scale-100'"
                     class="aspect-[4/3] w-full object-cover transition duration-700">
                <div class="absolute left-5 top-5 flex gap-2">
                    @if ($product['discount'])
                        <span class="rounded-full bg-rose-500 px-3 py-1.5 text-xs font-bold text-white shadow">−{{ $product['discount'] }}%</span>
                    @endif
                    @if ($product['badge'])
                        <span class="rounded-full bg-white/90 backdrop-blur px-3 py-1.5 text-xs font-semibold shadow">{{ $product['badge'] }}</span>
                    @endif
                </div>
            </div>
            <div class="mt-3 grid grid-cols-4 gap-3">
                @foreach ([0, 1, 2, 3] as $i)
                    <div class="overflow-hidden rounded-2xl ring-2 {{ $i === 0 ? 'ring-brand-500' : 'ring-transparent opacity-60' }}">
                        <img src="{{ $product['image'] }}" alt="" class="aspect-square w-full object-cover" style="object-position: {{ ['center', 'left', 'right', 'top'][$i] }}">
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Info --}}
        <div>
            <div class="flex items-center gap-2 text-sm">
                <span class="rounded-full bg-brand-50 px-3 py-1 font-medium text-brand-700">{{ $product['category_name'] }}</span>
                <span class="inline-flex items-center gap-1 text-emerald-600"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>В наличии</span>
            </div>
            <h1 class="mt-4 font-display text-3xl sm:text-4xl font-bold leading-tight tracking-tight">{{ $product['name'] }}</h1>
            <div class="mt-3 flex items-center gap-2 text-sm text-zinc-500">
                <x-stars :rating="$product['rating']" size="h-4 w-4" />
                <span class="font-semibold text-zinc-900">{{ $product['rating'] }}</span>
                <span>· {{ number_format($product['reviews'], 0, ',', ' ') }} {{ \App\Support\Catalog::plural($product['reviews'], 'отзыв', 'отзыва', 'отзывов') }}</span>
            </div>

            <div class="mt-6 rounded-3xl bg-white p-6 shadow-soft ring-1 ring-zinc-200/60">
                <div class="flex items-end gap-3">
                    <span class="text-4xl font-extrabold tracking-tight {{ $product['old_price'] ? 'text-rose-600' : '' }}">{{ $money($product['price']) }}</span>
                    @if ($product['old_price'])
                        <span class="mb-1 text-lg text-zinc-400 line-through">{{ $money($product['old_price']) }}</span>
                        <span class="mb-1.5 rounded-lg bg-rose-50 px-2 py-0.5 text-xs font-semibold text-rose-600">Экономия {{ $money($product['old_price'] - $product['price']) }}</span>
                    @endif
                </div>
                <div class="mt-1 text-sm text-zinc-500">или {{ $money(ceil($product['price'] / 4)) }} × 4 платежа без переплаты</div>

                <div class="mt-6 flex items-center gap-3">
                    <div class="flex h-14 items-center rounded-2xl bg-zinc-100 p-1">
                        <button wire:click="decrement" class="grid h-12 w-12 place-items-center rounded-xl text-xl hover:bg-white transition disabled:opacity-40" @disabled($qty <= 1)>−</button>
                        <span class="w-10 text-center text-lg font-semibold tabular-nums">{{ $qty }}</span>
                        <button wire:click="increment" class="grid h-12 w-12 place-items-center rounded-xl text-xl hover:bg-white transition">+</button>
                    </div>
                    <button wire:click="addToCart" wire:loading.attr="disabled"
                            class="flex-1 h-14 rounded-2xl bg-gradient-to-r from-brand-600 via-fuchsia-600 to-rose-500 text-white font-semibold shadow-glow hover:brightness-110 active:scale-[.99] transition disabled:opacity-70">
                        <span wire:loading.remove wire:target="addToCart">В корзину · {{ $money($product['price'] * $qty) }}</span>
                        <span wire:loading wire:target="addToCart">Добавляем…</span>
                    </button>
                </div>

                <div class="mt-6 grid grid-cols-3 gap-3 text-center text-xs">
                    <div class="rounded-2xl bg-zinc-50 p-3"><div class="text-lg">🚚</div><div class="mt-1 font-semibold">Доставка завтра</div><div class="text-zinc-500">бесплатно</div></div>
                    <div class="rounded-2xl bg-zinc-50 p-3"><div class="text-lg">↩️</div><div class="mt-1 font-semibold">Возврат</div><div class="text-zinc-500">30 дней</div></div>
                    <div class="rounded-2xl bg-zinc-50 p-3"><div class="text-lg">🛡️</div><div class="mt-1 font-semibold">Гарантия</div><div class="text-zinc-500">1 год</div></div>
                </div>
            </div>

            {{-- Seller --}}
            <div class="mt-4 flex items-center gap-4 rounded-3xl bg-white p-5 shadow-soft ring-1 ring-zinc-200/60">
                <span class="grid h-12 w-12 place-items-center rounded-2xl bg-gradient-to-br from-zinc-800 to-zinc-950 font-display text-lg text-white">{{ mb_substr($product['seller'], 0, 1) }}</span>
                <div class="flex-1">
                    <div class="flex items-center gap-1.5 font-semibold">{{ $product['seller'] }}
                        <svg class="h-4 w-4 text-sky-500" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.4 2.1 3.2-.3.9 3.1 2.8 1.6-1 3 1 3-2.8 1.6-.9 3.1-3.2-.3L12 22l-2.4-2.1-3.2.3-.9-3.1-2.8-1.6 1-3-1-3 2.8-1.6.9-3.1 3.2.3z"/><path d="m8.5 12 2.5 2.5 4.5-5" stroke="#fff" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                    <div class="text-sm text-zinc-500">Проверенный продавец · 98% положительных отзывов</div>
                </div>
            </div>

            {{-- Tabs --}}
            <div class="mt-4 rounded-3xl bg-white p-6 shadow-soft ring-1 ring-zinc-200/60" x-data="{ tab: 'about' }">
                <div class="flex gap-1 rounded-2xl bg-zinc-100 p-1 text-sm font-medium">
                    <button x-on:click="tab = 'about'" :class="tab === 'about' ? 'bg-white shadow text-zinc-900' : 'text-zinc-500'" class="flex-1 h-10 rounded-xl transition">Описание</button>
                    <button x-on:click="tab = 'specs'" :class="tab === 'specs' ? 'bg-white shadow text-zinc-900' : 'text-zinc-500'" class="flex-1 h-10 rounded-xl transition">Характеристики</button>
                    <button x-on:click="tab = 'delivery'" :class="tab === 'delivery' ? 'bg-white shadow text-zinc-900' : 'text-zinc-500'" class="flex-1 h-10 rounded-xl transition">Доставка</button>
                </div>
                <div class="mt-5 text-sm leading-relaxed text-zinc-600">
                    <p x-show="tab === 'about'">{{ $product['description'] }}</p>
                    <dl x-show="tab === 'specs'" x-cloak class="divide-y divide-zinc-100">
                        <div class="flex justify-between py-2"><dt class="text-zinc-500">Артикул</dt><dd class="font-medium text-zinc-900">MM-{{ str_pad($product['id'], 5, '0', STR_PAD_LEFT) }}</dd></div>
                        <div class="flex justify-between py-2"><dt class="text-zinc-500">Категория</dt><dd class="font-medium text-zinc-900">{{ $product['category_name'] }}</dd></div>
                        <div class="flex justify-between py-2"><dt class="text-zinc-500">Продавец</dt><dd class="font-medium text-zinc-900">{{ $product['seller'] }}</dd></div>
                        <div class="flex justify-between py-2"><dt class="text-zinc-500">Рейтинг</dt><dd class="font-medium text-zinc-900">{{ $product['rating'] }} из 5</dd></div>
                    </dl>
                    <p x-show="tab === 'delivery'" x-cloak>Курьером или в пункт выдачи уже завтра. Бесплатно при заказе от 3 000 ₽. Оплата картой онлайн или при получении.</p>
                </div>
            </div>
        </div>
    </div>

    @if ($related->isNotEmpty())
        <section class="mt-20">
            <div class="flex items-end justify-between">
                <h2 class="font-display text-2xl font-bold tracking-tight">С этим товаром смотрят</h2>
                <a href="{{ route('home', ['category' => $product['category']]) }}" wire:navigate class="text-sm font-semibold text-brand-600 hover:text-brand-700">Все в категории →</a>
            </div>
            <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($related as $item)
                    <x-product-card :product="$item" :action="false" wire:key="r-{{ $item['id'] }}" />
                @endforeach
            </div>
        </section>
    @endif
</div>
