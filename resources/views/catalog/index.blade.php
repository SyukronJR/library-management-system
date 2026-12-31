@extends('layouts.catalog')

@section('title', 'Katalog Buku')

@section('content')
<style>
    .hero-bar {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 24px;
        padding-bottom: 18px;
        border-bottom: 1px solid var(--line);
    }
    .hero-title {
        margin: 0;
        font-family: 'Fraunces', Georgia, serif;
        font-size: 32px;
        font-weight: 700;
    }
    .hero-sub {
        margin: 6px 0 0;
        color: var(--muted);
        font-size: 14px;
    }
    .catalog-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
        padding: 20px;
    }
    .card {
        border: 1px solid var(--line);
        border-radius: 10px;
        background: var(--bg);
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }
    .cover-box {
        aspect-ratio: 3 / 4;
        background: var(--ice);
        border-bottom: 1px solid var(--line);
        overflow: hidden;
    }
    .cover-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
        display: block;
    }
    .card-body {
        padding: 12px 14px;
        background: var(--panel);
        display: flex;
        flex-direction: column;
        gap: 4px;
        flex: 1;
    }
    .card-title {
        font-size: 14px;
        font-weight: 700;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .card-author {
        font-size: 12px;
        color: var(--muted);
    }
    .card-foot {
        margin-top: auto;
        padding-top: 10px;
        border-top: 1px solid var(--line);
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 12px;
    }
    .toolbar {
        padding: 16px 20px;
        border-bottom: 1px solid var(--line);
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .pills { display: flex; gap: 8px; flex-wrap: wrap; }
    .pill {
        padding: 6px 13px;
        border-radius: 999px;
        border: 1px solid var(--line);
        background: var(--bg);
        color: var(--ink);
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
    }
    .pill.active {
        background: var(--accent);
        border-color: var(--accent-deep);
        font-weight: 700;
    }
    .search-form { display: flex; gap: 10px; flex-wrap: wrap; }
    .search-form input {
        flex: 1;
        min-width: 240px;
        padding: 9px 13px;
        border-radius: 8px;
        border: 1px solid var(--line);
        background: var(--bg);
        color: var(--ink);
    }
    @media (max-width: 1024px) { .catalog-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 560px) { .catalog-grid { grid-template-columns: 1fr; } }
</style>

<div class="hero-bar">
    <div>
        <h1 class="hero-title">Jelajahi Koleksi Buku</h1>
        <p class="hero-sub">Lihat sampul dan rekomendasi buku. Masuk atau daftar akun anggota untuk mengajukan peminjaman.</p>
    </div>
</div>

<section class="panel" style="margin-bottom: 28px;">
    <div style="padding: 16px 20px; border-bottom: 1px solid var(--line);">
        <h2 style="margin:0; font-family:'Fraunces',serif; font-size:21px;">Rekomendasi</h2>
    </div>
    <div class="catalog-grid">
        @foreach ($recommendedBooks as $book)
            <article class="card">
                <a href="{{ route('catalog.show', $book) }}" class="cover-box">
                    @if ($book->cover_path)
                        <img src="{{ asset('storage/' . $book->cover_path) }}" alt="Sampul {{ $book->title }}">
                    @endif
                </a>
                <div class="card-body">
                    <div class="card-title">{{ $book->title }}</div>
                    <div class="card-author">{{ $book->author }}</div>
                    <div class="card-foot">
                        <span>Stok {{ $book->stock_available }}/{{ $book->stock_total }}</span>
                        <a href="{{ route('catalog.show', $book) }}" style="color:var(--accent-deep); font-weight:700; text-decoration:none;">Detail</a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>

<section class="panel">
    <div class="toolbar">
        <div class="pills">
            <a href="{{ route('catalog.index', ['q' => $q]) }}" class="pill {{ is_null($categoryId) ? 'active' : '' }}">Semua</a>
            @foreach ($categories as $category)
                <a href="{{ route('catalog.index', ['category_id' => $category->id, 'q' => $q]) }}"
                   class="pill {{ $categoryId === $category->id ? 'active' : '' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('catalog.index') }}" class="search-form">
            @if ($categoryId)
                <input type="hidden" name="category_id" value="{{ $categoryId }}">
            @endif
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari judul, penulis, atau ISBN...">
            <button type="submit" class="btn">Cari</button>
        </form>
    </div>

    <div class="catalog-grid">
        @forelse ($books as $book)
            <article class="card">
                <a href="{{ route('catalog.show', $book) }}" class="cover-box">
                    @if ($book->cover_path)
                        <img src="{{ asset('storage/' . $book->cover_path) }}" alt="Sampul {{ $book->title }}">
                    @endif
                </a>
                <div class="card-body">
                    <div class="card-title">{{ $book->title }}</div>
                    <div class="card-author">{{ $book->author }}</div>
                    <div class="card-foot">
                        <span>{{ $book->category->name ?? 'Umum' }} · {{ $book->stock_available }} tersedia</span>
                        <a href="{{ route('catalog.show', $book) }}" style="color:var(--accent-deep); font-weight:700; text-decoration:none;">Lihat</a>
                    </div>
                </div>
            </article>
        @empty
            <div style="grid-column: 1 / -1; text-align:center; padding: 36px; color: var(--muted);">
                Belum ada buku yang cocok.
            </div>
        @endforelse
    </div>

    @if ($books->hasPages())
        <div style="padding: 14px 20px; border-top: 1px solid var(--line);">
            {{ $books->links() }}
        </div>
    @endif
</section>
@endsection