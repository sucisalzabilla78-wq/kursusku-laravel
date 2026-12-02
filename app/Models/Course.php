<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'description',
        'biaya',
        'kuota',
        'mulai',
        'status',
    ];

    protected $casts = [
        'biaya' => 'decimal:2',
        'mulai' => 'date',
    ];

    public function participants()
    {
        return $this->hasMany(Participant::class);
    }
}