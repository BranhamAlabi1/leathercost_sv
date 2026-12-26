<?php

use App\Http\Controllers\MaterialCategoryController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\MaterialPriceController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductVariantController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('material-categories', MaterialCategoryController::class)
    ->except(['show'])
    ->parameters(['material-categories' => 'materialCategory']);

Route::resource('materials', MaterialController::class);
Route::post('materials/{material}/prices', [MaterialPriceController::class, 'store'])
    ->name('materials.prices.store');
Route::delete('materials/{material}/prices/{price}', [MaterialPriceController::class, 'destroy'])
    ->name('materials.prices.destroy');

Route::resource('product-categories', ProductCategoryController::class)
    ->except(['show'])
    ->parameters(['product-categories' => 'productCategory']);

Route::resource('products', ProductController::class);
Route::resource('products.variants', ProductVariantController::class)
    ->except(['index', 'show'])
    ->parameters(['variants' => 'variant']);
