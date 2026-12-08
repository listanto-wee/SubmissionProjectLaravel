<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Peminjaman;

class PeminjamanController extends Controller
{
    public function inner() { // 1. inner join
        $data = Peminjaman::join('anggota', 'anggota.id', '=', 'peminjaman.anggota_id')
            ->join('buku', 'buku.id', '=', 'peminjaman.buku_id')
            ->select('anggota.nama', 'buku.judul', 'peminjaman.tanggal_pinjam')->get();
        return view('join.inner', compact('data'));
    }

    public function left() { // 2. left join
        $data = Anggota::leftJoin('peminjaman', 'anggota.id', '=', 'peminjaman.anggota_id')
            ->select('anggota.nama', 'peminjaman.tanggal_pinjam')->get();
        return view('join.left', compact('data'));
    }

    public function relasi() { // 3. eager loading
        $data = Peminjaman::with(['anggota', 'buku'])->get();
        return view('join.relasi', compact('data'));
    }

    public function aktif() { // 4. has()
        $data = Anggota::has('peminjaman')->get();
        return view('join.aktif', compact('data'));
    }

    public function jumlah() { // 5. withCount()
        $data = Anggota::withCount('peminjaman')->get();
        return view('join.jumlah', compact('data'));
    }
}