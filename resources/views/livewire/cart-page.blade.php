@php($money = fn ($v) => \App\Support\Catalog::money($v))
<div class="max-w-7xl mx-auto px-4 pt-10">
    <div class="flex items-end justify-between gap-4">
        <div>
            <h1 class="font-display text-3xl sm:text-4xl font-bold tracking-tight">Корзина</h1>
            @if ($lines->isNotEmpty())
                <p class="mt-1 text-sm text-zinc-500">{{ $lines->sum('qty') }} {{ \App\Support\Catalog::plural($lines->sum('qty'), 'товар', 'товара', 'товаров') }} на сумму {{ $money($subtotal) }}</p>
            @endif
        </div>
        <a href="{{ route('home') }}" wire:navigate class="text-sm font-semibold text-brand-600 hover:text-brand-700">← Продолжить покупки</a>
    </div>

    @if ($ordered)
        <div class="mt-8 relative overflow-hidden rounded-3xl bg-zinc-950 p-8 text-white">
            <div class="absolute -right-10 -top-20 h-64 w-64 rounded-full bg-emerald-500/30 blur-3xl"></div>
            <div class="relative flex items-center gap-5">
                <span class="grid h-14 w-14 place-items-center rounded-2xl bg-emerald-500 text-2xl">✓</span>
                <div>
                    <div class="font-display text-2xl font-bold">Заказ оформлен!</div>
                    <div class="mt-1 text-zinc-400">Номер заказа {{ $orderNumber }}. Мы свяжемся с вами для подтверждения. Заказ уже виден в админ-панели.</div>
                </div>
            </div>
        </div>
    @endif

    @if ($lines->isEmpty())
        <div class="mt-8 rounded-3xl bg-white p-16 text-center shadow-soft ring-1 ring-zinc-200/60">
            <div class="mx-auto grid h-20 w-20 place-items-center rounded-3xl bg-zinc-100 text-4xl">🛒</div>
            <div class="mt-5 font-display text-xl font-bold">В корзине пока пусто</div>
            <p class="mt-2 text-sm text-zinc-500">Загляните в каталог: там много интересного и скидки до 25%.</p>
            <a href="{{ route('home') }}" wire:navigate class="mt-6 inline-flex h-12 items-center rounded-2xl bg-zinc-900 px-6 text-sm font-semibold text-white hover:bg-brand-600 transition">Перейти в каталог</a>
        </div>
    @else
        <div class="mt-8 grid gap-8 lg:grid-cols-[1fr_380px] items-start">
            <div class="space-y-3">
                @foreach ($lines as $line)
                    <div class="flex items-center gap-4 rounded-3xl bg-white p-3 pr-5 shadow-soft ring-1 ring-zinc-200/60" wire:key="line-{{ $line['id'] }}">
                        <a href="{{ route('product', $line['slug']) }}" wire:navigate class="shrink-0 overflow-hidden rounded-2xl">
                            <img src="{{ $line['image'] }}" alt="" class="h-24 w-28 object-cover hover:scale-105 transition">
                        </a>
                        <div class="min-w-0 flex-1">
                            <a href="{{ route('product', $line['slug']) }}" wire:navigate class="font-semibold hover:text-brand-600">{{ $line['name'] }}</a>
                            <div class="mt-0.5 text-xs text-zinc-500">{{ $line['seller'] }} · {{ $money($line['price']) }} за шт.</div>
                            <div class="mt-3 flex items-center gap-3">
                                <div class="flex h-9 items-center rounded-xl bg-zinc-100 p-0.5">
                                    <button wire:click="setQty({{ $line['id'] }}, {{ $line['qty'] - 1 }})" class="grid h-8 w-8 place-items-center rounded-lg hover:bg-white transition">−</button>
                                    <span class="w-8 text-center text-sm font-semibold tabular-nums">{{ $line['qty'] }}</span>
                                    <button wire:click="setQty({{ $line['id'] }}, {{ $line['qty'] + 1 }})" class="grid h-8 w-8 place-items-center rounded-lg hover:bg-white transition">+</button>
                                </div>
                                <button wire:click="remove({{ $line['id'] }})" class="inline-flex items-center gap-1 text-xs font-medium text-zinc-400 hover:text-rose-500 transition">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4h6v3"/></svg>
                                    Удалить
                                </button>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-lg font-extrabold tabular-nums">{{ $money($line['total']) }}</div>
                            @if ($line['old_price'])
                                <div class="text-xs text-zinc-400 line-through">{{ $money($line['old_price'] * $line['qty']) }}</div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="lg:sticky lg:top-24 rounded-3xl bg-white p-6 shadow-soft ring-1 ring-zinc-200/60">
                <div class="font-display text-lg font-bold">Ваш заказ</div>

                <form wire:submit="applyPromo" class="mt-5">
                    @if ($appliedPromo)
                        <div class="flex items-center justify-between rounded-2xl bg-emerald-50 px-4 py-3 text-sm">
                            <span class="font-medium text-emerald-700">🎉 Промокод {{ $appliedPromo }} применён</span>
                            <button type="button" wire:click="removePromo" class="text-emerald-700/70 hover:text-emerald-900">✕</button>
                        </div>
                    @else
                        <div class="flex gap-2">
                            <input wire:model="promo" placeholder="Промокод" class="h-11 flex-1 rounded-xl bg-zinc-100 px-4 text-sm uppercase outline-none border border-transparent focus:bg-white focus:border-brand-400 focus:ring-4 focus:ring-brand-100 transition">
                            <button class="h-11 rounded-xl bg-zinc-900 px-4 text-sm font-semibold text-white hover:bg-brand-600 transition">Применить</button>
                        </div>
                        @if ($promoError)
                            <div class="mt-2 text-xs text-rose-600">{{ $promoError }}</div>
                        @endif
                    @endif
                </form>

                <dl class="mt-6 space-y-3 text-sm">
                    <div class="flex justify-between"><dt class="text-zinc-500">Товары</dt><dd class="tabular-nums">{{ $money($subtotal + $savings) }}</dd></div>
                    @if ($savings > 0)
                        <div class="flex justify-between"><dt class="text-zinc-500">Скидка продавцов</dt><dd class="text-rose-600 tabular-nums">−{{ $money($savings) }}</dd></div>
                    @endif
                    @if ($discount > 0)
                        <div class="flex justify-between"><dt class="text-zinc-500">Промокод</dt><dd class="text-rose-600 tabular-nums">−{{ $money($discount) }}</dd></div>
                    @endif
                    <div class="flex justify-between"><dt class="text-zinc-500">Доставка</dt><dd class="font-medium text-emerald-600">Бесплатно</dd></div>
                </dl>
                <div class="mt-5 flex items-end justify-between border-t border-dashed border-zinc-200 pt-5">
                    <span class="font-semibold">Итого</span>
                    <span class="text-3xl font-extrabold tracking-tight tabular-nums">{{ $money($total) }}</span>
                </div>
                <form wire:submit="checkout" class="mt-6 space-y-3">
                    <div class="text-sm font-semibold">Получатель</div>
                    @foreach (['name' => ['Имя и фамилия', 'text', 'name'], 'phone' => ['Телефон', 'tel', 'tel'], 'address' => ['Адрес доставки', 'text', 'street-address']] as $field => [$label, $type, $auto])
                        <div>
                            <input wire:model="{{ $field }}" type="{{ $type }}" autocomplete="{{ $auto }}" placeholder="{{ $label }}" class="h-11 w-full rounded-xl bg-zinc-100 px-4 text-sm outline-none border border-transparent focus:bg-white focus:border-brand-400 focus:ring-4 focus:ring-brand-100 transition @error($field) border-rose-300 bg-rose-50 @enderror">
                            @error($field) <div class="mt-1 text-xs text-rose-600">{{ $message }}</div> @enderror
                        </div>
                    @endforeach
                    <button type="submit" wire:loading.attr="disabled"
                            class="h-14 w-full rounded-2xl bg-gradient-to-r from-brand-600 via-fuchsia-600 to-rose-500 font-semibold text-white shadow-glow hover:brightness-110 transition disabled:opacity-70">
                        <span wire:loading.remove wire:target="checkout">Оформить заказ</span>
                        <span wire:loading wire:target="checkout">Оформляем…</span>
                    </button>
                </form>
                <p class="mt-3 flex items-center justify-center gap-1.5 text-xs text-zinc-400">🔒 Безопасная оплата · данные защищены</p>
            </div>
        </div>
    @endif
</div>
