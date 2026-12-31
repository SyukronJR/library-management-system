@extends('layouts.catalog')

@section('title', 'Katalog Buku')

@push('styles')
<style>
    .hero-strip {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        flex-wrap: wrap;
        padding: 24px 28px;
        border-radius: var(--radius-lg);
        background: var(--forest);
        color: var(--cream);
        margin-bottom: 24px;
        box-shadow: var(--shadow-sm);
    }

    .hero-copy {
        max-width: 60ch;
    }

    .hero-title {
        margin: 0 0 6px;
        font-family: 'Fraunces', serif;
        font-size: clamp(26px, 3.2vw, 34px);
        line-height: 1.15;
        letter-spacing: -0.02em;
    }

    .hero-desc {
        margin: 0;
        font-size: 13.5px;
        line-height: 1.55;
        color: rgba(248, 240, 225, 0.82);
    }

    .hero-pills {
        display: flex;
        gap: 10px;
        flex-shrink: 0;
    }

    .pill-stat {
        padding: 10px 16px;
        border-radius: 14px;
        background: rgba(248, 240, 225, 0.12);
        border: 1px solid rgba(248, 240, 225, 0.16);
        min-width: 104px;
    }

    .pill-stat strong {
        display: block;
        font-family: 'Fraunces', serif;
        font-size: 22px;
        line-height: 1.1;
    }

    .pill-stat span {
        font-size: 11px;
        color: rgba(248, 240, 225, 0.78);
    }

    .section-block {
        margin-bottom: 28px;
    }

    .section-head {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }

    .section-title {
        margin: 0;
        font-family: 'Fraunces', serif;
        font-size: 20px;
        letter-spacing: -0.01em;
    }

    .section-meta {
        font-size: 12px;
        color: var(--muted);
    }

    .category-bar {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 16px;
    }

    .chip {
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        padding: 6px 13px;
        border-radius: 999px;
        border: 1px solid var(--line);
        background: var(--surface);
        color: var(--ink);
        transition: all 0.14s ease;
    }

    .chip:hover,
    .chip.active {
        background: var(--forest);
        border-color: var(--forest);
        color: var(--cream);
    }

    .book-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    .book-card {
        display: flex;
        flex-direction: column;
        text-decoration: none;
        color: inherit;
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: var(--radius-md);
        padding: 10px;
        transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
    }

    .book-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 26px rgba(23, 35, 30, 0.08);
        border-color: rgba(31, 59, 45, 0.25);
    }

    .cover-wrap {
        aspect-ratio: 2 / 3;
        border-radius: 9px;
        background: #ebe6dc;
        overflow: hidden;
        margin-bottom: 11px;
    }

    .cover-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .book-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 5px;
    }

    .book-cat {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--accent);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .stock-text {
        font-size: 11px;
        font-weight: 700;
        flex-shrink: 0;
    }

    .stock-ok { color: var(--accent); }
    .stock-empty { color: #9e2a18; }

    .book-title {
        margin: 0 0 3px;
        font-size: 14.5px;
        font-weight: 700;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .book-author {
        margin: 0;
        font-size: 12px;
        color: var(--muted);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    @media (max-width: 960px) {
        .book-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 540px) {
        .book-grid { grid-template-columns: 1fr; }
        .hero-strip { padding: 20px; }
    }
</style>
@endpush

@section('content')
<section class="hero-strip">
    <div class="hero-copy">
        <h1 class="hero-title">Jelajahi Koleksi Buku</h1>
        <p class="hero-desc">
            Cek ketersediaan rak lalu ajukan peminjaman mandiri dengan akun anggota atau langsung di meja perpustakaan.
        </p>
    </div>

    <div class="hero-pills">
        <div class="pill-stat">
            <strong>{{ $books->total() ?? $books->count() }}</strong>
            <span>Total Judul</span>
        </div>
        <div class="pill-stat">
            <strong>{{ $recommendedBooks->count() ?? 0 }}</strong>
            <span>Rekomendasi</span>
        </div>
    </div>
</section>

@if (!empty($recommendedBooks) && $recommendedBooks->isNotEmpty())
<section class="section-block">
    <div class="section-head">
        <h2 class="section-title">Rekomendasi</h2>
        <span class="section-meta">Pilihan populer</span>
    </div>

    <div class="book-grid">
        @foreach ($recommendedBooks as $book)
            @php
                $cover = $book->cover_url ?? ($book->cover_path ? asset('storage/' . ltrim($book->cover_path, '/')) : null);
                $available = (int) ($book->stock_available ?? 0);
            @endphp
            <a href="{{ route('catalog.show', $book) }}" class="book-card">
                <div class="cover-wrap">
                    @if ($cover)
                        <img src="{{ $cover }}" alt="{{ $book->title }}">
                    @endif
                </div>
                <div class="book-top">
                    <span class="book-cat">{{ $book->category->name ?? 'Umum' }}</span>
                    <span class="stock-text {{ $available > 0 ? 'stock-ok' : 'stock-empty' }}">
                        {{ $available > 0 ? "Stok {$available}" : 'Habis' }}
                    </span>
                </div>
                <h3 class="book-title">{{ $book->title }}</h3>
                <p class="book-author">{{ $book->author ?? 'Penulis tidak diketahui' }}</p>
            </a>
        @endforeach
    </div>
</section>
@endif

<section class="section-block">
    <div class="section-head">
        <h2 class="section-title">Semua Buku</h2>
        <span class="section-meta">Klik buku untuk detail &amp; peminjaman</span>
    </div>

    @if (!empty($categories))
    <div class="category-bar">
        <a href="{{ route('catalog.index') }}" class="chip {{ request('category') ? '' : 'active' }}">Semua</a>
        @foreach ($categories as $category)
            <a href="{{ route('catalog.index', ['category' => $category->id]) }}"
               class="chip {{ (string) request('category') === (string) $category->id ? 'active' : '' }}">
                {{ $category->name }}
            </a>
        @endforeach
    </div>
    @endif

    <div class="book-grid">
        @forelse ($books as $book)
            @php
                $cover = $book->cover_url ?? ($book->cover_path ? asset('storage/' . ltrim($book->cover_path, '/')) : null);
                $available = (int) ($book->stock_available ?? 0);
            @endphp
            <a href="{{ route('catalog.show', $book) }}" class="book-card">
                <div class="cover-wrap">
                    @if ($cover)
                        <img src="{{ $cover }}" alt="{{ $book->title }}">
                    @endif
                </div>
                <div class="book-top">
                    <span class="book-cat">{{ $book->category->name ?? 'Umum' }}</span>
                    <span class="stock-text {{ $available > 0 ? 'stock-ok' : 'stock-empty' }}">
                        {{ $available > 0 ? "Stok {$available}" : 'Habis' }}
                    </span>
                </div>
                <h3 class="book-title">{{ $book->title }}</h3>
                <p class="book-author">{{ $book->author ?? 'Penulis tidak diketahui' }}</p>
            </a>
        @empty
            <p class="book-author">Belum ada buku yang sesuai dengan filter.</p>
        @endforelse
    </div>

    @if (method_exists($books, 'hasPages') && $books->hasPages())
        <div style="margin-top:20px;">
            {{ $books->withQueryString()->links() }}
        </div>
    @endif
</section>
@endsection