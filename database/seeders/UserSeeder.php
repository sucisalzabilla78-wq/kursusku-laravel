<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Kursus',
            'email' => 'admin@gmail.com',
            'password' => '123456',
            'role' => 'admin',
            'phone' => '081234567890',
            'jabatan' => 'Administrator Sistem',
            'alamat' => 'Jl. Merdeka No. 1, Jakarta',
            'bio' => 'CEO',
            'status' => 'aktif',
        ]);

        User::create([
            'name' => 'Siti Aminah',
            'email' => 'putri@gmail.com',
            'password' => '123456',
            'role' => 'admin',
            'phone' => '081298765432',
            'jabatan' => 'Co-Founder',
            'alamat' => 'Jl. Sudirman No. 5, Bandung',
            'bio' => 'Co-Founder KursusKu',
            'status' => 'aktif',
        ]);

        User::create([
            'name' => 'Andi Pratama',
            'email' => 'operator@gmail.com',
            'password' => '123456',
            'role' => 'operator',
            'phone' => '081233334444',
            'jabatan' => 'Staff Operasional',
            'alamat' => 'Jl. Diponegoro No. 10, Surabaya',
            'bio' => 'Mengelola pendaftaran peserta',
            'status' => 'aktif',
        ]);

        echo "✅ Seeder berhasil!\n";
    }
}