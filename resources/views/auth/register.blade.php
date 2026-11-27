<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Member - SoundPass</title>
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
            <p>Buat akun SoundPass dan pesan tiket konser resmimu dalam hitungan menit.</p>
            <span class="auth-promo-bottom">SOUND BETTER, LIVE CLOSER. <span>2026</span></span>
        </div>
    </div>

    <section class="auth-form-wrap">
        <div class="auth-card">
            <div class="auth-logo">
                <span class="brand-symbol"><i></i><i></i><i></i></span>
                <span class="brand-name">sound<span>pass</span></span>
            </div>

            <span class="eyebrow">MULAI PENGALAMANMU</span>
            <h2>Buat akun baru</h2>
            <p class="auth-description">Bergabung dan temukan konser terbaik.</p>

            @if($errors->any())
                <div class="auth-alert error" role="alert">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('register') }}" method="POST" class="auth-form">
                @csrf
                <label>
                    Nama lengkap
                    <div class="input-with-icon">
                        <i data-lucide="music-2" style="width:17px;height:17px;"></i>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama sesuai identitas" required autofocus>
                    </div>
                </label>

                <label>
                    Email
                    <div class="input-with-icon">
                        <i data-lucide="mail" style="width:17px;height:17px;"></i>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
                    </div>
                </label>

                <label>
                    Password
                    <div class="input-with-icon">
                        <i data-lucide="lock-keyhole" style="width:17px;height:17px;"></i>
                        <input type="password" name="password" placeholder="Minimal 6 karakter" required>
                    </div>
                </label>

                <label>
                    Konfirmasi Password
                    <div class="input-with-icon">
                        <i data-lucide="lock-keyhole" style="width:17px;height:17px;"></i>
                        <input type="password" name="password_confirmation" placeholder="Ulangi password" required>
                    </div>
                </label>

                <button class="button-primary auth-submit" type="submit">
                    Daftar sekarang <i data-lucide="arrow-right" style="width:17px;height:17px;"></i>
                </button>
            </form>

            <div class="auth-switch">
                Sudah punya akun? <a href="{{ route('login') }}" style="color:#5b51d8;font-weight:700;">Masuk</a>
            </div>
        </div>
    </section>
</main>
<script>lucide.createIcons();</script>
</body>
</html>
