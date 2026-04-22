<?php

use Illuminate\Support\Facades\Route;
use App\Models\Product;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;

/*
|--------------------------------------------------------------------------
| ROUTE UTAMA
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/products');
});

/*
|--------------------------------------------------------------------------
| TEST MODEL
|--------------------------------------------------------------------------
*/

Route::get('/test-product', function () {
    return Product::all();
});

/*
|--------------------------------------------------------------------------
| CRUD PRODUCT
|--------------------------------------------------------------------------
*/

Route::resource('products', ProductController::class);

/*
|--------------------------------------------------------------------------
| FORM ORDER (UI)
|--------------------------------------------------------------------------
*/

Route::get('/orders/create', function () {
    $products = Product::all();
    return view('orders.create', compact('products'));
});

/*
|--------------------------------------------------------------------------
| TRANSAKSI
|--------------------------------------------------------------------------
*/

Route::post('/order', [OrderController::class, 'store']);