@php($money = fn ($v) => \App\Support\Catalog::money($v))
<div class="space-y-6">
    <div class="flex flex-wrap items-center gap-3">
        <div class="relative min-w-[16rem] flex-1">
            <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M20 20l-3.5-3.5"/></svg>
            <input wire:model.live.debounce.250ms="search" placeholder="Поиск по названию или продавцу"
                   class="h-11 w-full rounded-xl border border-zinc-200 bg-white pl-10 pr-4 text-sm outline-none transition focus:border-brand-400 focus:ring-4 focus:ring-brand-100">
        </div>
        <select wire:model.live="category" class="h-11 rounded-xl border border-zinc-200 bg-white px-4 text-sm outline-none focus:border-brand-400 focus:ring-4 focus:ring-brand-100">
            <option value="">Все категории</option>
            @foreach ($categories as $key => $name)
                <option value="{{ $key }}">{{ $name }}</option>
            @endforeach
        </select>
        <a href="{{ route('admin.products.create') }}" wire:navigate class="inline-flex h-11 items-center gap-2 rounded-xl bg-zinc-900 px-5 text-sm font-semibold text-white transition hover:bg-brand-600">
            <span class="text-lg leading-none">+</span> Новый товар
        </a>
    </div>

    <div class="overflow-hidden rounded-3xl bg-white shadow-soft ring-1 ring-zinc-200/60" wire:loading.class="opacity-60">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="text-left text-xs uppercase tracking-wide text-zinc-400">
                    <tr>
                        <th class="px-6 py-3 font-medium">Товар</th>
                        <th class="px-6 py-3 font-medium">Категория</th>
                        <th class="px-6 py-3 font-medium text-right">Цена</th>
                        <th class="px-6 py-3 font-medium">Рейтинг</th>
                        <th class="px-6 py-3 font-medium">На витрине</th>
                        <th class="px-6 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse ($products as $p)
                        <tr wire:key="p-{{ $p['id'] }}" class="transition hover:bg-zinc-50/70 {{ ($p['active'] ?? true) ? '' : 'opacity-60' }}">
                            <td class="px-6 py-3">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $p['image'] }}" alt="" class="h-12 w-12 shrink-0 rounded-xl object-cover ring-1 ring-zinc-200">
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('admin.products.edit', $p['id']) }}" wire:navigate class="truncate font-semibold hover:text-brand-600">{{ $p['name'] }}</a>
                                            @if ($p['badge'])<span class="rounded-full bg-brand-50 px-2 py-0.5 text-[11px] font-semibold text-brand-700">{{ $p['badge'] }}</span>@endif
                                        </div>
                                        <div class="text-xs text-zinc-500">{{ $p['seller'] }} · #{{ $p['id'] }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-3 text-zinc-600">{{ $categories[$p['category']] ?? '—' }}</td>
                            <td class="px-6 py-3 text-right">
                                <div class="font-semibold tabular-nums">{{ $money($p['price']) }}</div>
                                @if ($p['old_price'])<div class="text-xs text-zinc-400 line-through tabular-nums">{{ $money($p['old_price']) }}</div>@endif
                            </td>
                            <td class="px-6 py-3 text-zinc-600">★ {{ $p['rating'] }} <span class="text-xs text-zinc-400">({{ $p['reviews'] }})</span></td>
                            <td class="px-6 py-3">
                                <button wire:click="toggle({{ $p['id'] }})" role="switch" aria-checked="{{ ($p['active'] ?? true) ? 'true' : 'false' }}"
                                        class="relative h-6 w-11 rounded-full transition {{ ($p['active'] ?? true) ? 'bg-emerald-500' : 'bg-zinc-300' }}">
                                    <span class="absolute top-0.5 h-5 w-5 rounded-full bg-white shadow transition-all {{ ($p['active'] ?? true) ? 'left-[1.375rem]' : 'left-0.5' }}"></span>
                                </button>
                            </td>
                            <td class="px-6 py-3">
                                <div class="flex justify-end gap-1">
                                    <a href="{{ route('admin.products.edit', $p['id']) }}" wire:navigate class="grid h-9 w-9 place-items-center rounded-xl text-zinc-500 hover:bg-zinc-100 hover:text-zinc-900" title="Изменить">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 20h4L19 9l-4-4L4 16v4zM14 6l4 4"/></svg>
                                    </a>
                                    <button wire:click="delete({{ $p['id'] }})" wire:confirm="Удалить «{{ $p['name'] }}»?" class="grid h-9 w-9 place-items-center rounded-xl text-zinc-500 hover:bg-rose-50 hover:text-rose-600" title="Удалить">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 7h14M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-14 text-center text-zinc-500">Ничего не найдено</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-zinc-100 px-6 py-3 text-xs text-zinc-500">Показано {{ $products->count() }} из {{ $total }}</div>
    </div>
</div>
