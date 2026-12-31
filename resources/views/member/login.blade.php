@extends('layouts.catalog')

@section('title', 'Masuk Anggota')

@section('content')
<div style="max-width:440px; margin:24px auto;">
    <section class="panel" style="padding:28px;">
        <h1 style="margin:0 0 6px; font-family:'Fraunces',serif; font-size:26px;">Masuk Anggota</h1>
        <p style="margin:0 0 20px; color:var(--muted); font-size:13px;">Masuk untuk mengajukan peminjaman dan melihat riwayat.</p>

        <form method="POST" action="{{ route('member.login.submit') }}">
            @csrf
            <div style="margin-bottom:14px;">
                <label style="display:block; font-size:12px; font-weight:700; margin-bottom:6px;">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required style="width:100%; padding:10px 12px; border-radius:8px; border:1px solid var(--line); background:var(--bg);">
            </div>
            <div style="margin-bottom:16px;">
                <label style="display:block; font-size:12px; font-weight:700; margin-bottom:6px;">Password</label>
                <input type="password" name="password" required style="width:100%; padding:10px 12px; border-radius:8px; border:1px solid var(--line); background:var(--bg);">
            </div>
            <button type="submit" class="btn" style="width:100%;">Masuk</button>
        </form>

        <p style="margin:16px 0 0; font-size:13px; color:var(--muted); text-align:center;">
            Belum punya akun? <a href="{{ route('member.register') }}" style="color:var(--accent-deep); font-weight:700; text-decoration:none;">Daftar Anggota</a>
        </p>
    </section>
</div>
@endsection