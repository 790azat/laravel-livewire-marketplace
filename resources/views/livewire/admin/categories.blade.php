<div class="grid gap-6 xl:grid-cols-3">
    <form wire:submit="save" class="rounded-3xl bg-white shadow-soft ring-1 ring-zinc-200/60 xl:col-span-2">
        <div class="flex items-center justify-between p-6 pb-3">
            <div class="font-semibold">Категории магазина</div>
            <button type="submit" class="h-10 rounded-xl bg-zinc-900 px-4 text-sm font-semibold text-white transition hover:bg-brand-600">Сохранить</button>
        </div>
        <div class="divide-y divide-zinc-100">
            @foreach ($items as $i => $cat)
                <div wire:key="cat-{{ $cat['key'] }}" class="flex items-center gap-3 px-6 py-3">
                    <input wire:model="items.{{ $i }}.icon" class="h-11 w-14 rounded-xl border border-zinc-200 text-center text-xl outline-none focus:border-brand-400">
                    <div class="flex-1">
                        <input wire:model="items.{{ $i }}.name" class="h-11 w-full rounded-xl border border-zinc-200 px-4 text-sm outline-none focus:border-brand-400 focus:ring-4 focus:ring-brand-100">
                        @error("items.$i.name")<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
                    </div>
                    <span class="w-20 text-right text-xs text-zinc-500">{{ $counts[$cat['key']] ?? 0 }} {{ \App\Support\Catalog::plural($counts[$cat['key']] ?? 0, 'товар', 'товара', 'товаров') }}</span>
                    <button type="button" wire:click="remove('{{ $cat['key'] }}')" wire:confirm="Удалить категорию «{{ $cat['name'] }}»?" class="grid h-9 w-9 place-items-center rounded-xl text-zinc-400 hover:bg-rose-50 hover:text-rose-600" title="Удалить">✕</button>
                </div>
            @endforeach
        </div>
    </form>

    <form wire:submit="add" class="h-fit rounded-3xl bg-white p-6 shadow-soft ring-1 ring-zinc-200/60">
        <div class="font-semibold">Новая категория</div>
        <div class="mt-4 flex gap-3">
            <input wire:model="newIcon" class="h-11 w-14 rounded-xl border border-zinc-200 text-center text-xl outline-none focus:border-brand-400">
            <input wire:model="newName" placeholder="Название" class="h-11 flex-1 rounded-xl border border-zinc-200 px-4 text-sm outline-none focus:border-brand-400 focus:ring-4 focus:ring-brand-100">
        </div>
        @error('newName')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
        <button type="submit" class="mt-4 h-11 w-full rounded-xl bg-gradient-to-r from-brand-600 to-fuchsia-600 text-sm font-semibold text-white shadow-glow hover:brightness-110">Добавить</button>
        <p class="mt-3 text-xs text-zinc-500">Категорию с товарами удалить нельзя: сначала перенесите товары.</p>
    </form>
</div>
