@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')
<style>
    .form-panel {
        width: 100%;
        padding: 26px 28px;
    }
    .field-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }
    .field {
        margin-bottom: 16px;
    }
    .field label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--muted);
        margin-bottom: 6px;
    }
    .field input,
    .field select {
        width: 100%;
        padding: 10px 12px;
        border-radius: 8px;
        border: 1px solid var(--line);
        background: var(--bg);
        color: var(--ink);
        font-family: inherit;
        font-size: 14px;
    }
    .field input[type="file"] {
        padding: 8px 10px;
    }
    .field input:focus,
    .field select:focus {
        outline: 2px solid var(--accent);
        outline-offset: 1px;
        border-color: var(--accent-deep);
    }
    .field-hint {
        font-size: 12px;
        color: var(--muted);
        margin-top: 5px;
    }
    .form-actions {
        display: flex;
        gap: 10px;
        align-items: center;
        margin-top: 8px;
    }
    @media (max-width: 640px) {
        .field-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="page-head">
    <div>
        <h1 class="page-title">Edit Buku</h1>
        <p class="page-sub">{{ $book->title }}</p>
    </div>
    <a href="{{ route('books.index') }}" class="btn btn-outline">Kembali</a>
</div>

<section class="panel form-panel">
    <form method="POST" action="{{ route('books.update', $book) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="field-grid">
            <div class="field">
                <label for="isbn">ISBN</label>
                <input id="isbn" type="text" name="isbn" value="{{ old('isbn', $book->isbn) }}" required>
            </div>

            <div class="field">
                <label for="category_id">Kategori</label>
                <select id="category_id" name="category_id" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $book->category_id) == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="field">
            <label for="title">Judul Buku</label>
            <input id="title" type="text" name="title" value="{{ old('title', $book->title) }}" required>
        </div>

        <div class="field-grid">
            <div class="field">
                <label for="author">Penulis</label>
                <input id="author" type="text" name="author" value="{{ old('author', $book->author) }}" required>
            </div>

            <div class="field">
                <label for="publisher">Penerbit</label>
                <input id="publisher" type="text" name="publisher" value="{{ old('publisher', $book->publisher) }}">
            </div>
        </div>

        <div class="field-grid">
            <div class="field">
                <label for="publish_year">Tahun Terbit</label>
                <input id="publish_year" type="number" name="publish_year" min="1900" max="{{ date('Y') }}" value="{{ old('publish_year', $book->publish_year) }}">
            </div>

            <div class="field">
                <label for="shelf_location">Lokasi Rak</label>
                <input id="shelf_location" type="text" name="shelf_location" value="{{ old('shelf_location', $book->shelf_location) }}">
            </div>
        </div>

        <div class="field-grid">
            <div class="field">
                <label for="stock_total">Stok Total</label>
                <input id="stock_total" type="number" name="stock_total" min="0" value="{{ old('stock_total', $book->stock_total) }}" required>
                <div class="field-hint num">Sedang tersedia: {{ $book->stock_available }} / {{ $book->stock_total }}</div>
            </div>

            <div class="field">
                <label for="cover">Sampul Buku (JPG, PNG, WEBP · maks 2MB)</label>
                <input id="cover" type="file" name="cover" accept="image/jpeg,image/png,image/webp">
                @if ($book->cover_path)
                    <div style="margin-top: 8px; display: flex; align-items: center; gap: 10px;">
                        <img src="{{ asset('storage/' . $book->cover_path) }}" alt="{{ $book->title }}" style="width: 48px; height: 64px; object-fit: cover; border-radius: 4px; border: 1px solid var(--line);">
                        <span style="font-size: 12px; color: var(--muted);">Sampul saat ini</span>
                    </div>
                @endif
            </div>
        </div>

        <div class="field">
            <label style="display: flex; align-items: center; gap: 8px; text-transform: none; letter-spacing: 0; cursor: pointer;">
                <input type="checkbox" name="is_recommended" value="1" @checked(old('is_recommended', $book->is_recommended ?? false)) style="width: auto;">
                <span>Tampilkan di Rekomendasi</span>
            </label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Simpan Perubahan</button>
            <a href="{{ route('books.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</section>
@endsection