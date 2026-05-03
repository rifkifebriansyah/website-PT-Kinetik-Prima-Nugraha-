<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator',
                'email' => 'plnindonesia@gmail.com',
                'password' => Hash::make('pln123'),
                'is_admin' => true,
            ]
        );

        User::updateOrCreate(
            ['username' => 'pegawai'],
            [
                'name' => 'User Pegawai',
                'email' => 'pegawai@company.com',
                'password' => Hash::make('pegawai123'),
                'is_admin' => false,
            ]
        );

        Barang::updateOrCreate(
            ['nama_barang' => 'Laptop Lenovo ThinkPad'],
            [
                'kategori' => 'Elektronik',
                'stok' => 10,
                'deskripsi' => 'Laptop kerja untuk operasional kantor.',
            ]
        );

        Barang::updateOrCreate(
            ['nama_barang' => 'Printer Epson L5190'],
            [
                'kategori' => 'Peralatan Kantor',
                'stok' => 5,
                'deskripsi' => 'Printer all-in-one untuk kebutuhan administrasi.',
            ]
        );
  
        Barang::updateOrCreate(
            ['nama_barang' => 'Alat Safety Helmet'],
            [
                'kategori' => 'Safety',
                'stok' => 25,
                'deskripsi' => 'Helm safety untuk pekerjaan lapangan.',
            ]
        );
    }
}
