<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Buku</title>
</head>
<body style="font-family: sans-serif; background: #F8F0E1; padding: 24px;">
    <div style="max-width: 820px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 10px;">
        <h2 style="margin-top: 0; color: #0D6E5D;">Kategori Buku</h2>

        @if (session('success'))
            <p style="color: #0D6E5D;">{{ session('success') }}</p>
        @endif
        @if ($errors->any())
            <p style="color: #b91c1c;">{{ $errors->first() }}</p>
        @endif

        <form method="POST" action="{{ route('categories.store') }}" style="display: flex; gap: 8px; margin-bottom: 20px;">
            @csrf
            <input type="text" name="name" placeholder="Nama kategori" required style="padding: 8px; flex: 1;">
            <input type="text" name="description" placeholder="Deskripsi (opsional)" style="padding: 8px; flex: 2;">
            <button type="submit" style="padding: 8px 16px; background: #0D6E5D; color: #fff; border: none; border-radius: 6px;">Tambah</button>
        </form>

        <table border="1" cellpadding="8" cellspacing="0" width="100%" style="border-collapse: collapse;">
            <thead>
                <tr style="background: #f3f4f6;">
                    <th>Nama</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Buku</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->description ?? '-' }}</td>
                        <td>{{ $category->books_count }}</td>
                        <td>
                            <form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" align="center">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>