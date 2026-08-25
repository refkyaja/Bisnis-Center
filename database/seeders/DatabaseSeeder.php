<?php

namespace Database\Seeders;

use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Bisnis Center',
            'email' => 'admin@bisniscenter.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'aktif' => true,
        ]);

        User::create([
            'name' => 'Kasir Utama',
            'email' => 'kasir@bisniscenter.com',
            'password' => Hash::make('password'),
            'role' => 'kasir',
            'aktif' => true,
        ]);

        Produk::create([
            'nama' => 'Pensil 2B Faber Castell',
            'harga' => 4000,
            'stok' => 50,
            'kategori' => 'Alat Tulis',
        ]);

        Produk::create([
            'nama' => 'Buku Tulis Sidu 38 Lembar',
            'harga' => 5000,
            'stok' => 100,
            'kategori' => 'Buku',
        ]);

        Produk::create([
            'nama' => 'Penggaris Besi 30cm',
            'harga' => 7500,
            'stok' => 30,
            'kategori' => 'Alat Ukur',
        ]);

        Produk::create([
            'nama' => 'Penghapus Joyko Putih',
            'harga' => 2000,
            'stok' => 40,
            'kategori' => 'Alat Tulis',
        ]);

        Produk::create([
            'nama' => 'Pulpen Snowman Black 0.5',
            'harga' => 3500,
            'stok' => 80,
            'kategori' => 'Alat Tulis',
        ]);
    }
}
