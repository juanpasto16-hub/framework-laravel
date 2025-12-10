<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    use HasFactory;

    protected $table = 'libros';

    protected $fillable = [
        'titulo',
        'autor',
        'editora',
        'anio_publicacion',
        'categoria',
        'pdf_path',
    ];

    protected $casts = [
        'anio_publicacion' => 'integer',
    ];
}