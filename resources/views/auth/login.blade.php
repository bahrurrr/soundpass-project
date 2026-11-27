@extends('layouts.auth')

@section('title', 'Masuk Member - SoundPass')

@section('content')
<x-auth.auth-promo
    eyebrow="YOUR NEXT LIVE MOMENT"
    title="Tempat cerita<br>dimulai dari <em>musik.</em>"
    description="Masuk ke SoundPass dan amankan tempatmu di barisan depan."
    footer="SOUND BETTER, LIVE CLOSER."
/>

<section class="auth-form-wrap">
    <div class="auth-card">
        <div class="auth-logo">
            <span class="brand-symbol"><i></i><i></i><i></i></span>
            <span class="brand-name">sound<span>pass</span></span>
        </div>

        <span class="eyebrow">SENANG MELIHATMU KEMBALI</span>
        <h2>Masuk ke akunmu</h2>
        <p class="auth-description">Lanjutkan ke konser favoritmu. Demo: <strong>user@soundpass.id</strong> / <strong>password</strong></p>

        @if($errors->any())
            <div class="auth-alert error" role="alert">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="auth-form">
            @csrf
            <label>Email
                <div class="input-with-icon">
                    <i data-lucide="mail" style="width:17px;height:17px;"></i>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="user@soundpass.id" required autofocus>
                </div>
            </label>
            <label>Password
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

        <div class="auth-switch">Belum punya akun? <a href="{{ route('register') }}" class="auth-link">Daftar sekarang</a></div>
        <div class="auth-switch">Staff atau Admin? <a href="{{ route('admin.login') }}" class="auth-link">Masuk ke Portal Admin &rarr;</a></div>
    </div>
</section>
@endsection
