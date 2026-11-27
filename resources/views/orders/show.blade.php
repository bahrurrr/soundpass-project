@extends(auth()->check() && in_array(auth()->user()->role, ['admin', 'petugas']) ? 'layouts.admin' : 'layouts.app')

@section('title', 'E-Tiket ' . $order->booking_code . ' - SoundPass')

@section('content')
@php
    $concert = $order->orderItems->first()?->ticketCategory?->concert;
    $artStyles = ['art-senja', 'art-afterglow', 'art-rasi'];
    $art = $artStyles[($concert?->id ?? $order->id) % 3];
    $markWords = strtoupper(\Illuminate\Support\Str::words($concert?->title ?? 'SOUNDPASS', 2, ''));
    $statusBadge = match($order->status) {
        'paid' => ['class' => 'status-paid', 'label' => 'Lunas'],
        'checked_in' => ['class' => 'status-checked', 'label' => 'Checked-in'],
        'cancelled' => ['class' => 'status-cancelled', 'label' => 'Dibatalkan'],
        default => ['class' => 'status-pending', 'label' => 'Menunggu Pembayaran'],
    };
@endphp

<main class="page-width order-page">
    <a class="back-link" href="{{ in_array(auth()->user()->role, ['admin', 'petugas']) ? route('orders.index') : route('orders.my') }}">
        <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Kembali
    </a>

    <div class="order-page-heading">
        <div>
            <span class="eyebrow">BUKTI TRANSAKSI</span>
            <h1>Detail pesanan</h1>
        </div>
        <x-ui.status-badge :status="$order->status" :label="$statusBadge['label']" />
    </div>

    <article class="digital-ticket">
        <div class="digital-ticket-top">
            <div class="ticket-brand">
                <span class="brand-symbol brand-symbol-light"><i></i><i></i><i></i></span>
                <strong>sound<span>pass</span></strong>
            </div>
            <div class="booking-code">
                <small>KODE BOOKING</small>
                <strong>{{ $order->booking_code }}</strong>
            </div>
        </div>

        <div class="digital-ticket-concert">
            <div class="ticket-cover-art {{ $art }}">
                <span>
                    @foreach(explode(' ', $markWords) as $line)
                        <i>{{ $line }}</i>
                    @endforeach
                </span>
            </div>
            <div class="digital-ticket-title">
                <span class="eyebrow eyebrow-light">LIVE EXPERIENCE · 2026</span>
                <h2>{{ $concert?->title ?? 'Konser SoundPass' }}</h2>
                <p>{{ $concert?->artist_lineup }}</p>
                <div class="ticket-event-meta">
                    <span>
                        <i data-lucide="calendar-days" style="width:15px;height:15px;"></i>
                        {{ $concert?->event_date?->format('d M Y') }}<br><small>{{ $concert?->event_date?->format('H:i') }} WIB</small>
                    </span>
                    <span>
                        <i data-lucide="map-pin" style="width:15px;height:15px;"></i>
                        {{ $concert?->venue }}
                    </span>
                </div>
            </div>
        </div>

        <div class="ticket-perforation"><span></span><span></span></div>

        <div class="digital-ticket-bottom">
            <div class="ticket-order-details">
                <div class="ticket-data-grid">
                    <div><small>PEMESAN</small><strong>{{ $order->user?->name }}</strong></div>
                    <div><small>METODE PEMBAYARAN</small><strong style="text-transform:uppercase;">{{ str_replace('_', ' ', $order->payment?->payment_method ?? '-') }}</strong></div>
                    <div><small>TANGGAL TRANSAKSI</small><strong>{{ $order->order_date->format('d M Y · H:i') }} WIB</strong></div>
                    <div><small>STATUS PEMBAYARAN</small><strong class="ticket-status-text">{{ $statusBadge['label'] }}</strong></div>
                </div>

                <div class="order-lines-table">
                    <div class="order-table-head"><span>KATEGORI TIKET</span><span>JUMLAH</span><span>HARGA</span></div>
                    @foreach($order->orderItems as $item)
                        <div class="order-table-row">
                            <span><strong>{{ $item->ticketCategory?->name }}</strong><small>{{ ucfirst($item->ticketCategory?->type ?? '') }}</small></span>
                            <span>{{ $item->quantity }} tiket</span>
                            <strong>Rp{{ number_format($item->subtotal, 0, ',', '.') }}</strong>
                        </div>
                    @endforeach
                </div>

                <div class="order-final-total">
                    <span>Total pembayaran <small>({{ $order->total_tickets }} tiket)</small></span>
                    <strong>Rp{{ number_format($order->total_price, 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="ticket-qr-block">
                <div class="qr-card">
                    <i data-lucide="qr-code" style="width:102px;height:102px;" stroke-width="1.25"></i>
                    <span>SCAN DI PINTU MASUK</span>
                </div>
                <small>Tiket elektronik<br>Tunjukkan kode ini saat masuk</small>
            </div>
        </div>
    </article>

    <div class="order-actions">
        @if($order->status === 'pending')
            <form action="{{ route('orders.confirm-payment', $order) }}" method="POST" style="margin:0;" onsubmit="return confirm('Konfirmasi pembayaran untuk pesanan ini?')">
                @csrf
                @method('PUT')
                <button type="submit" class="button-primary">
                    <i data-lucide="check" style="width:16px;height:16px;"></i> Konfirmasi pembayaran
                </button>
            </form>
            <form action="{{ route('orders.cancel', $order) }}" method="POST" style="margin:0;" onsubmit="return confirm('Batalkan pesanan ini?')">
                @csrf
                @method('PUT')
                <button type="submit" class="button-outline" style="color:#bd505b;border-color:#f8dfe1;">
                    <i data-lucide="ban" style="width:16px;height:16px;"></i> Batalkan pesanan
                </button>
            </form>
        @endif

        @if($order->status === 'paid' && in_array(auth()->user()->role, ['admin', 'petugas']))
            <form action="{{ route('orders.check-in', $order) }}" method="POST" style="margin:0;" onsubmit="return confirm('Proses check-in tiket ini?')">
                @csrf
                @method('PUT')
                <button type="submit" class="button-primary">
                    <i data-lucide="check" style="width:16px;height:16px;"></i> Proses Check-In
                </button>
            </form>
        @endif

        <button type="button" class="button-outline" onclick="window.print()">
            <i data-lucide="printer" style="width:16px;height:16px;"></i> Cetak tiket
        </button>
    </div>

    <div class="ticket-help">
        <i data-lucide="shield-check" style="width:16px;height:16px;"></i>
        <span><strong>Simpan tiket digitalmu.</strong> Pastikan nama pada tiket sesuai dengan identitas yang digunakan saat masuk.</span>
    </div>
</main>
@endsection
