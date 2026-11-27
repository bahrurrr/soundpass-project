@extends(auth()->check() && in_array(auth()->user()->role, ['admin', 'petugas']) ? 'layouts.admin' : 'layouts.app')

@section('title', 'Katalog Konser - SoundPass')

@section('content')
@if(!auth()->check() || auth()->user()->role === 'user')
<section class="hero-shell">
    <div class="hero-photo"></div>
    <div class="hero-gradient"></div>
    <div class="hero-content">
        <div class="eyebrow eyebrow-light"><span class="eyebrow-dot"></span> MUSIM KONSER 2026</div>
        <h1>Musik yang kamu suka.<br><span>Momen yang kamu ingat.</span></h1>
        <p>Temukan panggung berikutnya. Tiket resmi, pengalaman tanpa ribet.</p>
        <form class="hero-search" method="GET" action="{{ route('concerts.index') }}" role="search">
            <i data-lucide="search" style="width:19px;height:19px;"></i>
            <label class="sr-only" for="concert-search">Cari konser atau artis</label>
            <input id="concert-search" name="search" value="{{ request('search') }}" placeholder="Cari konser, artis, atau venue...">
            <button type="submit">Cari konser</button>
        </form>
        <div class="hero-footnote">
            <i data-lucide="sparkles" style="width:14px;height:14px;"></i> Pengalaman konser dimulai di sini
        </div>
    </div>
    <div class="hero-stamp" aria-hidden="true"><span>LIVE</span><strong>26</strong></div>
    <div class="hero-edge"><span>FIND YOUR NEXT SOUND</span><span>SOUNDPASS</span></div>
</section>
@endif

<section class="catalog-section" @if(auth()->check() && in_array(auth()->user()->role, ['admin', 'petugas'])) style="padding-top:36px;" @endif>
    <div class="section-topline">
        <div>
            <div class="eyebrow"><span class="eyebrow-dot"></span> PILIHAN MINGGU INI</div>
            <h2>Panggung berikutnya <span>menunggumu.</span></h2>
            <p class="section-subtitle">Momen live yang sayang untuk dilewatkan.</p>
        </div>
        @auth
            @if(auth()->user()->role === 'admin')
                <a class="button-primary" href="{{ route('concerts.create') }}">
                    <i data-lucide="plus" style="width:16px;height:16px;"></i> Buat Konser
                </a>
            @endif
        @endauth
    </div>

    <div class="filter-row">
        <a href="{{ route('concerts.index') }}" class="filter-chip {{ !request('status') ? 'filter-active' : '' }}">Semua</a>
        <a href="{{ route('concerts.index', ['status' => 'upcoming', 'search' => request('search')]) }}" class="filter-chip {{ request('status') === 'upcoming' ? 'filter-active' : '' }}">Upcoming</a>
        <a href="{{ route('concerts.index', ['status' => 'completed', 'search' => request('search')]) }}" class="filter-chip {{ request('status') === 'completed' ? 'filter-active' : '' }}">Completed</a>
        <a href="{{ route('concerts.index', ['status' => 'cancelled', 'search' => request('search')]) }}" class="filter-chip {{ request('status') === 'cancelled' ? 'filter-active' : '' }}">Cancelled</a>
        <span class="event-count">{{ $concerts->total() }} konser tersedia</span>
    </div>

    @if($concerts->count())
        @php $artStyles = ['art-senja', 'art-afterglow', 'art-rasi']; @endphp
        <div class="concert-grid" id="concert-list">
            @foreach($concerts as $index => $concert)
                @php
                    $art = $artStyles[$index % 3];
                    $minPrice = $concert->ticketCategories->min('price');
                    $markWords = strtoupper(\Illuminate\Support\Str::words($concert->title, 2, ''));
                @endphp
                <article class="concert-card">
                    <a href="{{ route('concerts.show', $concert) }}" class="poster-art {{ $art }}">
                        <span class="poster-halo"></span>
                        <span class="poster-no">SOUND PASS <i>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</i></span>
                        <span class="poster-wordmark">
                            @foreach(explode(' ', $markWords) as $line)
                                <span>{{ $line }}</span>
                            @endforeach
                        </span>
                        <span class="poster-lineup">{{ \Illuminate\Support\Str::limit($concert->artist_lineup, 34) }}</span>
                        <span class="poster-date">{{ strtoupper($concert->event_date->format('d M Y')) }}</span>
                        <span class="poster-grain"></span>
                    </a>
                    <div class="concert-card-body">
                        <div class="card-meta-row">
                            <span class="status-badge status-{{ $concert->status === 'upcoming' ? 'upcoming' : ($concert->status === 'cancelled' ? 'cancelled' : 'checked') }}">
                                <span></span>{{ ucfirst($concert->status) }}
                            </span>
                            <span class="genre-label">LIVE CONCERT</span>
                        </div>
                        <a href="{{ route('concerts.show', $concert) }}" class="concert-title-button">
                            <h3>{{ $concert->title }}</h3>
                            <i data-lucide="arrow-down-right" style="width:18px;height:18px;"></i>
                        </a>
                        <p class="concert-lineup">{{ $concert->artist_lineup }}</p>
                        <div class="concert-details">
                            <span><i data-lucide="calendar-days" style="width:15px;height:15px;"></i> {{ $concert->event_date->format('d M Y · H:i') }} WIB</span>
                            <span><i data-lucide="map-pin" style="width:15px;height:15px;"></i> {{ $concert->venue }}</span>
                        </div>
                        <div class="concert-card-footer">
                            <div>
                                <span class="price-caption">Mulai dari</span>
                                <strong>{{ $minPrice ? 'Rp'.number_format($minPrice, 0, ',', '.') : 'Belum tersedia' }}</strong>
                            </div>
                            <a href="{{ route('concerts.show', $concert) }}" class="button-primary button-small">
                                Beli tiket <i data-lucide="arrow-up-right" style="width:15px;height:15px;"></i>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="sp-pagination">
            {{ $concerts->links() }}
        </div>
    @else
        <div class="empty-state">
            <i data-lucide="search" style="width:24px;height:24px;"></i>
            <h3>Belum ada konser yang cocok</h3>
            <p>Coba kata kunci atau status lainnya.</p>
        </div>
    @endif
</section>

<section class="trust-strip">
    <div><span class="trust-icon">01</span><span><strong>Tiket 100% resmi</strong><small>Transaksi aman, tanpa perantara</small></span></div>
    <div><span class="trust-icon">02</span><span><strong>Checkout cepat</strong><small>Pesan tiket dalam hitungan menit</small></span></div>
    <div><span class="trust-icon">03</span><span><strong>Bantuan kapan saja</strong><small>Tim kami siap menemani</small></span></div>
</section>
@endsection
