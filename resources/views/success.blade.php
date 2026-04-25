@extends('layouts.app')

@section('title', 'Status Transaksi')

@section('content')
<div class="container d-flex justify-content-center" style="margin-top: 50px;">
    <div class="card text-center" style="max-width: 500px; width: 100%; padding: 40px;">
        @if($transaction->midtrans_status == 'success')
            <div style="font-size: 4rem; color: #2ed573; margin-bottom: 20px;">✓</div>
            <h2 style="margin-bottom: 10px;">Transaksi Berhasil!</h2>
            <p style="color: var(--text-muted); margin-bottom: 30px;">Terima kasih atas pesanan Anda. Pesanan sedang diproses.</p>
        @else
            <div style="font-size: 4rem; color: #ffa502; margin-bottom: 20px;">⏳</div>
            <h2 style="margin-bottom: 10px;">Transaksi Dibuat!</h2>
            <p style="color: var(--text-muted); margin-bottom: 30px;">Pesanan berhasil dibuat, silahkan selesaikan pembayaran atau tunggu konfirmasi sistem jika Anda sudah membayar.</p>
        @endif
        
        <div style="background: rgba(255,255,255,0.05); padding: 20px; border-radius: 10px; margin-bottom: 30px; text-align: left;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                <span style="color: var(--text-muted);">Order ID</span>
                <span style="font-weight: bold; font-family: monospace;">{{ $transaction->order_id }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                <span style="color: var(--text-muted);">Item</span>
                <span style="font-weight: bold;">{{ $transaction->product_sku }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                <span style="color: var(--text-muted);">Tujuan</span>
                <span style="font-weight: bold;">{{ $transaction->user_id_game }} {{ $transaction->zone_id ? '('.$transaction->zone_id.')' : '' }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; border-top: 1px solid var(--border-color); padding-top: 10px; margin-top: 10px;">
                <span style="color: var(--text-muted);">Total Tagihan</span>
                <span style="font-weight: bold; color: var(--primary-color); font-size: 1.2rem;">Rp {{ number_format($transaction->price, 0, ',', '.') }}</span>
            </div>
        </div>

        <a href="/" class="btn btn-primary" style="width: 100%;">Kembali ke Beranda</a>
    </div>
</div>
@endsection
