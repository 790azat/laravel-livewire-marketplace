@php($money = fn ($v) => \App\Support\Catalog::money($v))
@if ($orders->isEmpty())
    <div class="px-6 py-14 text-center">
        <div class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-zinc-100 text-2xl">📦</div>
        <div class="mt-3 font-semibold">Заказов пока нет</div>
        <p class="mt-1 text-sm text-zinc-500">Оформите заказ в <a href="{{ route('home') }}" target="_blank" class="font-medium text-brand-600">магазине</a>, и он сразу появится здесь.</p>
    </div>
@else
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="text-left text-xs uppercase tracking-wide text-zinc-400">
                <tr>
                    <th class="px-6 py-3 font-medium">Заказ</th>
                    <th class="px-6 py-3 font-medium">Покупатель</th>
                    <th class="px-6 py-3 font-medium">Товары</th>
                    <th class="px-6 py-3 font-medium text-right">Сумма</th>
                    <th class="px-6 py-3 font-medium">Статус</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @foreach ($orders as $order)
                    @php([$label, $classes] = \App\Support\Orders::STATUSES[$order['status']])
                    <tr wire:key="order-{{ $order['id'] }}" class="align-top transition hover:bg-zinc-50/70">
                        <td class="px-6 py-4">
                            <div class="font-semibold">{{ $order['number'] }}</div>
                            <div class="text-xs text-zinc-500">{{ \Illuminate\Support\Carbon::parse($order['created_at'])->timezone('Europe/Moscow')->format('d.m.Y H:i') }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium">{{ $order['customer']['name'] }}</div>
                            <div class="text-xs text-zinc-500">{{ $order['customer']['phone'] }}</div>
                            @unless ($compact)
                                <div class="mt-1 max-w-xs text-xs text-zinc-500">{{ $order['customer']['address'] }}</div>
                            @endunless
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex -space-x-2">
                                @foreach (array_slice($order['items'], 0, 4) as $item)
                                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" title="{{ $item['name'] }} × {{ $item['qty'] }}" class="h-9 w-9 rounded-xl object-cover ring-2 ring-white">
                                @endforeach
                            </div>
                            @unless ($compact)
                                <ul class="mt-2 space-y-0.5 text-xs text-zinc-500">
                                    @foreach ($order['items'] as $item)
                                        <li>{{ $item['name'] }} × {{ $item['qty'] }} · {{ $money($item['price'] * $item['qty']) }}</li>
                                    @endforeach
                                </ul>
                            @endunless
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="font-semibold tabular-nums">{{ $money($order['total']) }}</div>
                            @if ($order['discount'])
                                <div class="text-xs text-rose-600">−{{ $money($order['discount']) }} ({{ $order['promo'] }})</div>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if ($compact)
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium ring-1 {{ $classes }}">{{ $label }}</span>
                            @else
                                <select wire:change="setStatus({{ $order['id'] }}, $event.target.value)"
                                        class="rounded-xl border-0 py-1.5 pl-3 pr-8 text-xs font-medium ring-1 {{ $classes }} focus:ring-2 focus:ring-brand-400">
                                    @foreach (\App\Support\Orders::STATUSES as $key => [$name])
                                        <option value="{{ $key }}" @selected($key === $order['status'])>{{ $name }}</option>
                                    @endforeach
                                </select>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
