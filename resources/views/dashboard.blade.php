@if(in_array(auth()->user()->role, ['admin', 'petugas']))
    @include('dashboard-staff')
@else
    @extends('layouts.app')

    @section('title', 'SoundPass — Temukan & Beli Tiket Konser')

    @section('content')
    <x-catalog.hero :greeting="auth()->user()->name" />

    <section class="catalog-section">
        <div class="section-topline">
            <div>
                <div class="eyebrow"><span class="eyebrow-dot"></span> PILIHAN KONSER</div>
                <h2>Siap nonton <span>konser berikutnya?</span></h2>
                <p class="section-subtitle">Pilih konser di bawah ini untuk langsung memesan tiket.</p>
            </div>
            <a class="text-link" href="{{ route('concerts.index') }}">Lihat semua konser <i data-lucide="arrow-up-right" style="width:15px;height:15px;"></i></a>
        </div>

        <div class="concert-grid" style="margin-top:24px;">
            @foreach($upcomingConcerts as $index => $concert)
                <x-catalog.concert-card :concert="$concert" :index="$index" />
            @endforeach
        </div>
    </section>

    <x-catalog.trust-strip />
    @endsection
@endif
