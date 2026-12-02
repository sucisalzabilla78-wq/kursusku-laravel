<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kursus extends Model
{
    use HasFactory;

    protected $table = 'kursuses';

    protected $fillable = [
        'kode',
        'nama',
        'biaya',
        'kuota',
        'tanggal_mulai',
        'status',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
    ];
}