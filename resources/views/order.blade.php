@extends('layouts.app')

@php
    $providers = ['axis', 'xl', 'indosat', 'telkomsel', 'tri', '3', 'smartfren', 'by.u', 'dana', 'ovo', 'gopay', 'go pay'];
    $isProvider = in_array(strtolower($game), $providers);
@endphp

@section('title', 'Topup ' . ucfirst(str_replace('-', ' ', $game)))

@section('content')
<div class="container">
    <div class="order-layout">
        
        <!-- MAIN CONTENT (LEFT) -->
        <div class="order-main">
            <!-- Hero Game -->
            <div class="card mb-4" style="background: linear-gradient(45deg, rgba(255, 159, 67, 0.1), transparent); border-left: 4px solid var(--primary);">
                <h2 style="margin-bottom: 5px;">Topup {{ ucfirst(str_replace('-', ' ', $game)) }}</h2>
                <p class="text-muted" style="font-size: 0.9rem; margin:0;">Pilih item dan masukkan {{ $isProvider ? 'Nomor Tujuan' : 'ID Anda' }} untuk memproses pesanan secara instan.</p>
            </div>
            
            <h3 class="mb-3">1. Pilih Item</h3>
            <!-- Product Grid -->
            <div class="grid grid-cols-3 mb-4">
                @forelse($products as $item)
                <div class="product-card">
                    <div style="font-weight: 600; font-size: 1.1rem; color: #fff;">
                        {{ $isProvider ? '📱' : '💎' }} {{ $item->item_name }}
                    </div>
                    <div class="price">Rp {{ number_format($item->price_sell, 0, ',', '.') }}</div>
                    <button class="add-btn" onclick="openModal('{{ $item->sku }}', '{{ $item->item_name }}', {{ $item->price_sell }})">Tambah Item</button>
                </div>
                @empty
                <div class="col-span-3 card text-center py-5">
                    <p class="text-muted" style="margin:0;">Produk tidak tersedia untuk game ini.</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- SIDEBAR (RIGHT) -->
        <div class="order-sidebar">
            <div class="card" style="border-top: 4px solid var(--primary);">
                <h3 class="mb-3" style="font-size: 1.2rem;">Ringkasan Pesanan</h3>
                
                <div id="summary-empty" class="text-center py-4">
                    <div style="font-size: 2.5rem; opacity: 0.2; margin-bottom: 10px;">🛒</div>
                    <p class="text-muted" style="font-size: 0.9rem; margin:0;">Belum ada item yang dipilih. Silakan pilih produk terlebih dahulu.</p>
                </div>
                
                <div id="summary-content" style="display:none;">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Item</span>
                        <span id="summary-item" style="font-weight:bold; text-align:right;">-</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">{{ $isProvider ? 'Nomor Tujuan' : 'ID Game' }}</span>
                        <span id="summary-id" style="font-weight:bold; text-align:right;">-</span>
                    </div>
                    
                    <hr style="border-color: var(--border-color); margin: 15px 0;">
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">Total Bayar</span>
                        <span id="summary-price" style="font-size: 1.5rem; font-weight:800; color: var(--primary);">Rp 0</span>
                    </div>

                    <h4 class="mb-2 mt-4" style="font-size: 1rem;">2. Pilih Pembayaran</h4>
                    <div class="payment-box active" onclick="selectPayment(this, 'gopay')">
                        <span style="font-weight: 600; color: #fff;">GoPay</span>
                        <span style="opacity: 0.5;">📱</span>
                    </div>
                    <div class="payment-box" onclick="selectPayment(this, 'dana')">
                        <span style="font-weight: 600; color: #fff;">DANA</span>
                        <span style="opacity: 0.5;">💳</span>
                    </div>
                    <div class="payment-box" onclick="selectPayment(this, 'ovo')">
                        <span style="font-weight: 600; color: #fff;">OVO</span>
                        <span style="opacity: 0.5;">💜</span>
                    </div>
                    <div class="payment-box" onclick="selectPayment(this, 'qris')">
                        <span style="font-weight: 600; color: #fff;">QRIS</span>
                        <span style="opacity: 0.5;">🔳</span>
                    </div>
                    
                    <button id="pay-button" class="btn btn-primary" style="width: 100%; margin-top: 15px; padding: 15px; font-size: 1.1rem; box-shadow: 0 5px 20px rgba(255,159,67,0.4);">
                        Checkout Sekarang
                    </button>
                </div>
            </div>
        </div>
        
    </div>
</div>

