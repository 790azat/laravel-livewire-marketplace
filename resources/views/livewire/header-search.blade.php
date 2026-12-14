@php($money = fn ($v) => \App\Support\Catalog::money($v))
<div class="relative flex-1 max-w-2xl"
     x-data="{
        open: false,
        active: -1,
        count() { return this.$refs.list ? this.$refs.list.querySelectorAll('[data-item]').length : 0 },
        move(step) { const n = this.count(); if (!n) return; this.open = true; this.active = (this.active + step + n) % n },
        go() {
            const items = this.$refs.list ? this.$refs.list.querySelectorAll('[data-item]') : [];
            if (this.active >= 0 && items[this.active]) { items[this.active].click(); return }
            this.$refs.form.requestSubmit();
        },
     }"
     x-on:click.outside="open = false"
     x-on:keydown.escape.window="open = false; $refs.input.blur()"
     x-on:keydown.slash.window="if (!['INPUT','TEXTAREA'].includes(document.activeElement.tagName)) { $event.preventDefault(); $refs.input.focus() }">
    <form x-ref="form" action="{{ route('home') }}" method="GET" x-on:submit="open = false">
        <label class="relative block">
            <svg wire:loading.remove wire:target="query" class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 h-5 w-5 text-zinc-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
            <svg wire:loading wire:target="query" class="absolute left-4 top-1/2 -translate-y-1/2 h-5 w-5 animate-spin text-brand-500" fill="none" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity=".25" stroke-width="3"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
            <input x-ref="input" name="q" autocomplete="off" role="combobox" aria-autocomplete="list" :aria-expanded="open"
                   wire:model.live.debounce.200ms="query"
                   x-on:focus="open = true" x-on:input="open = true; active = -1"
                   x-on:keydown.arrow-down.prevent="move(1)" x-on:keydown.arrow-up.prevent="move(-1)"
                   x-on:keydown.enter.prevent="go()"
                   placeholder="Искать товары, бренды и продавцов"
                   class="w-full h-11 rounded-2xl bg-zinc-100 border border-transparent pl-12 pr-24 text-sm placeholder:text-zinc-400 focus:bg-white focus:border-brand-400 focus:ring-4 focus:ring-brand-100 outline-none transition">
            <span x-show="!open || !$refs.input.value" class="pointer-events-none absolute right-20 top-1/2 -translate-y-1/2 hidden md:grid h-6 w-6 place-items-center rounded-md border border-zinc-200 bg-white text-[11px] text-zinc-400">/</span>
            <button class="absolute right-1.5 top-1/2 -translate-y-1/2 h-8 px-4 rounded-xl bg-zinc-900 text-white text-xs font-semibold hover:bg-brand-600 transition">Найти</button>
        </label>
    </form>

    @if ($term !== '')
        <div x-show="open" x-cloak x-ref="list"
             x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
             class="absolute left-0 right-0 top-[calc(100%+8px)] z-40 overflow-hidden rounded-3xl bg-white shadow-2xl ring-1 ring-zinc-200/80">
            @if ($results->isEmpty() && $categories->isEmpty())
                <div class="px-6 py-10 text-center">
                    <div class="text-3xl">🔍</div>
                    <div class="mt-2 font-semibold">Ничего не нашлось по «{{ $term }}»</div>
                    <div class="mt-1 text-sm text-zinc-500">Попробуйте: наушники, книга, кроссовки</div>
                </div>
            @else
                @if ($categories->isNotEmpty())
                    <div class="border-b border-zinc-100 p-2">
                        <div class="px-3 pt-1 pb-2 text-[11px] font-semibold uppercase tracking-wider text-zinc-400">Категории</div>
                        @foreach ($categories as $key => $label)
                            <a data-item href="{{ route('home', ['category' => $key]) }}" wire:navigate wire:key="sc-{{ $key }}"
                               :class="active === {{ $loop->index }} ? 'bg-zinc-100' : ''"
                               x-on:mouseenter="active = {{ $loop->index }}"
                               class="flex items-center gap-3 rounded-2xl px-3 py-2 text-sm hover:bg-zinc-100">
                                <span class="grid h-8 w-8 place-items-center rounded-xl bg-zinc-100">{{ \App\Support\Catalog::CATEGORY_ICONS[$key] }}</span>
                                <span>{!! \App\Support\Catalog::highlight($label, $term) !!}</span>
                            </a>
                        @endforeach
                    </div>
                @endif

                @if ($results->isNotEmpty())
                    <div class="p-2">
                        <div class="px-3 pt-1 pb-2 text-[11px] font-semibold uppercase tracking-wider text-zinc-400">Товары</div>
                        @foreach ($results as $item)
                            @php($i = $categories->count() + $loop->index)
                            <a data-item href="{{ route('product', $item['slug']) }}" wire:navigate wire:key="sr-{{ $item['id'] }}"
                               :class="active === {{ $i }} ? 'bg-zinc-100' : ''"
                               x-on:mouseenter="active = {{ $i }}"
                               class="flex items-center gap-3 rounded-2xl px-3 py-2 hover:bg-zinc-100">
                                <img src="{{ $item['image'] }}" alt="" class="h-12 w-12 shrink-0 rounded-xl object-cover">
                                <div class="min-w-0 flex-1">
                                    <div class="truncate text-sm font-medium">{!! \App\Support\Catalog::highlight($item['name'], $term) !!}</div>
                                    <div class="text-xs text-zinc-400">{{ $item['category_name'] }} · ★ {{ $item['rating'] }}</div>
                                </div>
                                <div class="text-right">
                                    <div class="text-sm font-bold {{ $item['old_price'] ? 'text-rose-600' : '' }}">{{ $money($item['price']) }}</div>
                                    @if ($item['discount'])
                                        <div class="text-[11px] font-semibold text-rose-500">−{{ $item['discount'] }}%</div>
                                    @endif
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif

                <a href="{{ route('home', ['q' => $term]) }}" wire:navigate
                   class="flex items-center justify-between border-t border-zinc-100 bg-zinc-50 px-5 py-3 text-sm font-semibold text-brand-600 hover:bg-brand-50">
                    <span>Все результаты: {{ $total }} {{ \App\Support\Catalog::plural($total, 'товар', 'товара', 'товаров') }}</span>
                    <span class="hidden sm:inline text-xs font-normal text-zinc-400">↑↓ выбрать · Enter открыть · Esc закрыть</span>
                </a>
            @endif
        </div>
    @endif
</div>
