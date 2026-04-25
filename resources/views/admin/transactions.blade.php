@extends('layouts.admin')

@section('title', 'Riwayat Transaksi')

@section('content')
    <!-- Filters -->
    <div class="card mb-4" style="background: rgba(255,255,255,0.02);">
        <div class="d-flex flex-wrap gap-3">
            <select class="form-control" style="width: 150px;">
                <option value="all">Semua Status</option>
                <option value="success">Success</option>
                <option value="pending">Pending</option>
                <option value="failed">Failed</option>
            </select>
            
            <input type="date" class="form-control" style="width: 150px;">
            <span class="text-muted" style="align-self: center;">sd</span>
            <input type="date" class="form-control" style="width: 150px;">
            
            <input type="text" class="form-control" placeholder="Cari Order ID / User ID / No. WA" style="flex: 1;">
            <button class="btn btn-primary">Filter</button>
            <button class="btn btn-outline">Export CSV</button>
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="table-container">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Waktu & Tanggal</th>
                    <th>Order ID / Inv</th>
                    <th>Detail Item</th>
                    <th>Data Tujuan (User ID)</th>
                    <th>Harga & Pembayaran</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $tx)
                <tr>
                    <td style="font-size: 0.85rem; color: var(--text-muted);">
                        {{ $tx->created_at->format('d M Y') }}<br>
                        <span style="color: white;">{{ $tx->created_at->format('H:i:s') }}</span>
                    </td>
                    <td style="font-family: monospace; font-size: 0.85rem;">
                        <span style="color: var(--text-muted);">{{ substr($tx->order_id, 0, 4) }}</span>{{ substr($tx->order_id, 4) }}
                    </td>
                    <td>
                        <div style="font-weight: 600;">{{ $tx->product_sku }}</div>
                    </td>
                    <td>
                        <div style="font-weight: 600;">{{ $tx->user_id_game }} {{ $tx->zone_id ? '('.$tx->zone_id.')' : '' }}</div>
                        @if($tx->sn)
                            <div style="font-size: 0.8rem; color: var(--text-muted);">SN: {{ $tx->sn }}</div>
                        @endif
                    </td>
                    <td>
                        <div style="font-weight: bold;">Rp {{ number_format($tx->price, 0, ',', '.') }}</div>
                        <div style="font-size: 0.8rem; color: var(--text-muted);">{{ $tx->payment_type ?? 'Midtrans' }}</div>
                    </td>
                    <td>
                        <div style="display:flex; flex-direction: column; gap:5px; font-size: 0.75rem;">
                            @if($tx->midtrans_status == 'success')
                                <span class="badge badge-success" style="text-align: center;">Midtrans: Settled</span>
                            @else
                                <span class="badge badge-pending" style="text-align: center;">Midtrans: {{ ucfirst($tx->midtrans_status) }}</span>
                            @endif
                            
                            @if($tx->digiflazz_status == 'Sukses' || $tx->digiflazz_status == 'success')
                                <span class="badge badge-success" style="text-align: center;">Digiflazz: Success</span>
                            @elseif($tx->digiflazz_status == 'Gagal')
                                <span class="badge badge-danger" style="text-align: center;">Digiflazz: Failed</span>
                            @else
                                <span class="badge badge-pending" style="text-align: center;">Digiflazz: {{ ucfirst($tx->digiflazz_status) }}</span>
                            @endif
                        </div>
                    </td>
                    <td>
                        <button class="btn btn-outline" style="padding: 5px 10px; font-size: 0.8rem;">Detail</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 30px; color: var(--text-muted);">Belum ada transaksi</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        <!-- Pagination -->
        <div style="padding: 20px; display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--border-color);">
            <div class="text-muted" style="font-size: 0.9rem;">Menampilkan data transaksi</div>
            <div>
                {{ $transactions->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>
@endsection
