<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\CategoriBunga;
use App\Models\JenisBunga;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name'     => 'Admin Flowers',
            'email'    => 'admin@flowers.com',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
            'phone'    => '081234567890',
            'address'  => 'Jl. Admin No. 1, Surabaya',
        ]);

        // User biasa
        User::create([
            'name'     => 'User Test',
            'email'    => 'user@flowers.com',
            'password' => Hash::make('user1234'),
            'role'     => 'user',
            'phone'    => '089876543210',
            'address'  => 'Jl. User No. 2, Surabaya',
        ]);

        // Kategori
        $kategoris = [
            ['nama_kategori' => 'Bunga Segar',    'deskripsi' => 'Bunga segar pilihan langsung dari kebun'],
            ['nama_kategori' => 'Buket Bunga',    'deskripsi' => 'Rangkaian buket untuk hadiah spesial'],
            ['nama_kategori' => 'Bunga Artifisial','deskripsi' => 'Bunga buatan yang awet dan cantik'],
            ['nama_kategori' => 'Tanaman Hias',   'deskripsi' => 'Tanaman hias untuk dekorasi ruangan'],
        ];

        foreach ($kategoris as $k) {
            CategoriBunga::create($k);
        }

        // Jenis Bunga
        $bunga = [
            ['categori_id' => 1, 'nama_bunga' => 'Mawar Merah',      'harga' => 25000,  'stok' => 50, 'deskripsi' => 'Mawar merah segar pilihan'],
            ['categori_id' => 1, 'nama_bunga' => 'Mawar Putih',      'harga' => 25000,  'stok' => 40, 'deskripsi' => 'Mawar putih elegan'],
            ['categori_id' => 1, 'nama_bunga' => 'Tulip Kuning',     'harga' => 35000,  'stok' => 30, 'deskripsi' => 'Tulip kuning ceria'],
            ['categori_id' => 1, 'nama_bunga' => 'Lily Putih',       'harga' => 30000,  'stok' => 25, 'deskripsi' => 'Lily putih anggun'],
            ['categori_id' => 2, 'nama_bunga' => 'Buket Mawar Merah','harga' => 150000, 'stok' => 20, 'deskripsi' => 'Buket 12 mawar merah romantis'],
            ['categori_id' => 2, 'nama_bunga' => 'Buket Wisuda',     'harga' => 200000, 'stok' => 15, 'deskripsi' => 'Buket spesial wisuda'],
            ['categori_id' => 3, 'nama_bunga' => 'Mawar Artifisial', 'harga' => 45000,  'stok' => 60, 'deskripsi' => 'Mawar buatan berkualitas tinggi'],
            ['categori_id' => 4, 'nama_bunga' => 'Kaktus Mini',      'harga' => 20000,  'stok' => 35, 'deskripsi' => 'Kaktus mini lucu untuk meja'],
        ];

        foreach ($bunga as $b) {
            JenisBunga::create($b);
        }
    }
}