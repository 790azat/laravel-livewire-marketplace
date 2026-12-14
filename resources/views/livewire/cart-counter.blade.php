<a href="{{ route('cart') }}" wire:navigate
   class="relative inline-flex items-center gap-2 h-11 pl-3 pr-4 rounded-xl bg-zinc-900 text-white text-sm font-medium hover:bg-brand-600 transition">
    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4h2l2.4 11.2a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.5L21 8H6"/><circle cx="10" cy="20" r="1.3"/><circle cx="17" cy="20" r="1.3"/></svg>
    <span class="hidden sm:inline">Корзина</span>
    @if ($count > 0)
        <span wire:key="badge-{{ $count }}" class="absolute -top-1.5 -right-1.5 min-w-[22px] h-[22px] px-1.5 grid place-items-center rounded-full bg-gradient-to-r from-fuchsia-500 to-rose-500 text-[11px] font-bold ring-2 ring-white animate-[bounce_0.6s_ease-out_1]">{{ $count }}</span>
    @endif
</a>
