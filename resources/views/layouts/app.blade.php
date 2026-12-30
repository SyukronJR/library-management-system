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
            --bg: #F7FBFC;
            --ice: #D6E6F2;
            --sky: #B9D7EA;
            --accent: #769FCD;
            --accent-deep: #4E78A6;
            --ink: #1E3347;
            --muted: #556C82;
            --line: rgba(30, 51, 71, 0.14);
            --panel: #FFFFFF;

            --sidebar-bg: #3F6284;
            --sidebar-border: rgba(255, 255, 255, 0.14);
            --sidebar-ink: #EAF2F8;
            --sidebar-muted: #BDD3E6;
            --sidebar-hover: rgba(255, 255, 255, 0.11);
            --sidebar-active: #567EA4;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--bg);
            color: var(--ink);
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        .app-shell {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 256px;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--sidebar-border);
            color: var(--sidebar-ink);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 28px 18px;
        }
        .brand-block {
            padding: 0 10px 22px;
            border-bottom: 1px solid var(--sidebar-border);
            margin-bottom: 18px;
        }
        .brand-kicker {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            color: var(--sidebar-muted);
        }
        .brand-title {
            margin: 6px 0 0;
            font-family: 'Fraunces', Georgia, serif;
            font-size: 26px;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: #FFFFFF;
            text-decoration: none;
            display: block;
        }
        .side-nav {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .nav-item {
            position: relative;
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 11px 14px;
            border-radius: 8px;
            color: var(--sidebar-ink);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: background 0.15s ease, color 0.15s ease;
        }
        .nav-item svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
        .nav-item:hover {
            background: var(--sidebar-hover);
            color: #FFFFFF;
        }
        .nav-item.active {
            background: var(--sidebar-active);
            color: #FFFFFF;
            font-weight: 700;
            box-shadow: inset 3px 0 0 var(--ice);
        }
        .side-footer {
            border-top: 1px solid var(--sidebar-border);
            padding-top: 16px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .admin-meta {
            padding: 0 6px;
        }
        .admin-name {
            font-size: 13px;
            font-weight: 700;
            color: #FFFFFF;
        }
        .admin-role {
            font-size: 11px;
            color: var(--sidebar-muted);
            letter-spacing: 0.06em;
            text-transform: uppercase;
            margin-top: 2px;
        }
        .side-footer .btn-outline {
            background: rgba(255, 255, 255, 0.09);
            border-color: rgba(255, 255, 255, 0.28);
            color: #FFFFFF;
        }
        .side-footer .btn-outline:hover {
            background: rgba(255, 255, 255, 0.18);
            border-color: #FFFFFF;
            color: #FFFFFF;
        }
        .content-area {
            margin-left: 256px;
            flex: 1;
            padding: 36px 40px 64px;
            min-width: 0;
        }
        .content-inner {
            max-width: 1120px;
        }
        .page-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--line);
            margin-bottom: 28px;
            flex-wrap: wrap;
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
            margin: 8px 0 0;
            font-size: 13px;
            color: var(--muted);
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 18px;
            border-radius: 8px;
            border: 1px solid var(--accent-deep);
            background: var(--accent);
            color: var(--ink);
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.15s ease, color 0.15s ease;
        }
        .btn:hover {
            background: var(--accent-deep);
            color: var(--bg);
        }
        .btn-outline {
            background: transparent;
            border-color: var(--line);
            color: var(--ink);
            font-weight: 600;
        }
        .btn-outline:hover {
            background: var(--sky);
            border-color: var(--accent-deep);
            color: var(--ink);
        }
        .panel {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 12px;
            overflow: hidden;
        }
        .notice {
            margin-bottom: 20px;
            padding: 12px 16px;
            border-radius: 8px;
            background: var(--ice);
            border-left: 4px solid var(--accent-deep);
            font-size: 14px;
            color: var(--ink);
        }
        .notice-err {
            background: #EDF3F8;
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
            padding: 13px 20px;
            background: var(--bg);
            border-bottom: 1px solid var(--line);
        }
        .tbl td {
            padding: 15px 20px;
            border-bottom: 1px solid var(--line);
            vertical-align: middle;
        }
        .tbl tbody tr:hover td {
            background: rgba(214, 230, 242, 0.25);
        }
        .tbl tr:last-child td {
            border-bottom: none;
        }
        .num {
            font-variant-numeric: tabular-nums;
        }
        @media (max-width: 900px) {
            .sidebar {
                position: static;
                width: 100%;
                border-right: none;
                border-bottom: 1px solid var(--sidebar-border);
                padding: 18px;
            }
            .app-shell { flex-direction: column; }
            .content-area { margin-left: 0; padding: 24px 18px 48px; }
        }
    </style>
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div>
            <div class="brand-block">
                <span class="brand-kicker">Sistem Arsip</span>
                <a href="{{ route('dashboard') }}" class="brand-title">Perpustakaan</a>
            </div>

            <nav class="side-nav" aria-label="Navigasi Panel Admin">
                <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('categories.index') }}" class="nav-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24"><path d="M4 6h7l2 2h7v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6z"/></svg>
                    <span>Kategori</span>
                </a>
                <a href="{{ route('books.index') }}" class="nav-item {{ request()->routeIs('books.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                    <span>Buku</span>
                </a>
                <a href="{{ route('members.index') }}" class="nav-item {{ request()->routeIs('members.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    <span>Anggota</span>
                </a>
                <a href="{{ route('loans.index') }}" class="nav-item {{ request()->routeIs('loans.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24"><path d="M8 7h12m0 0-4-4m4 4-4 4"/><path d="M16 17H4m0 0 4 4m-4-4 4-4"/></svg>
                    <span>Peminjaman</span>
                </a>
            </nav>
        </div>

        <div class="side-footer">
            <div class="admin-meta">
                <div class="admin-name">{{ auth()->user()->name ?? 'Admin' }}</div>
                <div class="admin-role">{{ auth()->user()->role ?? 'ADMIN' }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button type="submit" class="btn btn-outline" style="width:100%;">Keluar</button>
            </form>
        </div>
    </aside>

    <main class="content-area">
        <div class="content-inner">
            @if (session('success'))
                <div class="notice">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="notice notice-err">{{ $errors->first() }}</div>
            @endif

            @yield('content')
        </div>
    </main>
</div>
</body>
</html>