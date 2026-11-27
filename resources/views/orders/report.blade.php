@extends('layouts.admin')

@section('title', 'Laporan Transaksi API - SoundPass')

@section('content')
<main class="page-width admin-page">
    <div class="admin-heading">
        <div>
            <span class="eyebrow"><span class="eyebrow-dot"></span> INTERNAL REST API / PORT 8011</span>
            <h1>Laporan transaksi<span>.</span></h1>
            <p>Data diambil langsung dari <code>{{ config('services.internal_api.base_url') }}/api/orders</code>
                @if($apiOffline)
                    <span style="color:#bd505b;font-weight:700;"> — Server API port 8011 tidak dapat dihubungi.</span>
                @endif
            </p>
        </div>
        <a href="{{ route('orders.index') }}" class="button-outline">
            <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Kembali ke Transaksi
        </a>
    </div>

    <section class="admin-table-card">
        <div class="admin-table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>KODE BOOKING</th>
                        <th>PEMBELI</th>
                        <th>KONSER</th>
                        <th>TIKET</th>
                        <th>TOTAL</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><strong>{{ $order['booking_code'] ?? '-' }}</strong></td>
                            <td>{{ $order['user']['name'] ?? '-' }}</td>
                            <td>{{ $order['concert']['title'] ?? '-' }}</td>
                            <td>{{ $order['total_tickets'] ?? 0 }} tiket</td>
                            <td class="table-price">Rp{{ number_format($order['total_price'] ?? 0, 0, ',', '.') }}</td>
                            <td><span class="status-badge status-upcoming"><span></span>{{ strtoupper($order['status'] ?? '-') }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;padding:32px;color:#888794;">Tidak ada data dari API internal.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($meta && ($meta['last_page'] ?? 1) > 1)
            <div class="table-footer">
                <span>Halaman {{ $meta['current_page'] }} dari {{ $meta['last_page'] }} (Total {{ $meta['total'] }} data)</span>
                <div style="display:flex;gap:8px;">
                    @if($meta['current_page'] > 1)
                        <a href="{{ route('orders.report', ['page' => $meta['current_page'] - 1]) }}" class="button-outline button-small">&larr; Prev</a>
                    @endif
                    @if($meta['current_page'] < $meta['last_page'])
                        <a href="{{ route('orders.report', ['page' => $meta['current_page'] + 1]) }}" class="button-outline button-small">Next &rarr;</a>
                    @endif
                </div>
            </div>
        @endif
    </section>
</main>
@endsection
