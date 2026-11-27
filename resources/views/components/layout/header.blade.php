@if($variant === 'admin')
<header class="site-header staff-header">
    <div class="header-inner">
        <a class="brand-lockup" href="{{ route('dashboard') }}" aria-label="SoundPass Staff">
            <span class="brand-symbol"><i></i><i></i><i></i></span>
            <span class="brand-name">sound<span>pass</span><sup>STAFF</sup></span>
        </a>

        <nav class="main-nav" id="main-navigation" aria-label="Navigasi staff">
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'nav-active' : '' }}">Dashboard</a>
            <a href="{{ route('orders.index') }}" class="nav-item {{ request()->routeIs('orders.index') ? 'nav-active' : '' }}">Transaksi</a>
            <a href="{{ route('orders.report') }}" class="nav-item {{ request()->routeIs('orders.report') ? 'nav-active' : '' }}">Laporan API</a>
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('concerts.index') }}" class="nav-item {{ request()->routeIs('concerts.*') ? 'nav-active' : '' }}">Konser</a>
                <a href="{{ route('ticket-categories.index') }}" class="nav-item {{ request()->routeIs('ticket-categories.*') ? 'nav-active' : '' }}">Kategori Tiket</a>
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
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="logout-button" title="Keluar" aria-label="Keluar">
                    <i data-lucide="log-out" style="width:17px;height:17px;"></i>
                </button>
            </form>
        </div>
        <button type="button" class="mobile-menu-button" aria-label="Buka navigasi" aria-expanded="false" aria-controls="main-navigation" onclick="const nav = document.getElementById('main-navigation'); const open = nav.classList.toggle('nav-open'); this.setAttribute('aria-expanded', String(open)); this.setAttribute('aria-label', open ? 'Tutup navigasi' : 'Buka navigasi');">
            <i data-lucide="menu" style="width:18px;height:18px;"></i>
        </button>
    </div>
</header>
@else
<header class="site-header">
    <div class="header-inner">
        <a class="brand-lockup" href="{{ route('concerts.index') }}" aria-label="SoundPass beranda">
            <span class="brand-symbol"><i></i><i></i><i></i></span>
            <span class="brand-name">sound<span>pass</span><sup>®</sup></span>
        </a>

        <nav class="main-nav" id="main-navigation" aria-label="Navigasi utama">
            <a href="{{ route('concerts.index') }}" class="nav-item {{ request()->routeIs('concerts.*') ? 'nav-active' : '' }}">Konser</a>
            @auth
                <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'nav-active' : '' }}">Beranda</a>
                <a href="{{ route('orders.my') }}" class="nav-item {{ request()->routeIs('orders.my') || request()->routeIs('orders.show') ? 'nav-active' : '' }}">Tiket Saya</a>
                <a href="{{ route('profile.edit') }}" class="nav-item {{ request()->routeIs('profile.*') ? 'nav-active' : '' }}">Profil</a>
                @if(in_array(auth()->user()->role, ['admin', 'petugas']))
                    <a href="{{ route('orders.index') }}" class="nav-item staff-link">Panel Staff &rarr;</a>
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
                <form action="{{ route('logout') }}" method="POST" class="logout-form">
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
        <button type="button" class="mobile-menu-button" aria-label="Buka navigasi" aria-expanded="false" aria-controls="main-navigation" onclick="const nav = document.getElementById('main-navigation'); const open = nav.classList.toggle('nav-open'); this.setAttribute('aria-expanded', String(open)); this.setAttribute('aria-label', open ? 'Tutup navigasi' : 'Buka navigasi');">
            <i data-lucide="menu" style="width:18px;height:18px;"></i>
        </button>
    </div>
</header>
@endif
