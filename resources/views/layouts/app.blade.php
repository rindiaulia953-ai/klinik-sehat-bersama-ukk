<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klinik Pratama "Sehat Bersama"</title>
    <style>
        /* CSS Reset & Dasar */
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: Arial, sans-serif; }
        body { display: flex; flex-direction: column; height: 100vh; background-color: #fff; color: #333; }
        
        /* Header */
        .header { display: flex; justify-content: space-between; align-items: center; padding: 12px 24px; background: #fff; border-bottom: 1px solid #ddd; }
        .header-left { display: flex; align-items: center; gap: 12px; font-weight: bold; font-size: 14px; }
        .logo-box { width: 32px; height: 32px; border: 1px solid #ccc; background: #f0f0f0; display: flex; align-items: center; justify-content: center; border-radius: 4px; }
        .header-right { display: flex; align-items: center; gap: 15px; font-size: 13px; }
        
        /* Layout */
        .main-container { display: flex; flex: 1; overflow: hidden; }
        
        /* Sidebar */
        .sidebar { width: 240px; background: #fafafa; border-right: 1px solid #ddd; display: flex; flex-direction: column; justify-content: space-between; padding: 20px 0; }
        .menu-title { font-size: 11px; color: #666; padding: 0 20px; margin-bottom: 10px; font-weight: bold; }
        .menu-item { padding: 12px 20px; display: block; color: #333; text-decoration: none; font-size: 13px; }
        .menu-item.active { background: #e0e0e0; font-weight: bold; }
        .menu-item:hover { background: #eee; }
        .sidebar-bottom { padding: 0 20px; }
        
        /* Content Area */
        .content { flex: 1; padding: 24px 32px; overflow-y: auto; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .page-title { font-size: 20px; font-weight: bold; }
        
        /* Tables */
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; vertical-align: middle; }
        th { background: #f5f5f5; font-weight: bold; }
        tr:nth-child(even) { background-color: #fafafa; }
        
        /* Buttons */
        .btn { padding: 6px 12px; border: 1px solid #333; background: #fff; cursor: pointer; font-size: 12px; border-radius: 4px; color: #333; text-decoration: none; display: inline-block; }
        .btn-dark { background: #333; color: #fff; }
        .btn-group { display: flex; gap: 8px; }
        
        /* Badge */
        .badge { padding: 4px 10px; border: 1px solid #333; border-radius: 12px; font-size: 11px; background: #fff; }
        
        /* Search Bar */
        .search-container { display: flex; gap: 10px; margin-bottom: 20px; }
        .search-container input { width: 300px; padding: 8px 12px; border: 1px solid #ccc; border-radius: 4px; font-size: 13px; }
    </style>
</head>
<body>
    <!-- HEADER -->
    <header class="header">
        <div class="header-left">
            <div class="logo-box">X</div>
            Klinik Pratama "Sehat Bersama"
        </div>
        <div class="header-right">
            <!-- Menampilkan nama user yang sedang login -->
            @if(Auth::user()->role === 'dokter')
                <span>{{ str_starts_with(strtolower(Auth::user()->name), 'dr.') ? Auth::user()->name : 'dr. ' . Auth::user()->name }} ({{ Auth::user()->poli?->nama }})</span>
            @else
                <span>{{ Auth::user()->name ?? 'Guest' }}</span>
            @endif
            <form method="POST" action="{{ route('logout', [], false) }}" style="display: inline;">
                @csrf
                <button type="submit" class="btn">Logout</button>
            </form>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <div class="main-container">
        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div>
                <!-- Menu berdasarkan Role -->
                @if(Auth::check() && Auth::user()->role === 'admin')
                    <div class="menu-title">MENU ADMIN</div>
                    <a href="{{ route('admin.dashboard') }}" class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Kelola Akun Staf</a>
                @elseif(Auth::check() && Auth::user()->role === 'petugas')
                    <div class="menu-title">MENU PETUGAS</div>
                    <a href="{{ route('petugas.dashboard') }}" class="menu-item {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">Pasien</a>
                    <a href="{{ route('petugas.antrian.index') }}" class="menu-item {{ request()->routeIs('petugas.antrian.*') ? 'active' : '' }}">Antrian</a>
                    <a href="{{ route('petugas.stok-masuk.index') }}" class="menu-item {{ request()->routeIs('petugas.stok-masuk.*') ? 'active' : '' }}">Stok Masuk</a>
                    <a href="{{ route('petugas.obat.stok') }}" class="menu-item {{ request()->routeIs('petugas.obat.stok') ? 'active' : '' }}">Stok Obat</a>
                    <a href="{{ route('petugas.obat.index') }}" class="menu-item {{ request()->routeIs('petugas.obat.index') ? 'active' : '' }}">Harga Jual Obat</a>
                @elseif(Auth::check() && Auth::user()->role === 'dokter')
    <div class="menu-title">MENU DOKTER</div>
    <a href="{{ route('dokter.dashboard') }}" class="menu-item {{ request()->routeIs('dokter.dashboard') ? 'active' : '' }}">Antrian Poli</a>
    <a href="{{ route('dokter.riwayat.index') }}" class="menu-item {{ request()->routeIs('dokter.riwayat.*') ? 'active' : '' }}">Riwayat Pasien</a>
    <a href="{{ route('dokter.laporan.index') }}" class="menu-item {{ request()->routeIs('dokter.laporan.*') ? 'active' : '' }}">Laporan Klinik</a>
@endif
            </div>
            <div class="sidebar-bottom">
    <a href="{{ route('password.edit') }}" class="menu-item">Ganti Password</a>
</div>
        </aside>

        <!-- AREA KONTEN DINAMIS -->
        <main class="content">
            @yield('content')
        </main>
    </div>
</body>
</html>