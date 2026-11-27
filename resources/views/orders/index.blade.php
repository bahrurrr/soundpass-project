@extends('layouts.admin')

@section('title', 'Daftar Transaksi - SoundPass Staff')

@section('content')
<main class="page-width admin-page">
    <div class="admin-heading">
        <div>
            <span class="eyebrow"><span class="eyebrow-dot"></span> SOUNDPASS / TRANSAKSI</span>
            <h1>Daftar seluruh transaksi<span>.</span></h1>
            <p>Verifikasi pembayaran dan proses check-in tiket konser.</p>
        </div>
        <a href="{{ route('orders.report') }}" class="button-outline">
            <i data-lucide="file-text" style="width:16px;height:16px;"></i> Laporan API
        </a>
    </div>

    <section class="admin-table-card">
        <div class="admin-table-header">
            <div>
                <span class="eyebrow">PENGELOLAAN DATA</span>
                <h2>Aktivitas transaksi</h2>
            </div>
            <button type="button" class="button-outline button-small admin-export" onclick="window.print()">
                <i data-lucide="download" style="width:15px;height:15px;"></i> Export
            </button>
        </div>

        <form method="GET" action="{{ route('orders.index') }}" class="admin-toolbar">
            <div class="admin-tabs">
                <a href="{{ route('orders.index') }}" class="admin-tab {{ !request('status') ? 'active-admin-tab' : '' }}">Semua</a>
                <a href="{{ route('orders.index', ['status' => 'pending', 'search' => request('search')]) }}" class="admin-tab {{ request('status') === 'pending' ? 'active-admin-tab' : '' }}">Pending</a>
                <a href="{{ route('orders.index', ['status' => 'paid', 'search' => request('search')]) }}" class="admin-tab {{ request('status') === 'paid' ? 'active-admin-tab' : '' }}">Paid</a>
                <a href="{{ route('orders.index', ['status' => 'checked_in', 'search' => request('search')]) }}" class="admin-tab {{ request('status') === 'checked_in' ? 'active-admin-tab' : '' }}">Checked-in</a>
                <a href="{{ route('orders.index', ['status' => 'cancelled', 'search' => request('search')]) }}" class="admin-tab {{ request('status') === 'cancelled' ? 'active-admin-tab' : '' }}">Cancelled</a>
            </div>
            <label class="admin-search">
                <span class="sr-only">Cari transaksi</span>
                <input name="search" value="{{ request('search') }}" placeholder="Cari kode booking atau nama...">
            </label>
        </form>

        <div class="admin-table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>PEMESAN</th>
                        <th>ACARA</th>
                        <th>TANGGAL</th>
                        <th>TOTAL</th>
                        <th>STATUS</th>
                        <th><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        @php
                            $concert = $order->orderItems->first()?->ticketCategory?->concert;
                            $statusBadge = match($order->status) {
                                'paid' => ['class' => 'status-paid', 'label' => 'Lunas'],
                                'checked_in' => ['class' => 'status-checked', 'label' => 'Checked-in'],
                                'cancelled' => ['class' => 'status-cancelled', 'label' => 'Dibatalkan'],
                                default => ['class' => 'status-pending', 'label' => 'Pending'],
                            };
                        @endphp
                        <tr>
                            <td>
                                <div class="buyer-cell">
                                    <span class="buyer-avatar">{{ strtoupper(substr($order->user?->name ?? 'U', 0, 2)) }}</span>
                                    <span>
                                        <strong>{{ $order->user?->name }}</strong>
                                        <small>{{ $order->booking_code }}</small>
                                    </span>
                                </div>
                            </td>
                            <td>
                                <strong>{{ $concert?->title ?? '-' }}</strong>
                                <small>{{ $order->total_tickets }} tiket</small>
                            </td>
                            <td>{{ $order->order_date->format('d M Y') }}</td>
                            <td class="table-price">Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td><x-ui.status-badge :status="$order->status" :label="$statusBadge['label']" /></td>
                            <td>
                                <div class="action-cell">
                                    <a href="{{ route('orders.show', $order) }}" class="icon-action" title="Detail E-Tiket">
                                        <i data-lucide="eye" style="width:15px;height:15px;"></i>
                                    </a>
                                    @if($order->status === 'pending')
                                        <form action="{{ route('orders.confirm-payment', $order) }}" method="POST" style="margin:0;" onsubmit="return confirm('Konfirmasi pembayaran untuk pesanan ini?')">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="icon-action" title="Verifikasi Bayar" style="color:#298259;">
                                                <i data-lucide="check" style="width:15px;height:15px;"></i>
                                            </button>
                                        </form>
                                    @endif
                                    @if($order->status === 'paid')
                                        <form action="{{ route('orders.check-in', $order) }}" method="POST" style="margin:0;" onsubmit="return confirm('Proses check-in tiket ini?')">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="icon-action" title="Proses Check-In" style="color:#5b51d8;">
                                                <i data-lucide="ticket" style="width:15px;height:15px;"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;padding:32px;color:#888794;">Belum ada data transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div class="sp-pagination">
        {{ $orders->links() }}
    </div>
</main>
@endsection
