@extends('layouts.app')

@section('title', 'Topup ' . ucfirst(str_replace('-', ' ', $game)))

@section('content')
<div class="container">

    <!-- STEP 1 -->
    <div class="card mb-4">
        <h3>1. Masukkan Data</h3>

        <input type="text" name="user_id_game" class="form-control mb-2" placeholder="User ID">
        <input type="text" name="zone_id" class="form-control" placeholder="Zone ID">

        <!-- HIDDEN -->
        <input type="hidden" id="sku">
        <input type="hidden" id="payment_method">
    </div>

    <!-- STEP 2 -->
    <div class="card mb-4">
        <h3>2. Pilih Nominal</h3>

        <div class="grid grid-cols-3">
            @forelse($products as $index => $item)
            <div class="select-item {{ $index == 0 ? 'active' : '' }}" onclick="selectItem(this,'item','{{ $item->sku }}',{{ $item->price_sell }})">
                💎 {{ $item->item_name }} <br> Rp {{ number_format($item->price_sell, 0, ',', '.') }}
            </div>
            @empty
            <div class="col-span-3 text-center py-4">Produk tidak tersedia untuk game ini.</div>
            @endforelse
        </div>
    </div>

    <!-- STEP 3 -->
    <div class="card mb-4">
        <h3>3. Pilih Pembayaran</h3>

        <div class="grid grid-cols-3">
            <div class="select-item active" onclick="selectItem(this,'payment',null,null,'gopay')">GoPay</div>
            <div class="select-item" onclick="selectItem(this,'payment',null,null,'dana')">DANA</div>
            <div class="select-item" onclick="selectItem(this,'payment',null,null,'ovo')">OVO</div>
            <div class="select-item" onclick="selectItem(this,'payment',null,null,'bca_va')">BCA VA</div>
            <div class="select-item" onclick="selectItem(this,'payment',null,null,'bni_va')">BNI VA</div>
        </div>
    </div>

    <!-- TOTAL -->
    <div class="card">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <small>Total</small>
                <h2 id="total">
                    @if($products->isNotEmpty())
                        Rp {{ number_format($products->first()->price_sell, 0, ',', '.') }}
                    @else
                        Rp 0
                    @endif
                </h2>
            </div>

            <button id="pay-button" class="btn btn-primary">
                Beli Sekarang
            </button>
        </div>
    </div>

    <!-- Modal Konfirmasi -->
    <div id="confirmModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 1000; justify-content: center; align-items: center;">
        <div class="card" style="width: 100%; max-width: 400px; padding: 30px;">
            <h3 style="margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">Konfirmasi Pesanan</h3>
            
            <div style="margin-bottom: 10px; display: flex; justify-content: space-between;">
                <span class="text-muted">Nickname</span>
                <span id="modal-nickname" style="font-weight: bold; color: var(--primary-color);"></span>
            </div>
            <div style="margin-bottom: 10px; display: flex; justify-content: space-between;">
                <span class="text-muted">ID Tujuan</span>
                <span id="modal-id" style="font-weight: bold;"></span>
            </div>
            <div style="margin-bottom: 10px; display: flex; justify-content: space-between;">
                <span class="text-muted">Item</span>
                <span id="modal-item" style="font-weight: bold;"></span>
            </div>
            <div style="margin-bottom: 20px; display: flex; justify-content: space-between; border-top: 1px solid var(--border-color); padding-top: 10px;">
                <span class="text-muted">Total Bayar</span>
                <span id="modal-price" style="font-weight: bold; font-size: 1.2rem;"></span>
            </div>

            <div style="display: flex; gap: 10px;">
                <button class="btn btn-outline" style="flex: 1;" onclick="document.getElementById('confirmModal').style.display='none'">Batal</button>
                <button id="btn-lanjut-bayar" class="btn btn-primary" style="flex: 1;">Bayar Sekarang</button>
            </div>
        </div>
    </div>

</div>
@endsection


@push('scripts')

<!-- MIDTRANS -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>

<script>

