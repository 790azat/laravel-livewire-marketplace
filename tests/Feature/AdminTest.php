<?php

namespace Tests\Feature;

use App\Livewire\Admin\Categories;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\Login;
use App\Livewire\Admin\OrdersPage;
use App\Livewire\Admin\ProductForm;
use App\Livewire\Admin\Products;
use App\Livewire\ProductCatalog;
use App\Support\Catalog;
use App\Support\Orders;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class AdminTest extends TestCase
{
    private function login(): void
    {
        session(['admin' => true]);
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/products')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk()->assertSee('Админ-панель');
    }

    public function test_livewire_actions_need_admin(): void
    {
        Livewire::test(Products::class)->assertForbidden();
    }

    public function test_login_with_configured_hash(): void
    {
        config(['marketplace.admin.email' => 'boss@shop.test', 'marketplace.admin.password_hash' => Hash::make('s3cret-pass')]);

        Livewire::test(Login::class)
            ->set('email', 'boss@shop.test')->set('password', 'wrong')->call('login')
            ->assertSet('error', 'Неверный email или пароль');
        $this->assertNull(session('admin'));

        Livewire::test(Login::class)
            ->set('email', 'BOSS@shop.test')->set('password', 's3cret-pass')->call('login')
            ->assertRedirect(route('admin.dashboard'));
        $this->assertTrue(session('admin'));
    }

    public function test_production_without_hash_refuses_login(): void
    {
        $this->app['env'] = 'production';
        $this->assertFalse(\App\Support\Admin::attempt('admin@example.com', 'password'));
    }

    public function test_admin_pages_render(): void
    {
        $this->login();
        foreach (['/admin', '/admin/products', '/admin/products/create', '/admin/products/1/edit', '/admin/orders', '/admin/categories'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/admin/products/999/edit')->assertNotFound();
    }

    public function test_product_crud(): void
    {
        $this->login();

        Livewire::test(ProductForm::class)
            ->set('name', 'Тестовая мышь')->assertSet('slug', 'testovaia-mys')
            ->set('price', '990')->set('old_price', '500')
            ->set('seller', 'TechStore')->set('image', 'https://example.com/mouse.jpg')
            ->set('description', 'Беспроводная мышь')
            ->call('save')->assertHasErrors(['old_price'])
            ->set('old_price', '1290')->set('category', 'electronics')
            ->call('save')->assertHasNoErrors()->assertRedirect(route('admin.products'));

        $product = Catalog::records()->firstWhere('name', 'Тестовая мышь');
        $this->assertSame(15, $product['id']);
        $this->get('/product/testovaia-mys')->assertOk()->assertSee('Тестовая мышь');

        Livewire::test(ProductForm::class, ['id' => 15])->set('price', '890')->call('save')->assertHasNoErrors();
        $this->assertSame(890, Catalog::find(15)['price']);

        Livewire::test(Products::class)->call('toggle', 15);
        $this->assertNull(Catalog::find(15));
        Livewire::test(ProductCatalog::class)->assertDontSee('Тестовая мышь');

        Livewire::test(Products::class)->set('search', 'мышь')->assertSee('Тестовая мышь')->call('delete', 15)->assertDontSee('Тестовая мышь');
        $this->assertCount(14, Catalog::records());
    }

    public function test_categories(): void
    {
        $this->login();

        Livewire::test(Categories::class)
            ->set('newName', 'Игрушки')->set('newIcon', '🧸')->call('add')
            ->call('remove', 'books')->assertDispatched('toast', type: 'error')
            ->set('items.0.name', 'Гаджеты')->call('save');

        $this->assertSame('Гаджеты', Catalog::categories()['electronics']);
        $this->assertSame('🧸', Catalog::icons()[array_key_last(Catalog::categories())]);

        $key = array_key_last(Catalog::categories());
        Livewire::test(Categories::class)->call('remove', $key);
        $this->assertArrayNotHasKey($key, Catalog::categories());
    }

    public function test_orders_and_dashboard(): void
    {
        $this->login();
        $lines = collect([['id' => 1, 'name' => 'Беспроводные наушники', 'image' => 'https://x.test/a.jpg', 'price' => 5990, 'qty' => 2]]);
        $order = Orders::create(['name' => 'Анна', 'phone' => '+79000000000', 'address' => 'Казань'], $lines, 11980, 1198, 'DEMO10');

        Livewire::test(Dashboard::class)->assertSee('MM-1001')->assertSee('Анна')->assertSee(Catalog::money(10782));
        Livewire::test(OrdersPage::class)->assertSee('Казань')
            ->call('setStatus', $order['id'], 'shipped')
            ->set('status', 'new')->assertDontSee('Казань')
            ->set('status', 'shipped')->assertSee('Казань');

        $this->assertSame('shipped', Orders::all()->first()['status']);
    }

    public function test_reset_demo(): void
    {
        $this->login();
        Livewire::test(Products::class)->call('delete', 1);
        $this->assertCount(13, Catalog::records());
        Livewire::test(Dashboard::class)->call('resetDemo');
        $this->assertCount(14, Catalog::records());
    }
}
