@php
    $nav = [
        ['admin.dashboard', 'Обзор', 'M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10'],
        ['admin.orders', 'Заказы', 'M9 5h6m-6 0a2 2 0 00-2 2v12a2 2 0 002 2h6a2 2 0 002-2V7a2 2 0 00-2-2m-6 0a2 2 0 012-2h2a2 2 0 012 2M9 12h6m-6 4h4'],
        ['admin.chats', 'Чаты', 'M8 10h8M8 14h5M21 12a9 9 0 01-13.5 7.8L3 21l1.2-4.5A9 9 0 1121 12z'],
        ['admin.products', 'Товары', 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
        ['admin.categories', 'Категории', 'M4 6h6v6H4zM14 6h6v6h-6zM4 16h6v4H4zM14 16h6v4h-6z'],
    ];
    $newOrders = collect(\App\Support\Orders::all())->where('status', 'new')->count();
    $unreadChats = \App\Support\Chat::index()->where('unread', '>', 0)->count();
@endphp
<!DOCTYPE html>
<html lang="ru">
<head>
    @include('layouts.admin-head')
</head>
<body class="min-h-screen bg-zinc-100 font-sans text-zinc-900 antialiased" x-data="{ menu: false }">
    {{-- Sidebar --}}
    <aside :class="menu ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col bg-zinc-950 text-zinc-300 transition-transform">
        <div class="pointer-events-none absolute inset-0 overflow-hidden">
            <div class="absolute -left-20 -top-20 h-64 w-64 rounded-full bg-brand-600/25 blur-3xl"></div>
        </div>
        <a href="{{ route('admin.dashboard') }}" wire:navigate class="relative flex items-center gap-3 px-6 py-6">
            <span class="grid h-10 w-10 place-items-center rounded-2xl bg-gradient-to-br from-brand-500 to-fuchsia-500 font-display text-lg font-bold text-white shadow-glow">M</span>
            <span>
                <span class="block font-display text-sm font-bold text-white">Мини-Маркет</span>
                <span class="block text-xs text-zinc-500">Админ-панель</span>
            </span>
        </a>
        <nav class="relative mt-2 flex-1 space-y-1 px-3">
            @foreach ($nav as [$route, $label, $icon])
                @php($active = request()->routeIs($route) || request()->routeIs($route.'.*'))
                <a href="{{ route($route) }}" wire:navigate
                   class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ $active ? 'bg-white/10 text-white' : 'hover:bg-white/5 hover:text-white' }}">
                    <svg class="h-5 w-5 {{ $active ? 'text-brand-400' : 'text-zinc-500 group-hover:text-zinc-300' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
                    {{ $label }}
                    @php($badge = ['admin.orders' => $newOrders, 'admin.chats' => $unreadChats][$route] ?? 0)
                    @if ($badge)
                        <span class="ml-auto rounded-full bg-brand-600 px-2 py-0.5 text-xs font-semibold text-white">{{ $badge }}</span>
                    @endif
                </a>
            @endforeach
        </nav>
        <div class="relative space-y-1 border-t border-white/5 p-3">
            <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm hover:bg-white/5 hover:text-white">
                <svg class="h-5 w-5 text-zinc-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5h5v5M19 5l-8 8M10 5H5v14h14v-5"/></svg>
                Открыть магазин
            </a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm hover:bg-white/5 hover:text-white">
                    <svg class="h-5 w-5 text-zinc-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17l5-5-5-5M20 12H9M12 19H5V5h7"/></svg>
                    Выйти
                </button>
            </form>
            <div class="px-3 pt-2 text-xs text-zinc-600">{{ \App\Support\Admin::email() }}</div>
        </div>
    </aside>
    <div x-show="menu" x-cloak @click="menu = false" class="fixed inset-0 z-30 bg-black/40 lg:hidden"></div>

    <div class="lg:pl-64">
        <header class="sticky top-0 z-20 flex h-16 items-center gap-4 border-b border-zinc-200/70 bg-white/80 px-4 backdrop-blur sm:px-8">
            <button @click="menu = true" class="grid h-10 w-10 place-items-center rounded-xl hover:bg-zinc-100 lg:hidden" aria-label="Меню">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
            <div class="font-display text-base font-bold">{{ \Illuminate\Support\Str::before($title ?? 'Админ-панель', ' — ') }}</div>
            <div class="ml-auto flex items-center gap-3">
                <span class="hidden items-center gap-2 rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700 ring-1 ring-emerald-200 sm:flex">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Магазин работает
                </span>
                <span class="grid h-9 w-9 place-items-center rounded-full bg-gradient-to-br from-brand-500 to-fuchsia-500 text-sm font-bold text-white">A</span>
            </div>
        </header>
        <main class="p-4 sm:p-8">
            {{ $slot }}
        </main>
    </div>

    {{-- Toast --}}
    <div x-data="{ show: false, message: '', type: 'success', timer: null,
                   fire(e) { this.message = e.message; this.type = e.type ?? 'success'; this.show = true; clearTimeout(this.timer); this.timer = setTimeout(() => this.show = false, 2800) } }"
         x-init="@if (session('toast')) $nextTick(() => fire({ message: @js(session('toast')) })) @endif"
         @toast.window="fire($event.detail)"
         class="fixed bottom-6 right-6 z-50">
        <div x-show="show" x-cloak x-transition.opacity.duration.200ms
             :class="type === 'error' ? 'bg-rose-600' : 'bg-zinc-900'"
             class="flex items-center gap-3 rounded-2xl px-5 py-3.5 text-sm font-medium text-white shadow-2xl">
            <span x-text="type === 'error' ? '⚠️' : '✓'"></span>
            <span x-text="message"></span>
        </div>
    </div>
    @livewireScripts
</body>
</html>
