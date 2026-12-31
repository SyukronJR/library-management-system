@extends('layouts.catalog')

@section('title', $book->title)

@section('content')
<style>
    .back-row {
        margin-bottom: 18px;
    }
    .detail-panel {
        display: grid;
        grid-template-columns: 320px minmax(0, 1fr);
        gap: 28px;
        padding: 28px;
    }
    .detail-cover {
        aspect-ratio: 3 / 4;
        border-radius: 10px;
        border: 1px solid var(--line);
        background: var(--ice);
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .detail-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
        display: block;
    }
    .detail-placeholder {
        padding: 24px;
        text-align: center;
        font-family: 'Fraunces', Georgia, serif;
        font-size: 24px;
        font-weight: 700;
        color: var(--ink);
    }
    .detail-cat {
        display: inline-flex;
        padding: 5px 12px;
        border-radius: 999px;
        background: var(--ice);
        color: var(--accent-deep);
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }
    .detail-title {
        margin: 12px 0 6px;
        font-family: 'Fraunces', Georgia, serif;
        font-size: 32px;
        font-weight: 700;
        line-height: 1.15;
    }
    .detail-author {
        font-size: 15px;
        color: var(--muted);
        margin-bottom: 20px;
    }
    .meta-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 24px;
    }
    .meta-box {
        padding: 12px 14px;
        border-radius: 8px;
        border: 1px solid var(--line);
        background: var(--bg);
    }
    .meta-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--muted);
    }
    .meta-val {
        margin-top: 4px;
        font-size: 14px;
        font-weight: 700;
        color: var(--ink);
        font-variant-numeric: tabular-nums;
    }
    .cta-box {
        padding: 18px 20px;
        border-radius: 10px;
        background: var(--bg);
        border: 1px solid var(--line);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }
    .cta-title {
        font-size: 14px;
        font-weight: 700;
        color: var(--ink);
    }
    .cta-sub {
        font-size: 13px;
        color: var(--muted);
        margin-top: 2px;
    }
    .cta-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    @media (max-width: 820px) {
        .detail-panel {
            grid-template-columns: 1fr;
            padding: 20px;
        }
        .detail-cover {
            max-width: 300px;
        }
    }
</style>

<div class="back-row">
    <a href="{{ route('catalog.index') }}" class="btn btn-outline">&larr; Kembali ke Katalog</a>
</div>

<section class="panel detail-panel">
    <div class="detail-cover">
        @if ($book->cover_path)
            <img src="{{ asset('storage/' . $book->cover_path) }}" alt="Sampul {{ $book->title }}">
        @else
            <div class="detail-placeholder">{{ $book->title }}</div>
        @endif
    </div>

    <div>
        <span class="detail-cat">{{ $book->category->name ?? 'Umum' }}</span>
        <h1 class="detail-title">{{ $book->title }}</h1>
        <div class="detail-author">oleh {{ $book->author }}</div>

        <div class="meta-grid">
            <div class="meta-box">
                <div class="meta-label">ISBN</div>
                <div class="meta-val">{{ $book->isbn ?: '-' }}</div>
            </div>
            <div class="meta-box">
                <div class="meta-label">Stok Tersedia</div>
                <div class="meta-val">{{ $book->stock_available }} / {{ $book->stock_total }} buku</div>
            </div>
            <div class="meta-box">
                <div class="meta-label">Penerbit &amp; Tahun</div>
                <div class="meta-val">{{ $book->publisher ?: '-' }} {{ $book->publish_year ? '(' . $book->publish_year . ')' : '' }}</div>
            </div>
            <div class="meta-box">
                <div class="meta-label">Lokasi Rak</div>
                <div class="meta-val">{{ $book->shelf_location ?: '-' }}</div>
            </div>
        </div>

        <div class="cta-box">
            <div>
                @if ($book->stock_available > 0)
                    <div class="cta-title">Buku tersedia untuk dipinjam</div>
                    <div class="cta-sub">Masuk atau daftar akun anggota untuk mengajukan peminjaman.</div>
                @else
                    <div class="cta-title">Stok sedang kosong</div>
                    <div class="cta-sub">Seluruh eksemplar sedang dipinjam saat ini.</div>
                @endif
            </div>

            <div class="cta-actions">
                @if ($book->stock_available > 0)
                    @if (\Illuminate\Support\Facades\Route::has('member.loans.store'))
                        <form method="POST" action="{{ route('member.loans.store', $book) }}" style="margin:0;">
                            @csrf
                            <button type="submit" class="btn">Ajukan Pinjam</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn">Masuk untuk Meminjam</a>
                    @endif
                @endif
            </div>
        </div>
    </div>
</section>
@endsection