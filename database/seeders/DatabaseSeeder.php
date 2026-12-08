<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();


        Anggota::create([
            'nama' => 'Ani'
        ]);
        Anggota::create([
            'nama' => 'Budi'
        ]);
        Anggota::create([
            'nama' => 'Citra'
        ]);
        Buku::create([
            'judul' => 'Pemrograman Web'
        ]);
        Buku::create([
            'judul' => 'Basis Data'
        ]);
        Peminjaman::create([
            'anggota_id'=>1,'buku_id'=>1,'tanggal_pinjam'=>'2026-12-01'
        ]);
        Peminjaman::create([
            'anggota_id'=>1,'buku_id'=>2,'tanggal_pinjam'=>'2026-12-02'
        ]);
        Peminjaman::create([
            'anggota_id'=>2,'buku_id'=>2,'tanggal_pinjam'=>'2026-12-03'
        ]);





        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        
    }
}
