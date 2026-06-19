<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\XYZ;
use Illuminate\Support\Facades\Route;

Route::get('/', [XYZ::class, 'index']);
Route::get('/category', [XYZ::class, 'category']);
Route::get('/product', [XYZ::class, 'product']);
Route::get('/contact', [XYZ::class, 'contact']);
Route::post('/store', [XYZ::class, 'store'])->name('store');
Route::post('/login', [XYZ::class, 'login'])->name('login');
Route::post('/logout', [XYZ::class, 'logout'])->name('logout');

// Category & Subcategory detail pages
Route::get('/shop/category/{slug}', [CategoryController::class, 'show'])->name('category.show');
Route::get('/shop/subcategory/{slug}', [CategoryController::class, 'subcategory'])->name('subcategory.show');
Route::get('/shop/product/{slug}', [CategoryController::class, 'productShow'])->name('product.show');