@extends('layouts.admin')

@section('title', 'Tambah Konser - SoundPass Admin')

@section('content')
<main class="page-width simple-page" style="max-width:740px;">
    <a class="back-link" href="{{ route('concerts.index') }}">
        <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Kembali ke daftar konser
    </a>

    <section class="content-card">
        <span class="eyebrow">MANAJEMEN KONSER</span>
        <h1 style="margin:8px 0 20px;font-size:24px;">Buat konser baru</h1>

        <form action="{{ route('concerts.store') }}" method="POST" style="display:grid;gap:16px;">
            @csrf
            <div>
                <label class="sp-label">Judul Konser</label>
                <input type="text" name="title" value="{{ old('title') }}" required class="sp-input">
            </div>
            <div>
                <label class="sp-label">Artist Lineup</label>
                <input type="text" name="artist_lineup" value="{{ old('artist_lineup') }}" required class="sp-input">
            </div>
            <div>
                <label class="sp-label">Venue</label>
                <input type="text" name="venue" value="{{ old('venue') }}" required class="sp-input">
            </div>
            <div>
                <label class="sp-label">Tanggal &amp; Waktu Acara</label>
                <input type="datetime-local" name="event_date" value="{{ old('event_date') }}" required class="sp-input">
            </div>
            <div>
                <label class="sp-label">Status</label>
                <select name="status" required class="sp-select">
                    <option value="upcoming">Upcoming</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
            <div>
                <label class="sp-label">Deskripsi</label>
                <textarea name="description" rows="4" required class="sp-textarea">{{ old('description') }}</textarea>
            </div>
            <div style="display:flex;gap:10px;margin-top:8px;">
                <button type="submit" class="button-primary">Simpan Konser</button>
                <a href="{{ route('concerts.index') }}" class="button-outline">Batal</a>
            </div>
        </form>
    </section>
</main>
@endsection
