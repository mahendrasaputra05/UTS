<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Route API digunakan untuk komunikasi eksternal (Midtrans, Digiflazz, dll)
| Tidak menggunakan session (stateless)
|
*/

// ==========================
// 🔐 AUTH USER (optional)
// ==========================
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


// ==========================
// 💳 MIDTRANS CALLBACK
// ==========================
// Endpoint ini WAJIB publik (tanpa auth)
Route::post('/midtrans/callback', [OrderController::class, 'webhook'])
    ->name('midtrans.webhook');

// ==========================
// 🚀 DIGIFLAZZ CALLBACK
// ==========================
Route::post('/digiflazz/callback', [OrderController::class, 'digiflazzWebhook'])
    ->name('digiflazz.webhook');


// ==========================
// 🔍 CEK STATUS TRANSAKSI (optional API)
// ==========================
Route::get('/transaction/{order_id}', function ($order_id) {
    $transaction = \App\Models\Transaction::where('order_id', $order_id)->first();

    if (!$transaction) {
        return response()->json([
            'status' => 'error',
            'message' => 'Transaction not found'
        ], 404);
    }

    return response()->json([
        'status' => 'success',
        'data' => $transaction
    ]);
});


// ==========================
// 🧪 TEST ENDPOINT (debug)
// ==========================
Route::get('/test', function () {
    return response()->json([
        'status' => 'ok',
        'message' => 'API running'
    ]);
});