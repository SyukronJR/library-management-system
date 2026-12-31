@extends('layouts.catalog')

@section('title', $book->title)

@push('styles')
<style>
    .detail-card {
        display: grid;
        grid-template-columns: 320px minmax(0, 1fr);
        gap: 32px;
        padding: 28px;
        border-radius: var(--radius-lg);
        background: var(--surface);
        border: 1px solid var(--line);
        box-shadow: var(--shadow-sm);
    }

    .cover-panel {
        position: sticky;
        top: 84px;
        align-self: start;
    }

    .cover-frame {
        aspect-ratio: 2 / 3;
        border-radius: 14px;
        overflow: hidden;
        background: #ebe6dc;
        border: 1px solid var(--line);
        box-shadow: 0 12px 28px rgba(23, 35, 30, 0.10);
    }

    .cover-frame img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .cover-placeholder {
        width: 100%;
        height: 100%;
        display: grid;
        place-items: center;
        padding: 20px;
        text-align: center;
        color: var(--muted);
        font-size: 13px;
    }

    .meta-header {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 10px;
    }

    .cat-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 11px;
        border-radius: 999px;
        background: var(--soft-accent);
        color: var(--accent);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .stock-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 11px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
    }

    .stock-badge.ok {
        background: #e7f2ee;
        color: var(--accent);
    }

    .stock-badge.empty {
        background: #fdf0ed;
        color: #9e2a18;
    }

    .book-title {
        margin: 0;
        font-family: 'Fraunces', serif;
        font-size: clamp(28px, 3.4vw, 38px);
        line-height: 1.12;
        letter-spacing: -0.02em;
    }

    .book-author {
        margin: 8px 0 22px;
        font-size: 14.5px;
        color: var(--muted);
    }

    .spec-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        border: 1px solid var(--line);
        border-radius: 14px;
        overflow: hidden;
        background: var(--bg);
        margin-bottom: 22px;
    }

    .spec-item {
        padding: 14px 18px;
        border-right: 1px solid var(--line);
        border-bottom: 1px solid var(--line);
    }

    .spec-item:nth-child(2n) {
        border-right: none;
    }

    .spec-item:nth-last-child(-n+2) {
        border-bottom: none;
    }

    .spec-label {
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--muted);
        margin-bottom: 4px;
    }

    .spec-value {
        font-size: 14.5px;
        font-weight: 700;
        color: var(--ink);
        font-variant-numeric: tabular-nums;
    }

    .synopsis-box {
        margin-bottom: 22px;
    }

    .synopsis-label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--muted);
        margin-bottom: 6px;
    }

    .synopsis-text {
        margin: 0;
        font-size: 14px;
        line-height: 1.7;
        color: var(--ink);
    }

    .loan-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        padding: 18px 20px;
        border-radius: 14px;
        background: #faf7f0;
        border: 1px solid var(--line);
    }

    .loan-title {
        margin: 0 0 3px;
        font-size: 14.5px;
        font-weight: 700;
    }

    .loan-desc {
        margin: 0;
        font-size: 12.5px;
        color: var(--muted);
    }

    .loan-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .qty-input {
        width: 74px;
        padding: 9px 12px;
        border-radius: 999px;
        border: 1px solid var(--line);
        background: var(--surface);
        font-size: 13px;
        font-weight: 600;
        text-align: center;
        color: var(--ink);
    }

    .detail-footer {
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid var(--line);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    @media (max-width: 880px) {
        .detail-card {
            grid-template-columns: 1fr;
            gap: 22px;
            padding: 20px;
        }

        .cover-panel {
            position: static;
            max-width: 260px;
        }
    }

    @media (max-width: 560px) {
        .spec-grid {
            grid-template-columns: 1fr;
        }

        .spec-item {
            border-right: none;
        }

        .spec-item:last-child {
            border-bottom: none;
        }
    }
</style>
@endpush

@section('content')
@php
    $cover = $book->cover_url ?? ($book->cover_path ? asset('storage/' . ltrim($book->cover_path, '/')) : null);
    $available = (int) ($book->stock_available ?? 0);
    $total = (int) ($book->stock_total ?? $available);
    $publisher = $book->publisher ?? '-';
    $year = $book->publication_year ?? $book->year ?? null;
@endphp

<section class="detail-card">
    <div class="cover-panel">
        <div class="cover-frame">
            @if ($cover)
                <img src="{{ $cover }}" alt="{{ $book->title }}">
            @else
                <div class="cover-placeholder">Sampul belum tersedia</div>
            @endif
        </div>
    </div>

    <div>
        <div class="meta-header">
            <span class="cat-badge">{{ $book->category->name ?? 'Umum' }}</span>
            <span class="stock-badge {{ $available > 0 ? 'ok' : 'empty' }}">
                {{ $available > 0 ? 'Tersedia untuk dipinjam' : 'Stok habis' }}
            </span>
        </div>

        <h1 class="book-title">{{ $book->title }}</h1>
        <p class="book-author">oleh {{ $book->author ?? 'Penulis tidak diketahui' }}</p>

        <div class="spec-grid">
            <div class="spec-item">
                <div class="spec-label">ISBN</div>
                <div class="spec-value">{{ $book->isbn ?? '-' }}</div>
            </div>
            <div class="spec-item">
                <div class="spec-label">Stok Tersedia</div>
                <div class="spec-value">{{ $available }} / {{ $total }} buku</div>
            </div>
            <div class="spec-item">
                <div class="spec-label">Penerbit &amp; Tahun</div>
                <div class="spec-value">
                    {{ $publisher }}@if ($year) ({{ $year }})@endif
                </div>
            </div>
            <div class="spec-item">
                <div class="spec-label">Lokasi Rak</div>
                <div class="spec-value">{{ $book->rack_location ?? $book->shelf_location ?? '-' }}</div>
            </div>
        </div>

        @if (!empty($book->description))
            <div class="synopsis-box">
                <div class="synopsis-label">Ringkasan</div>
                <p class="synopsis-text">{{ $book->description }}</p>
            </div>
        @endif

        <div class="loan-box">
            <div>
                @if ($available > 0)
                    <p class="loan-title">Buku tersedia untuk dipinjam</p>
                    @auth('member')
                        <p class="loan-desc">Pengajuan mandiri akan tercatat otomatis dengan durasi 7 hari.</p>
                    @else
                        <p class="loan-desc">Masuk atau daftar akun anggota untuk mengajukan peminjaman.</p>
                    @endauth
                @else
                    <p class="loan-title">Stok sedang kosong</p>
                    <p class="loan-desc">Silakan cek kembali nanti atau hubungi pustakawan di meja layanan.</p>
                @endif
            </div>

            <div class="loan-actions">
                @if ($available > 0)
                    @auth('member')
                        <form method="POST" action="{{ route('member.loans.store', $book) }}" class="loan-actions" style="margin:0;">
                            @csrf
                            <input
                                type="number"
                                name="qty"
                                value="1"
                                min="1"
                                max="{{ $available }}"
                                class="qty-input"
                                aria-label="Jumlah buku"
                            >
                            <button type="submit" class="btn btn-primary">Ajukan Pinjam</button>
                        </form>
                    @else
                        <a href="{{ route('member.login') }}" class="btn btn-outline">Masuk</a>
                        <a href="{{ route('member.register') }}" class="btn btn-primary">Ajukan Pinjam</a>
                    @endauth
                @endif
            </div>
        </div>

        <div class="detail-footer">
            <a href="{{ route('catalog.index') }}" class="btn btn-outline">Kembali</a>
        </div>
    </div>
</section>
@endsection