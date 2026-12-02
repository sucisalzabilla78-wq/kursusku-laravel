<?php

namespace Database\Seeders;

use App\Models\Kursus;
use Illuminate\Database\Seeder;

class KursusSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kode' => 'WEB-101', 'nama' => 'Web Dasar', 'biaya' => 350000, 'kuota' => 25, 'tanggal_mulai' => '2026-12-09', 'status' => 'open'],
            ['kode' => 'PHP-101', 'nama' => 'PHP Fundamental', 'biaya' => 400000, 'kuota' => 25, 'tanggal_mulai' => '2026-12-16', 'status' => 'open'],
            ['kode' => 'LRV-101', 'nama' => 'Laravel Dasar', 'biaya' => 500000, 'kuota' => 20, 'tanggal_mulai' => '2026-12-23', 'status' => 'open'],
            ['kode' => 'SQL-101', 'nama' => 'MySQL Dasar', 'biaya' => 350000, 'kuota' => 30, 'tanggal_mulai' => '2026-12-30', 'status' => 'open'],
            ['kode' => 'UI-101', 'nama' => 'Bootstrap UI', 'biaya' => 300000, 'kuota' => 25, 'tanggal_mulai' => '2027-01-06', 'status' => 'closed'],
            ['kode' => 'JS-101', 'nama' => 'JavaScript Dasar', 'biaya' => 400000, 'kuota' => 20, 'tanggal_mulai' => '2027-01-13', 'status' => 'open'],
            ['kode' => 'AJAX-101', 'nama' => 'jQuery dan Ajax', 'biaya' => 450000, 'kuota' => 20, 'tanggal_mulai' => '2027-01-20', 'status' => 'closed'],
        ];

        foreach ($data as $item) {
            Kursus::updateOrCreate(['kode' => $item['kode']], $item);
        }
    }
}