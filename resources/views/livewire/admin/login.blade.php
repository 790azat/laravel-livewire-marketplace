<div class="w-full max-w-md">
    <div class="mb-8 flex flex-col items-center text-center">
        <span class="grid h-14 w-14 place-items-center rounded-2xl bg-gradient-to-br from-brand-500 to-fuchsia-500 font-display text-2xl font-bold shadow-glow">M</span>
        <h1 class="mt-5 font-display text-2xl font-bold">Админ-панель</h1>
        <p class="mt-1 text-sm text-zinc-400">Мини-Маркет · управление магазином</p>
    </div>
    <form wire:submit="login" class="space-y-4 rounded-3xl bg-white/5 p-8 ring-1 ring-white/10 backdrop-blur-xl">
        @if ($error)
            <div class="rounded-xl bg-rose-500/10 px-4 py-3 text-sm text-rose-300 ring-1 ring-rose-500/30">{{ $error }}</div>
        @endif
        <label class="block">
            <span class="text-sm font-medium text-zinc-300">Email</span>
            <input wire:model="email" type="email" autocomplete="username" required autofocus
                   class="mt-1.5 h-12 w-full rounded-xl border border-white/10 bg-white/5 px-4 text-white outline-none transition placeholder:text-zinc-600 focus:border-brand-400 focus:ring-4 focus:ring-brand-500/20" placeholder="admin@example.com">
        </label>
        <label class="block" x-data="{ show: false }">
            <span class="text-sm font-medium text-zinc-300">Пароль</span>
            <span class="relative mt-1.5 block">
                <input wire:model="password" :type="show ? 'text' : 'password'" type="password" autocomplete="current-password" required
                       class="h-12 w-full rounded-xl border border-white/10 bg-white/5 px-4 pr-12 text-white outline-none transition focus:border-brand-400 focus:ring-4 focus:ring-brand-500/20" placeholder="••••••••">
                <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 grid w-12 place-items-center text-zinc-500 hover:text-white" aria-label="Показать пароль">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                </button>
            </span>
        </label>
        <button type="submit" wire:loading.attr="disabled"
                class="h-12 w-full rounded-xl bg-gradient-to-r from-brand-600 via-fuchsia-600 to-rose-500 font-semibold shadow-glow transition hover:brightness-110 disabled:opacity-70">
            <span wire:loading.remove wire:target="login">Войти</span>
            <span wire:loading wire:target="login">Проверяем…</span>
        </button>
    </form>
    <a href="{{ route('home') }}" class="mt-6 block text-center text-sm text-zinc-500 hover:text-white">← Вернуться в магазин</a>
</div>
