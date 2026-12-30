@extends('layouts.app')

@section('title', 'Data Anggota')

@section('content')
<style>
    .members-actions {
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
    }
    .member-toolbar {
        padding: 18px 20px;
        border-bottom: 1px solid var(--line);
    }
    .member-search-row {
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
    }
    .member-search-input {
        flex: 1;
        min-width: 240px;
        padding: 10px 13px;
        border-radius: 8px;
        border: 1px solid var(--line);
        background: var(--bg);
        color: var(--ink);
        font-family: inherit;
        font-size: 14px;
    }
    .member-search-input:focus {
        outline: none;
        border-color: var(--accent-deep);
        box-shadow: 0 0 0 3px rgba(118, 159, 205, 0.25);
        background: var(--panel);
    }
    .status-pill {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        background: var(--ice);
        color: var(--ink);
    }
    .status-pill.inactive {
        background: #EDF3F8;
        color: var(--muted);
    }
    .member-actions-cell {
        display: inline-flex;
        gap: 10px;
        align-items: center;
        justify-content: flex-end;
    }
    .member-link {
        color: var(--accent-deep);
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        background: none;
        border: none;
        padding: 0;
        cursor: pointer;
    }
    .member-link:hover {
        text-decoration: underline;
        color: var(--ink);
    }
    .member-link.muted {
        color: var(--muted);
    }
</style>

<div class="page-head">
    <div>
        <h1 class="page-title">Data Anggota</h1>
        <p class="page-sub">Kelola akun anggota perpustakaan, status keaktifan, dan riwayat bergabung.</p>
    </div>
    <div class="members-actions">
        <a href="{{ route('books.index') }}" class="btn btn-outline">Buku</a>
        <a href="{{ route('categories.index') }}" class="btn btn-outline">Kategori</a>
        <a href="{{ route('members.create') }}" class="btn">+ Tambah Anggota</a>
    </div>
</div>

<section class="panel">
    <div class="member-toolbar">
        <form method="GET" action="{{ route('members.index') }}" class="member-search-row">
            <input
                type="text"
                name="q"
                value="{{ request('q') }}"
                placeholder="Cari nama, kode, atau no. HP..."
                class="member-search-input"
            >
            <button type="submit" class="btn">Cari</button>
            @if (request('q'))
                <a href="{{ route('members.index') }}" class="btn btn-outline">Reset</a>
            @endif
        </form>
    </div>

    <table class="tbl">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>HP</th>
                <th>Status</th>
                <th>Bergabung</th>
                <th style="text-align: right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($members as $member)
                @php
                    $isActive = ($member->status ?? 'aktif') === 'aktif' || !empty($member->is_active);
                @endphp
                <tr>
                    <td class="num" style="font-weight: 700;">{{ $member->code ?? $member->member_code ?? '-' }}</td>
                    <td style="font-weight: 600;">{{ $member->name }}</td>
                    <td class="num" style="color: var(--muted);">{{ $member->phone ?? '-' }}</td>
                    <td>
                        <span class="status-pill {{ $isActive ? '' : 'inactive' }}">
                            {{ $member->status ?? ($isActive ? 'Aktif' : 'Nonaktif') }}
                        </span>
                    </td>
                    <td class="num" style="color: var(--muted);">
                        {{ optional($member->created_at)->format('d M Y') ?? '-' }}
                    </td>
                    <td style="text-align: right;">
                        <div class="member-actions-cell">
                            @if (\Illuminate\Support\Facades\Route::has('members.edit'))
                                <a href="{{ route('members.edit', $member) }}" class="member-link">Edit</a>
                            @endif
                            @if (\Illuminate\Support\Facades\Route::has('members.destroy'))
                                <form method="POST" action="{{ route('members.destroy', $member) }}" onsubmit="return confirm('Hapus anggota {{ $member->name }}?')" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="member-link muted">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; color: var(--muted); padding: 36px;">
                        Belum ada anggota.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if (method_exists($members, 'hasPages') && $members->hasPages())
        <div style="padding: 14px 20px; border-top: 1px solid var(--line);">
            {{ $members->withQueryString()->links() }}
        </div>
    @endif
</section>
@endsection