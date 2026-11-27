<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Member - SoundPass</title>
    <link rel="icon" href="{{ asset('icon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/soundpass.css') }}">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
<main class="auth-page">
    <a class="back-link auth-back" href="{{ route('concerts.index') }}">
        <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Kembali ke katalog
    </a>

    <div class="auth-decoration">
        <span class="auth-orbit orbit-one"></span>
        <span class="auth-orbit orbit-two"></span>
        <span class="auth-note note-one">♪</span>
        <span class="auth-note note-two">♫</span>
        <div class="auth-promo">
            <span class="brand-symbol brand-symbol-light"><i></i><i></i><i></i></span>
            <span class="eyebrow eyebrow-light">YOUR NEXT LIVE MOMENT</span>
            <h1>Tempat cerita<br>dimulai dari <em>musik.</em></h1>
            <p>Masuk ke SoundPass dan amankan tempatmu di barisan depan.</p>
            <span class="auth-promo-bottom">SOUND BETTER, LIVE CLOSER. <span>2026</span></span>
        </div>
    </div>

    <section class="auth-form-wrap">
        <div class="auth-card">
            <div class="auth-logo">
                <span class="brand-symbol"><i></i><i></i><i></i></span>
                <span class="brand-name">sound<span>pass</span></span>
            </div>

            <span class="eyebrow">SENANG MELIHATMU KEMBALI</span>
            <h2>Masuk ke akunmu</h2>
            <p class="auth-description">Lanjutkan ke konser favoritmu. (Demo Member: <strong>user@soundpass.id</strong> / <strong>password</strong>)</p>

            @if($errors->any())
                <div class="auth-alert error" role="alert">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="auth-form">
                @csrf
                <label>
                    Email
                    <div class="input-with-icon">
                        <i data-lucide="mail" style="width:17px;height:17px;"></i>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="user@soundpass.id" required autofocus>
                    </div>
                </label>

                <label>
                    Password
                    <div class="input-with-icon">
                        <i data-lucide="lock-keyhole" style="width:17px;height:17px;"></i>
                        <input type="password" name="password" placeholder="Masukkan password" required>
                    </div>
                </label>

                <label class="remember-row">
                    <input type="checkbox" name="remember" checked>
                    <span>Ingat saya</span>
                </label>

                <button class="button-primary auth-submit" type="submit">
                    Masuk <i data-lucide="arrow-right" style="width:17px;height:17px;"></i>
                </button>
            </form>

            <div class="auth-switch">
                Belum punya akun? <a href="{{ route('register') }}" style="color:#5b51d8;font-weight:700;">Daftar sekarang</a>
            </div>
            <div class="auth-switch" style="margin-top:8px;">
                Staff atau Admin? <a href="{{ route('admin.login') }}" style="color:#5b51d8;font-weight:700;">Masuk ke Portal Admin &rarr;</a>
            </div>
        </div>
    </section>
</main>
<script>lucide.createIcons();</script>
</body>
</html>
