@extends(in_array(auth()->user()->role, ['admin', 'petugas']) ? 'layouts.admin' : 'layouts.app')

@section('title', 'Profil Saya - SoundPass')

@section('content')
<main class="page-width simple-page" style="max-width:720px;display:grid;gap:24px;">
    <section class="content-card">
        <span class="eyebrow">PENGATURAN AKUN</span>
        <h1 style="margin:8px 0 20px;font-size:24px;">Informasi Profil</h1>

        <form action="{{ route('profile.update') }}" method="POST" style="display:grid;gap:16px;">
            @csrf
            @method('PUT')
            <div>
                <label class="sp-label">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="sp-input">
            </div>
            <div>
                <label class="sp-label">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="sp-input">
            </div>
            <div>
                <button type="submit" class="button-primary">Simpan Profil</button>
            </div>
        </form>
    </section>

    <section class="content-card">
        <span class="eyebrow">KEAMANAN</span>
        <h2 style="margin:8px 0 20px;font-size:20px;">Ubah Password</h2>

        <form action="{{ route('profile.password') }}" method="POST" style="display:grid;gap:16px;">
            @csrf
            @method('PUT')
            <div>
                <label class="sp-label">Password Saat Ini</label>
                <input type="password" name="current_password" required class="sp-input">
            </div>
            <div>
                <label class="sp-label">Password Baru</label>
                <input type="password" name="password" required class="sp-input">
            </div>
            <div>
                <label class="sp-label">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" required class="sp-input">
            </div>
            <div>
                <button type="submit" class="button-primary">Ubah Password</button>
            </div>
        </form>
    </section>
</main>
@endsection
