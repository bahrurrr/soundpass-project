@props(['concert', 'index' => 0])
@php
    $artStyles = ['art-senja', 'art-afterglow', 'art-rasi'];
    $art = $artStyles[$index % 3];
    $minPrice = $concert->ticketCategories->min('price');
    $markWords = strtoupper(\Illuminate\Support\Str::words($concert->title, 2, ''));
@endphp
<article class="concert-card">
    <a href="{{ route('concerts.show', $concert) }}" class="poster-art {{ $art }}">
        <span class="poster-halo"></span>
        <span class="poster-no">SOUND PASS <i>{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</i></span>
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
            <x-ui.status-badge :status="$concert->status" />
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
                <strong>{{ $minPrice ? 'Rp'.number_format($minPrice, 0, ',', '.') : 'Belum tersedia' }}</strong>
            </div>
            <a href="{{ route('concerts.show', $concert) }}" class="button-primary button-small">
                Beli tiket <i data-lucide="arrow-up-right" style="width:15px;height:15px;"></i>
            </a>
        </div>
    </div>
</article>
