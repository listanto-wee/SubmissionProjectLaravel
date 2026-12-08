{{-- resources/views/join/relasi.blade.php --}}
@extends('layouts.app')
@section('judul', 'Relasi Eloquent (Eager Loading)')
@section('isi')
<table>
    <tr><th>No</th><th>Anggota</th><th>Buku</th><th>Tanggal</th></tr>
    @foreach ($data as $row)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $row->anggota->nama }}</td>
        <td>{{ $row->buku->judul }}</td>
        <td>{{ $row->tanggal_pinjam }}</td>
    </tr>
    @endforeach
</table>
@endsection