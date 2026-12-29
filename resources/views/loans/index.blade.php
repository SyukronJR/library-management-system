<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Peminjaman</title>
</head>
<body style="font-family: sans-serif; background: #F8F0E1; padding: 24px;">
    <div style="max-width: 1020px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 10px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <h2 style="margin: 0; color: #0D6E5D;">Daftar Peminjaman</h2>
            <div style="display: flex; gap: 10px;">
                <a href="/dashboard">Dashboard</a>
                <a href="{{ route('books.index') }}">Buku</a>
                <a href="{{ route('members.index') }}">Anggota</a>
                <a href="{{ route('loans.create') }}" style="padding: 8px 14px; background: #0D6E5D; color: #fff; text-decoration: none; border-radius: 6px;">+ Pinjam Buku</a>
            </div>
        </div>

        @if (session('success'))
            <p style="color: #0D6E5D;">{{ session('success') }}</p>
        @endif

        <table border="1" cellpadding="8" cellspacing="0" width="100%" style="border-collapse: collapse;">
            <thead>
                <tr style="background: #f3f4f6;">
                    <th>Kode</th>
                    <th>Anggota</th>
                    <th>Tgl Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Status</th>
                    <th>Denda</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($loans as $loan)
                    <tr>
                        <td>{{ $loan->loan_code }}</td>
                        <td>{{ $loan->member->name }}</td>
                        <td>{{ $loan->loan_date->format('Y-m-d') }}</td>
                        <td>{{ $loan->due_date->format('Y-m-d') }}</td>
                        <td>{{ $loan->status }}</td>
                        <td>Rp {{ number_format($loan->fine_amount, 0, ',', '.') }}</td>
                        <td><a href="{{ route('loans.show', $loan) }}">Detail / Kembali</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" align="center">Belum ada transaksi peminjaman.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 14px;">
            {{ $loans->links() }}
        </div>
    </div>
</body>
</html>