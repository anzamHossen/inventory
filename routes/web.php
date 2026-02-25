<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SaleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::middleware('auth')->group(function () {
    Route::get('/products/list', [ProductController::class, 'index'])->name('list_products');
    Route::get('/products/create', [ProductController::class, 'create'])->name('create_product');
    Route::post('/products/store', [ProductController::class, 'store'])->name('store_product');
});
Route::middleware('auth')->group(function () {
    Route::get('/sales/create',[SaleController::class,'create'])->name('sales_create');
    Route::post('/sales/store',[SaleController::class,'store'])->name('sales_store');
    Route::get('/sales',[SaleController::class,'index'])->name('sales_list');
    Route::get('/report',[SaleController::class,'report'])->name('sales_report');
});

require __DIR__.'/auth.php';
