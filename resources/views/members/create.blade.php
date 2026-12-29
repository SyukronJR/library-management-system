<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Anggota</title>
</head>
<body style="font-family: sans-serif; background: #F8F0E1; padding: 24px;">
    <div style="max-width: 600px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 10px;">
        <h2 style="margin-top: 0; color: #0D6E5D;">Tambah Anggota</h2>

        @if ($errors->any())
            <p style="color: #b91c1c;">{{ $errors->first() }}</p>
        @endif

        <form method="POST" action="{{ route('members.store') }}">
            @csrf
            <div style="margin-bottom: 10px;">
                <label>Kode Anggota</label><br>
                <input type="text" name="member_code" value="{{ old('member_code', 'AGT-') }}" required style="width: 100%; padding: 8px;">
            </div>
            <div style="margin-bottom: 10px;">
                <label>Nama</label><br>
                <input type="text" name="name" value="{{ old('name') }}" required style="width: 100%; padding: 8px;">
            </div>
            <div style="margin-bottom: 10px;">
                <label>No. HP</label><br>
                <input type="text" name="phone" value="{{ old('phone') }}" style="width: 100%; padding: 8px;">
            </div>
            <div style="margin-bottom: 10px;">
                <label>Alamat</label><br>
                <textarea name="address" rows="3" style="width: 100%; padding: 8px;">{{ old('address') }}</textarea>
            </div>
            <div style="margin-bottom: 10px;">
                <label>Status</label><br>
                <select name="status" style="width: 100%; padding: 8px;">
                    <option value="ACTIVE" @selected(old('status') === 'ACTIVE')>ACTIVE</option>
                    <option value="SUSPENDED" @selected(old('status') === 'SUSPENDED')>SUSPENDED</option>
                </select>
            </div>
            <div style="margin-bottom: 16px;">
                <label>Tanggal Bergabung</label><br>
                <input type="date" name="joined_at" value="{{ old('joined_at', date('Y-m-d')) }}" required style="width: 100%; padding: 8px;">
            </div>
            <button type="submit" style="padding: 10px 18px; background: #0D6E5D; color: #fff; border: none; border-radius: 6px;">Simpan</button>
            <a href="{{ route('members.index') }}" style="margin-left: 10px;">Batal</a>
        </form>
    </div>
</body>
</html>