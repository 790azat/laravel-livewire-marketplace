<div>
    <nav class="text-sm text-slate-500 mb-6">
        <a href="{{ route('home') }}" wire:navigate class="hover:text-indigo-600">Каталог</a>
        <span class="mx-1">/</span>
        <a href="{{ route('home', ['category' => $product['category']]) }}" wire:navigate class="hover:text-indigo-600">{{ $product['category_name'] }}</a>
        <span class="mx-1">/</span>
        <span class="text-slate-800">{{ $product['name'] }}</span>
    </nav>

    <div class="grid md:grid-cols-2 gap-10 bg-white border rounded-2xl p-6">
        <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="w-full rounded-xl object-cover aspect-[4/3]">
        <div class="flex flex-col">
            <h1 class="text-3xl font-bold">{{ $product['name'] }}</h1>
            <div class="mt-2 text-sm text-slate-500">★ {{ $product['rating'] }} · Продавец: <span class="font-medium text-slate-700">{{ $product['seller'] }}</span></div>
            <div class="mt-6 flex items-baseline gap-3">
                <span class="text-3xl font-bold">{{ \App\Support\Catalog::money($product['price']) }}</span>
                @if ($product['old_price'])
                    <span class="text-lg text-slate-400 line-through">{{ \App\Support\Catalog::money($product['old_price']) }}</span>
                @endif
            </div>
            <p class="mt-6 text-slate-600 leading-relaxed">{{ $product['description'] }}</p>

            <div class="mt-auto pt-8 flex items-center gap-4">
                <div class="flex items-center border rounded-lg">
                    <button wire:click="decrement" class="px-3 py-2 text-lg hover:bg-slate-100">−</button>
                    <span class="w-10 text-center font-semibold">{{ $qty }}</span>
                    <button wire:click="increment" class="px-3 py-2 text-lg hover:bg-slate-100">+</button>
                </div>
                <button wire:click="addToCart" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg py-3">
                    Добавить в корзину · {{ \App\Support\Catalog::money($product['price'] * $qty) }}
                </button>
            </div>
        </div>
    </div>

    @if ($related->isNotEmpty())
        <h2 class="text-xl font-bold mt-12 mb-4">Похожие товары</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($related as $item)
                <x-product-card :product="$item" :action="false" wire:key="r-{{ $item['id'] }}" />
            @endforeach
        </div>
    @endif
</div>
