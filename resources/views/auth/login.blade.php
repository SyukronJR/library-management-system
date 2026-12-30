<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Perpustakaan</title>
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
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background:
                radial-gradient(circle at 18% 15%, rgba(185, 215, 234, 0.45), transparent 48%),
                radial-gradient(circle at 85% 85%, rgba(118, 159, 205, 0.22), transparent 52%),
                var(--bg);
            color: var(--ink);
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        .login-card {
            width: 100%;
            max-width: 410px;
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 32px 30px;
            box-shadow: 0 14px 36px rgba(30, 51, 71, 0.08);
        }
        .brand-head {
            text-align: center;
            margin-bottom: 24px;
        }
        .brand-icon {
            width: 48px;
            height: 48px;
            margin: 0 auto 14px;
            border-radius: 12px;
            background: var(--accent-deep);
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .brand-icon svg {
            width: 24px;
            height: 24px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
        .brand-kicker {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            color: var(--accent-deep);
        }
        .login-title {
            margin: 6px 0 0;
            font-family: 'Fraunces', Georgia, serif;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--ink);
        }
        .login-sub {
            margin: 6px 0 0;
            font-size: 13px;
            color: var(--muted);
        }
        .alert-err {
            margin-bottom: 18px;
            padding: 11px 14px;
            border-radius: 8px;
            background: #EDF3F8;
            border-left: 4px solid var(--accent-deep);
            color: var(--ink);
            font-size: 13px;
            font-weight: 600;
        }
        .field {
            margin-bottom: 16px;
        }
        .field label {
            display: block;
            margin-bottom: 6px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--muted);
        }
        .field input {
            width: 100%;
            padding: 11px 13px;
            border-radius: 8px;
            border: 1px solid var(--line);
            background: var(--bg);
            color: var(--ink);
            font-family: inherit;
            font-size: 14px;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .field input:focus {
            outline: none;
            border-color: var(--accent-deep);
            box-shadow: 0 0 0 3px rgba(118, 159, 205, 0.25);
            background: #FFFFFF;
        }
        .password-wrap {
            position: relative;
        }
        .password-wrap input {
            padding-right: 44px;
        }
        .toggle-pass {
            position: absolute;
            top: 50%;
            right: 10px;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: var(--muted);
            cursor: pointer;
            padding: 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
        }
        .toggle-pass:hover {
            color: var(--ink);
            background: var(--ice);
        }
        .toggle-pass svg {
            width: 18px;
            height: 18px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.8;
        }
        .btn-submit {
            width: 100%;
            margin-top: 6px;
            padding: 12px 18px;
            border-radius: 8px;
            border: 1px solid var(--accent-deep);
            background: var(--accent-deep);
            color: #FFFFFF;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.15s ease, transform 0.05s ease;
        }
        .btn-submit:hover {
            background: #33516E;
        }
        .btn-submit:active {
            transform: translateY(1px);
        }
    </style>
</head>
<body>
    <main class="login-card">
        <div class="brand-head">
            <div class="brand-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                </svg>
            </div>
            <span class="brand-kicker">Sistem Arsip</span>
            <h1 class="login-title">Perpustakaan</h1>
            <p class="login-sub">Masuk untuk mengelola katalog dan peminjaman.</p>
        </div>

        @if ($errors->any())
            <div class="alert-err">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            </div>

            <div class="field">
                <label for="password">Password</label>
                <div class="password-wrap">
                    <input id="password" type="password" name="password" required autocomplete="current-password">
                    <button type="button" class="toggle-pass" onclick="togglePassword()" aria-label="Tampilkan atau sembunyikan password">
                        <svg id="eyeIcon" viewBox="0 0 24 24">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-submit">Masuk</button>
        </form>
    </main>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
        }
    </script>
</body>
</html>