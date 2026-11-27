@extends(auth()->check() && in_array(auth()->user()->role, ['admin', 'petugas']) ? 'layouts.admin' : 'layouts.app')

@section('title', $concert->title . ' - SoundPass')

@section('content')
@php
    $artStyles = ['art-senja', 'art-afterglow', 'art-rasi'];
    $art = $artStyles[$concert->id % 3];
    $markWords = strtoupper(\Illuminate\Support\Str::words($concert->title, 2, ''));
@endphp

<main class="detail-page page-width">
    <a class="back-link" href="{{ route('concerts.index') }}">
        <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Kembali ke konser
    </a>

    <form action="{{ route('orders.store') }}" method="POST" id="checkout-form">
        @csrf
        <input type="hidden" name="concert_id" value="{{ $concert->id }}">

        <div class="detail-layout">
            <div class="detail-main-column">
                <section class="detail-event-card">
                    <div class="detail-art {{ $art }}">
                        <span class="detail-art-label">SOUND<span>PASS</span> <i>LIVE 2026</i></span>
                        <span class="detail-art-title">
                            @foreach(explode(' ', $markWords) as $line)
                                <span>{{ $line }}</span>
                            @endforeach
                        </span>
                        <span class="detail-art-foot">{{ strtoupper($concert->status) }}</span>
                    </div>
                    <div class="detail-event-info">
                        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;">
                            <span class="status-badge status-upcoming"><span></span>Tiket tersedia</span>
                            @auth
                                @if(auth()->user()->role === 'admin')
                                    <a href="{{ route('concerts.edit', $concert) }}" class="button-outline button-small">Edit Konser</a>
                                @endif
                            @endauth
                        </div>
                        <h1>{{ $concert->title }}</h1>
                        <p class="detail-lineup">{{ $concert->artist_lineup }}</p>
                        <div class="detail-meta-grid">
                            <span>
                                <i data-lucide="calendar-days" style="width:17px;height:17px;"></i>
                                <span><small>TANGGAL &amp; WAKTU</small><strong>{{ $concert->event_date->format('d M Y, H:i') }} WIB</strong></span>
                            </span>
                            <span>
                                <i data-lucide="map-pin" style="width:17px;height:17px;"></i>
                                <span><small>LOKASI</small><strong>{{ $concert->venue }}</strong></span>
                            </span>
                        </div>
                        <p class="detail-description">{{ $concert->description }}</p>
                    </div>
                </section>

                <section class="content-card ticket-picker">
                    <div class="card-heading">
                        <div>
                            <span class="eyebrow">01 / PILIH KATEGORI</span>
                            <h2>Pilih tiketmu</h2>
                        </div>
                        <span class="limit-pill"><i data-lucide="ticket" style="width:14px;height:14px;"></i> Maks. 5 tiket</span>
                    </div>

                    <div class="tier-list">
                        @forelse($concert->ticketCategories as $index => $category)
                            <div class="tier-row" id="tier-row-{{ $category->id }}">
                                <div class="tier-icon tier-icon-{{ $index % 3 }}">
                                    <i data-lucide="ticket" style="width:19px;height:19px;"></i>
                                </div>
                                <div class="tier-name">
                                    <strong>{{ $category->name }}</strong>
                                    <span>{{ ucfirst($category->type) }} &middot; Sisa kuota {{ $category->quota }}</span>
                                </div>
                                <strong class="tier-price">Rp{{ number_format($category->price, 0, ',', '.') }}</strong>
                                <div class="stepper">
                                    <button type="button" onclick="adjustQty({{ $category->id }}, -1, {{ $category->quota }})" aria-label="Kurangi {{ $category->name }}">
                                        <i data-lucide="minus" style="width:14px;height:14px;"></i>
                                    </button>
                                    <span id="qty-display-{{ $category->id }}">{{ old('quantities.'.$category->id, 0) }}</span>
                                    <input type="hidden" name="quantities[{{ $category->id }}]" id="qty-input-{{ $category->id }}" value="{{ old('quantities.'.$category->id, 0) }}" data-name="{{ $category->name }}" data-price="{{ $category->price }}" class="qty-input">
                                    <button type="button" onclick="adjustQty({{ $category->id }}, 1, {{ $category->quota }})" @disabled($category->quota < 1) aria-label="Tambah {{ $category->name }}">
                                        <i data-lucide="plus" style="width:15px;height:15px;"></i>
                                    </button>
                                </div>
                            </div>
                        @empty
                            <p style="color:#888794;font-size:13px;">Belum ada kategori tiket untuk konser ini.</p>
                        @endforelse
                    </div>

                    <div class="limit-notice" id="limit-notice" style="display:none;">
                        <span class="limit-notice-icon"><i data-lucide="check" style="width:14px;height:14px;"></i></span>
                        Maksimal 5 tiket per transaksi. Pilihanmu sudah mencapai batas.
                    </div>
                </section>

                <section class="content-card payment-card">
                    <div class="card-heading">
                        <div>
                            <span class="eyebrow">02 / PEMBAYARAN</span>
                            <h2>Pilih metode pembayaran</h2>
                        </div>
                        <i data-lucide="shield-check" class="payment-shield" style="width:21px;height:21px;"></i>
                    </div>
                    <div class="payment-options">
                        @foreach([
                            ['val' => 'qris', 'name' => 'QRIS', 'detail' => 'Scan dari semua aplikasi', 'mark' => 'QR'],
                            ['val' => 'bank_transfer', 'name' => 'Transfer Bank', 'detail' => 'Virtual account otomatis', 'mark' => 'VA'],
                            ['val' => 'ewallet', 'name' => 'E-Wallet', 'detail' => 'GoPay, OVO, DANA', 'mark' => 'e'],
                        ] as $idx => $opt)
                            <label class="payment-option {{ $idx === 0 ? 'payment-selected' : '' }}" onclick="selectPayment(this)">
                                <input type="radio" name="payment_method" value="{{ $opt['val'] }}" {{ $idx === 0 ? 'checked' : '' }}>
                                <span class="payment-mark">{{ $opt['mark'] }}</span>
                                <span class="payment-copy">
                                    <strong>{{ $opt['name'] }}</strong>
                                    <small>{{ $opt['detail'] }}</small>
                                </span>
                                <span class="radio-custom"></span>
                            </label>
                        @endforeach
                    </div>
                </section>
            </div>

            <aside class="summary-card">
                <div class="summary-top">
                    <div class="eyebrow">RINGKASAN PESANAN</div>
                    <span class="summary-number">01</span>
                </div>
                <h2>Hampir jadi.</h2>
                <p class="summary-intro">Cek pesananmu sebelum lanjut.</p>
                <div class="summary-event">
                    <span class="summary-event-icon"><i data-lucide="calendar-days" style="width:16px;height:16px;"></i></span>
                    <span><strong>{{ $concert->title }}</strong><small>{{ $concert->event_date->format('d M Y · H:i') }} WIB</small></span>
                </div>

                <div class="summary-lines" id="summary-lines">
                    <p class="summary-empty">Pilih kategori tiket untuk melihat rincian.</p>
                </div>

                <div class="summary-quantity">
                    <span>Total tiket</span>
                    <strong><span id="summary-total-count">0</span><small> / 5</small></strong>
                </div>
                <div class="summary-total">
                    <span>Total pembayaran</span>
                    <strong id="summary-total-price">Rp0</strong>
                </div>

                @auth
                    <button type="submit" class="button-primary checkout-button" id="checkout-btn" disabled>
                        Checkout sekarang <i data-lucide="arrow-right" style="width:17px;height:17px;"></i>
                    </button>
                @else
                    <a href="{{ route('login') }}" class="button-primary checkout-button">
                        Masuk untuk Checkout <i data-lucide="arrow-right" style="width:17px;height:17px;"></i>
                    </a>
                @endauth

                <div class="summary-secure"><i data-lucide="shield-check" style="width:14px;height:14px;"></i> Pembayaran aman &amp; terenkripsi</div>
                <div class="summary-timer"><i data-lucide="clock-3" style="width:14px;height:14px;"></i> Harga tiket terjamin saat checkout</div>
            </aside>
        </div>
    </form>
