<div>
    <h1 class="text-3xl font-bold mb-6">Корзина</h1>

    @if ($ordered)
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl p-6 mb-6">
            <div class="font-semibold text-lg">Спасибо! Заказ оформлен 🎉</div>
            <div class="text-sm mt-1">Это демо, поэтому заказ никуда не отправлен.</div>
        </div>
    @endif

    @if ($lines->isEmpty())
        <div class="bg-white border rounded-xl p-10 text-center">
            <div class="text-slate-500">Корзина пуста.</div>
            <a href="{{ route('home') }}" wire:navigate class="inline-block mt-4 bg-indigo-600 text-white rounded-lg px-5 py-2">Перейти в каталог</a>
        </div>
    @else
        <div class="grid lg:grid-cols-[1fr_320px] gap-8">
            <div class="bg-white border rounded-xl divide-y">
                @foreach ($lines as $line)
                    <div class="p-4 flex items-center gap-4" wire:key="line-{{ $line['id'] }}">
                        <img src="{{ $line['image'] }}" alt="" class="w-20 h-16 object-cover rounded-lg">
                        <div class="flex-1 min-w-0">
                            <a href="{{ route('product', $line['slug']) }}" wire:navigate class="font-medium hover:text-indigo-600">{{ $line['name'] }}</a>
                            <div class="text-sm text-slate-500">{{ \App\Support\Catalog::money($line['price']) }} за шт.</div>
                        </div>
                        <div class="flex items-center border rounded-lg">
                            <button wire:click="setQty({{ $line['id'] }}, {{ $line['qty'] - 1 }})" class="px-3 py-1 hover:bg-slate-100">−</button>
                            <span class="w-8 text-center">{{ $line['qty'] }}</span>
                            <button wire:click="setQty({{ $line['id'] }}, {{ $line['qty'] + 1 }})" class="px-3 py-1 hover:bg-slate-100">+</button>
                        </div>
                        <div class="w-28 text-right font-semibold">{{ \App\Support\Catalog::money($line['total']) }}</div>
                        <button wire:click="remove({{ $line['id'] }})" class="text-slate-400 hover:text-rose-500" title="Удалить">✕</button>
                    </div>
                @endforeach
            </div>

            <div class="bg-white border rounded-xl p-6 h-fit">
                <div class="flex justify-between text-sm text-slate-500"><span>Товаров</span><span>{{ $lines->sum('qty') }} шт.</span></div>
                <div class="flex justify-between text-sm text-slate-500 mt-2"><span>Доставка</span><span>Бесплатно</span></div>
                <div class="flex justify-between text-xl font-bold mt-4 pt-4 border-t"><span>Итого</span><span>{{ \App\Support\Catalog::money($total) }}</span></div>
                <button wire:click="checkout" class="mt-6 w-full bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg py-3">Оформить заказ</button>
            </div>
        </div>
    @endif
</div>
