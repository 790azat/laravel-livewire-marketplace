<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Мини-Маркет' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">
    <header class="bg-white border-b sticky top-0 z-20">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" wire:navigate class="flex items-center gap-2 font-bold text-xl text-indigo-600">
                <span class="text-2xl">🛍️</span> Мини-Маркет
            </a>
            <nav class="flex items-center gap-6 text-sm">
                <a href="{{ route('home') }}" wire:navigate class="hover:text-indigo-600">Каталог</a>
                <livewire:cart-counter />
            </nav>
        </div>
    </header>

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 py-8">
        {{ $slot }}
    </main>

    <footer class="border-t bg-white text-sm text-slate-500">
        <div class="max-w-6xl mx-auto px-4 py-6 flex flex-col sm:flex-row justify-between gap-2">
            <span>Демо-маркетплейс на Laravel {{ app()->version() }} + Livewire</span>
            <span>Товары и заказы ненастоящие</span>
        </div>
    </footer>

    <div x-data="{ show: false, message: '' }"
         x-on:toast.window="message = $event.detail.message; show = true; clearTimeout(window.__t); window.__t = setTimeout(() => show = false, 2200)"
         x-show="show" x-transition x-cloak
         class="fixed bottom-6 right-6 bg-slate-900 text-white px-4 py-3 rounded-lg shadow-lg text-sm z-30">
        <span x-text="message"></span>
    </div>

    <style>[x-cloak]{display:none!important}</style>
    @livewireScripts
</body>
</html>
