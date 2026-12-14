<?php

namespace App\Support;

use Illuminate\Support\Collection;

/**
 * Demo product catalog kept in code, so the app needs no database
 * and runs on a read-only serverless filesystem (Vercel).
 */
class Catalog
{
    public const CATEGORIES = [
        'electronics' => 'Электроника',
        'home' => 'Дом и сад',
        'clothes' => 'Одежда',
        'sport' => 'Спорт',
        'books' => 'Книги',
    ];

    public static function all(): Collection
    {
        return collect([
            ['id' => 1, 'slug' => 'wireless-headphones', 'name' => 'Беспроводные наушники', 'category' => 'electronics', 'price' => 5990, 'old_price' => 7990, 'rating' => 4.7, 'seller' => 'TechStore', 'description' => 'Наушники с активным шумоподавлением, до 30 часов работы и быстрой зарядкой через USB-C.'],
            ['id' => 2, 'slug' => 'smart-watch', 'name' => 'Умные часы', 'category' => 'electronics', 'price' => 12490, 'old_price' => null, 'rating' => 4.5, 'seller' => 'GadgetPro', 'description' => 'Пульсометр, GPS, уведомления со смартфона и защита от воды до 50 метров.'],
            ['id' => 3, 'slug' => 'bluetooth-speaker', 'name' => 'Bluetooth-колонка', 'category' => 'electronics', 'price' => 3490, 'old_price' => 4290, 'rating' => 4.3, 'seller' => 'TechStore', 'description' => 'Компактная колонка с мощным басом и защитой от брызг IPX6.'],
            ['id' => 4, 'slug' => 'mechanical-keyboard', 'name' => 'Механическая клавиатура', 'category' => 'electronics', 'price' => 7890, 'old_price' => null, 'rating' => 4.8, 'seller' => 'GadgetPro', 'description' => 'Клавиатура с горячей заменой переключателей и RGB-подсветкой.'],
            ['id' => 5, 'slug' => 'coffee-maker', 'name' => 'Кофеварка капельная', 'category' => 'home', 'price' => 4590, 'old_price' => 5490, 'rating' => 4.2, 'seller' => 'УютДом', 'description' => 'Готовит до 12 чашек кофе, есть таймер и функция подогрева.'],
            ['id' => 6, 'slug' => 'desk-lamp', 'name' => 'Настольная лампа LED', 'category' => 'home', 'price' => 1990, 'old_price' => null, 'rating' => 4.6, 'seller' => 'УютДом', 'description' => 'Регулировка яркости и цветовой температуры, беспроводная зарядка в основании.'],
            ['id' => 7, 'slug' => 'plant-pot', 'name' => 'Керамический горшок', 'category' => 'home', 'price' => 890, 'old_price' => 1190, 'rating' => 4.4, 'seller' => 'ЗелёныйСад', 'description' => 'Горшок ручной работы с поддоном, диаметр 18 см.'],
            ['id' => 8, 'slug' => 'hoodie', 'name' => 'Худи оверсайз', 'category' => 'clothes', 'price' => 3290, 'old_price' => null, 'rating' => 4.5, 'seller' => 'UrbanWear', 'description' => 'Мягкий хлопок с начёсом, свободный крой, унисекс.'],
            ['id' => 9, 'slug' => 'sneakers', 'name' => 'Кроссовки городские', 'category' => 'clothes', 'price' => 6990, 'old_price' => 8990, 'rating' => 4.6, 'seller' => 'UrbanWear', 'description' => 'Лёгкие кроссовки с амортизирующей подошвой на каждый день.'],
            ['id' => 10, 'slug' => 'yoga-mat', 'name' => 'Коврик для йоги', 'category' => 'sport', 'price' => 1490, 'old_price' => null, 'rating' => 4.7, 'seller' => 'FitLife', 'description' => 'Нескользящий коврик толщиной 6 мм с ремнём для переноски.'],
            ['id' => 11, 'slug' => 'dumbbells', 'name' => 'Гантели разборные 2×10 кг', 'category' => 'sport', 'price' => 4990, 'old_price' => 5990, 'rating' => 4.4, 'seller' => 'FitLife', 'description' => 'Набор разборных гантелей с прорезиненными дисками.'],
            ['id' => 12, 'slug' => 'water-bottle', 'name' => 'Спортивная бутылка', 'category' => 'sport', 'price' => 690, 'old_price' => null, 'rating' => 4.1, 'seller' => 'FitLife', 'description' => 'Бутылка 750 мл из тритана, без BPA, с клапаном.'],
            ['id' => 13, 'slug' => 'clean-code', 'name' => 'Книга «Чистый код»', 'category' => 'books', 'price' => 1290, 'old_price' => null, 'rating' => 4.9, 'seller' => 'КнигаМир', 'description' => 'Классика о том, как писать понятный и поддерживаемый код.'],
            ['id' => 14, 'slug' => 'laravel-book', 'name' => 'Книга «Laravel на практике»', 'category' => 'books', 'price' => 1590, 'old_price' => 1890, 'rating' => 4.6, 'seller' => 'КнигаМир', 'description' => 'Практическое руководство по созданию веб-приложений на Laravel.'],
        ])->map(fn (array $p) => $p + [
            'image' => "https://picsum.photos/seed/{$p['slug']}/600/450",
            'category_name' => self::CATEGORIES[$p['category']],
        ]);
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
}
