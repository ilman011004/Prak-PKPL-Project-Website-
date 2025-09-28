<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FotoKegiatan extends Model
{
    use HasFactory;

    protected $fillable = [
        'program_id',
        'image',
        'caption',
    ];

    // Relasi ke Program
    public function program()
    {
        return $this->belongsTo(Program::class);
    }
}
