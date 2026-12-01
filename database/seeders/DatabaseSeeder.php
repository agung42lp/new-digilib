<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name'     => 'Administrator',
            'username' => 'admin',
            'email'    => 'admin@perpus.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
            'city'     => 'Jakarta',
            'phone'    => '08123456789',
        ]);

        // Petugas
        User::create([
            'name'     => 'Petugas Perpustakaan',
            'username' => 'petugas',
            'email'    => 'petugas@perpus.com',
            'password' => Hash::make('password'),
            'role'     => 'petugas',
            'city'     => 'Jakarta',
            'phone'    => '08129876543',
        ]);

        // User biasa
        User::create([
            'name'     => 'Budi Santoso',
            'username' => 'budi',
            'email'    => 'budi@example.com',
            'password' => Hash::make('password'),
            'role'     => 'user',
            'city'     => 'Jakarta',
            'phone'    => '08111222333',
        ]);

        // Kategori + katalog buku (49 buku bersampul) — lihat database/seeders/data/books.json
        $this->call(BookSeeder::class);

        // Anggota, peminjaman (semua status), ulasan, usulan, dan koleksi supaya aplikasi terlihat terpakai
        $this->call(LibraryActivitySeeder::class);
    }
}
