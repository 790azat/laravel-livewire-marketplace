<!DOCTYPE html>
<html lang="ru" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Мини-Маркет' }}</title>
    <meta name="description" content="Демо-маркетплейс на Laravel и Livewire">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Unbounded:wght@600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        display: ['Unbounded', 'Inter', 'sans-serif'],
                    },
                    colors: {
                        brand: { 50: '#f5f3ff', 100: '#ede9fe', 200: '#ddd6fe', 400: '#a78bfa', 500: '#8b5cf6', 600: '#7c3aed', 700: '#6d28d9' },
                    },
                    boxShadow: {
                        soft: '0 1px 2px rgba(15,23,42,.04), 0 8px 24px -8px rgba(15,23,42,.10)',
                        glow: '0 10px 40px -10px rgba(124,58,237,.55)',
                    },
                },
            },
        };
    </script>
    <style>
        [x-cloak]{display:none!important}
        .bg-grid{background-image:linear-gradient(rgba(255,255,255,.06) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.06) 1px,transparent 1px);background-size:44px 44px}
        .text-gradient{background:linear-gradient(90deg,#c4b5fd,#f0abfc,#fda4af);-webkit-background-clip:text;background-clip:text;color:transparent}
        input[type=range]{accent-color:#7c3aed}
    </style>
    @livewireStyles
</head>
<body class="bg-zinc-50 text-zinc-900 font-sans antialiased min-h-screen flex flex-col selection:bg-brand-200">
    {{-- Promo bar --}}
    <div class="bg-zinc-950 text-zinc-300 text-xs">
        <div class="max-w-7xl mx-auto px-4 h-9 flex items-center justify-center gap-2">
            <span class="inline-flex h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
            Бесплатная доставка от 3 000 ₽ · Промокод <span class="font-semibold text-white">DEMO10</span> даёт −10% на весь заказ
        </div>
    </div>

    {{-- Header --}}
    <header class="sticky top-0 z-30 bg-white/80 backdrop-blur-xl border-b border-zinc-200/70">
        <div class="max-w-7xl mx-auto px-4 h-[72px] flex items-center gap-4 lg:gap-8">
            <a href="{{ route('home') }}" wire:navigate class="flex items-center gap-2.5 shrink-0">
                <span class="grid place-items-center h-10 w-10 rounded-xl bg-gradient-to-br from-brand-500 via-fuchsia-500 to-rose-400 text-white shadow-glow">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 0 0-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </span>
                <span class="font-display text-lg tracking-tight hidden sm:block">Мини<span class="text-brand-600">Маркет</span></span>
            </a>

            <form action="{{ route('home') }}" method="GET" class="flex-1 max-w-2xl">
                <label class="relative block">
                    <svg class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 h-5 w-5 text-zinc-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                    <input name="q" value="{{ request('q') }}" placeholder="Искать товары, бренды и продавцов"
                           class="w-full h-11 rounded-2xl bg-zinc-100 border border-transparent pl-12 pr-24 text-sm placeholder:text-zinc-400 focus:bg-white focus:border-brand-400 focus:ring-4 focus:ring-brand-100 outline-none transition">
                    <button class="absolute right-1.5 top-1/2 -translate-y-1/2 h-8 px-4 rounded-xl bg-zinc-900 text-white text-xs font-semibold hover:bg-brand-600 transition">Найти</button>
                </label>
            </form>

            <nav class="flex items-center gap-1 sm:gap-2 shrink-0">
                <a href="{{ route('home') }}" wire:navigate class="hidden md:inline-flex items-center gap-2 h-11 px-3 rounded-xl text-sm font-medium text-zinc-600 hover:text-zinc-900 hover:bg-zinc-100 transition">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10"/></svg>
                    Каталог
                </a>
                <livewire:cart-counter />
            </nav>
        </div>
    </header>

    <main class="flex-1">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="mt-24 bg-zinc-950 text-zinc-400">
        <div class="max-w-7xl mx-auto px-4 py-14 grid gap-10 md:grid-cols-4">
            <div class="md:col-span-2">
                <div class="flex items-center gap-2.5">
                    <span class="grid place-items-center h-10 w-10 rounded-xl bg-gradient-to-br from-brand-500 via-fuchsia-500 to-rose-400 text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 0 0-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    </span>
                    <span class="font-display text-lg text-white">МиниМаркет</span>
                </div>
                <p class="mt-4 max-w-sm text-sm leading-relaxed">Демонстрационный маркетплейс на Laravel {{ app()->version() }} и Livewire. Поиск, фильтры и корзина работают без перезагрузки страницы.</p>
            </div>
            <div>
                <div class="text-white font-semibold text-sm">Покупателям</div>
                <ul class="mt-4 space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" wire:navigate class="hover:text-white">Каталог</a></li>
                    <li><a href="{{ route('home', ['sale' => 1]) }}" wire:navigate class="hover:text-white">Скидки</a></li>
                    <li><a href="{{ route('cart') }}" wire:navigate class="hover:text-white">Корзина</a></li>
                </ul>
            </div>
            <div>
                <div class="text-white font-semibold text-sm">Технологии</div>
                <ul class="mt-4 space-y-2 text-sm">
                    <li>Laravel {{ app()->version() }}</li>
                    <li>Livewire 4</li>
                    <li>Tailwind CSS · Vercel</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10">
            <div class="max-w-7xl mx-auto px-4 py-6 text-xs flex flex-col sm:flex-row justify-between gap-2">
                <span>© {{ date('Y') }} МиниМаркет. Демо-проект.</span>
                <span>Товары, цены и заказы ненастоящие</span>
            </div>
        </div>
    </footer>

    {{-- Toast --}}
    <div x-data="{ show: false, message: '' }"
         x-on:toast.window="message = $event.detail.message; show = true; clearTimeout(window.__t); window.__t = setTimeout(() => show = false, 2600)"
         x-show="show" x-cloak
         x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200" x-transition:leave-end="opacity-0 translate-y-4"
         class="fixed bottom-6 left-1/2 -translate-x-1/2 sm:left-auto sm:right-6 sm:translate-x-0 z-50">
        <div class="flex items-center gap-3 rounded-2xl bg-zinc-900/95 backdrop-blur px-4 py-3 text-sm text-white shadow-2xl ring-1 ring-white/10">
            <span class="grid place-items-center h-7 w-7 rounded-full bg-emerald-500/20 text-emerald-400">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7"/></svg>
            </span>
            <span x-text="message"></span>
            <a href="{{ route('cart') }}" wire:navigate class="ml-2 text-brand-400 font-semibold hover:text-brand-200">В корзину →</a>
        </div>
    </div>

    @livewireScripts
</body>
</html>
