@props(['product', 'action' => true])
@php($money = fn ($v) => \App\Support\Catalog::money($v))
<article class="group relative flex flex-col rounded-3xl bg-white p-2.5 shadow-soft ring-1 ring-zinc-200/60 hover:ring-brand-200 hover:-translate-y-1 hover:shadow-xl transition duration-300"
         x-data="{ fav: false }">
    <a href="{{ route('product', $product['slug']) }}" wire:navigate class="relative block aspect-[4/3] overflow-hidden rounded-[18px] bg-zinc-100">
        <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" loading="lazy"
             class="h-full w-full object-cover transition duration-700 group-hover:scale-110">
        <div class="absolute inset-0 bg-gradient-to-t from-black/25 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition"></div>
        <div class="absolute left-3 top-3 flex flex-col items-start gap-1.5">
            @if ($product['discount'])
                <span class="rounded-full bg-rose-500 px-2.5 py-1 text-[11px] font-bold text-white shadow">−{{ $product['discount'] }}%</span>
            @endif
            @if ($product['badge'])
                <span class="rounded-full bg-white/90 backdrop-blur px-2.5 py-1 text-[11px] font-semibold text-zinc-900 shadow">{{ $product['badge'] }}</span>
            @endif
        </div>
    </a>
    <button type="button" x-on:click="fav = !fav" aria-label="В избранное"
            class="absolute right-5 top-5 grid h-9 w-9 place-items-center rounded-full bg-white/90 backdrop-blur shadow transition hover:scale-110"
            :class="fav ? 'text-rose-500' : 'text-zinc-500'">
        <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" :fill="fav ? 'currentColor' : 'none'" stroke="currentColor" stroke-width="2"><path stroke-linejoin="round" d="M12 20s-7-4.4-9.2-8.6C1.2 8.2 3 4.5 6.6 4.5c2 0 3.4 1.1 4.4 2.6 1-1.5 2.4-2.6 4.4-2.6 3.6 0 5.4 3.7 3.8 6.9C19 15.6 12 20 12 20z"/></svg>
    </button>

    <div class="flex flex-1 flex-col px-2.5 pb-2 pt-4">
        <div class="flex items-center gap-1.5 text-xs text-zinc-500">
            <x-stars :rating="$product['rating']" />
            <span class="font-semibold text-zinc-700">{{ $product['rating'] }}</span>
            <span>· {{ number_format($product['reviews'], 0, ',', ' ') }} {{ \App\Support\Catalog::plural($product['reviews'], 'отзыв', 'отзыва', 'отзывов') }}</span>
        </div>
        <a href="{{ route('product', $product['slug']) }}" wire:navigate class="mt-2 line-clamp-2 font-semibold leading-snug text-zinc-900 hover:text-brand-600 transition">{{ $product['name'] }}</a>
        <div class="mt-1 text-xs text-zinc-400">{{ $product['seller'] }}</div>

        <div class="mt-auto flex items-end justify-between gap-2 pt-4">
            <div>
                @if ($product['old_price'])
                    <div class="text-xs text-zinc-400 line-through">{{ $money($product['old_price']) }}</div>
                @endif
                <div class="text-xl font-extrabold tracking-tight {{ $product['old_price'] ? 'text-rose-600' : 'text-zinc-900' }}">{{ $money($product['price']) }}</div>
            </div>
            @if ($action)
                <button wire:click="addToCart({{ $product['id'] }})" wire:loading.attr="disabled" wire:target="addToCart({{ $product['id'] }})"
                        class="relative grid h-11 w-11 place-items-center rounded-2xl bg-zinc-900 text-white transition hover:bg-brand-600 hover:shadow-glow active:scale-95 disabled:opacity-60" aria-label="В корзину">
                    <svg wire:loading.remove wire:target="addToCart({{ $product['id'] }})" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
                    <svg wire:loading wire:target="addToCart({{ $product['id'] }})" class="h-5 w-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity=".25" stroke-width="3"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                </button>
            @endif
        </div>
    </div>
</article>
