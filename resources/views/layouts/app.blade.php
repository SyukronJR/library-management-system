<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — Perpustakaan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --emerald: #0D6E5D;
            --cream: #F8F0E1;
            --paper: #FCF8F0;
            --ink: #18201E;
            --muted: #5C6864;
            --line: rgba(24, 32, 30, 0.16);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--cream);
            color: var(--ink);
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        .wrap {
            max-width: 1240px;
            margin: 0 auto;
            padding: 24px 28px 56px;
        }
        .topbar {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 24px;
            padding-bottom: 18px;
            border-bottom: 1px solid var(--ink);
            flex-wrap: wrap;
        }
        .brand {
            font-family: 'Fraunces', Georgia, serif;
            font-size: 26px;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--emerald);
            text-decoration: none;
        }
        .nav {
            display: flex;
            align-items: center;
            gap: 22px;
            flex-wrap: wrap;
        }
        .nav a {
            color: var(--ink);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            padding: 6px 0;
            border-bottom: 2px solid transparent;
        }
        .nav a:hover {
            color: var(--emerald);
        }
        .nav a.active {
            color: var(--emerald);
            font-weight: 700;
            border-bottom-color: var(--emerald);
        }
        .session-bar {
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 13px;
            color: var(--muted);
        }
        .btn {
            display: inline-block;
            padding: 9px 16px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border-radius: 2px;
            border: 1px solid var(--emerald);
            background: var(--emerald);
            color: var(--cream);
        }
        .btn:hover {
            background: var(--ink);
            border-color: var(--ink);
        }
        .btn-ghost {
            background: transparent;
            color: var(--ink);
            border-color: var(--line);
        }
        .btn-ghost:hover {
            border-color: var(--ink);
            background: transparent;
        }
        .page-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 16px;
            margin: 28px 0 22px;
        }
        .page-title {
            margin: 0;
            font-family: 'Fraunces', Georgia, serif;
            font-size: 34px;
            font-weight: 600;
            letter-spacing: -0.025em;
            line-height: 1.1;
        }
        .page-sub {
            margin: 6px 0 0;
            font-size: 14px;
            color: var(--muted);
        }
        .panel {
            background: var(--paper);
            border: 1px solid var(--line);
            border-radius: 2px;
        }
        .notice {
            margin-top: 18px;
            padding: 11px 14px;
            border-left: 3px solid var(--emerald);
            background: var(--paper);
            font-size: 14px;
        }
        .notice-err {
            border-left-color: var(--ink);
            font-weight: 600;
        }
        .tbl {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        .tbl th {
            text-align: left;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--muted);
            font-weight: 700;
            padding: 12px 18px;
            border-bottom: 1px solid var(--ink);
        }
        .tbl td {
            padding: 14px 18px;
            border-bottom: 1px solid var(--line);
            vertical-align: middle;
        }
        .tbl tr:last-child td {
            border-bottom: none;
        }
        .num {
            font-variant-numeric: tabular-nums;
        }
        @media (max-width: 820px) {
            .topbar, .page-head { flex-direction: column; align-items: flex-start; }
            .wrap { padding: 18px 16px 40px; }
        }
    </style>
</head>
<body>
<div class="wrap">
    <header class="topbar">
        <a href="{{ route('dashboard') }}" class="brand">Perpustakaan</a>

        <nav class="nav">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">Kategori</a>
            <a href="{{ route('books.index') }}" class="{{ request()->routeIs('books.*') ? 'active' : '' }}">Buku</a>
            <a href="{{ route('members.index') }}" class="{{ request()->routeIs('members.*') ? 'active' : '' }}">Anggota</a>
            <a href="{{ route('loans.index') }}" class="{{ request()->routeIs('loans.*') ? 'active' : '' }}">Peminjaman</a>
        </nav>

        <div class="session-bar">
            <span>{{ auth()->user()->name ?? 'Admin' }} · {{ auth()->user()->role ?? 'ADMIN' }}</span>
            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button type="submit" class="btn btn-ghost">Keluar</button>
            </form>
        </div>
    </header>

    @if (session('success'))
        <div class="notice">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="notice notice-err">{{ $errors->first() }}</div>
    @endif

    @yield('content')
</div>
</body>
</html>