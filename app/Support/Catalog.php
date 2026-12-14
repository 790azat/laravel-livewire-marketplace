<?php

namespace App\Support;

use App\Support\Store\Store;
use Illuminate\Support\Collection;

/**
 * Product catalog. Products and categories live in the document store
 * (Vercel Blob in production) and fall back to the demo data below.
 */
class Catalog
{
    /** Categories shipped with the demo, used until an admin edits them. */
    public const DEFAULT_CATEGORIES = [
        ['key' => 'electronics', 'name' => 'Электроника', 'icon' => '🎧'],
        ['key' => 'home', 'name' => 'Дом и сад', 'icon' => '🪴'],
        ['key' => 'clothes', 'name' => 'Одежда', 'icon' => '👟'],
        ['key' => 'sport', 'name' => 'Спорт', 'icon' => '🏋️'],
        ['key' => 'books', 'name' => 'Книги', 'icon' => '📚'],
    ];

    public static function categoryList(): array
    {
        return Store::get('categories', fn () => self::DEFAULT_CATEGORIES);
    }

    /** @return array<string, string> key => name */
    public static function categories(): array
    {
        return array_column(self::categoryList(), 'name', 'key');
    }

    /** @return array<string, string> key => emoji */
    public static function icons(): array
    {
        return array_column(self::categoryList(), 'icon', 'key');
    }

    /** Every product as stored, hidden ones included (for the admin panel). */
    public static function records(): Collection
    {
        return collect(Store::get('products', fn () => self::defaultProducts()));
    }

    /** Products visible in the shop, with computed fields. */
    public static function all(): Collection
    {
        $categories = self::categories();

        return self::records()
            ->filter(fn ($p) => ($p['active'] ?? true) && isset($categories[$p['category']]))
            ->map(fn (array $p) => $p + [
                'category_name' => $categories[$p['category']],
                'discount' => $p['old_price'] ? (int) round(100 - $p['price'] / $p['old_price'] * 100) : 0,
            ])
            ->values();
    }

