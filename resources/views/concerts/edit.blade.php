@extends('layouts.admin')

@section('title', 'Edit Konser - SoundPass Admin')

@section('content')
<main class="page-width simple-page" style="max-width:740px;">
    <a class="back-link" href="{{ route('concerts.show', $concert) }}">
        <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Kembali ke detail konser
    </a>

    <section class="content-card">
        <span class="eyebrow">MANAJEMEN KONSER</span>
        <h1 style="margin:8px 0 20px;font-size:24px;">Edit konser</h1>

        <form action="{{ route('concerts.update', $concert) }}" method="POST" style="display:grid;gap:16px;">
            @csrf
            @method('PUT')
            <div>
                <label class="sp-label">Judul Konser</label>
                <input type="text" name="title" value="{{ old('title', $concert->title) }}" required class="sp-input">
            </div>
            <div>
                <label class="sp-label">Artist Lineup</label>
                <input type="text" name="artist_lineup" value="{{ old('artist_lineup', $concert->artist_lineup) }}" required class="sp-input">
            </div>
            <div>
                <label class="sp-label">Venue</label>
                <input type="text" name="venue" value="{{ old('venue', $concert->venue) }}" required class="sp-input">
            </div>
            <div>
                <label class="sp-label">Tanggal &amp; Waktu Acara</label>
                <input type="datetime-local" name="event_date" value="{{ old('event_date', $concert->event_date->format('Y-m-d\TH:i')) }}" required class="sp-input">
            </div>
            <div>
                <label class="sp-label">Status</label>
                <select name="status" required class="sp-select">
                    <option value="upcoming" @selected(old('status', $concert->status) === 'upcoming')>Upcoming</option>
                    <option value="completed" @selected(old('status', $concert->status) === 'completed')>Completed</option>
                    <option value="cancelled" @selected(old('status', $concert->status) === 'cancelled')>Cancelled</option>
                </select>
            </div>
            <div>
                <label class="sp-label">Deskripsi</label>
                <textarea name="description" rows="4" required class="sp-textarea">{{ old('description', $concert->description) }}</textarea>
            </div>
            <div style="display:flex;gap:10px;margin-top:8px;">
                <button type="submit" class="button-primary">Perbarui Konser</button>
                <a href="{{ route('concerts.show', $concert) }}" class="button-outline">Batal</a>
            </div>
        </form>
    </section>
</main>
@endsection
