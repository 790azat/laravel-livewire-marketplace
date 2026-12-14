@php($money = fn ($v) => \App\Support\Catalog::money($v))
<div class="space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="font-display text-2xl font-bold">Добро пожаловать 👋</h1>
            <p class="mt-1 text-sm text-zinc-500">Сводка по магазину на {{ now()->translatedFormat('d.m.Y') }}</p>
        </div>
        <a href="{{ route('admin.products.create') }}" wire:navigate class="inline-flex h-11 items-center gap-2 rounded-xl bg-zinc-900 px-5 text-sm font-semibold text-white transition hover:bg-brand-600">
            <span class="text-lg leading-none">+</span> Добавить товар
        </a>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['Выручка', $money($revenue), 'без отменённых заказов', 'from-brand-600 to-fuchsia-600', true],
            ['Заказы', $ordersCount, $newCount.' '.\App\Support\Catalog::plural($newCount, 'новый', 'новых', 'новых'), '', false],
            ['Средний чек', $money($avg), 'по всем заказам', '', false],
            ['Товары', $productsCount, $hiddenCount ? $hiddenCount.' скрыто' : 'все на витрине', '', false],
        ] as [$label, $value, $hint, $gradient, $dark])
            <div class="relative overflow-hidden rounded-3xl p-6 {{ $dark ? "bg-gradient-to-br $gradient text-white shadow-glow" : 'bg-white shadow-soft ring-1 ring-zinc-200/60' }}">
                @if ($dark)<div class="absolute -right-8 -top-8 h-32 w-32 rounded-full bg-white/20 blur-2xl"></div>@endif
                <div class="relative text-sm {{ $dark ? 'text-white/80' : 'text-zinc-500' }}">{{ $label }}</div>
                <div class="relative mt-2 text-3xl font-extrabold tracking-tight tabular-nums">{{ $value }}</div>
                <div class="relative mt-1 text-xs {{ $dark ? 'text-white/70' : 'text-zinc-400' }}">{{ $hint }}</div>
            </div>
        @endforeach
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="rounded-3xl bg-white p-6 shadow-soft ring-1 ring-zinc-200/60 xl:col-span-2">
            <div class="flex items-center justify-between">
                <div class="font-semibold">Выручка за 14 дней</div>
                <div class="text-sm text-zinc-500 tabular-nums">{{ $money($days->sum('total')) }}</div>
            </div>
            <div class="mt-6 flex h-48 items-end gap-2">
                @foreach ($days as $day)
                    <div class="group relative flex flex-1 flex-col items-center gap-2">
                        <div class="pointer-events-none absolute -top-8 hidden whitespace-nowrap rounded-lg bg-zinc-900 px-2 py-1 text-xs text-white group-hover:block">{{ $money($day['total']) }}</div>
                        <div class="w-full rounded-t-lg bg-gradient-to-t from-brand-600 to-fuchsia-400 transition group-hover:brightness-110"
                             style="height: {{ max(3, round($day['total'] / $maxDay * 160)) }}px; opacity: {{ $day['total'] ? 1 : .18 }}"></div>
                        <div class="text-[10px] text-zinc-400 tabular-nums">{{ $day['label'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-3xl bg-white p-6 shadow-soft ring-1 ring-zinc-200/60">
            <div class="font-semibold">Топ товаров</div>
            <div class="mt-4 space-y-3">
                @forelse ($top as $i => $item)
                    <div class="flex items-center gap-3">
                        <span class="w-4 text-sm font-semibold text-zinc-400">{{ $i + 1 }}</span>
                        <img src="{{ $item['image'] }}" alt="" class="h-10 w-10 rounded-xl object-cover">
                        <div class="min-w-0 flex-1">
                            <div class="truncate text-sm font-medium">{{ $item['name'] }}</div>
                            <div class="text-xs text-zinc-500">{{ $item['qty'] }} шт.</div>
                        </div>
                        <div class="text-sm font-semibold tabular-nums">{{ $money($item['sum']) }}</div>
                    </div>
                @empty
                    <p class="text-sm text-zinc-500">Пока нет продаж. Оформите тестовый заказ в магазине, и он появится здесь.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="rounded-3xl bg-white shadow-soft ring-1 ring-zinc-200/60">
        <div class="flex items-center justify-between p-6 pb-2">
            <div class="font-semibold">Последние заказы</div>
            <a href="{{ route('admin.orders') }}" wire:navigate class="text-sm font-semibold text-brand-600 hover:text-brand-700">Все заказы →</a>
        </div>
        @include('livewire.admin.partials.orders-table', ['orders' => $recent, 'compact' => true])
    </div>

    <div class="flex flex-wrap items-center justify-between gap-4 rounded-3xl border border-dashed border-zinc-300 p-6">
        <div>
            <div class="font-semibold">Демо-данные</div>
            <p class="text-sm text-zinc-500">Вернуть исходные 14 товаров и 5 категорий. Заказы не трогаются.</p>
        </div>
        <button wire:click="resetDemo" wire:confirm="Восстановить исходные товары и категории? Ваши изменения в каталоге пропадут."
                class="h-10 rounded-xl px-4 text-sm font-semibold text-zinc-700 ring-1 ring-zinc-300 transition hover:bg-zinc-50">Восстановить каталог</button>
    </div>
</div>
