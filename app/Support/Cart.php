<?php

namespace App\Support;

use Illuminate\Support\Collection;

/**
 * Session cart: [product_id => quantity].
 */
class Cart
{
    private const KEY = 'cart';

    public static function items(): array
    {
        return session(self::KEY, []);
    }

    public static function add(int $productId, int $qty = 1): void
    {
        if (! Catalog::find($productId)) {
            return;
        }
        $items = self::items();
        $items[$productId] = min(99, ($items[$productId] ?? 0) + max(1, $qty));
        session([self::KEY => $items]);
    }

    public static function set(int $productId, int $qty): void
    {
        $items = self::items();
        if ($qty <= 0) {
            unset($items[$productId]);
        } else {
            $items[$productId] = min(99, $qty);
        }
        session([self::KEY => $items]);
    }

    public static function clear(): void
    {
        session()->forget(self::KEY);
    }

    public static function count(): int
    {
        return array_sum(self::items());
    }

    /** Cart lines with product data and line totals. */
    public static function lines(): Collection
    {
        return collect(self::items())
            ->map(fn ($qty, $id) => ($p = Catalog::find((int) $id)) ? $p + ['qty' => $qty, 'total' => $p['price'] * $qty] : null)
            ->filter()
            ->values();
    }

    public static function total(): int
    {
        return self::lines()->sum('total');
    }
}
