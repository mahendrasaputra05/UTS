@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div class="container">
    <!-- Hero Banner -->
    <div class="hero-banner">
        <div style="z-index: 1; max-width: 600px;">
            <h1 style="font-size: 2.5rem; margin-bottom: 15px;" class="title-glow">Topup Game Otomatis & Tercepat</h1>
            <p style="font-size: 1.1rem; color: rgba(255,255,255,0.8); margin-bottom: 25px;">Platform topup game kesayangan Anda. Beli UC, Diamond, dan lainnya dalam hitungan detik. 100% Legal dan Terpercaya.</p>
            <a href="#games" class="btn btn-primary" style="font-size: 1.1rem; padding: 12px 30px;">Topup Sekarang</a>
        </div>
    </div>

    <!-- Search Section -->
    <div class="card mb-4" style="background: rgba(255,255,255,0.02);">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <h2 style="font-size: 1.5rem;">Pilih Game Favoritmu</h2>
            <div style="position: relative; width: 300px; max-width: 100%;">
                <input type="text" id="searchInput" class="form-control" placeholder="Cari game..." style="padding-left: 40px; border-radius: 50px;">
                <span style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); opacity: 0.5;">🔍</span>
            </div>
        </div>
    </div>

    <!-- Game List Grid -->
    <div id="games" class="grid grid-cols-4">
        @forelse($games as $game)
        <a href="/order/{{ urlencode($game->name) }}" class="card game-card" data-name="{{ strtolower($game->name) }}">
            @if($game->image)
                <div style="height: 120px; display: flex; align-items: center; justify-content: center; border-radius: 12px; background: rgba(255,255,255,0.05); overflow: hidden;">
                    <img src="/images/games/{{ $game->image }}" alt="{{ $game->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
            @else
                <div style="background: linear-gradient(135deg, rgba(138,43,226,0.2) 0%, rgba(255,51,102,0.2) 100%); height: 120px; display: flex; align-items: center; justify-content: center; border-radius: 12px; font-size: 2.5rem; font-weight: bold; color: white; border: 1px solid rgba(255,255,255,0.05);">
                    {{ strtoupper(substr($game->name, 0, 1)) }}
                </div>
            @endif
            <div class="game-title">{{ $game->name }}</div>
            <div class="game-pub">Topup Instant</div>
        </a>
        @empty
        <div class="col-span-4 text-center py-5" id="noGamesMsg">
            <p>Belum ada game yang tersedia. Silakan sync produk dari Admin Panel.</p>
        </div>
        @endforelse
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('searchInput').addEventListener('input', function(e) {
        let keyword = e.target.value.toLowerCase();
        let cards = document.querySelectorAll('.game-card');
        
        cards.forEach(card => {
            let name = card.getAttribute('data-name');
            if (name.includes(keyword)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });
</script>
@endpush
@endsection
