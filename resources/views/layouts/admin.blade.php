<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NexTopup Admin - @yield('title', 'Dashboard')</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    <style>
        body {
            display: flex;
            min-height: 100vh;
            background-color: var(--bg-main);
        }
        
        .admin-sidebar {
            width: 250px;
            background: var(--bg-card);
            border-right: 1px solid var(--border-color);
            position: fixed;
            height: 100vh;
            top: 0;
            left: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
        }

        .admin-logo {
            font-size: 1.5rem;
            font-weight: 800;
            color: white;
            margin-bottom: 40px;
            text-align: center;
        }

        .admin-nav {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .admin-nav a {
            padding: 12px 15px;
            border-radius: var(--radius-sm);
            color: var(--text-muted);
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 15px;
            font-weight: 500;
        }

        .admin-nav a:hover, .admin-nav a.active {
            background: rgba(138, 43, 226, 0.1);
            color: var(--primary);
            border-left: 3px solid var(--primary);
        }

        .admin-content {
            margin-left: 250px;
            flex: 1;
            padding: 30px;
        }

        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border-color);
        }

        /* Stats Cards */
        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 20px;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
        }
        .stat-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--primary);
            display: none;
        }
        .stat-card.glow::after {
            display: block;
            box-shadow: 0 0 15px var(--primary-glow);
        }
        
        .stat-title {
            color: var(--text-muted);
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 800;
            color: white;
        }

        /* Tables */
        .table-container {
            background: var(--bg-card);
            border-radius: var(--radius-md);
            border: 1px solid var(--border-color);
            overflow: hidden;
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }

        .admin-table th, .admin-table td {
            padding: 15px 20px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        .admin-table th {
            background: rgba(255,255,255,0.02);
            color: var(--text-muted);
            font-weight: 600;
            font-size: 0.9rem;
        }

        .admin-table tr:hover {
            background: rgba(255,255,255,0.01);
        }

        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .badge-success { background: rgba(46, 213, 115, 0.2); color: #2ed573; }
        .badge-pending { background: rgba(255, 165, 2, 0.2); color: #ffa502; }
        .badge-danger { background: rgba(255, 71, 87, 0.2); color: #ff4757; }
        
        /* Modal Style (Minimal) */
        .modal {
            display: none; /* Add JS to toggle */
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.7);
            backdrop-filter: blur(5px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        .modal-content {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            width: 500px;
            max-width: 90%;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.5);
        }

    </style>
    @stack('styles')
</head>
<body>

    <!-- Sidebar -->
    <div class="admin-sidebar">
        <a href="/admin" class="admin-logo">NexTopup<span class="text-primary">.</span><div style="font-size:0.6rem; color:var(--text-muted); font-weight:normal;">ADMIN PANEL</div></a>
        
        <div class="admin-nav">
            <a href="/admin" class="{{ request()->is('admin') ? 'active' : '' }}">📊 Dashboard</a>
            <a href="/admin/products" class="{{ request()->is('admin/products') ? 'active' : '' }}">📦 Produk & Harga (Digiflazz)</a>
            <a href="/admin/categories" class="{{ request()->is('admin/categories') ? 'active' : '' }}">🖼️ Kategori & Gambar</a>
            <a href="/admin/transactions" class="{{ request()->is('admin/transactions') ? 'active' : '' }}">🧾 Riwayat Transaksi</a>
            <a href="/admin/settings" class="{{ request()->is('admin/settings') ? 'active' : '' }}">⚙️ Pengaturan API</a>
            <a href="/" style="margin-top: auto; border-left: none; color: #ff4757;">⬅️ Kembali ke Web</a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="admin-content">
        <div class="admin-header">
            <h2>@yield('title')</h2>
            <div class="d-flex align-items-center gap-2">
                <div style="text-align: right;">
                    <div style="font-weight: bold; font-size: 0.9rem;">Admin Master</div>
                    <div style="color: var(--text-muted); font-size: 0.8rem;">Online</div>
                </div>
                <div style="width: 40px; height: 40px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                    A
                </div>
            </div>
        </div>
        
        @yield('content')
    </div>

    @stack('scripts')
</body>
</html>
