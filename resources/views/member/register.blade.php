@extends('layouts.catalog')

@section('title', 'Daftar Anggota')

@section('content')
<div style="max-width:520px; margin:24px auto;">
    <section class="panel" style="padding:28px;">
        <h1 style="margin:0 0 6px; font-family:'Fraunces',serif; font-size:26px;">Daftar Anggota</h1>
        <p style="margin:0 0 20px; color:var(--muted); font-size:13px;">Buat akun anggota perpustakaan untuk meminjam buku.</p>

        <form method="POST" action="{{ route('member.register.submit') }}">
            @csrf
            <div style="margin-bottom:14px;">
                <label style="display:block; font-size:12px; font-weight:700; margin-bottom:6px;">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required style="width:100%; padding:10px 12px; border-radius:8px; border:1px solid var(--line); background:var(--bg);">
            </div>
            <div style="margin-bottom:14px;">
                <label style="display:block; font-size:12px; font-weight:700; margin-bottom:6px;">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required style="width:100%; padding:10px 12px; border-radius:8px; border:1px solid var(--line); background:var(--bg);">
            </div>
            <div style="margin-bottom:14px;">
                <label style="display:block; font-size:12px; font-weight:700; margin-bottom:6px;">No. HP</label>
                <input type="text" name="phone" value="{{ old('phone') }}" style="width:100%; padding:10px 12px; border-radius:8px; border:1px solid var(--line); background:var(--bg);">
            </div>
            <div style="margin-bottom:14px;">
                <label style="display:block; font-size:12px; font-weight:700; margin-bottom:6px;">Alamat</label>
                <textarea name="address" rows="3" style="width:100%; padding:10px 12px; border-radius:8px; border:1px solid var(--line); background:var(--bg);">{{ old('address') }}</textarea>
            </div>
            <div style="display:grid; grid-template-columns:repeat(2, minmax(0, 1fr)); gap:12px; margin-bottom:18px;">
                <div>
                    <label style="display:block; font-size:12px; font-weight:700; margin-bottom:6px;">Password</label>
                    <input type="password" name="password" required style="width:100%; padding:10px 12px; border-radius:8px; border:1px solid var(--line); background:var(--bg);">
                </div>
                <div>
                    <label style="display:block; font-size:12px; font-weight:700; margin-bottom:6px;">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" required style="width:100%; padding:10px 12px; border-radius:8px; border:1px solid var(--line); background:var(--bg);">
                </div>
            </div>
            <button type="submit" class="btn" style="width:100%;">Buat Akun Anggota</button>
        </form>

        <p style="margin:16px 0 0; font-size:13px; color:var(--muted); text-align:center;">
            Sudah punya akun? <a href="{{ route('member.login') }}" style="color:var(--accent-deep); font-weight:700; text-decoration:none;">Masuk Anggota</a>
        </p>
    </section>
</div>
@endsection