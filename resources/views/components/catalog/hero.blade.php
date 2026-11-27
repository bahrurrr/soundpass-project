@props(['greeting' => null])
<section class="hero-shell">
    <div class="hero-photo"></div>
    <div class="hero-gradient"></div>
    <div class="hero-content">
        <div class="eyebrow eyebrow-light"><span class="eyebrow-dot"></span> {{ $greeting ? 'HALO, '.strtoupper($greeting) : 'MUSIM KONSER 2026' }}</div>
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
