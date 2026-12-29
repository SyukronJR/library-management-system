<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Buku</title>
</head>
<body style="font-family: sans-serif; background: #F8F0E1; padding: 24px;">
    <div style="max-width: 980px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 10px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <h2 style="margin: 0; color: #0D6E5D;">Manajemen Buku</h2>
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('categories.index') }}">Kategori</a>
                <a href="{{ route('books.create') }}" style="padding: 8px 14px; background: #0D6E5D; color: #fff; text-decoration: none; border-radius: 6px;">+ Tambah Buku</a>
            </div>
        </div>

        @if (session('success'))
            <p style="color: #0D6E5D;">{{ session('success') }}</p>
        @endif
        @if ($errors->any())
            <p style="color: #b91c1c;">{{ $errors->first() }}</p>
        @endif

        <form method="GET" action="{{ route('books.index') }}" style="margin-bottom: 16px; display: flex; gap: 8px;">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari judul, penulis, atau ISBN..." style="padding: 8px; flex: 1;">
            <button type="submit" style="padding: 8px 14px;">Cari</button>
        </form>

        <table border="1" cellpadding="8" cellspacing="0" width="100%" style="border-collapse: collapse;">
            <thead>
                <tr style="background: #f3f4f6;">
                    <th>ISBN</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Penulis</th>
                    <th>Stok (Tersedia/Total)</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($books as $book)
                    <tr>
                        <td>{{ $book->isbn }}</td>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->category->name ?? '-' }}</td>
                        <td>{{ $book->author }}</td>
                        <td>{{ $book->stock_available }} / {{ $book->stock_total }}</td>
                        <td style="display: flex; gap: 6px;">
                            <a href="{{ route('books.edit', $book) }}">Edit</a>
                            <form method="POST" action="{{ route('books.destroy', $book) }}" onsubmit="return confirm('Hapus buku ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" align="center">Belum ada buku.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 14px;">
            {{ $books->links() }}
        </div>
    </div>
</body>
</html>