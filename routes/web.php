<?php

use App\Livewire\CartPage;
use App\Livewire\ProductCatalog;
use App\Livewire\ProductShow;
use Illuminate\Support\Facades\Route;

Route::get('/', ProductCatalog::class)->name('home');
Route::get('/product/{slug}', ProductShow::class)->name('product');
Route::get('/cart', CartPage::class)->name('cart');
