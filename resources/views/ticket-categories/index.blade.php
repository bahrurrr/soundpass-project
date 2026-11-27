@extends('layouts.admin')

@section('title', 'Kategori Tiket - SoundPass Admin')

@section('content')
<main class="page-width admin-page">
    <div class="admin-heading">
        <div>
            <span class="eyebrow"><span class="eyebrow-dot"></span> SOUNDPASS / KATEGORI TIKET</span>
            <h1>Kelola kategori tiket<span>.</span></h1>
            <p>Atur harga dan kuota tiket untuk setiap konser.</p>
        </div>
        <a href="{{ route('ticket-categories.create') }}" class="button-primary admin-add-button">
            <i data-lucide="plus" style="width:16px;height:16px;"></i> Tambah Kategori
        </a>
    </div>

    <section class="admin-table-card">
        <div class="admin-table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>KONSER</th>
                        <th>KATEGORI</th>
                        <th>TIPE</th>
                        <th>HARGA</th>
                        <th>KUOTA</th>
                        <th><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td><strong>{{ $category->concert?->title }}</strong></td>
                            <td>{{ $category->name }}</td>
                            <td><span class="status-badge status-checked"><span></span>{{ ucfirst($category->type) }}</span></td>
                            <td class="table-price">Rp{{ number_format($category->price, 0, ',', '.') }}</td>
                            <td>{{ $category->quota }} tiket</td>
                            <td>
                                <div class="action-cell">
                                    <a href="{{ route('ticket-categories.edit', $category) }}" class="icon-action" title="Edit">
                                        <i data-lucide="pencil" style="width:15px;height:15px;"></i>
                                    </a>
                                    <form action="{{ route('ticket-categories.destroy', $category) }}" method="POST" style="margin:0;" onsubmit="return confirm('Hapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="icon-action" title="Hapus" style="color:#bd505b;">
                                            <i data-lucide="trash-2" style="width:15px;height:15px;"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;padding:32px;color:#888794;">Belum ada kategori tiket.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div class="sp-pagination">
        {{ $categories->links() }}
    </div>
</main>
@endsection
