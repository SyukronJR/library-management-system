<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Katalog') — Perpustakaan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #F7FBFC;
            --ice: #D6E6F2;
            --sky: #B9D7EA;
            --accent: #769FCD;
            --accent-deep: #3F6284;
            --ink: #1E3347;
            --muted: #556C82;
            --line: rgba(30, 51, 71, 0.14);
            --panel: #FFFFFF;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--bg);
            color: var(--ink);
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        .topbar {
            position: sticky;
            top: 0;
            z-index: 20;
            background: rgba(247, 251, 252, 0.92);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--line);
        }
        .topbar-inner {
            max-width: 1180px;
            margin: 0 auto;
            padding: 14px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }
        .brand {
            text-decoration: none;
            color: var(--ink);
            display: flex;
            align-items: baseline;
            gap: 10px;
        }
        .brand-name {
            font-family: 'Fraunces', Georgia, serif;
            font-size: 24px;
            font-weight: 700;
        }
        .brand-tag {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: var(--accent-deep);
        }
        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 16px;
            border-radius: 8px;
            border: 1px solid var(--accent-deep);
            background: var(--accent-deep);
            color: #FFFFFF;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }
        .btn:hover { background: #33516E; }
        .btn-outline {
            background: var(--panel);
            border-color: var(--line);
            color: var(--ink);
        }
        .btn-outline:hover {
            background: var(--ice);
            border-color: var(--accent-deep);
        }
        .page-wrap {
            max-width: 1180px;
            margin: 0 auto;
            padding: 32px 24px 64px;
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
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a href="{{ route('catalog.index') }}" class="brand">
                <span class="brand-name">Perpustakaan</span>
                <span class="brand-tag">Katalog</span>
            </a>

            <div class="nav-actions">
                @auth('member')
                    <a href="{{ route('member.loans') }}" class="btn btn-outline">Pinjaman Saya</a>
                    <form method="POST" action="{{ route('member.logout') }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="btn btn-outline">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('member.login') }}" class="btn btn-outline">Masuk Anggota</a>
                    <a href="{{ route('member.register') }}" class="btn">Daftar Anggota</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="page-wrap">
        @if (session('success'))
            <div class="notice">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="notice">{{ $errors->first() }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>