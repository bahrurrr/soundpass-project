@extends('layouts.admin')

@section('title', 'Dashboard Staff - SoundPass')

@section('content')
<main class="page-width admin-page">
    <div class="admin-heading">
        <div>
            <span class="eyebrow"><span class="eyebrow-dot"></span> SOUNDPASS / {{ strtoupper(auth()->user()->role) }}</span>
            <h1>Ringkasan dashboard<span>.</span></h1>
            <p>Pantau penjualan dan kelola operasional konser SoundPass.
                @if($apiOffline)
                    <span style="color:#ad7515;font-weight:600;">(API internal port 8011 offline — menampilkan nilai fallback)</span>
                @endif
            </p>
        </div>
        @if(auth()->user()->role === 'admin')
            <a class="button-primary admin-add-button" href="{{ route('concerts.create') }}">
                <i data-lucide="plus" style="width:16px;height:16px;"></i> Buat konser
            </a>
        @else
            <a class="button-primary admin-add-button" href="{{ route('orders.index') }}">
                <i data-lucide="ticket" style="width:16px;height:16px;"></i> Kelola Transaksi
            </a>
        @endif
    </div>

    <section class="stat-grid">
        <article class="stat-card">
            <div class="stat-icon lavender"><i data-lucide="calendar-days" style="width:18px;height:18px;"></i></div>
            <span class="stat-label">Total konser</span>
            <strong class="stat-value">{{ str_pad((string) $stats['total_concerts'], 2, '0', STR_PAD_LEFT) }}</strong>
            <span class="stat-delta"><i data-lucide="arrow-up-right" style="width:13px;height:13px;"></i> Aktif di katalog</span>
        </article>
        <article class="stat-card">
            <div class="stat-icon blue"><i data-lucide="ticket" style="width:18px;height:18px;"></i></div>
            <span class="stat-label">Tiket terjual</span>
            <strong class="stat-value">{{ str_pad((string) $stats['total_tickets_sold'], 2, '0', STR_PAD_LEFT) }}</strong>
            <span class="stat-delta"><i data-lucide="arrow-up-right" style="width:13px;height:13px;"></i> Dari seluruh transaksi</span>
        </article>
        <article class="stat-card">
            <div class="stat-icon green"><i data-lucide="circle-dollar-sign" style="width:18px;height:18px;"></i></div>
            <span class="stat-label">Total pendapatan</span>
            <strong class="stat-value">Rp{{ number_format($stats['total_revenue'], 0, ',', '.') }}</strong>
            <span class="stat-delta"><i data-lucide="arrow-up-right" style="width:13px;height:13px;"></i> Transaksi terbayar</span>
        </article>
        <article class="stat-card">
            <div class="stat-icon amber"><i data-lucide="users" style="width:18px;height:18px;"></i></div>
            <span class="stat-label">Transaksi pending</span>
            <strong class="stat-value">{{ str_pad((string) $stats['pending_orders'], 2, '0', STR_PAD_LEFT) }}</strong>
            <span class="stat-delta"><i data-lucide="arrow-up-right" style="width:13px;height:13px;"></i> Butuh verifikasi</span>
        </article>
    </section>
</main>
@endsection
