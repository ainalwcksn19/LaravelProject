<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Jurusan</title>
</head>
<body style="max-width:500px; margin:40px auto; padding:0 16px; font-family:sans-serif;">
    <h1 style="margin-bottom:24px;">Tambah Data Jurusan</h1>

    <form action="{{ route('jurusan.store') }}" method="POST">
        @csrf

        <div style="margin-bottom:16px;">
            <label style="display:block; margin-bottom:4px;">Kode Jurusan</label>
            <input type="text" name="kode" value="{{ old('kode') }}" style="width:100%; padding:8px; box-sizing:border-box;">
            @error('kode')
                <p style="margin:4px 0 0 0;">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom:16px;">
            <label style="display:block; margin-bottom:4px;">Nama Jurusan</label>
            <input type="text" name="nama" value="{{ old('nama') }}" style="width:100%; padding:8px; box-sizing:border-box;">
            @error('nama')
                <p style="margin:4px 0 0 0;">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom:16px;">
            <label style="display:block; margin-bottom:4px;">Jenjang</label>
            <select name="jenjang" style="width:100%; padding:8px; box-sizing:border-box;">
                <option value="">-- Pilih Jenjang --</option>
                @foreach (['S1', 'S2', 'S3'] as $o)
                    <option value="{{ $o }}" {{ old('jenjang') == $o ? 'selected' : '' }}>
                        {{ $o }}
                    </option>
                @endforeach
            </select>
            @error('jenjang')
                <p style="margin:4px 0 0 0;">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom:16px;">
            <label style="display:block; margin-bottom:4px;">Akreditasi</label>
            <select name="akreditasi" style="width:100%; padding:8px; box-sizing:border-box;">
                <option value="">-- Pilih Akreditasi --</option>
                @foreach (['Unggul', 'Terakreditasi'] as $o)
                    <option value="{{ $o }}" {{ old('akreditasi') == $o ? 'selected' : '' }}>
                        {{ $o }}
                    </option>
                @endforeach
            </select>
            @error('akreditasi')
                <p style="margin:4px 0 0 0;">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom:16px;">
            <label style="display:block; margin-bottom:4px;">Keterangan</label>
            <textarea name="keterangan" rows="4" style="width:100%; padding:8px; box-sizing:border-box;">{{ old('keterangan') }}</textarea>
            @error('keterangan')
                <p style="margin:4px 0 0 0;">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" style="padding:8px 16px;">Simpan</button>
        <a href="{{ route('jurusan.index') }}" style="margin-left:12px;">Kembali</a>
    </form>
</body>
</html>