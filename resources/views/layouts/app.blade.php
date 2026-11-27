<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SoundPass — Musik yang Kamu Suka, Momen yang Kamu Ingat')</title>
    <link rel="icon" href="{{ asset('icon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/soundpass.css') }}">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
<div class="soundpass-app">
    <header class="site-header">
        <div class="header-inner">
            <a class="brand-lockup" href="{{ route('concerts.index') }}" aria-label="SoundPass beranda">
                <span class="brand-symbol"><i></i><i></i><i></i></span>
                <span class="brand-name">sound<span>pass</span><sup>®</sup></span>
            </a>

            <nav class="main-nav" aria-label="Navigasi utama">
                <a href="{{ route('concerts.index') }}" class="nav-item {{ request()->routeIs('concerts.*') ? 'nav-active' : '' }}" style="display:inline-flex;align-items:center;">Konser</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'nav-active' : '' }}" style="display:inline-flex;align-items:center;">Beranda</a>
                    <a href="{{ route('orders.my') }}" class="nav-item {{ request()->routeIs('orders.my') || request()->routeIs('orders.show') ? 'nav-active' : '' }}" style="display:inline-flex;align-items:center;">Tiket Saya</a>
                    <a href="{{ route('profile.edit') }}" class="nav-item {{ request()->routeIs('profile.*') ? 'nav-active' : '' }}" style="display:inline-flex;align-items:center;">Profil</a>
                    @if(in_array(auth()->user()->role, ['admin', 'petugas']))
                        <a href="{{ route('orders.index') }}" class="nav-item" style="display:inline-flex;align-items:center;color:#5b51d8;">Panel Staff &rarr;</a>
                    @endif
                @endauth
            </nav>

            <div class="header-actions">
                @auth
                    <a href="{{ route('profile.edit') }}" class="user-profile">
                        <span class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
                        <span class="user-copy">
                            <strong>{{ auth()->user()->name }}</strong>
                            <small>{{ ucfirst(auth()->user()->role) }}</small>
                        </span>
                        <i data-lucide="chevron-down" style="width:14px;height:14px;"></i>
                    </a>
                    <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                        @csrf
                        <button type="submit" class="logout-button" title="Keluar" aria-label="Keluar">
                            <i data-lucide="log-out" style="width:17px;height:17px;"></i>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="login-button">
                        Masuk / Daftar <i data-lucide="arrow-up-right" style="width:15px;height:15px;"></i>
                    </a>
                @endauth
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
            <p>Tempat musik mempertemukan<br>kita, satu momen pada satu waktu.</p>
            <div class="footer-social">INSTAGRAM <span>·</span> TIKTOK <span>·</span> X</div>
        </div>
        <div class="footer-bottom">
            <span>© 2026 SOUNDPASS. DIBUAT UNTUK PECINTA MUSIK.</span>
            <span>SYARAT &amp; KETENTUAN <i>·</i> PRIVASI</span>
        </div>
    </footer>
</div>
<script>lucide.createIcons();</script>
</body>
</html>
