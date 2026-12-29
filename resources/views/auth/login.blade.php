<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Perpustakaan</title>
</head>
<body style="font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background: #F8F0E1;">
    <form method="POST" action="/login" style="background: #fff; padding: 28px; border-radius: 10px; width: 340px; border: 1px solid #ddd;">
        @csrf
        <h2 style="margin-top: 0; color: #0D6E5D;">Login Perpustakaan</h2>

        @if ($errors->any())
            <p style="color: #b91c1c; font-size: 14px;">{{ $errors->first() }}</p>
        @endif

        <div style="margin-bottom: 12px;">
            <label>Email</label><br>
            <input type="email" name="email" value="{{ old('email') }}" required style="width: 100%; padding: 8px; margin-top: 4px;">
        </div>

        <div style="margin-bottom: 16px;">
            <label>Password</label><br>
            <input type="password" name="password" required style="width: 100%; padding: 8px; margin-top: 4px;">
        </div>

        <button type="submit" style="width: 100%; padding: 10px; background: #0D6E5D; color: #fff; border: none; border-radius: 6px; cursor: pointer;">
            Masuk
        </button>
    </form>
</body>
</html>