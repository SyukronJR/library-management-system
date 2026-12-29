<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota</title>
</head>
<body style="font-family: sans-serif; background: #F8F0E1; padding: 24px;">
    <div style="max-width: 980px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 10px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <h2 style="margin: 0; color: #0D6E5D;">Data Anggota</h2>
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('books.index') }}">Buku</a>
                <a href="{{ route('categories.index') }}">Kategori</a>
                <a href="{{ route('members.create') }}" style="padding: 8px 14px; background: #0D6E5D; color: #fff; text-decoration: none; border-radius: 6px;">+ Tambah Anggota</a>
            </div>
        </div>

        @if (session('success'))
            <p style="color: #0D6E5D;">{{ session('success') }}</p>
        @endif
        @if ($errors->any())
            <p style="color: #b91c1c;">{{ $errors->first() }}</p>
        @endif

        <form method="GET" action="{{ route('members.index') }}" style="margin-bottom: 16px; display: flex; gap: 8px;">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama, kode, atau no. HP..." style="padding: 8px; flex: 1;">
            <button type="submit" style="padding: 8px 14px;">Cari</button>
        </form>

        <table border="1" cellpadding="8" cellspacing="0" width="100%" style="border-collapse: collapse;">
            <thead>
                <tr style="background: #f3f4f6;">
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>HP</th>
                    <th>Status</th>
                    <th>Bergabung</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($members as $member)
                    <tr>
                        <td>{{ $member->member_code }}</td>
                        <td>{{ $member->name }}</td>
                        <td>{{ $member->phone ?? '-' }}</td>
                        <td>{{ $member->status }}</td>
                        <td>{{ $member->joined_at->format('Y-m-d') }}</td>
                        <td style="display: flex; gap: 6px;">
                            <a href="{{ route('members.edit', $member) }}">Edit</a>
                            <form method="POST" action="{{ route('members.destroy', $member) }}" onsubmit="return confirm('Hapus anggota ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" align="center">Belum ada anggota.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 14px;">
            {{ $members->links() }}
        </div>
    </div>
</body>
</html>