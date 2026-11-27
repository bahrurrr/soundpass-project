@if(in_array(auth()->user()->role, ['admin', 'petugas']))
    @include('dashboard-staff')
@else
    @extends('layouts.app')

    @section('title', 'SoundPass — Temukan & Beli Tiket Konser')

    @section('content')
    <section class="hero-shell">
        <div class="hero-photo"></div>
        <div class="hero-gradient"></div>
        <div class="hero-content">
            <div class="eyebrow eyebrow-light"><span class="eyebrow-dot"></span> HALO, {{ strtoupper(auth()->user()->name) }}</div>
            <h1>Musik yang kamu suka.<br><span>Momen yang kamu ingat.</span></h1>
            <p>Temukan panggung berikutnya. Tiket resmi, pengalaman tanpa ribet.</p>
            <form class="hero-search" method="GET" action="{{ route('concerts.index') }}" role="search">
                <i data-lucide="search" style="width:19px;height:19px;"></i>
                <label class="sr-only" for="concert-search">Cari konser atau artis</label>
                <input id="concert-search" name="search" placeholder="Cari konser, artis, atau venue...">
                <button type="submit">Cari konser</button>
            </form>
            <div class="hero-footnote">
                <i data-lucide="sparkles" style="width:14px;height:14px;"></i> Pengalaman konser dimulai di sini
            </div>
        </div>
        <div class="hero-stamp" aria-hidden="true"><span>LIVE</span><strong>26</strong></div>
        <div class="hero-edge"><span>FIND YOUR NEXT SOUND</span><span>SOUNDPASS</span></div>
    </section>

    <section class="catalog-section">
        <div class="section-topline">
            <div>
                <div class="eyebrow"><span class="eyebrow-dot"></span> PILIHAN KONSER</div>
                <h2>Siap nonton <span>konser berikutnya?</span></h2>
                <p class="section-subtitle">Pilih konser di bawah ini untuk langsung memesan tiket.</p>
            </div>
            <a class="text-link" href="{{ route('concerts.index') }}">Lihat semua konser <i data-lucide="arrow-up-right" style="width:15px;height:15px;"></i></a>
        </div>

        @php $artStyles = ['art-senja', 'art-afterglow', 'art-rasi']; @endphp
        <div class="concert-grid" style="margin-top:24px;">
            @foreach($upcomingConcerts as $index => $concert)
                @php
                    $art = $artStyles[$index % 3];
                    $minPrice = $concert->ticketCategories->min('price');
                    $markWords = strtoupper(\Illuminate\Support\Str::words($concert->title, 2, ''));
                @endphp
                <article class="concert-card">
                    <a href="{{ route('concerts.show', $concert) }}" class="poster-art {{ $art }}">
                        <span class="poster-halo"></span>
                        <span class="poster-no">SOUND PASS <i>0{{ $index + 1 }}</i></span>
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
                            <span class="status-badge status-upcoming"><span></span>Upcoming</span>
                            <span class="genre-label">{{ $concert->ticketCategories->count() }} KATEGORI</span>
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
                                <strong>{{ $minPrice ? 'Rp'.number_format($minPrice, 0, ',', '.') : '-' }}</strong>
                            </div>
                            <a href="{{ route('concerts.show', $concert) }}" class="button-primary button-small">
                                Beli tiket <i data-lucide="arrow-up-right" style="width:15px;height:15px;"></i>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="trust-strip">
        <div><span class="trust-icon">01</span><span><strong>Tiket 100% resmi</strong><small>Transaksi aman, tanpa perantara</small></span></div>
        <div><span class="trust-icon">02</span><span><strong>Checkout cepat</strong><small>Pesan tiket dalam hitungan menit</small></span></div>
        <div><span class="trust-icon">03</span><span><strong>Bantuan kapan saja</strong><small>Tim kami siap menemani</small></span></div>
    </section>
    @endsection
@endif
