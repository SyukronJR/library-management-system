@extends('layouts.app')

@section('title', 'Manajemen Buku')

@section('content')
<style>
    .books-actions {
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
    }
    .shelf-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
        padding: 20px;
    }
    .book-card {
        display: flex;
        flex-direction: column;
        border: 1px solid var(--line);
        border-radius: 10px;
        background: var(--bg);
        overflow: hidden;
    }
    .book-cover {
        position: relative;
        aspect-ratio: 3 / 4;
        padding: 18px 16px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        border-bottom: 1px solid var(--line);
        overflow: hidden;
    }
    .book-cover.has-cover {
        padding: 0;
        background: var(--ice);
    }
    .book-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
        display: block;
    }
    .tone-0 { background: var(--ice); color: var(--ink); }
    .tone-1 { background: var(--sky); color: var(--ink); }
    .tone-2 { background: #E4EFF7; color: var(--ink); }
    .cover-tag {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: var(--muted);
    }
    .cover-title {
        font-family: 'Fraunces', Georgia, serif;
        font-size: 18px;
        font-weight: 600;
        line-height: 1.2;
        display: -webkit-box;
        -webkit-line-clamp: 4;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .cover-stock {
        font-size: 11px;
        font-weight: 700;
        color: var(--accent-deep);
    }
    .book-body {
        padding: 12px 14px;
        background: var(--panel);
        display: flex;
        flex-direction: column;
        gap: 4px;
        flex: 1;
    }
    .book-meta-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        font-size: 11px;
        color: var(--muted);
    }
    .book-title {
        font-size: 14px;
        font-weight: 700;
        color: var(--ink);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .book-author {
        font-size: 12px;
        color: var(--muted);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .book-foot {
        margin-top: auto;
        padding-top: 10px;
        border-top: 1px solid var(--line);
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 12px;
    }
    .cat-toolbar {
        padding: 16px 20px;
        border-bottom: 1px solid var(--line);
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .cat-pills {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        align-items: center;
    }
    .cat-pill {
        padding: 6px 13px;
        border-radius: 999px;
        border: 1px solid var(--line);
        background: var(--bg);
        color: var(--ink);
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
    }
    .cat-pill.active {
        background: var(--accent);
        border-color: var(--accent-deep);
        color: var(--ink);
        font-weight: 700;
    }
    .search-row {
        display: flex;
        gap: 10px;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
    }
    .search-input {
        flex: 1;
        min-width: 240px;
        padding: 9px 13px;
        border-radius: 8px;
        border: 1px solid var(--line);
        background: var(--bg);
        color: var(--ink);
        font-family: inherit;
        font-size: 13px;
    }
    .view-toggle {
        display: inline-flex;
        border: 1px solid var(--line);
        border-radius: 8px;
        overflow: hidden;
    }
    .view-toggle button {
        border: none;
        background: var(--bg);
        color: var(--muted);
        padding: 8px 12px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }
    .view-toggle button.active {
        background: var(--ice);
        color: var(--ink);
    }
    .link-action {
        color: var(--accent-deep);
        font-weight: 700;
        text-decoration: none;
        background: none;
        border: none;
        padding: 0;
        font-size: 12px;
        cursor: pointer;
    }
    .thumb-mini {
        width: 34px;
        height: 44px;
        object-fit: cover;
        border-radius: 4px;
        border: 1px solid var(--line);
        display: block;
    }
    .thumb-placeholder {
        width: 34px;
        height: 44px;
        border-radius: 4px;
        border: 1px solid var(--line);
        background: var(--ice);
        color: var(--ink);
        font-family: 'Fraunces', Georgia, serif;
        font-size: 14px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    @media (max-width: 1024px) {
        .shelf-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 560px) {
        .shelf-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="page-head">
    <div>
        <h1 class="page-title">Katalog & Manajemen Buku</h1>
        <p class="page-sub">Rekomendasi koleksi dan pengelompokan buku berdasarkan kategori.</p>
    </div>
    <div class="books-actions">
        <a href="{{ route('categories.index') }}" class="btn btn-outline">Kelola Kategori</a>
        <a href="{{ route('books.create') }}" class="btn">+ Tambah Buku</a>
    </div>
</div>

{{-- Rekomendasi --}}
<section class="panel" style="margin-bottom: 28px;">
    <div style="display: flex; justify-content: space-between; align-items: center; padding: 16px 20px; border-bottom: 1px solid var(--line);">
        <h2 style="margin: 0; font-family: 'Fraunces', serif; font-size: 21px; font-weight: 600;">Rekomendasi</h2>
        <a href="{{ route('books.index') }}" style="font-size: 13px; color: var(--accent-deep); font-weight: 700; text-decoration: none;">Semua koleksi &rsaquo;</a>
    </div>

    @if ($recommendedBooks->isEmpty())
        <div style="padding: 36px 20px; text-align: center; color: var(--muted); font-size: 14px;">
            Belum ada buku untuk direkomendasikan.
        </div>
    @else
        <div class="shelf-grid">
            @foreach ($recommendedBooks as $idx => $rec)
                <article class="book-card">
                    <div class="book-cover tone-{{ $idx % 3 }} {{ $rec->cover_path ? 'has-cover' : '' }}">
                        @if ($rec->cover_path)
                            <img src="{{ asset('storage/' . $rec->cover_path) }}" alt="Sampul {{ $rec->title }}">
                        @else
                            <span class="cover-tag">{{ $rec->category->name ?? 'Umum' }}</span>
                            <div class="cover-title">{{ $rec->title }}</div>
                            <span class="cover-stock num">Tersedia {{ $rec->stock_available }}/{{ $rec->stock_total }}</span>
                        @endif
                    </div>
                    <div class="book-body">
                        <div class="book-meta-row">
                            <span style="text-transform: uppercase; letter-spacing: 0.06em; font-weight: 700;">{{ $rec->category->name ?? 'Umum' }}</span>
                            <span class="num" style="color: var(--accent-deep); font-weight: 700;">{{ $rec->stock_available }}/{{ $rec->stock_total }}</span>
                        </div>
                        <div class="book-title" title="{{ $rec->title }}">{{ $rec->title }}</div>
                        <div class="book-author">{{ $rec->author }}</div>
                        <div class="book-foot">
                            <span class="num" style="color: var(--muted);">ISBN {{ $rec->isbn }}</span>
                            <a href="{{ route('books.edit', $rec) }}" class="link-action">Edit</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>

{{-- Kategori & Daftar Buku --}}
<section class="panel">
    <div class="cat-toolbar">
        <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
            <h2 style="margin: 0; font-family: 'Fraunces', serif; font-size: 21px; font-weight: 600;">Kategori</h2>
            <div class="view-toggle" role="group" aria-label="Mode tampilan">
                <button type="button" id="btnGrid" class="active" onclick="setBookView('grid')">Grid</button>
                <button type="button" id="btnTable" onclick="setBookView('table')">Tabel</button>
            </div>
        </div>

        <div class="cat-pills">
            <a href="{{ route('books.index', ['q' => $q]) }}" class="cat-pill {{ is_null($categoryId) ? 'active' : '' }}">Semua</a>
            @foreach ($categories as $category)
                <a href="{{ route('books.index', ['category_id' => $category->id, 'q' => $q]) }}"
                   class="cat-pill {{ $categoryId === $category->id ? 'active' : '' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('books.index') }}" class="search-row">
            @if ($categoryId)
                <input type="hidden" name="category_id" value="{{ $categoryId }}">
            @endif
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari judul, penulis, atau ISBN..." class="search-input">
            <button type="submit" class="btn">Cari</button>
            @if ($q || $categoryId)
                <a href="{{ route('books.index') }}" class="btn btn-outline">Reset</a>
            @endif
        </form>
    </div>

    <div id="booksGridView">
        @if ($books->isEmpty())
            <div style="padding: 40px 20px; text-align: center; color: var(--muted); font-size: 14px;">
                Belum ada buku yang cocok dengan filter ini.
            </div>
        @else
            <div class="shelf-grid">
                @foreach ($books as $idx => $book)
                    <article class="book-card">
                        <div class="book-cover tone-{{ ($idx + 1) % 3 }} {{ $book->cover_path ? 'has-cover' : '' }}">
                            @if ($book->cover_path)
                                <img src="{{ asset('storage/' . $book->cover_path) }}" alt="Sampul {{ $book->title }}">
                            @else
                                <span class="cover-tag">{{ $book->category->name ?? '-' }}</span>
                                <div class="cover-title">{{ $book->title }}</div>
                                <span class="cover-stock num">Stok {{ $book->stock_available }}/{{ $book->stock_total }}</span>
                            @endif
                        </div>
                        <div class="book-body">
                            <div class="book-meta-row">
                                <span style="text-transform: uppercase; letter-spacing: 0.06em; font-weight: 700;">{{ $book->category->name ?? '-' }}</span>
                                <span class="num" style="color: var(--accent-deep); font-weight: 700;">{{ $book->stock_available }}/{{ $book->stock_total }}</span>
                            </div>
                            <div class="book-title" title="{{ $book->title }}">{{ $book->title }}</div>
                            <div class="book-author">{{ $book->author }}</div>
                            <div class="book-foot" style="gap: 10px;">
                                <a href="{{ route('books.edit', $book) }}" class="link-action">Edit</a>
                                <form method="POST" action="{{ route('books.destroy', $book) }}" onsubmit="return confirm('Hapus buku ini?')" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="link-action" style="color: var(--muted);">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>

    <div id="booksTableView" style="display: none;">
        <table class="tbl">
            <thead>
                <tr>
                    <th>Sampul</th>
                    <th>ISBN</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Penulis</th>
                    <th>Stok</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($books as $book)
                    <tr>
                        <td>
                            @if ($book->cover_path)
                                <img src="{{ asset('storage/' . $book->cover_path) }}" alt="Sampul {{ $book->title }}" class="thumb-mini">
                            @else
                                <div class="thumb-placeholder">{{ strtoupper(substr($book->title, 0, 1)) }}</div>
                            @endif
                        </td>
                        <td class="num">{{ $book->isbn }}</td>
                        <td style="font-weight: 600;">{{ $book->title }}</td>
                        <td>{{ $book->category->name ?? '-' }}</td>
                        <td>{{ $book->author }}</td>
                        <td class="num">{{ $book->stock_available }} / {{ $book->stock_total }}</td>
                        <td style="text-align: right;">
                            <a href="{{ route('books.edit', $book) }}" class="link-action" style="margin-right: 10px;">Edit</a>
                            <form method="POST" action="{{ route('books.destroy', $book) }}" onsubmit="return confirm('Hapus buku ini?')" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="link-action" style="color: var(--muted);">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center; color: var(--muted); padding: 32px;">Belum ada buku.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($books->hasPages())
        <div style="padding: 14px 20px; border-top: 1px solid var(--line);">
            {{ $books->links() }}
        </div>
    @endif
</section>

<script>
function setBookView(mode) {
    const isGrid = mode === 'grid';
    document.getElementById('booksGridView').style.display = isGrid ? 'block' : 'none';
    document.getElementById('booksTableView').style.display = isGrid ? 'none' : 'block';
    document.getElementById('btnGrid').classList.toggle('active', isGrid);
    document.getElementById('btnTable').classList.toggle('active', !isGrid);
}
</script>
@endsection