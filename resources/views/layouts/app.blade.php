<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><title>@yield('judul')</title>
<style>
body { font-family: Arial, sans-serif; margin: 30px; }
nav a { margin-right: 14px; }
table { border-collapse: collapse; margin-top: 12px; }
th, td { border: 1px solid #999; padding: 6px 12px; }
th { background: #d9e2f3; }
</style>
</head>
<body>
<nav>
<a href="/inner">Inner Join</a> <a href="/left">Left Join</a>
<a href="/relasi">Relasi</a> <a href="/aktif">Anggota Aktif</a>
<a href="/jumlah">Jumlah Pinjam</a>
</nav>
<h2>@yield('judul')</h2>
@yield('isi')
</body>
</html>