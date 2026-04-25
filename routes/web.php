<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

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

Route::get('/', function () {
    $games = \App\Models\Product::select('game_name')->where('is_active', 1)->distinct()->get();
    return view('home', compact('games'));
});

Route::get('/order/{game}', function ($game) {
    $gameName = urldecode($game);
    $products = \App\Models\Product::where('game_name', $gameName)->where('is_active', 1)->orderBy('price_sell', 'asc')->get();
    
    // Fallback search
    if ($products->isEmpty()) {
        $gameFallback = str_replace('-', ' ', strtoupper($game));
        $products = \App\Models\Product::where('game_name', 'like', "%{$gameFallback}%")->where('is_active', 1)->orderBy('price_sell', 'asc')->get();
    }
    
    return view('order', ['game' => $gameName, 'products' => $products]);
});

Route::post('/check-nickname', [\App\Http\Controllers\OrderController::class, 'checkNickname']);
Route::post('/checkout', [\App\Http\Controllers\OrderController::class, 'checkout']);

Route::get('/success/{order_id}', function ($order_id) {
    $transaction = \App\Models\Transaction::where('order_id', $order_id)->firstOrFail();
    return view('success', compact('transaction'));
});
// Auth Routes
Route::get('/login', [\App\Http\Controllers\AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login']);
Route::get('/register', [\App\Http\Controllers\AuthController::class, 'showRegister']);
Route::post('/register', [\App\Http\Controllers\AuthController::class, 'register']);
Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

// Admin Routes (Protected)
Route::middleware(['auth', 'is_admin'])->prefix('admin')->group(function () {
    Route::get('/', [\App\Http\Controllers\AdminController::class, 'dashboard']);
    
    Route::get('/products', [\App\Http\Controllers\AdminController::class, 'products']);
    Route::post('/products/sync', [\App\Http\Controllers\AdminController::class, 'syncProducts']);
    Route::post('/products/update/{id}', [\App\Http\Controllers\AdminController::class, 'updateMargin']);
    
    Route::get('/transactions', [\App\Http\Controllers\AdminController::class, 'transactions']);
    
    Route::get('/settings', function () {
        return view('admin.dashboard'); // Placeholder
    });
});
Route::post('/checkout', [OrderController::class, 'checkout']);
