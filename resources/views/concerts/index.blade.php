@extends(auth()->check() && in_array(auth()->user()->role, ['admin', 'petugas']) ? 'layouts.admin' : 'layouts.app')

@section('title', 'Katalog Konser - SoundPass')

@section('content')
@if(!auth()->check() || auth()->user()->role === 'user')
<x-catalog.hero />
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
        <div class="concert-grid" id="concert-list">
            @foreach($concerts as $index => $concert)
                <x-catalog.concert-card :concert="$concert" :index="$index" />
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

<x-catalog.trust-strip />
@endsection
