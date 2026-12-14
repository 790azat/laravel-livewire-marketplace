@props(['product', 'action' => true])
<div class="bg-white rounded-xl border hover:shadow-lg transition flex flex-col overflow-hidden">
    <a href="{{ route('product', $product['slug']) }}" wire:navigate class="block aspect-[4/3] bg-slate-100 relative">
        <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" loading="lazy" class="w-full h-full object-cover">
        @if ($product['old_price'])
            <span class="absolute top-2 left-2 bg-rose-500 text-white text-xs font-semibold px-2 py-1 rounded">
                −{{ round(100 - $product['price'] / $product['old_price'] * 100) }}%
            </span>
        @endif
    </a>
    <div class="p-4 flex flex-col flex-1">
        <div class="flex items-baseline gap-2">
            <span class="text-lg font-bold">{{ \App\Support\Catalog::money($product['price']) }}</span>
            @if ($product['old_price'])
                <span class="text-sm text-slate-400 line-through">{{ \App\Support\Catalog::money($product['old_price']) }}</span>
            @endif
        </div>
        <a href="{{ route('product', $product['slug']) }}" wire:navigate class="mt-1 font-medium hover:text-indigo-600">{{ $product['name'] }}</a>
        <div class="mt-1 text-xs text-slate-500">★ {{ $product['rating'] }} · {{ $product['seller'] }}</div>
        @if ($action)
            <button wire:click="addToCart({{ $product['id'] }})" wire:loading.attr="disabled" wire:target="addToCart({{ $product['id'] }})"
                    class="mt-auto pt-3">
                <span class="block w-full bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg py-2">В корзину</span>
            </button>
        @endif
    </div>
</div>
