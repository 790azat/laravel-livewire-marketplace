@php
    $input = 'h-11 w-full rounded-xl border border-zinc-200 bg-white px-4 text-sm outline-none transition focus:border-brand-400 focus:ring-4 focus:ring-brand-100';
@endphp
<form wire:submit="save" class="grid gap-6 xl:grid-cols-3">
    <div class="space-y-6 xl:col-span-2">
        <div class="rounded-3xl bg-white p-6 shadow-soft ring-1 ring-zinc-200/60">
            <div class="font-semibold">Основное</div>
            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <label class="sm:col-span-2 block">
                    <span class="text-sm font-medium">Название</span>
                    <input wire:model.live.debounce.400ms="name" class="mt-1.5 {{ $input }}" placeholder="Например, Беспроводная мышь">
                    @error('name')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
                </label>
                <label class="block">
                    <span class="text-sm font-medium">Адрес страницы</span>
                    <div class="mt-1.5 flex items-center rounded-xl border border-zinc-200 bg-zinc-50 pl-3 text-sm text-zinc-400 focus-within:border-brand-400 focus-within:ring-4 focus-within:ring-brand-100">
                        /product/<input wire:model="slug" class="h-11 w-full rounded-r-xl bg-white px-2 text-zinc-900 outline-none">
                    </div>
                    @error('slug')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
                </label>
                <label class="block">
                    <span class="text-sm font-medium">Категория</span>
                    <select wire:model="category" class="mt-1.5 {{ $input }}">
                        @foreach ($categories as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('category')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
                </label>
                <label class="sm:col-span-2 block">
                    <span class="text-sm font-medium">Описание</span>
                    <textarea wire:model="description" rows="4" class="mt-1.5 w-full rounded-xl border border-zinc-200 px-4 py-3 text-sm outline-none transition focus:border-brand-400 focus:ring-4 focus:ring-brand-100"></textarea>
                    @error('description')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
                </label>
            </div>
        </div>

        <div class="rounded-3xl bg-white p-6 shadow-soft ring-1 ring-zinc-200/60">
            <div class="font-semibold">Цена и продавец</div>
            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                @foreach ([['price', 'Цена, ₽', '5990'], ['old_price', 'Старая цена, ₽ (для скидки)', 'необязательно'], ['seller', 'Продавец', 'TechStore'], ['badge', 'Бейдж', 'Хит, Новинка…'], ['rating', 'Рейтинг (0–5)', '4.5'], ['reviews', 'Количество отзывов', '0']] as [$field, $label, $ph])
                    <label class="block">
                        <span class="text-sm font-medium">{{ $label }}</span>
                        <input wire:model="{{ $field }}" class="mt-1.5 {{ $input }}" placeholder="{{ $ph }}" @if (in_array($field, ['price', 'old_price', 'reviews'])) inputmode="numeric" @endif>
                        @error($field)<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
                    </label>
                @endforeach
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <div class="rounded-3xl bg-white p-6 shadow-soft ring-1 ring-zinc-200/60">
            <div class="font-semibold">Фото</div>
            <div class="mt-4 aspect-[4/3] overflow-hidden rounded-2xl bg-zinc-100 ring-1 ring-zinc-200">
                @if (filter_var($image, FILTER_VALIDATE_URL))
                    <img src="{{ $image }}" alt="" class="h-full w-full object-cover">
                @else
                    <div class="grid h-full place-items-center text-sm text-zinc-400">Вставьте ссылку на фото</div>
                @endif
            </div>
            <input wire:model.live.debounce.500ms="image" class="mt-4 {{ $input }}" placeholder="https://images.unsplash.com/…">
            @error('image')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
        </div>

        <div class="rounded-3xl bg-white p-6 shadow-soft ring-1 ring-zinc-200/60">
            <label class="flex cursor-pointer items-center justify-between gap-4">
                <span>
                    <span class="block font-semibold">Показывать на витрине</span>
                    <span class="block text-sm text-zinc-500">Скрытые товары не видны покупателям</span>
                </span>
                <input type="checkbox" wire:model="active" class="h-5 w-5 rounded accent-brand-600">
            </label>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('admin.products') }}" wire:navigate class="grid h-12 flex-1 place-items-center rounded-xl text-sm font-semibold ring-1 ring-zinc-300 hover:bg-white">Отмена</a>
            <button type="submit" wire:loading.attr="disabled" class="h-12 flex-[2] rounded-xl bg-gradient-to-r from-brand-600 to-fuchsia-600 text-sm font-semibold text-white shadow-glow transition hover:brightness-110 disabled:opacity-70">
                <span wire:loading.remove wire:target="save">{{ $productId ? 'Сохранить' : 'Добавить товар' }}</span>
                <span wire:loading wire:target="save">Сохраняем…</span>
            </button>
        </div>
        @if ($productId)
            <a href="{{ route('product', $slug) }}" target="_blank" class="block text-center text-sm font-medium text-brand-600 hover:text-brand-700">Открыть в магазине ↗</a>
        @endif
    </div>
</form>
