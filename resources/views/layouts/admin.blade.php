<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SoundPass Staff & Admin Panel')</title>
    <link rel="icon" href="{{ asset('icon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/soundpass.css') }}">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
<div class="soundpass-app">
    <header class="site-header" style="border-bottom: 1px solid #e3e1f5;">
        <div class="header-inner">
            <a class="brand-lockup" href="{{ route('dashboard') }}" aria-label="SoundPass Admin">
                <span class="brand-symbol"><i></i><i></i><i></i></span>
                <span class="brand-name">sound<span>pass</span><sup>STAFF</sup></span>
            </a>

            <nav class="main-nav" aria-label="Navigasi Admin">
                <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'nav-active' : '' }}" style="display:inline-flex;align-items:center;">Dashboard</a>
                <a href="{{ route('orders.index') }}" class="nav-item {{ request()->routeIs('orders.index') ? 'nav-active' : '' }}" style="display:inline-flex;align-items:center;">Transaksi</a>
                <a href="{{ route('orders.report') }}" class="nav-item {{ request()->routeIs('orders.report') ? 'nav-active' : '' }}" style="display:inline-flex;align-items:center;">Laporan API</a>
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('concerts.index') }}" class="nav-item {{ request()->routeIs('concerts.*') ? 'nav-active' : '' }}" style="display:inline-flex;align-items:center;">Konser</a>
                    <a href="{{ route('ticket-categories.index') }}" class="nav-item {{ request()->routeIs('ticket-categories.*') ? 'nav-active' : '' }}" style="display:inline-flex;align-items:center;">Kategori Tiket</a>
                @endif
            </nav>

            <div class="header-actions">
                <span class="admin-badge-pill">
                    <i data-lucide="shield-check" style="width:13px;height:13px;"></i>
                    {{ strtoupper(auth()->user()->role) }}
                </span>
                <a href="{{ route('profile.edit') }}" class="user-profile">
                    <span class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
                    <span class="user-copy">
                        <strong>{{ auth()->user()->name }}</strong>
                        <small>{{ auth()->user()->email }}</small>
                    </span>
                </a>
                <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" class="logout-button" title="Keluar" aria-label="Keluar">
                        <i data-lucide="log-out" style="width:17px;height:17px;"></i>
                    </button>
                </form>
            </div>
        </div>
    </header>

    @if(session('success'))
        <div class="sp-alert sp-alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="sp-alert sp-alert-error">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="sp-alert sp-alert-error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')

    <footer class="site-footer">
        <div class="footer-main">
            <div class="footer-brand">
                <span class="brand-symbol brand-symbol-light"><i></i><i></i><i></i></span>
                <strong>sound<span>pass</span></strong>
            </div>
            <p>Panel Manajemen &amp; Operasional Tiket Konser<br>Laravel 12 + PostgreSQL.</p>
            <div class="footer-social">ADMIN <span>·</span> PETUGAS <span>·</span> API</div>
        </div>
        <div class="footer-bottom">
            <span>© 2026 SOUNDPASS STAFF PORTAL.</span>
            <span>INTERNAL MANAGEMENT</span>
        </div>
    </footer>
</div>
<script>lucide.createIcons();</script>
</body>
</html>
