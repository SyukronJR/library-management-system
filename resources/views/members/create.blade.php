@extends('layouts.app')

@section('title', 'Tambah Anggota')

@section('content')
<style>
    .member-form-panel {
        width: 100%;
        max-width: 100%;
        padding: 28px 30px;
    }
    .member-field-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }
    .member-field {
        margin-bottom: 16px;
    }
    .member-field label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--muted);
        margin-bottom: 6px;
    }
    .member-field input,
    .member-field select,
    .member-field textarea {
        width: 100%;
        padding: 10px 13px;
        border-radius: 8px;
        border: 1px solid var(--line);
        background: var(--bg);
        color: var(--ink);
        font-family: inherit;
        font-size: 14px;
    }
    .member-field textarea {
        min-height: 96px;
        resize: vertical;
    }
    .member-field input:focus,
    .member-field select:focus,
    .member-field textarea:focus {
        outline: none;
        border-color: var(--accent-deep);
        box-shadow: 0 0 0 3px rgba(118, 159, 205, 0.25);
        background: var(--panel);
    }
    .member-form-actions {
        display: flex;
        gap: 10px;
        align-items: center;
        margin-top: 10px;
    }
    @media (max-width: 640px) {
        .member-field-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="page-head">
    <div>
        <h1 class="page-title">Tambah Anggota</h1>
        <p class="page-sub">Daftarkan anggota baru untuk keperluan peminjaman buku perpustakaan.</p>
    </div>
</div>

<section class="panel member-form-panel">
    <form method="POST" action="{{ route('members.store') }}">
        @csrf

        <div class="member-field-grid">
            <div class="member-field">
                <label for="code">Kode Anggota</label>
                <input id="code" type="text" name="code" value="{{ old('code', 'AGT-') }}" required>
            </div>

            <div class="member-field">
                <label for="status">Status</label>
                <select id="status" name="status" required>
                    <option value="ACTIVE" @selected(old('status', 'ACTIVE') === 'ACTIVE')>ACTIVE</option>
                    <option value="INACTIVE" @selected(old('status') === 'INACTIVE')>INACTIVE</option>
                </select>
            </div>
        </div>

        <div class="member-field-grid">
            <div class="member-field">
                <label for="name">Nama</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap anggota" required>
            </div>

            <div class="member-field">
                <label for="phone">No. HP</label>
                <input id="phone" type="text" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">
            </div>
        </div>

        <div class="member-field">
            <label for="address">Alamat</label>
            <textarea id="address" name="address" placeholder="Alamat domisili anggota">{{ old('address') }}</textarea>
        </div>

        <div class="member-field">
            <label for="joined_at">Tanggal Bergabung</label>
            <input id="joined_at" type="date" name="joined_at" value="{{ old('joined_at', now()->toDateString()) }}" required>
        </div>

        <div class="member-form-actions">
            <button type="submit" class="btn">Simpan</button>
            <a href="{{ route('members.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</section>
@endsection