</main>

<script>
function getAllQtyInputs() {
    return Array.from(document.querySelectorAll('.qty-input'));
}

function adjustQty(id, delta, maxStock) {
    const input = document.getElementById('qty-input-' + id);
    const current = parseInt(input.value || '0', 10);
    const totalAll = getAllQtyInputs().reduce((s, el) => s + parseInt(el.value || '0', 10), 0);

    if (delta > 0 && totalAll >= 5) return;
    const next = Math.max(0, Math.min(maxStock, current + delta));
    input.value = next;
    document.getElementById('qty-display-' + id).textContent = next;

    const row = document.getElementById('tier-row-' + id);
    if (next > 0) row.classList.add('tier-selected');
    else row.classList.remove('tier-selected');

    updateSummary();
}

function updateSummary() {
    const inputs = getAllQtyInputs();
    let totalCount = 0;
    let totalPrice = 0;
    let html = '';

    inputs.forEach(el => {
        const qty = parseInt(el.value || '0', 10);
        if (qty > 0) {
            const price = parseInt(el.dataset.price, 10);
            const sub = qty * price;
            totalCount += qty;
            totalPrice += sub;
            html += `<div class="summary-line"><span>${el.dataset.name} <small>× ${qty}</small></span><strong>Rp${sub.toLocaleString('id-ID')}</strong></div>`;
        }
    });

    document.getElementById('summary-lines').innerHTML = html || '<p class="summary-empty">Pilih kategori tiket untuk melihat rincian.</p>';
    document.getElementById('summary-total-count').textContent = totalCount;
    document.getElementById('summary-total-price').textContent = 'Rp' + totalPrice.toLocaleString('id-ID');
    document.getElementById('limit-notice').style.display = totalCount >= 5 ? 'flex' : 'none';

    const btn = document.getElementById('checkout-btn');
    if (btn) btn.disabled = totalCount === 0;
}

function selectPayment(label) {
    document.querySelectorAll('.payment-option').forEach(el => el.classList.remove('payment-selected'));
    label.classList.add('payment-selected');
}

updateSummary();
</script>
@endsection
