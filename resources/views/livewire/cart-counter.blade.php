<a href="{{ route('cart') }}" wire:navigate class="relative inline-flex items-center gap-1 hover:text-indigo-600">
    🛒 Корзина
    @if ($count > 0)
        <span class="ml-1 bg-indigo-600 text-white text-xs font-semibold rounded-full px-2 py-0.5">{{ $count }}</span>
    @endif
</a>
