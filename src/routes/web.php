<?php

use App\Http\Controllers\MaterialCategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('material-categories', MaterialCategoryController::class)
    ->except(['show'])
    ->parameters(['material-categories' => 'materialCategory']);
