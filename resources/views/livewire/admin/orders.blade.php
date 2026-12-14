<div class="space-y-6">
    <div class="flex flex-wrap gap-2">
        <button wire:click="$set('status', '')" class="h-9 rounded-full px-4 text-sm font-medium transition {{ $status === '' ? 'bg-zinc-900 text-white' : 'bg-white text-zinc-600 ring-1 ring-zinc-200 hover:bg-zinc-50' }}">
            Все <span class="ml-1 opacity-60">{{ $total }}</span>
        </button>
        @foreach (\App\Support\Orders::STATUSES as $key => [$label])
            <button wire:click="$set('status', '{{ $key }}')" class="h-9 rounded-full px-4 text-sm font-medium transition {{ $status === $key ? 'bg-zinc-900 text-white' : 'bg-white text-zinc-600 ring-1 ring-zinc-200 hover:bg-zinc-50' }}">
                {{ $label }} <span class="ml-1 opacity-60">{{ $counts[$key] ?? 0 }}</span>
            </button>
        @endforeach
    </div>
    <div class="rounded-3xl bg-white shadow-soft ring-1 ring-zinc-200/60" wire:loading.class="opacity-60">
        @include('livewire.admin.partials.orders-table', ['orders' => $orders, 'compact' => false])
    </div>
</div>
