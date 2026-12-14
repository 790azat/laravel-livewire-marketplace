<?php

use App\Http\Controllers\TelegramWebhookController;
use App\Http\Middleware\EnsureAdmin;
use App\Livewire\Admin;
use App\Livewire\CartPage;
use App\Livewire\ProductCatalog;
use App\Livewire\ProductShow;
use App\Support\Admin as AdminAuth;
use Illuminate\Support\Facades\Route;

Route::get('/', ProductCatalog::class)->name('home');
Route::get('/product/{slug}', ProductShow::class)->name('product');
Route::get('/cart', CartPage::class)->name('cart');

Route::post('/telegram/webhook', TelegramWebhookController::class)->name('telegram.webhook');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', Admin\Login::class)->name('login');

    Route::middleware(EnsureAdmin::class)->group(function () {
        Route::get('/', Admin\Dashboard::class)->name('dashboard');
        Route::get('/products', Admin\Products::class)->name('products');
        Route::get('/products/create', Admin\ProductForm::class)->name('products.create');
        Route::get('/products/{id}/edit', Admin\ProductForm::class)->whereNumber('id')->name('products.edit');
        Route::get('/orders', Admin\OrdersPage::class)->name('orders');
        Route::get('/categories', Admin\Categories::class)->name('categories');
        Route::get('/chats', Admin\Chats::class)->name('chats');
        Route::post('/logout', function () {
            AdminAuth::logout();

            return redirect()->route('admin.login');
        })->name('logout');
    });
});
