<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Transaction;
use App\Services\DigiflazzService;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        $today = Carbon::today();
        
        $revenueToday = Transaction::whereDate('created_at', $today)
            ->where('midtrans_status', 'success')
            ->sum('price');
            
        $totalTransactions = Transaction::whereDate('created_at', $today)->count();
        $successTransactions = Transaction::whereDate('created_at', $today)->where('midtrans_status', 'success')->count();
        $pendingTransactions = Transaction::whereDate('created_at', $today)->where('midtrans_status', '!=', 'success')->count();

        $recentTransactions = Transaction::orderBy('created_at', 'desc')->take(5)->get();

        return view('admin.dashboard', compact('revenueToday', 'totalTransactions', 'successTransactions', 'pendingTransactions', 'recentTransactions'));
    }

    public function products()
    {
        $products = Product::orderBy('game_name', 'asc')->paginate(50);
        return view('admin.products', compact('products'));
    }

    public function syncProducts()
    {
        $digiflazz = new DigiflazzService();
        $response = $digiflazz->getProducts();
        
        if (isset($response['data'])) {
            foreach ($response['data'] as $item) {
                // Insert Category
                \App\Models\Category::firstOrCreate(['name' => $item['brand']]);

                // Insert Product
                Product::updateOrCreate(
                    ['sku' => $item['buyer_sku_code']],
                    [
                        'game_name' => $item['brand'],
                        'item_name' => $item['product_name'],
                        'price_digiflazz' => $item['price'],
                        'price_sell' => Product::where('sku', $item['buyer_sku_code'])->exists() 
                                        ? Product::where('sku', $item['buyer_sku_code'])->value('price_sell') 
                                        : $item['price'] + 2000,
                        'is_active' => $item['seller_product_status'] ? 1 : 0
                    ]
                );
            }
            return redirect()->back()->with('success', 'Produk dan Kategori berhasil disinkronisasi dari Digiflazz!');
        }

        return redirect()->back()->withErrors('Gagal menarik data dari Digiflazz.');
    }

    public function categories()
    {
        $categories = \App\Models\Category::orderBy('name', 'asc')->paginate(20);
        return view('admin.categories', compact('categories'));
    }

    public function updateCategory(Request $request, $id)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $category = \App\Models\Category::findOrFail($id);

        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();  
            $request->image->move(public_path('images/games'), $imageName);
            $category->update(['image' => $imageName]);
        }

        return redirect()->back()->with('success', 'Gambar kategori berhasil diupload!');
    }

    public function updateMargin(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->update([
            'price_sell' => $request->price_sell
        ]);

        return redirect()->back()->with('success', 'Harga jual berhasil diupdate!');
    }

    public function transactions()
    {
        $transactions = Transaction::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.transactions', compact('transactions'));
    }
}
