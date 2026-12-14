<?php

namespace App\Livewire\Admin;

use App\Support\Catalog;
use App\Support\Orders;
use App\Support\Store\Store;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::admin')]
#[Title('Обзор — Админ-панель')]
class Dashboard extends Component
{
    use AdminOnly;

    public function resetDemo(): void
    {
        Store::put('products', Catalog::defaultProducts());
        Store::put('categories', Catalog::DEFAULT_CATEGORIES);
        $this->dispatch('toast', message: 'Товары и категории восстановлены');
    }

    public function render()
    {
        $orders = Orders::all();
        $active = $orders->where('status', '!=', 'cancelled');
        $products = Catalog::records();

        // Revenue for the last 14 days, for the chart.
        $days = collect(range(13, 0))->map(function ($ago) use ($active) {
            $day = now()->subDays($ago);

            return [
                'label' => $day->translatedFormat('d.m'),
                'total' => $active->filter(fn ($o) => substr($o['created_at'], 0, 10) === $day->toDateString())->sum('total'),
            ];
        });

        $top = $active->flatMap(fn ($o) => $o['items'])
            ->groupBy('id')
            ->map(fn ($items) => ['name' => $items[0]['name'], 'image' => $items[0]['image'], 'qty' => $items->sum('qty'), 'sum' => $items->sum(fn ($i) => $i['qty'] * $i['price'])])
            ->sortByDesc('qty')->take(5)->values();

        return view('livewire.admin.dashboard', [
            'revenue' => $active->sum('total'),
            'ordersCount' => $orders->count(),
            'newCount' => $orders->where('status', 'new')->count(),
            'avg' => $active->count() ? (int) round($active->avg('total')) : 0,
            'productsCount' => $products->count(),
            'hiddenCount' => $products->where('active', false)->count(),
            'recent' => $orders->take(6),
            'days' => $days,
            'maxDay' => max(1, $days->max('total')),
            'top' => $top,
        ]);
    }
}
