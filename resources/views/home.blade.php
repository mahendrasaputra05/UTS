@extends('layouts.app')

@section('title', 'Beranda')

@php
function getGameLogo($name) {
    $name = strtolower($name);
    if (strpos($name, 'mobile legends') !== false) return 'https://play-lh.googleusercontent.com/vA1H_XzNqXJ7k6Q9Xh1XvU4_4A1p3LzM2QpP32-pA9V_VvK9A4q_VvQv_Y_Z5X7O-A=w240-h480-rw';
    if (strpos($name, 'pubg') !== false) return 'https://play-lh.googleusercontent.com/JRd05pyBH41qjgsJuWduRJpDeZG0H_pon7K1K8bA-CqA_T0B9V_Y_Z5X7O-A=w240-h480-rw';
    if (strpos($name, 'free fire') !== false) return 'https://play-lh.googleusercontent.com/neT9q-J9P_C1bXQz_L4p6T-x8U8E9N-A_G9T_E-x9V_Z-O9B_w9V_Y_Z5X7O-A=w240-h480-rw';
    if (strpos($name, 'valorant') !== false) return 'https://seeklogo.com/images/V/valorant-logo-FAB2CA0E55-seeklogo.com.png';
    if (strpos($name, 'genshin') !== false) return 'https://upload.wikimedia.org/wikipedia/en/thumb/5/5d/Genshin_Impact_logo.svg/1200px-Genshin_Impact_logo.svg.png';
    if (strpos($name, 'axis') !== false) return 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/83/Axis_logo_2015.svg/1200px-Axis_logo_2015.svg.png';
    if (strpos($name, 'telkomsel') !== false) return 'https://upload.wikimedia.org/wikipedia/commons/thumb/b/bc/Telkomsel_2021_icon.svg/1200px-Telkomsel_2021_icon.svg.png';
    if (strpos($name, 'by.u') !== false) return 'https://upload.wikimedia.org/wikipedia/commons/thumb/4/4b/By.U_Logo.svg/1200px-By.U_Logo.svg.png';
    if (strpos($name, 'dana') !== false) return 'https://upload.wikimedia.org/wikipedia/commons/thumb/7/72/Logo_dana_blue.svg/1200px-Logo_dana_blue.svg.png';
    if (strpos($name, 'ovo') !== false) return 'https://upload.wikimedia.org/wikipedia/commons/thumb/e/e1/Logo_OVO.svg/1200px-Logo_OVO.svg.png';
    if (strpos($name, 'go pay') !== false || strpos($name, 'gopay') !== false) return 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/86/Gopay_logo.svg/1200px-Gopay_logo.svg.png';
    if (strpos($name, 'xl') !== false) return 'https://upload.wikimedia.org/wikipedia/commons/thumb/4/4c/XL_Axiata_logo_2016.svg/1200px-XL_Axiata_logo_2016.svg.png';
    if (strpos($name, 'tri') !== false || $name === '3') return 'https://upload.wikimedia.org/wikipedia/commons/thumb/1/14/Tri_logo.svg/1200px-Tri_logo.svg.png';
    if (strpos($name, 'indosat') !== false) return 'https://upload.wikimedia.org/wikipedia/commons/thumb/9/9d/Logo_Indosat_Ooredoo_Hutchison.svg/1200px-Logo_Indosat_Ooredoo_Hutchison.svg.png';
    return null;
}
@endphp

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
                <input type="text" class="form-control" placeholder="Cari game..." style="padding-left: 40px; border-radius: 50px;">
                <span style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); opacity: 0.5;">🔍</span>
            </div>
        </div>
    </div>

    <!-- Game List Grid -->
    <div id="games" class="grid grid-cols-4">
        @forelse($games as $game)
        @php $logo = getGameLogo($game->game_name); @endphp
        <a href="/order/{{ urlencode($game->game_name) }}" class="card game-card">
            @if($logo)
                <div style="height: 120px; display: flex; align-items: center; justify-content: center; border-radius: 12px; background: rgba(255,255,255,0.05); overflow: hidden;">
                    <img src="{{ $logo }}" alt="{{ $game->game_name }}" style="max-height: 100px; max-width: 100%; object-fit: contain;">
                </div>
            @else
                <div style="background: rgba(255,255,255,0.05); height: 120px; display: flex; align-items: center; justify-content: center; border-radius: 12px; font-size: 2.5rem; font-weight: bold; color: var(--primary-color);">
                    {{ substr($game->game_name, 0, 1) }}
                </div>
            @endif
            <div class="game-title">{{ $game->game_name }}</div>
            <div class="game-pub">Topup Instant</div>
        </a>
        @empty
        <div class="col-span-4 text-center py-5">
            <p>Belum ada game yang tersedia. Silakan sync produk dari Admin Panel.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
