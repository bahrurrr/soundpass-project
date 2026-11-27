@props(['eyebrow', 'title', 'description', 'footer', 'staff' => false])
<div class="auth-decoration {{ $staff ? 'auth-decoration-staff' : '' }}">
    @unless($staff)
        <span class="auth-orbit orbit-one"></span>
        <span class="auth-orbit orbit-two"></span>
        <span class="auth-note note-one">♪</span>
        <span class="auth-note note-two">♫</span>
    @endunless
    <div class="auth-promo">
        <span class="brand-symbol brand-symbol-light"><i></i><i></i><i></i></span>
        <span class="eyebrow eyebrow-light">{{ $eyebrow }}</span>
        <h1>{!! $title !!}</h1>
        <p>{{ $description }}</p>
        <span class="auth-promo-bottom">{{ $footer }} <span>2026</span></span>
    </div>
</div>
