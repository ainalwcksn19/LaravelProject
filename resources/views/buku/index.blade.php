<h2>Data Buku</h2>

@if (session('success'))
    <div style="color: green; margin-bottom: 10px;">
        {{ session('success') }}
    </div>
@endif

<a href="/buku/create">+ Tambah Buku</a>

<table border="1" cellpadding="6" cellspacing="0">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Buku</th>
            <th>Judul Buku</th>
            <th>Kategori</th>
            <th>Tanggal Dibuat</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($buku as $b)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $b->kode_buku }}</td>
            <td>{{ $b->judul_buku }}</td>
            <td>{{ $b->kategori }}</td>
            <td>{{ $b->created_at->format('d-m-Y H:i') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>