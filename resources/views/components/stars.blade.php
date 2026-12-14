@props(['rating', 'size' => 'h-3.5 w-3.5'])
<span class="relative inline-flex" title="{{ $rating }} из 5">
    <span class="flex text-zinc-200">
        @for ($i = 0; $i < 5; $i++)<svg class="{{ $size }}" viewBox="0 0 20 20" fill="currentColor"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9l-5.2 2.7 1-5.8L1.5 7.7l5.9-.9z"/></svg>@endfor
    </span>
    <span class="absolute inset-0 flex overflow-hidden text-amber-400" style="width: {{ $rating / 5 * 100 }}%">
        @for ($i = 0; $i < 5; $i++)<svg class="{{ $size }} shrink-0" viewBox="0 0 20 20" fill="currentColor"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9l-5.2 2.7 1-5.8L1.5 7.7l5.9-.9z"/></svg>@endfor
    </span>
</span>
