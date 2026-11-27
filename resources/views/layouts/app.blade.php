<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SoundPass — Musik yang Kamu Suka, Momen yang Kamu Ingat')</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/base/utilities.css') }}">
    <link rel="stylesheet" href="{{ asset('css/base/form-controls.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layout/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layout/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components/hero.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components/catalog.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components/concert-card.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components/buttons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components/trust.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages/detail-layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages/ticket-picker.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages/checkout-summary.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages/orders-list.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages/digital-ticket.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages/order-actions.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages/admin-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages/admin-table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages/auth-promo.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages/auth-form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive/responsive-tablet.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive/responsive-mobile.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive/responsive-print.css') }}">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
<div class="soundpass-app">
    @include('components.layout.header', ['variant' => 'app'])
    @include('components.layout.alerts')

    @yield('content')

    @include('components.layout.footer', ['variant' => 'app'])
</div>
<script>lucide.createIcons();</script>
</body>
</html>
