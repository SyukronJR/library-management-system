@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Ringkasan Katalog & Sirkulasi</h1>
        <p class="page-sub">{{ now()->translatedFormat('l, d F Y') }}</p>
    </div>
    <a href="{{ route('loans.create') }}" class="btn">Catat Peminjaman</a>
</div>

<section class="panel" style="margin-bottom: 28px;">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));">
        <div style="padding: 24px 26px; border-right: 1px solid var(--line);">
            <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.09em; color: var(--muted); font-weight: 700;">Judul Buku</div>
            <div class="num" style="font-family: 'Fraunces', serif; font-size: 40px; line-height: 1.05; color: var(--accent-deep); margin-top: 10px;">{{ $stats['total_books'] }}</div>
            <div class="num" style="font-size: 12px; color: var(--muted); margin-top: 8px;">Stok tersedia {{ $stats['available_stock'] }}</div>
        </div>
        <div style="padding: 24px 26px; border-right: 1px solid var(--line);">
            <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.09em; color: var(--muted); font-weight: 700;">Anggota Aktif</div>
            <div class="num" style="font-family: 'Fraunces', serif; font-size: 40px; line-height: 1.05; color: var(--ink); margin-top: 10px;">{{ $stats['active_members'] }}</div>
            <div style="font-size: 12px; color: var(--muted); margin-top: 8px;">Terdaftar di sistem</div>
        </div>
        <div style="padding: 24px 26px; border-right: 1px solid var(--line);">
            <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.09em; color: var(--muted); font-weight: 700;">Sedang Dipinjam</div>
            <div class="num" style="font-family: 'Fraunces', serif; font-size: 40px; line-height: 1.05; color: var(--accent-deep); margin-top: 10px;">{{ $stats['active_loans'] }}</div>
            <div style="font-size: 12px; color: var(--muted); margin-top: 8px;">Transaksi berjalan</div>
        </div>
        <div style="padding: 24px 26px; background: {{ $stats['overdue_loans'] > 0 ? 'rgba(185, 215, 234, 0.35)' : 'transparent' }};">
            <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.09em; color: var(--muted); font-weight: 700;">Lewat Tempo</div>
            <div class="num" style="font-family: 'Fraunces', serif; font-size: 40px; line-height: 1.05; color: var(--ink); margin-top: 10px;">{{ $stats['overdue_loans'] }}</div>
            <div style="font-size: 12px; color: var(--muted); margin-top: 8px;">Perlu tindak lanjut</div>
        </div>
    </div>
</section>

<section class="panel">
    <div style="display: flex; justify-content: space-between; align-items: center; padding: 18px 20px; border-bottom: 1px solid var(--line);">
        <h2 style="margin: 0; font-family: 'Fraunces', serif; font-size: 21px; font-weight: 600;">Transaksi Terbaru</h2>
        <a href="{{ route('loans.index') }}" style="font-size: 13px; color: var(--accent-deep); font-weight: 700; text-decoration: none;">Lihat semua</a>
    </div>

    <table class="tbl">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Anggota</th>
                <th>Jatuh Tempo</th>
                <th>Status</th>
                <th style="text-align: right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($recentLoans as $loan)
                <tr>
                    <td class="num" style="font-weight: 700;">{{ $loan->loan_code }}</td>
                    <td>{{ $loan->member->name }}</td>
                    <td class="num">{{ $loan->due_date->format('Y-m-d') }}</td>
                    <td>
                        <span style="display: inline-block; padding: 4px 10px; border-radius: 6px; background: {{ $loan->status === 'BORROWED' ? 'var(--ice)' : 'var(--bg)' }}; color: var(--ink); font-size: 11px; font-weight: 700; letter-spacing: 0.05em;">
                            {{ $loan->status }}
                        </span>
                    </td>
                    <td style="text-align: right;">
                        <a href="{{ route('loans.show', $loan) }}" style="color: var(--accent-deep); font-weight: 700; text-decoration: none;">Detail</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: var(--muted); padding: 40px 20px;">
                        Belum ada transaksi tercatat.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</section>
@endsection