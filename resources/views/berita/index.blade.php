
<!DOCTYPE html>
<html>
<head>
    <title>Data Berita</title>
</head>
<body>

    <h1>Daftar Berita</h1>
    <a href="{{ route('berita.create') }}">Tambah Berita</a>
    <br><br>

    @if (session('success'))
        <p style="color: green">
            {{ session('success') }}
        </p>
    @endif

    <table border="1" cellpadding="10">

        <tr>
            <th>No</th>
            <th>Judul Berita</th>
            <th>Isi Berita</th>
            <th>Kategori Berita</th>
            <th>Tanggal Dibuat</th>
        </tr>

        @foreach ($berita as $b)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $b->judul_berita }}</td>
            <td>{{ Str::limit($b->isi_berita, 100) }}</td>
            <td>{{ $b->kategori_berita }}</td>
            <td>{{ $b->created_at }}</td>
        </tr>
        @endforeach

    </table>

</body>
</html>