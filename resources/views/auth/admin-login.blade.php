@extends('layouts.auth')

@section('title', 'Portal Admin & Petugas - SoundPass')

@section('content')
<x-auth.auth-promo
    eyebrow="SOUNDPASS / STAFF PORTAL"
    title="Kelola konser &amp;<br>validasi <em>tiket.</em>"
    description="Akses khusus Administrator dan Petugas Check-In SoundPass."
    footer="ADMIN & PETUGAS ACCESS"
    :staff="true"
/>

<section class="auth-form-wrap">
    <div class="auth-card">
        <div class="auth-logo">
            <span class="brand-symbol"><i></i><i></i><i></i></span>
            <span class="brand-name">sound<span>pass</span><sup>STAFF</sup></span>
        </div>
        <span class="eyebrow">PORTAL KHUSUS STAFF</span>
        <h2>Masuk Admin / Petugas</h2>
        <p class="auth-description">Demo Admin: <strong>admin@soundpass.id</strong> / <strong>password</strong><br>Demo Petugas: <strong>petugas@soundpass.id</strong> / <strong>password</strong></p>
        @if($errors->any())<div class="auth-alert error" role="alert">{{ $errors->first() }}</div>@endif
        <form action="{{ route('admin.login.submit') }}" method="POST" class="auth-form">
            @csrf
            <label>Email Staff<div class="input-with-icon"><i data-lucide="shield-check" style="width:17px;height:17px;"></i><input type="email" name="email" value="{{ old('email') }}" placeholder="admin@soundpass.id" required autofocus></div></label>
            <label>Password<div class="input-with-icon"><i data-lucide="lock-keyhole" style="width:17px;height:17px;"></i><input type="password" name="password" placeholder="Masukkan password staff" required></div></label>
            <button class="button-primary auth-submit" type="submit">Masuk ke Panel Staff <i data-lucide="arrow-right" style="width:17px;height:17px;"></i></button>
        </form>
        <div class="auth-switch">Bukan staff? <a href="{{ route('login') }}" class="auth-link">Masuk sebagai Member</a></div>
    </div>
</section>
@endsection