<!-- ACCOUNT DATA MODAL -->
<div id="accountModal" class="custom-modal-overlay">
    <div class="custom-modal">
        <h3 class="mb-3">Detail {{ $isProvider ? 'Tujuan' : 'Akun Game' }}</h3>
        <p class="text-muted mb-4" style="font-size: 0.9rem;">Anda memilih <span id="modal-target-item" style="color: var(--primary); font-weight:bold;"></span>. Silakan masukkan {{ $isProvider ? 'Nomor' : 'ID Game' }} Anda.</p>
        
        @if($isProvider)
        <div class="form-group">
            <label class="form-label">Nomor HP <span style="color:#ff4757;">*</span></label>
            <input type="text" id="input_user_id" class="form-control" placeholder="Contoh: 08123456789" required>
        </div>
        <input type="hidden" id="input_zone_id" value="">
        @else
        <div class="form-group">
            <label class="form-label">User ID <span style="color:#ff4757;">*</span></label>
            <input type="text" id="input_user_id" class="form-control" placeholder="Masukkan ID Game" required>
        </div>
        <div class="form-group">
            <label class="form-label">Zone ID / Server</label>
            <input type="text" id="input_zone_id" class="form-control" placeholder="Kosongkan jika tidak ada">
        </div>
        @endif
        
        <!-- HIDDEN DATA STATE -->
        <input type="hidden" id="temp_sku">
        <input type="hidden" id="temp_price">
        <input type="hidden" id="temp_item_name">
        <input type="hidden" id="selected_payment" value="gopay">
        
        <div class="d-flex gap-2 mt-4">
            <button class="btn btn-outline" style="flex:1; border-color: rgba(255,255,255,0.2);" onclick="closeModal()">Batal</button>
            <button class="btn btn-primary" style="flex:1;" onclick="confirmItem()">Konfirmasi</button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
<script>
    // 1. Modal Logic
    function openModal(sku, itemName, price) {
        document.getElementById('temp_sku').value = sku;
        document.getElementById('temp_item_name').value = itemName;
        document.getElementById('temp_price').value = price;
        
        document.getElementById('modal-target-item').innerText = itemName;
        document.getElementById('accountModal').classList.add('active');
        
        // Auto focus
        setTimeout(() => document.getElementById('input_user_id').focus(), 100);
    }

    function closeModal() {
        document.getElementById('accountModal').classList.remove('active');
    }

    // 2. Confirm Item & Move to Summary
    function confirmItem() {
        let userId = document.getElementById('input_user_id').value;
        let zoneId = document.getElementById('input_zone_id').value;
        let itemName = document.getElementById('temp_item_name').value;
        let price = parseInt(document.getElementById('temp_price').value);
        let isProvider = {{ $isProvider ? 'true' : 'false' }};
        
        if (!userId) {
            alert(isProvider ? "Nomor HP wajib diisi!" : "User ID wajib diisi!");
            document.getElementById('input_user_id').focus();
            return;
        }

        // Update Sidebar UI
        document.getElementById('summary-empty').style.display = 'none';
        document.getElementById('summary-content').style.display = 'block';
        
        document.getElementById('summary-item').innerText = itemName;
        document.getElementById('summary-id').innerText = userId + (zoneId && !isProvider ? " (" + zoneId + ")" : "");
        document.getElementById('summary-price').innerText = "Rp " + price.toLocaleString('id-ID');
        
        closeModal();
    }

    // 3. Select Payment
    function selectPayment(element, method) {
        let items = document.querySelectorAll('.payment-box');
        items.forEach(el => el.classList.remove('active'));
        element.classList.add('active');
        document.getElementById('selected_payment').value = method;
    }

    // 4. Checkout Logic (Midtrans)
    document.getElementById('pay-button').addEventListener('click', function() {
        let sku = document.getElementById('temp_sku').value;
        let user_id_game = document.getElementById('input_user_id').value;
        let zone_id = document.getElementById('input_zone_id').value;
        let payment_method = document.getElementById('selected_payment').value;

        if (!sku || !user_id_game) {
            alert("Terjadi kesalahan data. Silakan pilih ulang item.");
            return;
        }

        let btn = this;
        btn.innerHTML = "Memproses...";
        btn.disabled = true;

        let formData = new FormData();
        formData.append('sku', sku);
        formData.append('user_id_game', user_id_game);
        formData.append('zone_id', zone_id);
        formData.append('payment_method', payment_method);
        formData.append('_token', '{{ csrf_token() }}');

        // Note: we skip the check-nickname phase here to be faster and match topupdisini's streamlined flow.
        // Direct to checkout
        fetch('{{ url("/checkout") }}', { method: 'POST', body: formData })
        .then(async res => {
            if (!res.ok) throw new Error("Server error");
            return res.json();
        })
        .then(data => {
            btn.innerHTML = "Checkout Sekarang";
            btn.disabled = false;

            if (!data.snap_token) {
                alert("Gagal mendapatkan Snap Token!");
                return;
            }

            // MIDTRANS POPUP
            window.snap.pay(data.snap_token, {
                onSuccess: function(result) { window.location.href = '/success/' + data.order_id; },
                onPending: function(result) { window.location.href = '/success/' + data.order_id; },
                onError: function(result) { alert("Pembayaran gagal!"); },
                onClose: function() { alert('Anda menutup popup tanpa menyelesaikan pembayaran'); }
            });
        })
        .catch(err => {
            btn.innerHTML = "Checkout Sekarang";
            btn.disabled = false;
            alert("Terjadi error saat membuat pesanan!");
        });
    });
</script>
@endpush