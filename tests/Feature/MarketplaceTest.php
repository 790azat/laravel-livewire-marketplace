<?php

namespace Tests\Feature;

use App\Livewire\CartPage;
use App\Livewire\ProductCatalog;
use App\Livewire\ProductShow;
use App\Support\Cart;
use Livewire\Livewire;
use Tests\TestCase;

class MarketplaceTest extends TestCase
{
    public function test_pages_render(): void
    {
        $this->get('/')->assertOk()->assertSee('Мини-Маркет');
        $this->get('/product/smart-watch')->assertOk()->assertSee('Умные часы');
        $this->get('/product/nope')->assertNotFound();
        $this->get('/cart')->assertOk()->assertSee('Корзина пуста');
    }

    public function test_search_and_filters(): void
    {
        Livewire::test(ProductCatalog::class)
            ->set('search', 'наушники')->assertSee('Беспроводные наушники')->assertDontSee('Коврик для йоги')
            ->call('resetFilters')
            ->set('category', 'books')->assertSee('Чистый код')->assertDontSee('Худи')
            ->set('category', '')->set('onlySale', true)->assertDontSee('Умные часы');
    }

    public function test_cart_flow(): void
    {
        Livewire::test(ProductCatalog::class)->call('addToCart', 1)->assertDispatched('cart-updated');
        Livewire::test(ProductShow::class, ['slug' => 'yoga-mat'])->call('increment')->call('addToCart');
        $this->assertSame(3, Cart::count());
        $this->assertSame(5990 + 2 * 1490, Cart::total());

        Livewire::test(CartPage::class)
            ->assertSee('Беспроводные наушники')
            ->call('setQty', 10, 1)->call('remove', 1)
            ->call('checkout')->assertSee('Заказ оформлен');
        $this->assertSame(0, Cart::count());
    }
}
