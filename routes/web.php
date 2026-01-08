<?php
use App\Http\Controllers\ProductController;

use Illuminate\Support\Facades\Route;


// Trang chủ trỏ về danh sách phòng
Route::get('/', [ProductController::class, 'index']);

// Các route cho Resource Room
Route::resource('products', ProductController::class);