@extends('layouts.admin')

@section('title', 'Dashboard Statistik')

@section('content')
    <!-- Statistics Grid -->
    <div class="grid grid-cols-4 mb-4">
        <div class="stat-card glow">
            <div class="stat-title">Pendapatan Hari Ini</div>
            <div class="stat-value text-primary">Rp {{ number_format($revenueToday, 0, ',', '.') }}</div>
            <div style="color: #2ed573; font-size: 0.8rem; margin-top: 5px;">Hanya transaksi sukses</div>
        </div>
        <div class="stat-card">
            <div class="stat-title">Total Transaksi</div>
            <div class="stat-value">{{ $totalTransactions }}</div>
            <div style="color: var(--text-muted); font-size: 0.8rem; margin-top: 5px;">Hari ini</div>
        </div>
        <div class="stat-card">
            <div class="stat-title">Transaksi Sukses</div>
            <div class="stat-value" style="color: #2ed573;">{{ $successTransactions }}</div>
            <div style="color: var(--text-muted); font-size: 0.8rem; margin-top: 5px;">Hari ini</div>
        </div>
        <div class="stat-card">
            <div class="stat-title">Transaksi Pending/Gagal</div>
            <div class="stat-value" style="color: #ffa502;">{{ $pendingTransactions }}</div>
            <div style="color: var(--text-muted); font-size: 0.8rem; margin-top: 5px;">Hari ini</div>
        </div>
    </div>

    <!-- Recent Transactions & Balance -->
    <div class="grid" style="grid-template-columns: 2fr 1fr; gap: 20px;">
        
        <!-- Recent Transactions -->
        <div class="table-container">
            <div style="padding: 20px; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
                <h3 style="font-size: 1.1rem; margin: 0;">Transaksi Terbaru</h3>
                <a href="/admin/transactions" class="text-primary" style="font-size: 0.9rem;">Lihat Semua</a>
            </div>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Item (SKU)</th>
                        <th>User ID</th>
                        <th>Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentTransactions as $tx)
                    <tr>
                        <td style="font-family: monospace; color: var(--text-muted);">{{ substr($tx->order_id, 0, 8) }}...</td>
                        <td>
                            <div style="font-weight: 600;">{{ $tx->product_sku }}</div>
                        </td>
                        <td>{{ $tx->user_id_game }} {{ $tx->zone_id ? '('.$tx->zone_id.')' : '' }}</td>
                        <td style="font-weight: bold;">Rp {{ number_format($tx->price, 0, ',', '.') }}</td>
                        <td>
                            @if($tx->midtrans_status == 'success')
                                <span class="badge badge-success">Success</span>
                            @else
                                <span class="badge badge-pending">{{ ucfirst($tx->midtrans_status) }}</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4" style="color: var(--text-muted);">Belum ada transaksi</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- API Status / Balances -->
        <div>
            <div class="card mb-4" style="background: linear-gradient(135deg, rgba(138,43,226,0.2), rgba(15,16,22,1)); border: 1px solid var(--primary);">
                <h3 style="font-size: 1rem; margin-bottom: 20px; color: var(--text-muted);">Saldo Digiflazz (Provider)</h3>
                <div style="font-size: 2.5rem; font-weight: 800; color: white; margin-bottom: 10px;">Rp 5.250.000</div>
                <div style="display: flex; justify-content: space-between; font-size: 0.85rem;">
                    <span style="color: #2ed573;">● API Connected</span>
                    <a href="#" class="text-primary">Topup Saldo →</a>
                </div>
            </div>

            <div class="card">
                <h3 style="font-size: 1rem; margin-bottom: 20px; color: var(--text-muted);">Status Midtrans (Payment)</h3>
                <div style="display: flex; flex-direction: column; gap: 15px;">
                    <div style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">
                        <span>Environment</span>
                        <span class="badge badge-success">Production</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">
                        <span>Callbacks</span>
                        <span style="color: #2ed573;">Active & Valid</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>Pending Sett.</span>
                        <span style="font-weight: bold;">Rp 1.200.000</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
