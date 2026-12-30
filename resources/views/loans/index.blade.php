@extends('layouts.app')

@section('title', 'Daftar Peminjaman')

@section('content')
<style>
    .loans-actions {
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
    }
    .loan-toolbar {
        padding: 16px 20px;
        border-bottom: 1px solid var(--line);
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
        justify-content: space-between;
    }
    .loan-filters {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .loan-pill {
        padding: 6px 13px;
        border-radius: 999px;
        border: 1px solid var(--line);
        background: var(--bg);
        color: var(--ink);
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
    }
    .loan-pill.active {
        background: var(--accent);
        border-color: var(--accent-deep);
        color: var(--ink);
        font-weight: 700;
    }
    .loan-status {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        background: var(--ice);
        color: var(--ink);
    }
    .loan-status.returned {
        background: #E8F1F7;
        color: var(--muted);
    }
    .loan-status.late {
        background: var(--sky);
        color: var(--ink);
        border: 1px solid var(--accent-deep);
    }
    .loan-actions-cell {
        display: inline-flex;
        gap: 10px;
        align-items: center;
        justify-content: flex-end;
    }
    .loan-link {
        color: var(--accent-deep);
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        background: none;
        border: none;
        padding: 0;
        cursor: pointer;
    }
    .loan-link:hover {
        text-decoration: underline;
        color: var(--ink);
    }
    .loan-link.muted {
        color: var(--muted);
    }
</style>

<div class="page-head">
    <div>
        <h1 class="page-title">Daftar Peminjaman</h1>
        <p class="page-sub">Pantau transaksi peminjaman buku, jatuh tempo, status pengembalian, dan denda.</p>
    </div>
    <div class="loans-actions">
        <a href="{{ route('dashboard') }}" class="btn btn-outline">Dashboard</a>
        <a href="{{ route('books.index') }}" class="btn btn-outline">Buku</a>
        <a href="{{ route('members.index') }}" class="btn btn-outline">Anggota</a>
        <a href="{{ route('loans.create') }}" class="btn">+ Pinjam Buku</a>
    </div>
</div>

<section class="panel">
    @php $currentStatus = strtoupper((string) request('status', '')); @endphp
    <div class="loan-toolbar">
        <div class="loan-filters">
            <a href="{{ route('loans.index') }}" class="loan-pill {{ $currentStatus === '' ? 'active' : '' }}">Semua</a>
            <a href="{{ route('loans.index', ['status' => 'BORROWED']) }}" class="loan-pill {{ $currentStatus === 'BORROWED' ? 'active' : '' }}">Dipinjam</a>
            <a href="{{ route('loans.index', ['status' => 'RETURNED']) }}" class="loan-pill {{ $currentStatus === 'RETURNED' ? 'active' : '' }}">Dikembalikan</a>
        </div>
    </div>

    <table class="tbl">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Anggota</th>
                <th>Tgl Pinjam</th>
                <th>Jatuh Tempo</th>
                <th>Status</th>
                <th>Denda</th>
                <th style="text-align: right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($loans as $loan)
                @php
                    $statusRaw = strtoupper((string) ($loan->status ?? 'BORROWED'));
                    $dueDate = $loan->due_date ?? $loan->due_at ?? null;
                    $isReturned = in_array($statusRaw, ['RETURNED', 'DIKEMBALIKAN'], true);
                    $isLate = !$isReturned && $dueDate && \Illuminate\Support\Carbon::parse($dueDate)->isPast();
                    $fine = (int) ($loan->fine_amount ?? $loan->fine ?? 0);
                @endphp
                <tr>
                    <td class="num" style="font-weight: 700;">{{ $loan->code ?? $loan->loan_code ?? ('PJM-' . $loan->id) }}</td>
                    <td style="font-weight: 600;">{{ $loan->member->name ?? '-' }}</td>
                    <td class="num" style="color: var(--muted);">
                        {{ optional(\Illuminate\Support\Carbon::parse($loan->borrowed_at ?? $loan->loan_date ?? $loan->created_at))->format('d M Y') }}
                    </td>
                    <td class="num" style="color: var(--muted);">
                        {{ $dueDate ? \Illuminate\Support\Carbon::parse($dueDate)->format('d M Y') : '-' }}
                    </td>
                    <td>
                        <span class="loan-status {{ $isReturned ? 'returned' : ($isLate ? 'late' : '') }}">
                            {{ $isReturned ? 'Dikembalikan' : ($isLate ? 'Terlambat' : 'Dipinjam') }}
                        </span>
                    </td>
                    <td class="num" style="font-weight: {{ $fine > 0 ? '700' : '400' }}; color: {{ $fine > 0 ? 'var(--ink)' : 'var(--muted)' }};">
                        Rp {{ number_format($fine, 0, ',', '.') }}
                    </td>
                    <td style="text-align: right;">
                        <div class="loan-actions-cell">
                            @if (\Illuminate\Support\Facades\Route::has('loans.show'))
                                <a href="{{ route('loans.show', $loan) }}" class="loan-link">Detail</a>
                            @endif
                            @if (!$isReturned && \Illuminate\Support\Facades\Route::has('loans.return'))
                                <form method="POST" action="{{ route('loans.return', $loan) }}" style="margin: 0;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="loan-link">Kembalikan</button>
                                </form>
                            @endif
                            @if (\Illuminate\Support\Facades\Route::has('loans.destroy'))
                                <form method="POST" action="{{ route('loans.destroy', $loan) }}" onsubmit="return confirm('Hapus transaksi ini?')" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="loan-link muted">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; color: var(--muted); padding: 36px;">
                        Belum ada transaksi peminjaman.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if (method_exists($loans, 'hasPages') && $loans->hasPages())
        <div style="padding: 14px 20px; border-top: 1px solid var(--line);">
            {{ $loans->withQueryString()->links() }}
        </div>
    @endif
</section>
@endsection