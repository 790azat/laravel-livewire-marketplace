<?php

namespace Tests\Feature;

use App\Livewire\CartPage;
use App\Livewire\HeaderSearch;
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
        $this->get('/cart')->assertOk()->assertSee('В корзине пока пусто');
    }

    public function test_search_and_filters(): void
    {
        Livewire::test(ProductCatalog::class)
            ->set('search', 'наушники')->assertSee('Беспроводные наушники')->assertDontSee('Коврик для йоги')
            ->call('resetFilters')
            ->set('category', 'books')->assertSee('Чистый код')->assertDontSee('Худи')
            ->set('category', '')->set('onlySale', true)->assertDontSee('Умные часы')
            ->call('resetFilters')
            ->set('maxPrice', 1000)->assertSee('Спортивная бутылка')->assertDontSee('Худи оверсайз');
    }

    public function test_header_live_search(): void
    {
        Livewire::test(HeaderSearch::class)
            ->assertDontSee('Все результаты')
            ->set('query', 'книг')
            ->assertSee('Чистый код')->assertSee('Laravel на практике')->assertSee('Книги')
            ->assertSee('Все результаты: 2 товара')->assertDontSee('Худи оверсайз')
            ->set('query', 'zzz')->assertSee('Ничего не нашлось');
    }

    public function test_cart_flow(): void
    {
        Livewire::test(ProductCatalog::class)->call('addToCart', 1)->assertDispatched('cart-updated');
        Livewire::test(ProductShow::class, ['slug' => 'yoga-mat'])->call('increment')->call('addToCart');
        $this->assertSame(3, Cart::count());
        $this->assertSame(5990 + 2 * 1490, Cart::total());

        Livewire::test(CartPage::class)
            ->assertSee('Беспроводные наушники')
            ->set('promo', 'nope')->call('applyPromo')->assertSet('appliedPromo', null)
            ->set('promo', 'demo10')->call('applyPromo')->assertSet('appliedPromo', 'DEMO10')
            ->assertSee('−'.\App\Support\Catalog::money((int) round((5990 + 2 * 1490) * 0.1)))
            ->call('setQty', 10, 1)->call('remove', 1)
            ->call('checkout')->assertHasErrors(['name', 'phone', 'address'])
            ->set('name', 'Иван Петров')->set('phone', '+7 900 000-00-00')->set('address', 'Москва, ул. Пушкина, 1')
            ->call('checkout')->assertHasNoErrors()->assertSee('Заказ оформлен!')->assertSee('MM-1001');
        $this->assertSame(0, Cart::count());

        $order = \App\Support\Orders::all()->first();
        $this->assertSame('Иван Петров', $order['customer']['name']);
        $this->assertSame('new', $order['status']);
        $this->assertCount(1, $order['items']);
    }
}
