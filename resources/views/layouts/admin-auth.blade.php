<!DOCTYPE html>
<html lang="ru">
<head>
    @include('layouts.admin-head')
</head>
<body class="min-h-screen bg-zinc-950 font-sans text-white antialiased">
    <div class="pointer-events-none fixed inset-0 overflow-hidden">
        <div class="absolute -left-32 -top-32 h-[28rem] w-[28rem] rounded-full bg-brand-600/30 blur-3xl"></div>
        <div class="absolute -bottom-40 -right-20 h-[30rem] w-[30rem] rounded-full bg-fuchsia-600/20 blur-3xl"></div>
    </div>
    <main class="relative grid min-h-screen place-items-center p-6">
        {{ $slot }}
    </main>
    @livewireScripts
</body>
</html>
