@extends('layouts.admin')

@section('title', 'Tambah Kategori Tiket - SoundPass Admin')

@section('content')
<main class="page-width simple-page" style="max-width:640px;">
    <a class="back-link" href="{{ route('ticket-categories.index') }}">
        <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Kembali ke kategori tiket
    </a>

    <section class="content-card">
        <span class="eyebrow">KATEGORI TIKET</span>
        <h1 style="margin:8px 0 20px;font-size:24px;">Tambah kategori tiket</h1>

        <form action="{{ route('ticket-categories.store') }}" method="POST" style="display:grid;gap:16px;">
            @csrf
            <div>
                <label class="sp-label">Konser</label>
                <select name="concert_id" required class="sp-select">
                    @foreach($concerts as $concert)
                        <option value="{{ $concert->id }}">{{ $concert->title }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="sp-label">Nama Kategori</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="sp-input">
            </div>
            <div>
                <label class="sp-label">Tipe</label>
                <select name="type" required class="sp-select">
                    <option value="standing">Standing</option>
                    <option value="seating">Seating</option>
                </select>
            </div>
            <div>
                <label class="sp-label">Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price') }}" min="0" required class="sp-input">
            </div>
            <div>
                <label class="sp-label">Kuota</label>
                <input type="number" name="quota" value="{{ old('quota') }}" min="0" required class="sp-input">
            </div>
            <div style="display:flex;gap:10px;margin-top:8px;">
                <button type="submit" class="button-primary">Simpan</button>
                <a href="{{ route('ticket-categories.index') }}" class="button-outline">Batal</a>
            </div>
        </form>
    </section>
</main>
@endsection
