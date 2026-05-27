<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AiAssistantController;
use App\Http\Controllers\CategoryController;

// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Products — search MUST come before resource() to avoid {product} capturing "search"
Route::get('/products/search', [ProductController::class, 'search'])->name('products.search');
Route::post('/products/{product}/restock', [ProductController::class, 'restock'])->name('products.restock');
Route::resource('products', ProductController::class);

// Categories — only index/store/update/destroy (create/edit/show are inline on the index page)
Route::resource('categories', CategoryController::class)->only([
    'index', 'store', 'update', 'destroy',
]);

// AI Assistant
Route::get('/ai/assistant', [AiAssistantController::class, 'index'])->name('ai.assistant');
Route::post('/ai/chat', [AiAssistantController::class, 'chat'])->name('ai.chat');
