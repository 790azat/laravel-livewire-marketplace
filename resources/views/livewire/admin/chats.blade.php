@php($time = fn ($iso) => \Illuminate\Support\Carbon::parse($iso)->timezone('Europe/Moscow')->format('d.m H:i'))
<div class="space-y-6" wire:poll.5s>
    {{-- Telegram --}}
    <div class="relative overflow-hidden rounded-3xl bg-white p-6 shadow-soft ring-1 ring-zinc-200/60">
        <div class="pointer-events-none absolute -right-16 -top-16 h-48 w-48 rounded-full bg-sky-400/15 blur-3xl"></div>
        <div class="relative flex flex-wrap items-start justify-between gap-4">
            <div class="flex items-center gap-3">
                <span class="grid h-11 w-11 place-items-center rounded-2xl bg-sky-500 text-white">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor"><path d="M21.9 4.3l-3.2 15.1c-.2 1-.9 1.3-1.7.8l-4.8-3.5-2.3 2.2c-.3.3-.5.5-1 .5l.3-4.9 8.9-8c.4-.3-.1-.5-.6-.2L6.5 13.3 1.8 11.8c-1-.3-1-1 .2-1.5L20.6 3.2c.9-.3 1.6.2 1.3 1.1z"/></svg>
                </span>
                <div>
                    <div class="font-semibold">Telegram-бот</div>
                    <div class="text-sm text-zinc-500">Сообщения из чата приходят в ваш Telegram, а ответ через Reply уходит посетителю</div>
                </div>
            </div>
            @if ($telegram['telegram_chat_id'])
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-sm font-medium text-emerald-700 ring-1 ring-emerald-200">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span> Подключён: {{ '@'.$telegram['telegram_bot'] }}
                    </span>
                    <button wire:click="sendTest" class="h-9 rounded-xl px-3 text-sm font-medium ring-1 ring-zinc-300 hover:bg-zinc-50">Тест</button>
                    <button wire:click="disconnect" wire:confirm="Отключить Telegram-бота?" class="h-9 rounded-xl px-3 text-sm font-medium text-rose-600 ring-1 ring-rose-200 hover:bg-rose-50">Отключить</button>
                </div>
            @endif
        </div>

        @if ($telegramError)
            <div class="relative mt-4 rounded-xl bg-rose-50 px-4 py-3 text-sm text-rose-700 ring-1 ring-rose-200">{{ $telegramError }}</div>
        @endif

        @unless ($telegram['telegram_chat_id'])
            <div class="relative mt-5 grid gap-4 lg:grid-cols-2">
                <div class="rounded-2xl p-5 ring-1 {{ $telegram['telegram_token'] ? 'bg-emerald-50/60 ring-emerald-200' : 'bg-zinc-50 ring-zinc-200' }}">
                    <div class="text-sm font-semibold">Шаг 1. Токен бота {{ $telegram['telegram_token'] ? '✓' : '' }}</div>
                    <ol class="mt-2 list-decimal space-y-1 pl-5 text-sm text-zinc-600">
                        <li>Откройте <a href="https://t.me/BotFather" target="_blank" class="font-medium text-sky-600">@BotFather</a> в Telegram и отправьте <code class="rounded bg-white px-1">/newbot</code>.</li>
                        <li>Придумайте имя и username бота (должен оканчиваться на bot).</li>
                        <li>Скопируйте токен вида <code class="rounded bg-white px-1">123456789:AA…</code> и вставьте сюда.</li>
                    </ol>
                    @if ($telegram['telegram_token'])
                        <div class="mt-3 text-sm text-emerald-700">Бот <b>{{ '@'.$telegram['telegram_bot'] }}</b> найден.</div>
                    @endif
                    <form wire:submit="saveToken" class="mt-3 flex gap-2">
                        <input wire:model="token" type="password" autocomplete="off" placeholder="{{ $telegram['telegram_token'] ? 'Заменить токен' : 'Токен от @BotFather' }}"
                               class="h-11 flex-1 rounded-xl border border-zinc-200 bg-white px-4 text-sm outline-none focus:border-sky-400 focus:ring-4 focus:ring-sky-100">
                        <button class="h-11 rounded-xl bg-zinc-900 px-4 text-sm font-semibold text-white hover:bg-sky-600" wire:loading.attr="disabled" wire:target="saveToken">Проверить</button>
                    </form>
                    @error('token')<div class="mt-1 text-xs text-rose-600">{{ $message }}</div>@enderror
                </div>
                <div class="rounded-2xl bg-zinc-50 p-5 ring-1 ring-zinc-200 {{ $telegram['telegram_token'] ? '' : 'opacity-50' }}">
                    <div class="text-sm font-semibold">Шаг 2. Свяжите бота с вашим Telegram</div>
                    <ol class="mt-2 list-decimal space-y-1 pl-5 text-sm text-zinc-600">
                        <li>Откройте своего бота
                            @if ($telegram['telegram_bot'])<a href="https://t.me/{{ $telegram['telegram_bot'] }}" target="_blank" class="font-medium text-sky-600">{{ '@'.$telegram['telegram_bot'] }}</a>@endif
                            и нажмите «Start» (или напишите /start).</li>
                        <li>Вернитесь сюда и нажмите кнопку ниже: бот запомнит ваш чат и пришлёт подтверждение.</li>
                    </ol>
                    <button wire:click="linkChat" @disabled(! $telegram['telegram_token']) wire:loading.attr="disabled" wire:target="linkChat"
                            class="mt-4 h-11 w-full rounded-xl bg-sky-500 text-sm font-semibold text-white transition hover:bg-sky-600 disabled:cursor-not-allowed">
                        <span wire:loading.remove wire:target="linkChat">Подключить мой Telegram</span>
                        <span wire:loading wire:target="linkChat">Подключаем…</span>
                    </button>
                </div>
            </div>
        @endunless
    </div>

    {{-- Conversations --}}
    <div class="grid overflow-hidden rounded-3xl bg-white shadow-soft ring-1 ring-zinc-200/60 lg:grid-cols-[20rem_1fr]">
        <div class="border-b border-zinc-100 lg:border-b-0 lg:border-r">
            <div class="px-5 py-4 text-sm font-semibold">Диалоги <span class="text-zinc-400">{{ $chats->count() }}</span></div>
            <div class="max-h-[32rem] overflow-y-auto">
                @forelse ($chats as $c)
                    <button wire:click="select('{{ $c['id'] }}')" wire:key="c-{{ $c['id'] }}"
                            class="flex w-full items-start gap-3 px-5 py-3 text-left transition {{ $selected === $c['id'] ? 'bg-brand-50' : 'hover:bg-zinc-50' }}">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-gradient-to-br from-zinc-200 to-zinc-300 text-xs font-bold uppercase text-zinc-600">{{ substr($c['id'], 0, 2) }}</span>
                        <span class="min-w-0 flex-1">
                            <span class="flex items-center justify-between gap-2">
                                <span class="text-sm font-semibold">Посетитель #{{ substr($c['id'], 0, 4) }}</span>
                                <span class="text-[11px] text-zinc-400">{{ $time($c['updated_at']) }}</span>
                            </span>
                            <span class="mt-0.5 flex items-center gap-2">
                                <span class="truncate text-xs text-zinc-500">{{ $c['last'] }}</span>
                                @if ($c['unread'])<span class="ml-auto rounded-full bg-brand-600 px-1.5 text-[11px] font-semibold text-white">{{ $c['unread'] }}</span>@endif
                            </span>
                        </span>
                    </button>
                @empty
                    <div class="px-5 pb-8 pt-2 text-sm text-zinc-500">Пока никто не писал. Откройте <a href="{{ route('home') }}" target="_blank" class="font-medium text-brand-600">магазин</a> и нажмите на кнопку чата справа внизу.</div>
                @endforelse
            </div>
        </div>

        <div class="flex min-h-[28rem] flex-col">
            @if ($selected)
                <div class="flex-1 space-y-3 overflow-y-auto bg-zinc-50 p-5" style="max-height: 28rem" x-data x-effect="$el.scrollTop = $el.scrollHeight">
                    @foreach ($messages as $m)
                        <div class="flex {{ $m['from'] === 'visitor' ? '' : 'justify-end' }}">
                            <div class="max-w-[75%]">
                                <div class="mb-0.5 text-[11px] text-zinc-400 {{ $m['from'] === 'visitor' ? '' : 'text-right' }}">
                                    {{ ['visitor' => 'Посетитель', 'bot' => 'Бот', 'admin' => 'Оператор'][$m['from']] }} · {{ $time($m['at']) }}
                                </div>
                                <div class="whitespace-pre-line rounded-2xl px-3.5 py-2.5 text-sm {{ match ($m['from']) { 'visitor' => 'bg-white ring-1 ring-zinc-200', 'bot' => 'bg-zinc-200/70 text-zinc-700', default => 'bg-gradient-to-br from-brand-600 to-fuchsia-600 text-white' } }}">{{ $m['text'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <form wire:submit="send" class="flex gap-2 border-t border-zinc-100 p-4">
                    <input wire:model="reply" placeholder="Ответ посетителю…" class="h-11 flex-1 rounded-xl border border-zinc-200 px-4 text-sm outline-none focus:border-brand-400 focus:ring-4 focus:ring-brand-100">
                    <button class="h-11 rounded-xl bg-zinc-900 px-5 text-sm font-semibold text-white hover:bg-brand-600">Отправить</button>
                </form>
            @else
                <div class="grid flex-1 place-items-center p-10 text-center text-sm text-zinc-500">
                    <div>
                        <div class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-zinc-100 text-2xl">💬</div>
                        <div class="mt-3">Выберите диалог слева</div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
