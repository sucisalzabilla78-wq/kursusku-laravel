<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hapus data lama agar tidak duplikat (opsional)
        // DB::table('users')->truncate();

        // Admin
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator',
                'email' => 'admin@kursusku.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        // Dosen
        User::updateOrCreate(
            ['username' => 'dosen'],
            [
                'name' => 'Dosen Contoh',
                'email' => 'dosen@kursusku.com',
                'password' => Hash::make('dosen123'),
                'role' => 'dosen',
            ]
        );

        // Mahasiswa
        User::updateOrCreate(
            ['username' => 'mahasiswa'],
            [
                'name' => 'Mahasiswa Contoh',
                'email' => 'mahasiswa@kursusku.com',
                'password' => Hash::make('mhs123'),
                'role' => 'mahasiswa',
            ]
        );
    }
}