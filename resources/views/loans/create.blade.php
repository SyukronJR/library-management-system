@extends('layouts.app')

@section('title', 'Buat Peminjaman')

@section('content')
<style>
    .loan-form-panel {
        width: 100%;
        max-width: 100%;
        padding: 28px 30px;
    }
    .loan-field-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }
    .loan-field {
        margin-bottom: 16px;
    }
    .loan-field label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--muted);
        margin-bottom: 6px;
    }
    .loan-field input,
    .loan-field select {
        width: 100%;
        padding: 10px 13px;
        border-radius: 8px;
        border: 1px solid var(--line);
        background: var(--bg);
        color: var(--ink);
        font-family: inherit;
        font-size: 14px;
    }
    .loan-field input:focus,
    .loan-field select:focus {
        outline: none;
        border-color: var(--accent-deep);
        box-shadow: 0 0 0 3px rgba(118, 159, 205, 0.25);
        background: var(--panel);
    }
    .loan-help {
        margin-top: 6px;
        font-size: 12px;
        color: var(--muted);
    }
    .loan-form-actions {
        display: flex;
        gap: 10px;
        align-items: center;
        margin-top: 10px;
    }
    @media (max-width: 640px) {
        .loan-field-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="page-head">
    <div>
        <h1 class="page-title">Transaksi Peminjaman Baru</h1>
        <p class="page-sub">Catat peminjaman buku untuk anggota aktif dan perbarui stok tersedia.</p>
    </div>
</div>

<section class="panel loan-form-panel">
    <form method="POST" action="{{ route('loans.store') }}">
        @csrf

        <div class="loan-field">
            <label for="member_id">Anggota (Aktif)</label>
            <select id="member_id" name="member_id" required>
                <option value="">-- Pilih Anggota --</option>
                @foreach ($members as $member)
                    <option value="{{ $member->id }}" @selected(old('member_id') == $member->id)>
                        {{ $member->code ?? $member->member_code ?? '' }} {{ isset($member->code) || isset($member->member_code) ? '— ' : '' }}{{ $member->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="loan-field">
            <label for="book_id">Buku (Stok Tersedia)</label>
            <select id="book_id" name="book_id" required>
                <option value="">-- Pilih Buku --</option>
                @foreach ($books as $book)
                    <option value="{{ $book->id }}" @selected(old('book_id') == $book->id)>
                        {{ $book->title }} ({{ $book->stock_available }} tersedia)
                    </option>
                @endforeach
            </select>
        </div>

        <div class="loan-field-grid">
            <div class="loan-field">
                <label for="qty">Jumlah Pinjam</label>
                <input id="qty" type="number" name="qty" min="1" value="{{ old('qty', 1) }}" required>
                <div class="loan-help">Pastikan tidak melebihi stok buku yang tersedia.</div>
            </div>

            <div class="loan-field">
                <label for="loan_date">Tanggal Pinjam</label>
                <input id="loan_date" type="date" name="loan_date" value="{{ old('loan_date', now()->toDateString()) }}" required>
            </div>
        </div>

        <div class="loan-field">
            <label for="due_date">Jatuh Tempo</label>
            <input id="due_date" type="date" name="due_date" value="{{ old('due_date', now()->addDays(7)->toDateString()) }}" required>
        </div>

        <div class="loan-form-actions">
            <button type="submit" class="btn">Simpan Peminjaman</button>
            <a href="{{ route('loans.index') }}" class="btn btn-outline">Kembali</a>
        </div>
    </form>
</section>
@endsection