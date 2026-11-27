@extends('layouts.auth')

@section('title', 'Daftar Member - SoundPass')

@section('content')
<x-auth.auth-promo
    eyebrow="YOUR NEXT LIVE MOMENT"
    title="Tempat cerita<br>dimulai dari <em>musik.</em>"
    description="Buat akun SoundPass dan pesan tiket konser resmimu dalam hitungan menit."
    footer="SOUND BETTER, LIVE CLOSER."
/>

<section class="auth-form-wrap">
    <div class="auth-card">
        <div class="auth-logo">
            <span class="brand-symbol"><i></i><i></i><i></i></span>
            <span class="brand-name">sound<span>pass</span></span>
        </div>
        <span class="eyebrow">MULAI PENGALAMANMU</span>
        <h2>Buat akun baru</h2>
        <p class="auth-description">Bergabung dan temukan konser terbaik.</p>
        @if($errors->any())<div class="auth-alert error" role="alert">{{ $errors->first() }}</div>@endif
        <form action="{{ route('register') }}" method="POST" class="auth-form">
            @csrf
            <label>Nama lengkap<div class="input-with-icon"><i data-lucide="music-2" style="width:17px;height:17px;"></i><input type="text" name="name" value="{{ old('name') }}" placeholder="Nama sesuai identitas" required autofocus></div></label>
            <label>Email<div class="input-with-icon"><i data-lucide="mail" style="width:17px;height:17px;"></i><input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required></div></label>
            <label>Password<div class="input-with-icon"><i data-lucide="lock-keyhole" style="width:17px;height:17px;"></i><input type="password" name="password" placeholder="Minimal 6 karakter" required></div></label>
            <label>Konfirmasi Password<div class="input-with-icon"><i data-lucide="lock-keyhole" style="width:17px;height:17px;"></i><input type="password" name="password_confirmation" placeholder="Ulangi password" required></div></label>
            <button class="button-primary auth-submit" type="submit">Daftar sekarang <i data-lucide="arrow-right" style="width:17px;height:17px;"></i></button>
        </form>
        <div class="auth-switch">Sudah punya akun? <a href="{{ route('login') }}" class="auth-link">Masuk</a></div>
    </div>
</section>
@endsection
