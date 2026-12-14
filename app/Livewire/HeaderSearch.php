<?php

namespace App\Livewire;

use App\Support\Catalog;
use Livewire\Component;

/**
 * Header search with instant suggestions while typing.
 */
class HeaderSearch extends Component
{
    public string $query = '';

    public function mount(): void
    {
        $this->query = (string) request('q', '');
    }

    public function render()
    {
        $term = trim($this->query);
        $matches = $term === '' ? collect() : Catalog::search($term);

        return view('livewire.header-search', [
            'term' => $term,
            'results' => $matches->take(6)->values(),
            'total' => $matches->count(),
            'categories' => $term === '' ? collect() : collect(Catalog::categories())
                ->filter(fn ($label) => mb_stripos($label, $term) !== false),
        ]);
    }
}
