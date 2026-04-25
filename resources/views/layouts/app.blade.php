<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NexTopup - @yield('title', 'Layanan Topup Game Termurah')</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    @stack('styles')
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="container d-flex align-items-center justify-content-between">
            <a href="/" class="logo">NexTopup<span class="text-primary">.</span></a>
            
            <div class="nav-links">
                <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Beranda</a>
                <a href="/#games">Daftar Harga</a>
                <a href="/cek-pesanan" class="{{ request()->is('cek-pesanan') ? 'active' : '' }}">Cek Pesanan</a>
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="/admin" class="text-primary font-weight-bold">Admin Panel</a>
                    @else
                        <a href="#" class="text-primary">{{ auth()->user()->name }}</a>
                    @endif
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Keluar</a>
                    <form id="logout-form" action="/logout" method="POST" class="d-none">
                        @csrf
                    </form>
                @else
                    <a href="/login" class="btn btn-outline" style="padding: 5px 15px;">Masuk</a>
                @endauth
            </div>
            
            <!-- Mobile Menu Toggle (optional functionality) -->
            <div class="mobile-menu-btn d-none">
                <span></span><span></span><span></span>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer style="margin-top: 50px; padding: 40px 0; border-top: 1px solid var(--border-color); background: rgba(0,0,0,0.2);">
        <div class="container text-center text-muted">
            <h3 style="color: white; margin-bottom: 15px;">NexTopup<span class="text-primary">.</span></h3>
            <p style="max-width: 500px; margin: 0 auto 20px;">Layanan topup game otomatis tercepat, termurah, dan terpercaya di Indonesia. Terintegrasi langsung dengan server resmi.</p>
            <p>&copy; {{ date('Y') }} NexTopup. All rights reserved.</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
