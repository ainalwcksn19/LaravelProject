<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Jurusan</title>
</head>
<body>
    <h1>Data Jurusan</h1>

    @if (session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <a href="{{ route('jurusan.create') }}">Tambah Jurusan</a>

    <table border="1" cellpadding="8" cellspacing="0">
       <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama</th>
                <th>Jenjang</th>
                <th>Akreditasi</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($jurusans as $jurusan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $jurusan->kode }}</td>
                    <td>{{ $jurusan->nama }}</td>
                    <td>{{ $jurusan->jenjang }}</td>
                    <td>{{ $jurusan->akreditasi }}</td>
                    <td>{{ $jurusan->keterangan }}</td>
                    <td>
                        <a href="{{ route('jurusan.edit', $jurusan->id) }}">Ubah</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>