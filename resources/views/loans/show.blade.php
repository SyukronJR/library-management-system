<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Peminjaman - {{ $loan->loan_code }}</title>
</head>
<body style="font-family: sans-serif; background: #F8F0E1; padding: 24px;">
    <div style="max-width: 780px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 10px;">
        <h2 style="margin-top: 0; color: #0D6E5D;">Detail Peminjaman: {{ $loan->loan_code }}</h2>

        @if (session('success'))
            <p style="color: #0D6E5D;">{{ session('success') }}</p>
        @endif
        @if ($errors->any())
            <p style="color: #b91c1c;">{{ $errors->first() }}</p>
        @endif

        <p><strong>Anggota:</strong> {{ $loan->member->member_code }} - {{ $loan->member->name }}</p>
        <p><strong>Petugas:</strong> {{ $loan->user->name }}</p>
        <p><strong>Tanggal Pinjam:</strong> {{ $loan->loan_date->format('Y-m-d') }} | <strong>Jatuh Tempo:</strong> {{ $loan->due_date->format('Y-m-d') }}</p>
        <p><strong>Status:</strong> {{ $loan->status }} | <strong>Denda:</strong> Rp {{ number_format($loan->fine_amount, 0, ',', '.') }}</p>

        <table border="1" cellpadding="8" cellspacing="0" width="100%" style="border-collapse: collapse; margin-bottom: 20px;">
            <thead>
                <tr style="background: #f3f4f6;">
                    <th>Buku</th>
                    <th>Qty</th>
                    <th>Kondisi Kembali</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($loan->details as $detail)
                    <tr>
                        <td>{{ $detail->book->title }}</td>
                        <td>{{ $detail->qty }}</td>
                        <td>{{ $detail->condition_return ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if ($loan->status !== 'RETURNED')
            <form method="POST" action="{{ route('loans.return', $loan) }}" style="background: #f9fafb; padding: 16px; border-radius: 8px;">
                @csrf
                <h3 style="margin-top: 0;">Proses Pengembalian</h3>
                <div style="margin-bottom: 10px;">
                    <label>Tanggal Kembali</label><br>
                    <input type="date" name="return_date" value="{{ date('Y-m-d') }}" required style="padding: 8px;">
                </div>
                <div style="margin-bottom: 12px;">
                    <label>Kondisi Buku</label><br>
                    <select name="condition_return" required style="padding: 8px;">
                        <option value="GOOD">GOOD (Baik)</option>
                        <option value="DAMAGED">DAMAGED (Rusak +Rp5.000/buku)</option>
                        <option value="LOST">LOST (Hilang +Rp50.000/buku)</option>
                    </select>
                </div>
                <button type="submit" style="padding: 10px 18px; background: #0D6E5D; color: #fff; border: none; border-radius: 6px;">Konfirmasi Pengembalian</button>
            </form>
        @endif

        <p style="margin-top: 16px;"><a href="{{ route('loans.index') }}">← Kembali ke Daftar Peminjaman</a></p>
    </div>
</body>
</html>