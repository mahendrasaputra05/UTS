@extends('layouts.admin')

@section('title', 'Manajemen Produk (Digiflazz)')

@section('content')
    <div class="card mb-4">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <h3 style="margin-bottom: 5px;">Daftar Produk & Harga</h3>
                <p class="text-muted" style="font-size: 0.9rem;">Kelola margin keuntungan (markup) untuk setiap produk dari Digiflazz.</p>
            </div>
            <div class="d-flex gap-2">
                <form action="/admin/products/sync" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline">🔄 Sync API Digiflazz</button>
                </form>
                <button class="btn btn-primary">+ Tambah Kategori Game</button>
            </div>
            
            @if(session('success'))
                <div class="mt-2" style="background: rgba(46, 213, 115, 0.1); color: #2ed573; padding: 10px; border-radius: var(--radius-sm); font-size: 0.85rem; border: 1px solid rgba(46, 213, 115, 0.3); width: 100%;">
                    {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="mt-2" style="background: rgba(255, 51, 102, 0.1); color: #ff3366; padding: 10px; border-radius: var(--radius-sm); font-size: 0.85rem; border: 1px solid rgba(255, 51, 102, 0.3); width: 100%;">
                    {{ $errors->first() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="card mb-4" style="background: rgba(255,255,255,0.02);">
        <div class="d-flex gap-3">
            <select class="form-control" style="width: 200px;">
                <option value="all">Semua Game</option>
                <option value="ml">Mobile Legends</option>
                <option value="pubg">PUBG Mobile</option>
                <option value="ff">Free Fire</option>
            </select>
            <input type="text" class="form-control" placeholder="Cari nama produk / SKU..." style="flex: 1;">
            <button class="btn btn-primary">Cari</button>
        </div>
    </div>

    <!-- Products Table -->
    <div class="table-container">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>SKU (Digiflazz)</th>
                    <th>Nama Produk</th>
                    <th>Harga Modal</th>
                    <th>Harga Jual (Web)</th>
                    <th>Margin / Profit</th>
                    <th>Status (API)</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr>
                    <td style="font-family: monospace; color: var(--text-muted);">{{ $product->sku }}</td>
                    <td>
                        <div style="font-weight: 600;">{{ $product->item_name }}</div>
                        <div style="font-size: 0.8rem; color: var(--text-muted);">{{ $product->game_name }}</div>
                    </td>
                    <td>Rp {{ number_format($product->price_digiflazz, 0, ',', '.') }}</td>
                    <td>
                        <form action="/admin/products/update/{{ $product->id }}" method="POST" class="d-flex align-items-center gap-2">
                            @csrf
                            <input type="number" name="price_sell" class="form-control" value="{{ $product->price_sell }}" style="width: 120px; padding: 5px 10px;">
                            <button type="submit" style="background:none; border:none; cursor:pointer;" title="Simpan">💾</button>
                        </form>
                    </td>
                    <td style="color: #2ed573; font-weight: bold;">+ Rp {{ number_format($product->price_sell - $product->price_digiflazz, 0, ',', '.') }}</td>
                    <td>
                        @if($product->is_active)
                            <span class="badge badge-success">Normal</span>
                        @else
                            <span class="badge badge-danger">Gangguan</span>
                        @endif
                    </td>
                    <td>
                        <button class="btn btn-outline" style="padding: 5px 10px; font-size: 0.8rem;">Edit</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <div style="padding: 20px; display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--border-color);">
            <div class="text-muted" style="font-size: 0.9rem;">Menampilkan data produk</div>
            <div>
                {{ $products->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>
@endsection
