@extends('layouts.app')

@section('title', 'Cek Pesanan')

@section('content')
<div class="container" style="max-width: 600px; margin-top: 50px; margin-bottom: 100px;">
    <div class="card" style="padding: 40px; text-align: center; border-top: 4px solid var(--primary);">
        <h2 style="margin-bottom: 10px;" class="title-glow">Cek Pesanan Anda</h2>
        <p class="text-muted" style="margin-bottom: 30px;">Lacak status pesanan Anda dengan memasukkan Order ID (Invoice) di bawah ini.</p>
        
        @if($errors->any())
            <div style="background: rgba(255, 51, 102, 0.1); color: #ff3366; padding: 15px; border-radius: var(--radius-sm); margin-bottom: 20px; text-align: left; border: 1px solid rgba(255, 51, 102, 0.3);">
                {{ $errors->first() }}
            </div>
        @endif
        
        <form action="/cek-pesanan" method="POST">
            @csrf
            <div style="text-align: left; margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; color: var(--text-muted); font-weight: 500;">Order ID / Nomor Invoice</label>
                <input type="text" name="order_id" class="form-control" placeholder="Contoh: INV-123456789" required style="padding: 15px; font-size: 1.1rem; text-transform: uppercase;">
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 15px; font-size: 1.1rem; font-weight: bold; border-radius: 50px;">
                Cari Pesanan 🔍
            </button>
        </form>
    </div>
</div>
@endsection
