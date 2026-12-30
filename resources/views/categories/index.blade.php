@extends('layouts.app')

@section('title', 'Kategori Buku')

@section('content')
<style>
    .cat-form-panel {
        padding: 20px 22px;
        margin-bottom: 24px;
    }
    .cat-form-grid {
        display: grid;
        grid-template-columns: minmax(200px, 1fr) minmax(240px, 1.4fr) auto;
        gap: 12px;
        align-items: end;
    }
    .cat-field label {
        display: block;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--muted);
        margin-bottom: 6px;
    }
    .cat-field input {
        width: 100%;
        padding: 10px 13px;
        border-radius: 8px;
        border: 1px solid var(--line);
        background: var(--bg);
        color: var(--ink);
        font-family: inherit;
        font-size: 14px;
    }
    .cat-field input:focus {
        outline: none;
        border-color: var(--accent-deep);
        box-shadow: 0 0 0 3px rgba(118, 159, 205, 0.25);
        background: var(--panel);
    }
    .cat-count-pill {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 999px;
        background: var(--ice);
        color: var(--ink);
        font-size: 12px;
        font-weight: 700;
    }
    .btn-danger-soft {
        padding: 7px 13px;
        border-radius: 8px;
        border: 1px solid var(--line);
        background: var(--bg);
        color: var(--ink);
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.15s ease, border-color 0.15s ease;
    }
    .btn-danger-soft:hover:not(:disabled) {
        background: var(--sky);
        border-color: var(--accent-deep);
    }
    .btn-danger-soft:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
    @media (max-width: 780px) {
        .cat-form-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="page-head">
    <div>
        <h1 class="page-title">Kategori Buku</h1>
        <p class="page-sub">Kelompokkan koleksi buku dan pantau jumlah judul di tiap kategori.</p>
    </div>
    <a href="{{ route('books.index') }}" class="btn btn-outline">Kembali ke Buku</a>
</div>

<section class="panel cat-form-panel">
    <form method="POST" action="{{ route('categories.store') }}" class="cat-form-grid">
        @csrf
        <div class="cat-field">
            <label for="name">Nama Kategori</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Sci-Fi" required>
        </div>
        <div class="cat-field">
            <label for="description">Deskripsi (Opsional)</label>
            <input id="description" type="text" name="description" value="{{ old('description') }}" placeholder="Ringkasan singkat kategori">
        </div>
        <button type="submit" class="btn">+ Tambah</button>
    </form>
</section>

<section class="panel">
    <table class="tbl">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Deskripsi</th>
                <th>Jumlah Buku</th>
                <th style="text-align: right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td style="font-weight: 700;">{{ $category->name }}</td>
                    <td style="color: var(--muted);">{{ $category->description ?: '-' }}</td>
                    <td>
                        <span class="cat-count-pill num">{{ $category->books_count }}</span>
                    </td>
                    <td style="text-align: right;">
                        <form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori {{ $category->name }}?')" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger-soft" @disabled($category->books_count > 0) title="{{ $category->books_count > 0 ? 'Kategori masih memiliki buku' : 'Hapus kategori' }}">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center; color: var(--muted); padding: 32px;">
                        Belum ada kategori buku.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</section>
@endsection