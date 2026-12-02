<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi secara massal
    protected $fillable = [
        'course_id',
        'name',
        'email',
        'phone',
        'photo_path',
    ];

    // Relasi ke tabel courses
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}