    public static function defaultProducts(): array
    {
        $products = [
            ['id' => 1, 'reviews' => 1284, 'badge' => 'Хит', 'slug' => 'wireless-headphones', 'photo' => '1505740420928-5e560c06d30e', 'name' => 'Беспроводные наушники', 'category' => 'electronics', 'price' => 5990, 'old_price' => 7990, 'rating' => 4.7, 'seller' => 'TechStore', 'description' => 'Наушники с активным шумоподавлением, до 30 часов работы и быстрой зарядкой через USB-C.'],
            ['id' => 2, 'reviews' => 642, 'badge' => 'Новинка', 'slug' => 'smart-watch', 'photo' => '1523275335684-37898b6baf30', 'name' => 'Умные часы', 'category' => 'electronics', 'price' => 12490, 'old_price' => null, 'rating' => 4.5, 'seller' => 'GadgetPro', 'description' => 'Пульсометр, GPS, уведомления со смартфона и защита от воды до 50 метров.'],
            ['id' => 3, 'reviews' => 873, 'badge' => null, 'slug' => 'bluetooth-speaker', 'photo' => '1608043152269-423dbba4e7e1', 'name' => 'Bluetooth-колонка', 'category' => 'electronics', 'price' => 3490, 'old_price' => 4290, 'rating' => 4.3, 'seller' => 'TechStore', 'description' => 'Компактная колонка с мощным басом и защитой от брызг IPX6.'],
            ['id' => 4, 'reviews' => 356, 'badge' => 'Новинка', 'slug' => 'mechanical-keyboard', 'photo' => '1587829741301-dc798b83add3', 'name' => 'Механическая клавиатура', 'category' => 'electronics', 'price' => 7890, 'old_price' => null, 'rating' => 4.8, 'seller' => 'GadgetPro', 'description' => 'Клавиатура с горячей заменой переключателей и RGB-подсветкой.'],
            ['id' => 5, 'reviews' => 211, 'badge' => null, 'slug' => 'coffee-maker', 'photo' => '1495474472287-4d71bcdd2085', 'name' => 'Кофеварка капельная', 'category' => 'home', 'price' => 4590, 'old_price' => 5490, 'rating' => 4.2, 'seller' => 'УютДом', 'description' => 'Готовит до 12 чашек кофе, есть таймер и функция подогрева.'],
            ['id' => 6, 'reviews' => 498, 'badge' => null, 'slug' => 'desk-lamp', 'photo' => '1507473885765-e6ed057f782c', 'name' => 'Настольная лампа LED', 'category' => 'home', 'price' => 1990, 'old_price' => null, 'rating' => 4.6, 'seller' => 'УютДом', 'description' => 'Регулировка яркости и цветовой температуры, беспроводная зарядка в основании.'],
            ['id' => 7, 'reviews' => 167, 'badge' => null, 'slug' => 'plant-pot', 'photo' => '1485955900006-10f4d324d411', 'name' => 'Керамический горшок', 'category' => 'home', 'price' => 890, 'old_price' => 1190, 'rating' => 4.4, 'seller' => 'ЗелёныйСад', 'description' => 'Горшок ручной работы с поддоном, диаметр 18 см.'],
            ['id' => 8, 'reviews' => 932, 'badge' => null, 'slug' => 'hoodie', 'photo' => '1556821840-3a63f95609a7', 'name' => 'Худи оверсайз', 'category' => 'clothes', 'price' => 3290, 'old_price' => null, 'rating' => 4.5, 'seller' => 'UrbanWear', 'description' => 'Мягкий хлопок с начёсом, свободный крой, унисекс.'],
            ['id' => 9, 'reviews' => 1511, 'badge' => 'Хит', 'slug' => 'sneakers', 'photo' => '1542291026-7eec264c27ff', 'name' => 'Кроссовки городские', 'category' => 'clothes', 'price' => 6990, 'old_price' => 8990, 'rating' => 4.6, 'seller' => 'UrbanWear', 'description' => 'Лёгкие кроссовки с амортизирующей подошвой на каждый день.'],
            ['id' => 10, 'reviews' => 724, 'badge' => null, 'slug' => 'yoga-mat', 'photo' => '1601925260368-ae2f83cf8b7f', 'name' => 'Коврик для йоги', 'category' => 'sport', 'price' => 1490, 'old_price' => null, 'rating' => 4.7, 'seller' => 'FitLife', 'description' => 'Нескользящий коврик толщиной 6 мм с ремнём для переноски.'],
            ['id' => 11, 'reviews' => 289, 'badge' => null, 'slug' => 'dumbbells', 'photo' => '1583454110551-21f2fa2afe61', 'name' => 'Гантели разборные 2×10 кг', 'category' => 'sport', 'price' => 4990, 'old_price' => 5990, 'rating' => 4.4, 'seller' => 'FitLife', 'description' => 'Набор разборных гантелей с прорезиненными дисками.'],
            ['id' => 12, 'reviews' => 403, 'badge' => null, 'slug' => 'water-bottle', 'photo' => '1602143407151-7111542de6e8', 'name' => 'Спортивная бутылка', 'category' => 'sport', 'price' => 690, 'old_price' => null, 'rating' => 4.1, 'seller' => 'FitLife', 'description' => 'Бутылка 750 мл из тритана, без BPA, с клапаном.'],
            ['id' => 13, 'reviews' => 2210, 'badge' => 'Бестселлер', 'slug' => 'clean-code', 'photo' => '1544947950-fa07a98d237f', 'name' => 'Книга «Чистый код»', 'category' => 'books', 'price' => 1290, 'old_price' => null, 'rating' => 4.9, 'seller' => 'КнигаМир', 'description' => 'Классика о том, как писать понятный и поддерживаемый код.'],
            ['id' => 14, 'reviews' => 318, 'badge' => null, 'slug' => 'laravel-book', 'photo' => '1512820790803-83ca734da794', 'name' => 'Книга «Laravel на практике»', 'category' => 'books', 'price' => 1590, 'old_price' => 1890, 'rating' => 4.6, 'seller' => 'КнигаМир', 'description' => 'Практическое руководство по созданию веб-приложений на Laravel.'],
        ];

        return array_map(function (array $p) {
            $p['image'] = "https://images.unsplash.com/photo-{$p['photo']}?w=800&h=600&fit=crop&q=80";
            $p['active'] = true;
            unset($p['photo']);

            return $p;
        }, $products);
    }

    /** Products whose name, description, seller or category contains the term. */
    public static function search(string $term): Collection
    {
        $term = trim($term);

        return self::all()->filter(fn ($p) => mb_stripos(
            $p['name'].' '.$p['description'].' '.$p['seller'].' '.$p['category_name'], $term
        ) !== false)->values();
    }

    /** Wraps occurrences of the term in <mark>, escaping everything else. */
    public static function highlight(string $text, string $term): string
    {
        if ($term === '') {
            return e($text);
        }
        $parts = preg_split('/('.preg_quote($term, '/').')/iu', $text, -1, PREG_SPLIT_DELIM_CAPTURE);

        return collect($parts)->map(fn ($part, $i) => $i % 2
            ? '<mark class="bg-brand-100 text-brand-700 rounded px-0.5">'.e($part).'</mark>'
            : e($part))->implode('');
    }

    public static function find(int $id): ?array
    {
        return self::all()->firstWhere('id', $id);
    }

    public static function findBySlug(string $slug): ?array
    {
        return self::all()->firstWhere('slug', $slug);
    }

    public static function money(int|float $value): string
    {
        return number_format($value, 0, ',', ' ').' ₽';
    }

    public static function plural(int $n, string $one, string $few, string $many): string
    {
        $mod10 = $n % 10;
        $mod100 = $n % 100;

        return match (true) {
            $mod10 === 1 && $mod100 !== 11 => $one,
            $mod10 >= 2 && $mod10 <= 4 && ($mod100 < 12 || $mod100 > 14) => $few,
            default => $many,
        };
    }
}
