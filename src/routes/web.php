<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CostCalculationController;
use App\Http\Controllers\GuideController;
use App\Http\Controllers\LaborRateController;
use App\Http\Controllers\MaterialCategoryController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\MaterialPriceController;
use App\Http\Controllers\OperationController;
use App\Http\Controllers\OverheadExpenseController;
use App\Http\Controllers\OverheadRuleController;
use App\Http\Controllers\PricingRuleController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductMediaController;
use App\Http\Controllers\ProductVariantController;
use App\Http\Controllers\RecipeComponentController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\RecipeOperationController;
use App\Http\Controllers\RecipeVersionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogController::class, 'index'])->name('catalog.index');

Route::get('como-usar', [GuideController::class, 'index'])->name('guide.index');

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
Route::post('products/{product}/media', [ProductMediaController::class, 'store'])
    ->name('products.media.store');
Route::delete('products/{product}/media/{media}', [ProductMediaController::class, 'destroy'])
    ->name('products.media.destroy');
Route::post('products/{product}/media/{media}/primary', [ProductMediaController::class, 'primary'])
    ->name('products.media.primary');
Route::resource('products.variants', ProductVariantController::class)
    ->except(['index', 'show'])
    ->parameters(['variants' => 'variant']);

Route::resource('operations', OperationController::class)->except(['show']);
Route::resource('labor-rates', LaborRateController::class)
    ->except(['show'])
    ->parameters(['labor-rates' => 'laborRate']);

Route::resource('recipes', RecipeController::class);
Route::resource('recipes.versions', RecipeVersionController::class)
    ->except(['index', 'show'])
    ->parameters(['versions' => 'version']);
Route::post('recipes/{recipe}/versions/{version}/activate', [RecipeVersionController::class, 'activate'])
    ->name('recipes.versions.activate');
Route::post('recipe-versions/{version}/components', [RecipeComponentController::class, 'store'])
    ->name('recipe-versions.components.store');
Route::delete('recipe-versions/{version}/components/{component}', [RecipeComponentController::class, 'destroy'])
    ->name('recipe-versions.components.destroy');
Route::post('recipe-versions/{version}/operations', [RecipeOperationController::class, 'store'])
    ->name('recipe-versions.operations.store');
Route::delete('recipe-versions/{version}/operations/{operation}', [RecipeOperationController::class, 'destroy'])
    ->name('recipe-versions.operations.destroy');

Route::resource('overhead-expenses', OverheadExpenseController::class)
    ->parameters(['overhead-expenses' => 'overheadExpense']);
Route::post('overhead-expenses/{overheadExpense}/rules', [OverheadRuleController::class, 'store'])
    ->name('overhead-expenses.rules.store');
Route::delete('overhead-expenses/{overheadExpense}/rules/{rule}', [OverheadRuleController::class, 'destroy'])
    ->name('overhead-expenses.rules.destroy');
Route::post('overhead-expenses/{overheadExpense}/rules/{rule}/activate', [OverheadRuleController::class, 'activate'])
    ->name('overhead-expenses.rules.activate');

Route::resource('pricing-rules', PricingRuleController::class)
    ->except(['show'])
    ->parameters(['pricing-rules' => 'pricingRule']);

Route::resource('cost-calculations', CostCalculationController::class)
    ->only(['index', 'create', 'store', 'show'])
    ->parameters(['cost-calculations' => 'calculation']);
Route::get('cost-calculations/{calculation}/report', [CostCalculationController::class, 'report'])
    ->name('cost-calculations.report');