// DEFAULT
@if($products->isNotEmpty())
document.getElementById('sku').value = '{{ $products->first()->sku }}';
document.getElementById('total').innerText = "Rp {{ number_format($products->first()->price_sell, 0, ',', '.') }}";
@endif
document.getElementById('payment_method').value = 'gopay';

// SELECT ITEM / PAYMENT
function selectItem(element, type, sku = null, price = null, payment = null) {

    let items = element.parentElement.querySelectorAll('.select-item');
    items.forEach(el => el.classList.remove('active'));
    element.classList.add('active');

    if (type === 'item') {
        document.getElementById('sku').value = sku;
        document.getElementById('total').innerText = "Rp " + price.toLocaleString('id-ID');
    }

    if (type === 'payment') {
        document.getElementById('payment_method').value = payment;
    }
}


// CLICK BAYAR -> CEK NICKNAME
document.getElementById('pay-button').addEventListener('click', function () {

    let sku = document.getElementById('sku').value;
    let user_id_game = document.querySelector('[name="user_id_game"]').value;
    let zone_id = document.querySelector('[name="zone_id"]').value;

    if (!sku) { alert("Pilih nominal dulu!"); return; }
    if (!user_id_game) { alert("User ID wajib diisi!"); return; }

    let btn = this;
    btn.innerHTML = "Mengecek ID...";
    btn.disabled = true;

    let formData = new FormData();
    formData.append('sku', sku);
    formData.append('user_id_game', user_id_game);
    formData.append('zone_id', zone_id);
    formData.append('_token', '{{ csrf_token() }}');

    fetch('{{ url("/check-nickname") }}', { method: 'POST', body: formData })
    .then(res => res.json())
    .then(data => {
        btn.innerHTML = "Beli Sekarang";
        btn.disabled = false;

        if(data.status === 'error') {
            alert(data.message);
            return;
        }

        // Isi Modal
        document.getElementById('modal-nickname').innerText = data.nickname;
        document.getElementById('modal-id').innerText = data.user_id + (data.zone_id ? " (" + data.zone_id + ")" : "");
        document.getElementById('modal-item').innerText = data.product_name;
        document.getElementById('modal-price').innerText = "Rp " + parseInt(data.price).toLocaleString('id-ID');

        // Tampilkan Modal
        document.getElementById('confirmModal').style.display = 'flex';
    })
    .catch(err => {
        btn.innerHTML = "Beli Sekarang";
        btn.disabled = false;
        alert("Terjadi kesalahan saat mengecek ID!");
    });
});

// KLIK LANJUT BAYAR DI DALAM MODAL
document.getElementById('btn-lanjut-bayar').addEventListener('click', function() {
    let sku = document.getElementById('sku').value;
    let user_id_game = document.querySelector('[name="user_id_game"]').value;
    let zone_id = document.querySelector('[name="zone_id"]').value;

    let btn = this;
    btn.innerHTML = "Memproses...";
    btn.disabled = true;

    let formData = new FormData();
    formData.append('sku', sku);
    formData.append('user_id_game', user_id_game);
    formData.append('zone_id', zone_id);
    formData.append('_token', '{{ csrf_token() }}');

    fetch('{{ url("/checkout") }}', {
        method: 'POST',
        body: formData
    })
    .then(async res => {
        if (!res.ok) throw new Error("Server error");
        return res.json();
    })
    .then(data => {
        btn.innerHTML = "Bayar Sekarang";
        btn.disabled = false;
        document.getElementById('confirmModal').style.display = 'none';

        if (!data.snap_token) {
            alert("Gagal mendapatkan Snap Token!");
            return;
        }

        // 🚀 MIDTRANS POPUP
        window.snap.pay(data.snap_token, {
            onSuccess: function(result) { window.location.href = '/success/' + data.order_id; },
            onPending: function(result) { window.location.href = '/success/' + data.order_id; },
            onError: function(result) { alert("Pembayaran gagal!"); },
            onClose: function() { alert('Anda menutup popup tanpa menyelesaikan pembayaran'); }
        });
    })
    .catch(err => {
        btn.innerHTML = "Bayar Sekarang";
        btn.disabled = false;
        alert("Terjadi error saat membuat pesanan!");
    });
});

</script>

@endpush