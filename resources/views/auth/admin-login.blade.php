<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Admin &amp; Petugas - SoundPass</title>
    <link rel="icon" href="{{ asset('icon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/soundpass.css') }}">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
<main class="auth-page">
    <a class="back-link auth-back" href="{{ route('concerts.index') }}">
        <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Kembali ke katalog
    </a>

    <div class="auth-decoration" style="background: linear-gradient(155deg, #14141e 0%, #241f46 55%, #493cb8 100%);">
        <span class="auth-orbit orbit-one"></span>
        <span class="auth-orbit orbit-two"></span>
        <div class="auth-promo">
            <span class="brand-symbol brand-symbol-light"><i></i><i></i><i></i></span>
            <span class="eyebrow eyebrow-light">SOUNDPASS / STAFF PORTAL</span>
            <h1>Kelola konser &amp;<br>validasi <em>tiket.</em></h1>
            <p>Akses khusus Administrator dan Petugas Check-In SoundPass.</p>
            <span class="auth-promo-bottom">ADMIN &amp; PETUGAS ACCESS <span>2026</span></span>
        </div>
    </div>

    <section class="auth-form-wrap">
        <div class="auth-card">
            <div class="auth-logo">
                <span class="brand-symbol"><i></i><i></i><i></i></span>
                <span class="brand-name">sound<span>pass</span><sup>STAFF</sup></span>
            </div>

            <span class="eyebrow">PORTAL KHUSUS STAFF</span>
            <h2>Masuk Admin / Petugas</h2>
            <p class="auth-description">
                Demo Admin: <strong>admin@soundpass.id</strong> / <strong>password</strong><br>
                Demo Petugas: <strong>petugas@soundpass.id</strong> / <strong>password</strong>
            </p>

            @if($errors->any())
                <div class="auth-alert error" role="alert">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST" class="auth-form">
                @csrf
                <label>
                    Email Staff
                    <div class="input-with-icon">
                        <i data-lucide="shield-check" style="width:17px;height:17px;"></i>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="admin@soundpass.id" required autofocus>
                    </div>
                </label>

                <label>
                    Password
                    <div class="input-with-icon">
                        <i data-lucide="lock-keyhole" style="width:17px;height:17px;"></i>
                        <input type="password" name="password" placeholder="Masukkan password staff" required>
                    </div>
                </label>

                <button class="button-primary auth-submit" type="submit">
                    Masuk ke Panel Staff <i data-lucide="arrow-right" style="width:17px;height:17px;"></i>
                </button>
            </form>

            <div class="auth-switch">
                Bukan staff? <a href="{{ route('login') }}" style="color:#5b51d8;font-weight:700;">Masuk sebagai Member</a>
            </div>
        </div>
    </section>
</main>
<script>lucide.createIcons();</script>
</body>
</html>
