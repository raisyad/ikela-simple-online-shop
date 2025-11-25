<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\VoucherController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });


// Route::get('/', [VoucherController::class, 'show']);
// Route::get('/login', [UsersController::class, 'index']);

Route::get('/login', [AuthController::class, 'login'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'authenticating'])->middleware('guest');
Route::get('/logout', [AuthController::class, 'logout'])->middleware('auth');

Route::get('/regist', [AuthController::class, 'register'])->middleware('guest');
Route::post('/regist', [AuthController::class, 'userCreate'])->middleware('guest');

Route::get('/', [UsersController::class, 'index']);
Route::get('/myaccount', [UsersController::class, 'myacc'])->middleware('auth');
Route::get('/cart', [CartController::class, 'index'])->middleware('auth');
Route::put('/myaccount-edit/{id}', [UsersController::class, 'update'])->middleware('auth');
// /myaccount-edit/{{ $users->_id }}
// Route::post('/cart/transaction', [CartController::class, 'transaction'])->middleware('auth');
// Route::get('/co-summary', [CheckoutController::class, 'summary'])->middleware('auth');
Route::get('/co-summary', [CheckoutController::class, 'coSummary'])->name('co-summary')->middleware('auth');
Route::post('/cart/transaction', [CheckoutController::class, 'checkout'])->middleware('auth');
Route::post('/va-check', [CheckoutController::class, 'pembayaran'])->middleware('auth');
Route::delete('/delete-cart/{id}', [CheckoutController::class, 'delete'])->middleware('auth');

Route::get('/product', [ProductController::class, 'index'])->middleware('auth');
Route::get('/products-detail/{id}', [ProductController::class, 'detail'])->middleware('auth');
Route::post('/add-tocart', [ProductController::class, 'addcart'])->middleware('auth');
Route::post('/ulasan-store', [UlasanController::class, 'store'])->middleware('auth');
// /delete-cart/{{ $items['_id'] }}
// /add-tocart