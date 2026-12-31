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
            --bg: #f6f3ec;
            --surface: #ffffff;
            --ink: #17231e;
            --muted: #5f6d66;
            --line: rgba(23, 35, 30, 0.10);
            --forest: #1f3b2d;
            --forest-dark: #14271e;
            --cream: #f8f0e1;
            --accent: #0d6e5d;
            --soft-accent: #e7f2ee;
            --radius-lg: 18px;
            --radius-md: 12px;
            --shadow-sm: 0 4px 16px rgba(23, 35, 30, 0.04);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--ink);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        .container {
            max-width: 1140px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .site-header {
            position: sticky;
            top: 0;
            z-index: 30;
            background: rgba(246, 243, 236, 0.88);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--line);
        }

        .header-bar {
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--ink);
        }

        .brand-mark {
            width: 30px;
            height: 30px;
            border-radius: 9px;
            background: var(--forest);
            color: var(--cream);
            display: grid;
            place-items: center;
            font-family: 'Fraunces', serif;
            font-weight: 700;
            font-size: 15px;
        }

        .brand-name {
            font-family: 'Fraunces', serif;
            font-size: 18px;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .brand-tag {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 2px 8px;
            border-radius: 999px;
            background: var(--soft-accent);
            color: var(--accent);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 15px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .btn-primary {
            background: var(--forest);
            color: var(--cream);
        }

        .btn-primary:hover { background: var(--forest-dark); }

        .btn-outline {
            background: var(--surface);
            color: var(--ink);
            border-color: var(--line);
        }

        .btn-outline:hover { background: var(--cream); }

        main {
            padding: 24px 0 56px;
        }

        .flash {
            margin-bottom: 16px;
            padding: 12px 16px;
            border-radius: var(--radius-md);
            font-size: 13.5px;
        }

        .flash-success {
            background: var(--soft-accent);
            color: var(--accent);
            border: 1px solid rgba(13, 110, 93, 0.2);
        }

        .flash-error {
            background: #fdf0ed;
            color: #9e2a18;
            border: 1px solid rgba(180, 52, 32, 0.22);
        }

        .site-footer {
            border-top: 1px solid var(--line);
            padding: 18px 0 28px;
            color: var(--muted);
            font-size: 12.5px;
        }

        .footer-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        @media (max-width: 600px) {
            .brand-tag { display: none; }
            .btn { padding: 7px 12px; font-size: 12.5px; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <header class="site-header">
        <div class="container">
            <div class="header-bar">
                <a href="{{ route('catalog.index') }}" class="brand">
                    <span class="brand-mark">P</span>
                    <span class="brand-name">Perpustakaan</span>
                    <span class="brand-tag">Katalog</span>
                </a>

                <nav class="nav-actions">
                    @auth('member')
                        <a href="{{ route('member.loans') }}" class="btn btn-outline">Pinjaman Saya</a>
                        <form method="POST" action="{{ route('member.logout') }}" style="margin:0;">
                            @csrf
                            <button type="submit" class="btn btn-primary">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('member.login') }}" class="btn btn-outline">Masuk Anggota</a>
                        <a href="{{ route('member.register') }}" class="btn btn-primary">Daftar Anggota</a>
                    @endauth
                </nav>
            </div>
        </div>
    </header>

    <main>
        <div class="container">
            @if (session('success'))
                <div class="flash flash-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="flash flash-error">{{ $errors->first() }}</div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <span>Perpustakaan Digital · Peminjaman Mandiri &amp; Meja Pustakawan</span>
            <span>Laravel 13</span>
        </div>
    </footer>
</body>
</html>