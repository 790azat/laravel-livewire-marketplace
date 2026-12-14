<?php

namespace App\Support;

use App\Support\Store\Store;
use Illuminate\Support\Collection;

class Orders
{
    public const STATUSES = [
        'new' => ['Новый', 'bg-sky-50 text-sky-700 ring-sky-200'],
        'processing' => ['В работе', 'bg-amber-50 text-amber-700 ring-amber-200'],
        'shipped' => ['Отправлен', 'bg-violet-50 text-violet-700 ring-violet-200'],
        'done' => ['Выполнен', 'bg-emerald-50 text-emerald-700 ring-emerald-200'],
        'cancelled' => ['Отменён', 'bg-zinc-100 text-zinc-600 ring-zinc-200'],
    ];

    /** Newest first. */
    public static function all(): Collection
    {
        return collect(Store::get('orders', fn () => []))->sortByDesc('id')->values();
    }

    public static function create(array $customer, Collection $lines, int $subtotal, int $discount, ?string $promo): array
    {
        $orders = Store::get('orders', fn () => []);
        $id = (collect($orders)->max('id') ?? 1000) + 1;

        $order = [
            'id' => $id,
            'number' => 'MM-'.$id,
            'customer' => $customer,
            'items' => $lines->map(fn ($l) => [
                'id' => $l['id'], 'name' => $l['name'], 'image' => $l['image'], 'price' => $l['price'], 'qty' => $l['qty'],
            ])->values()->all(),
            'subtotal' => $subtotal,
            'discount' => $discount,
            'promo' => $promo,
            'total' => $subtotal - $discount,
            'status' => 'new',
            'created_at' => now()->toIso8601String(),
        ];

        $orders[] = $order;
        Store::put('orders', $orders);

        return $order;
    }

    public static function setStatus(int $id, string $status): void
    {
        abort_unless(isset(self::STATUSES[$status]), 422);
        $orders = Store::get('orders', fn () => []);
        foreach ($orders as &$order) {
            if ($order['id'] === $id) {
                $order['status'] = $status;
            }
        }
        Store::put('orders', $orders);
    }
}
