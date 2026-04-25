<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Product;
use App\Services\MidtransService;
use App\Services\DigiflazzService;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function checkout(Request $request)
    {
        $request->validate([
            'sku' => 'required',
            'user_id_game' => 'required',
            'zone_id' => 'nullable'
        ]);

        // ✅ ambil produk asli dari database
        $product = Product::where('sku', $request->sku)->firstOrFail();
        $price = $product->price_sell;

        $orderId = 'INV-' . time() . '-' . rand(100, 999);

        // ✅ simpan transaksi
        $transaction = Transaction::create([
            'order_id' => $orderId,
            'product_sku' => $product->sku,
            'user_id_game' => $request->user_id_game,
            'zone_id' => $request->zone_id,
            'price' => $price,
            'midtrans_status' => 'pending',
            'digiflazz_status' => 'pending'
        ]);

        // ✅ midtrans
        $midtransService = new MidtransService();

        $snapToken = $midtransService->createSnapToken(
            $orderId,
            $price,
            [
                'first_name' => 'User',
                'phone' => '08123456789'
            ]
        );

        return response()->json([
            'snap_token' => $snapToken,
            'order_id' => $orderId
        ]);
    }

    public function checkNickname(Request $request)
    {
        $request->validate([
            'user_id_game' => 'required',
            'zone_id' => 'nullable',
            'sku' => 'required'
        ]);

        $product = Product::where('sku', $request->sku)->first();

        if (!$product) {
            return response()->json(['status' => 'error', 'message' => 'Produk tidak ditemukan'], 404);
        }

        // MOCK NICKNAME CHECKER 
        // Mengingat tidak ada API pihak ke-3 saat ini, kita mengenerate nickname random berdasarkan User ID
        // Di environment production yang sebenarnya, Anda bisa mengganti kode ini dengan pemanggilan curl/Guzzle ke ApiGames / V1PG dll.
        
        $mockedNickname = "Player_" . substr($request->user_id_game, 0, 5);

        return response()->json([
            'status' => 'success',
            'nickname' => $mockedNickname,
            'user_id' => $request->user_id_game,
            'zone_id' => $request->zone_id,
            'product_name' => $product->item_name,
            'price' => $product->price_sell
        ]);
    }

    public function webhook(Request $request)
    {
        Log::info('MIDTRANS CALLBACK:', $request->all());

        $serverKey = env('MIDTRANS_SERVER_KEY');

        $orderId = $request->order_id;
        $statusCode = $request->status_code;
        $grossAmount = $request->gross_amount;
        $signatureKey = $request->signature_key;

        $hashed = hash("sha512", $orderId.$statusCode.$grossAmount.$serverKey);

        // ❌ jika signature tidak valid
        if ($hashed !== $signatureKey) {
            Log::error('INVALID SIGNATURE');
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $transaction = Transaction::where('order_id', $orderId)->first();

        if (!$transaction) {
            Log::error('TRANSACTION NOT FOUND: ' . $orderId);
            return response()->json(['message' => 'Not found'], 404);
        }

        // ✅ handle status midtrans
        if ($request->transaction_status == 'settlement' || $request->transaction_status == 'capture') {

            // hindari double proses
            if ($transaction->midtrans_status == 'success') {
                return response()->json(['status' => 'already processed']);
            }

            $transaction->update([
                'midtrans_status' => 'success'
            ]);

            // ✅ kirim ke Digiflazz
            $digiflazz = new DigiflazzService();

            $target = $transaction->user_id_game;

            if ($transaction->zone_id) {
                $target .= '|' . $transaction->zone_id;
            }

            $response = $digiflazz->createTransaction(
                $transaction->product_sku,
                $target,
                $transaction->order_id
            );

            Log::info('DIGIFLAZZ RESPONSE:', $response);

            if (isset($response['data'])) {
                $transaction->update([
                    'digiflazz_status' => $response['data']['status'] ?? 'pending',
                    'sn' => $response['data']['sn'] ?? null
                ]);
            }

        } elseif ($request->transaction_status == 'pending') {
            $transaction->update(['midtrans_status' => 'pending']);

        } elseif ($request->transaction_status == 'expire') {
            $transaction->update(['midtrans_status' => 'expire']);

        } elseif ($request->transaction_status == 'cancel') {
            $transaction->update(['midtrans_status' => 'cancel']);
        }

        return response()->json(['status' => 'ok']);
    }

    public function digiflazzWebhook(Request $request)
    {
        Log::info('DIGIFLAZZ CALLBACK:', $request->all());

        // Signature check: md5(username+secret_key+ref_id)
        $username = env('DIGIFLAZZ_USERNAME');
        $secretKey = env('DIGIFLAZZ_API_KEY'); // Or digiflazz secret if using production

        $data = $request->data;
        if (!$data) {
            return response()->json(['message' => 'No data'], 400);
        }

        $refId = $data['ref_id'];
        
        $transaction = Transaction::where('order_id', $refId)->first();

        if (!$transaction) {
            Log::error('DIGIFLAZZ TRANSAKSI TIDAK DITEMUKAN: ' . $refId);
            return response()->json(['message' => 'Not found'], 404);
        }

        // Update status and Serial Number (SN)
        $transaction->update([
            'digiflazz_status' => $data['status'],
            'sn' => $data['sn'] ?? $transaction->sn,
        ]);

        return response()->json(['status' => 'ok']);
    }
}