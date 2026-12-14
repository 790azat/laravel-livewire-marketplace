<div class="fixed bottom-5 right-5 z-50 flex flex-col items-end gap-3" @if ($open) wire:poll.4s @endif>
    @if ($open)
        <div class="flex h-[32rem] max-h-[calc(100vh-7rem)] w-[22rem] max-w-[calc(100vw-2.5rem)] flex-col overflow-hidden rounded-3xl bg-white shadow-2xl ring-1 ring-zinc-200"
             x-data x-init="$nextTick(() => $refs.list.scrollTop = $refs.list.scrollHeight)">
            <div class="relative overflow-hidden bg-zinc-950 px-5 py-4 text-white">
                <div class="absolute -right-10 -top-10 h-32 w-32 rounded-full bg-brand-600/40 blur-2xl"></div>
                <div class="relative flex items-center gap-3">
                    <span class="relative grid h-10 w-10 place-items-center rounded-2xl bg-gradient-to-br from-brand-500 to-fuchsia-500 text-lg">💬</span>
                    <div class="flex-1">
                        <div class="font-semibold">Поддержка Мини-Маркета</div>
                        <div class="flex items-center gap-1.5 text-xs text-zinc-400"><span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span> Онлайн · отвечаем за пару минут</div>
                    </div>
                    <button wire:click="toggle" class="grid h-8 w-8 place-items-center rounded-xl text-zinc-400 hover:bg-white/10 hover:text-white" aria-label="Закрыть чат">✕</button>
                </div>
            </div>

            <div x-ref="list" class="flex-1 space-y-3 overflow-y-auto bg-zinc-50 px-4 py-4"
                 x-effect="$el.scrollTop = $el.scrollHeight">
                <div class="flex gap-2">
                    <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-brand-100 text-xs">🤖</span>
                    <div class="max-w-[80%] rounded-2xl rounded-tl-sm bg-white px-3.5 py-2.5 text-sm shadow-sm ring-1 ring-zinc-100">{{ \App\Support\Chat::GREETING }}</div>
                </div>
                @foreach ($messages as $m)
                    @if ($m['from'] === 'visitor')
                        <div class="flex justify-end" wire:key="m-{{ $loop->index }}">
                            <div class="max-w-[80%] whitespace-pre-line rounded-2xl rounded-tr-sm bg-gradient-to-br from-brand-600 to-fuchsia-600 px-3.5 py-2.5 text-sm text-white">{{ $m['text'] }}</div>
                        </div>
                    @else
                        <div class="flex gap-2" wire:key="m-{{ $loop->index }}">
                            <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full text-xs {{ $m['from'] === 'admin' ? 'bg-emerald-100' : 'bg-brand-100' }}">{{ $m['from'] === 'admin' ? '👩‍💼' : '🤖' }}</span>
                            <div>
                                @if ($m['from'] === 'admin')<div class="mb-0.5 text-[11px] font-medium text-emerald-700">Оператор</div>@endif
                                <div class="max-w-[16rem] whitespace-pre-line rounded-2xl rounded-tl-sm bg-white px-3.5 py-2.5 text-sm shadow-sm ring-1 {{ $m['from'] === 'admin' ? 'ring-emerald-200' : 'ring-zinc-100' }}">{{ $m['text'] }}</div>
                            </div>
                        </div>
                    @endif
                @endforeach
                <div wire:loading wire:target="send,ask" class="flex gap-1 pl-9">
                    <span class="h-2 w-2 animate-bounce rounded-full bg-zinc-300"></span>
                    <span class="h-2 w-2 animate-bounce rounded-full bg-zinc-300 [animation-delay:.15s]"></span>
                    <span class="h-2 w-2 animate-bounce rounded-full bg-zinc-300 [animation-delay:.3s]"></span>
                </div>
            </div>

            @if (count($messages) === 0)
                <div class="flex flex-wrap gap-1.5 border-t border-zinc-100 bg-white px-4 pt-3">
                    @foreach (['Доставка', 'Возврат', 'Промокоды', 'Оплата'] as $q)
                        <button wire:click="ask('{{ $q }}')" class="rounded-full bg-brand-50 px-3 py-1 text-xs font-medium text-brand-700 hover:bg-brand-100">{{ $q }}</button>
                    @endforeach
                </div>
            @endif
            <form wire:submit="send" class="flex items-center gap-2 bg-white p-3">
                <input wire:model="text" maxlength="1000" placeholder="Напишите сообщение…" autocomplete="off"
                       class="h-11 flex-1 rounded-xl border border-transparent bg-zinc-100 px-4 text-sm outline-none transition focus:border-brand-400 focus:bg-white focus:ring-4 focus:ring-brand-100">
                <button type="submit" class="grid h-11 w-11 place-items-center rounded-xl bg-zinc-900 text-white transition hover:bg-brand-600" aria-label="Отправить">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
                </button>
            </form>
        </div>
    @endif

    <button wire:click="toggle" aria-label="Чат с поддержкой"
            class="group relative grid h-14 w-14 place-items-center rounded-full bg-gradient-to-br from-brand-600 via-fuchsia-600 to-rose-500 text-white shadow-glow transition hover:scale-105">
        @if ($open)
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
        @else
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5M21 12a9 9 0 01-13.5 7.8L3 21l1.2-4.5A9 9 0 1121 12z"/></svg>
            <span class="absolute right-0 top-0 h-3.5 w-3.5 rounded-full bg-emerald-400 ring-2 ring-white"></span>
        @endif
    </button>
</div>
