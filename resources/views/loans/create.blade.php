<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Peminjaman</title>
</head>
<body style="font-family: sans-serif; background: #F8F0E1; padding: 24px;">
    <div style="max-width: 620px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 10px;">
        <h2 style="margin-top: 0; color: #0D6E5D;">Transaksi Peminjaman Baru</h2>

        @if ($errors->any())
            <p style="color: #b91c1c;">{{ $errors->first() }}</p>
        @endif

        <form method="POST" action="{{ route('loans.store') }}">
            @csrf

            <div style="margin-bottom: 10px;">
                <label>Anggota (Aktif)</label><br>
                <select name="member_id" required style="width: 100%; padding: 8px;">
                    <option value="">-- Pilih Anggota --</option>
                    @foreach ($members as $member)
                        <option value="{{ $member->id }}" @selected(old('member_id') == $member->id)>
                            {{ $member->member_code }} - {{ $member->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 10px;">
                <label>Buku (Stok Tersedia)</label><br>
                <select name="book_id" required style="width: 100%; padding: 8px;">
                    <option value="">-- Pilih Buku --</option>
                    @foreach ($books as $book)
                        <option value="{{ $book->id }}" @selected(old('book_id') == $book->id)>
                            {{ $book->title }} (Tersedia: {{ $book->stock_available }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 10px;">
                <label>Jumlah Pinjam</label><br>
                <input type="number" name="qty" min="1" value="{{ old('qty', 1) }}" required style="width: 100%; padding: 8px;">
            </div>

            <div style="margin-bottom: 10px;">
                <label>Tanggal Pinjam</label><br>
                <input type="date" name="loan_date" value="{{ old('loan_date', date('Y-m-d')) }}" required style="width: 100%; padding: 8px;">
            </div>

            <div style="margin-bottom: 16px;">
                <label>Jatuh Tempo</label><br>
                <input type="date" name="due_date" value="{{ old('due_date', date('Y-m-d', strtotime('+7 days'))) }}" required style="width: 100%; padding: 8px;">
            </div>

            <button type="submit" style="padding: 10px 18px; background: #0D6E5D; color: #fff; border: none; border-radius: 6px;">Simpan Peminjaman</button>
            <a href="{{ route('loans.index') }}" style="margin-left: 10px;">Kembali</a>
        </form>
    </div>
</body>
</html>