<h2>Tambah Buku</h2>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="/buku" method="POST">
    @csrf
    <label>Kode Buku</label>
    <input type="text" name="kode_buku" value="{{ old('kode_buku') }}" style="margin-bottom: 10px"><br>

    <label>Judul Buku</label>
    <input type="text" name="judul_buku" value="{{ old('judul_buku') }}" style="margin-bottom: 10px"><br>

    <label>Kategori</label>
    <select name="kategori">
        <option value="">-- Pilih Kategori --</option>
        @foreach ($kategori as $k)
           <option value="{{ $k }}" {{ old('kategori') == $k ? 'selected' : '' }}>{{ $k }}</option>
        @endforeach
    </select><br>

    <button type="submit">Simpan</button>
</form>