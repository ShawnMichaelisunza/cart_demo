<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\RequestController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });


Route::controller(RequestController::class)->group(function(){

    Route::get('/', 'index')->name('req.index');

    Route::post('/store', 'store')->name('req.store');

    Route::get('/view/{id}', 'view')->name('req.view');

});

Route::controller(ItemController::class)->group(function(){

    Route::get('/item', 'index')->name('item.index');

    Route::post('/item/store', 'store')->name('item.store');

    Route::get('/view_item/{id}', 'show')->name('item.show');
});

Route::controller(CartController::class)->group(function(){

    Route::get('/index_cart/{id}' ,'index')->name('cart.index');
    Route::post('/add_cart/{id}', 'store')->name('cart.store');
});

Route::controller(CheckoutController::class)->group(function(){

    Route::get('/checkout/{id}', 'index')->name('checkout.index');
    Route::post('checkout/{id}', 'store')->name('checkout.store');

});
