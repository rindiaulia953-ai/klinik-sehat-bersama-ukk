<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klinik Pratama "Sehat Bersama"</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <!-- HEADER -->
    <header class="header">
        <div class="header-left">
            <strong>Klinik Sehat Bersama</strong>
        </div>
        <div class="header-right">
            <div class="user-meta">
                @if(Auth::user()->role === 'dokter')
                    <span>{{ str_starts_with(strtolower(Auth::user()->name), 'dr.') ? Auth::user()->name : 'dr. ' . Auth::user()->name }} ({{ Auth::user()->poli?->nama }})</span>
                @else
                    <span>{{ Auth::user()->name ?? 'Guest' }}</span>
                @endif
                <span class="user-role">{{ ucfirst(Auth::user()->role) }}</span>
            </div>
            <form method="POST" action="{{ route('logout', [], false) }}" class="header-logout">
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
                @if(Auth::check() && Auth::user()->role === 'admin')
                    <a href="{{ route('admin.password.edit') }}" class="menu-item {{ request()->routeIs('admin.password.edit') ? 'active' : '' }}">Ganti Password</a>
                @endif
            </div>
        </aside>

        <!-- AREA KONTEN DINAMIS -->
        <main class="content">
            @yield('content')
        </main>
    </div>
</body>
</html>