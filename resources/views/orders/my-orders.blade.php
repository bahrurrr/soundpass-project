@extends('layouts.app')

@section('title', 'Tiket Saya - SoundPass')

@section('content')
@php $artStyles = ['art-senja', 'art-afterglow', 'art-rasi']; @endphp

<main class="page-width simple-page">
    <div class="page-intro-row">
        <div>
            <span class="eyebrow"><span class="eyebrow-dot"></span> RUANG PRIBADI</span>
            <h1>Tiket saya<span>.</span></h1>
            <p>Semua rencana seru dan riwayat konsermu ada di sini.</p>
        </div>
        <span class="ticket-total-pill">
            <i data-lucide="ticket" style="width:15px;height:15px;"></i> {{ $orders->total() }} transaksi
        </span>
    </div>

    @if($orders->count())
        <div class="orders-list">
            @foreach($orders as $order)
                @php
                    $concert = $order->orderItems->first()?->ticketCategory?->concert;
                    $art = $artStyles[($concert?->id ?? $order->id) % 3];
                    $markWords = strtoupper(\Illuminate\Support\Str::words($concert?->title ?? 'SOUNDPASS', 2, ''));
                    $statusBadge = match($order->status) {
                        'paid' => ['class' => 'status-paid', 'label' => 'Lunas'],
                        'checked_in' => ['class' => 'status-checked', 'label' => 'Checked-in'],
                        'cancelled' => ['class' => 'status-cancelled', 'label' => 'Dibatalkan'],
                        default => ['class' => 'status-pending', 'label' => 'Menunggu Pembayaran'],
                    };
                @endphp
                <article class="order-list-card">
                    <div class="order-mini-art {{ $art }}">
                        <span>
                            @foreach(explode(' ', $markWords) as $line)
                                <i>{{ $line }}</i>
                            @endforeach
                        </span>
                    </div>
                    <div class="order-list-info">
                        <div class="order-list-meta">
                            <span class="status-badge {{ $statusBadge['class'] }}"><span></span>{{ $statusBadge['label'] }}</span>
                            <small>{{ $order->booking_code }} &middot; {{ $order->order_date->format('d M Y · H:i') }} WIB</small>
                        </div>
                        <h2>{{ $concert?->title ?? 'Konser SoundPass' }}</h2>
                        <p>{{ $concert?->artist_lineup }}</p>
                        <div class="order-list-detail">
                            <span><i data-lucide="calendar-days" style="width:14px;height:14px;"></i> {{ $concert?->event_date?->format('d M Y') }}</span>
                            <span><i data-lucide="ticket" style="width:14px;height:14px;"></i> {{ $order->total_tickets }} tiket</span>
                        </div>
                    </div>
                    <div class="order-list-total">
                        <small>Total transaksi</small>
                        <strong>Rp{{ number_format($order->total_price, 0, ',', '.') }}</strong>
                        <a href="{{ route('orders.show', $order) }}" class="button-outline button-small">
                            Lihat detail <i data-lucide="chevron-right" style="width:15px;height:15px;"></i>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="sp-pagination">
            {{ $orders->links() }}
        </div>
    @else
        <div class="empty-state empty-orders">
            <i data-lucide="ticket" style="width:26px;height:26px;"></i>
            <h3>Belum ada tiket</h3>
            <p>Konser favoritmu masih menunggu. <a href="{{ route('concerts.index') }}" style="color:#5b51d8;font-weight:700;">Temukan pengalaman live berikutnya &rarr;</a></p>
        </div>
    @endif
</main>
@endsection
