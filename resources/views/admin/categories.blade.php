@extends('layouts.admin')

@section('title', 'Kategori & Gambar Game')

@section('content')
    <div class="card mb-4">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <h3 style="margin-bottom: 5px;">Kategori Game</h3>
                <p class="text-muted" style="font-size: 0.9rem;">Upload gambar logo untuk masing-masing game agar tampil di Halaman Depan.</p>
            </div>
        </div>
        
        @if(session('success'))
            <div class="mt-3" style="background: rgba(46, 213, 115, 0.1); color: #2ed573; padding: 10px; border-radius: var(--radius-sm); font-size: 0.85rem; border: 1px solid rgba(46, 213, 115, 0.3);">
                {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="mt-3" style="background: rgba(255, 51, 102, 0.1); color: #ff3366; padding: 10px; border-radius: var(--radius-sm); font-size: 0.85rem; border: 1px solid rgba(255, 51, 102, 0.3);">
                {{ $errors->first() }}
            </div>
        @endif
    </div>

    <!-- Categories Table -->
    <div class="table-container">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Nama Game / Kategori</th>
                    <th>Gambar Saat Ini</th>
                    <th>Upload Gambar Baru</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                <tr>
                    <td style="font-weight: 600; font-size: 1.1rem;">{{ $category->name }}</td>
                    <td>
                        @if($category->image)
                            <div style="background: rgba(255,255,255,0.05); padding: 5px; border-radius: 8px; display: inline-block;">
                                <img src="/images/games/{{ $category->image }}" alt="{{ $category->name }}" style="max-height: 50px; object-fit: contain;">
                            </div>
                        @else
                            <span class="badge badge-pending">Belum ada gambar</span>
                        @endif
                    </td>
                    <td>
                        <form action="/admin/categories/update/{{ $category->id }}" method="POST" enctype="multipart/form-data" class="d-flex align-items-center gap-2">
                            @csrf
                            <input type="file" name="image" class="form-control" accept="image/*" style="width: 250px; padding: 5px; font-size: 0.8rem;" required>
                            <button type="submit" class="btn btn-primary" style="padding: 5px 15px;">Upload</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center text-muted" style="padding: 30px;">
                        Belum ada data kategori. Silakan "Sync API Digiflazz" di menu Produk terlebih dahulu.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        <!-- Pagination -->
        <div style="padding: 20px; display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--border-color);">
            <div class="text-muted" style="font-size: 0.9rem;">Menampilkan data kategori</div>
            <div>
                {{ $categories->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>
@endsection
