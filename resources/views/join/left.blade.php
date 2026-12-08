{{-- resources/views/join/left.blade.php --}}
@extends('layouts.app')
@section('judul', 'Left Join: Semua Anggota dan Tanggal Pinjam')
@section('isi')
<table>
    <tr><th>No</th><th>Nama</th><th>Tanggal Pinjam</th></tr>
    @foreach ($data as $row)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $row->nama }}</td>
        <td>{{ $row->tanggal_pinjam ?? 'Belum meminjam' }}</td>
    </tr>
    @endforeach
</table>
@endsection