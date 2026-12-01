<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\ProductsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ChatController::class, 'index'])->name('chat');
Route::post('/chat', [ChatController::class, 'ask'])->name('chat.ask');

Route::get('/products', [ProductsController::class, 'index']);
