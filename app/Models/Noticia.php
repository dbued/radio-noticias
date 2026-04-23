<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Noticia extends Model
{
    protected $fillable = ['titulo', 'resumen', 'contenido', 'imagen', 'video_url', 'categoria', 'publicada', 'hashtags', 'autor', 'fuente', 'fecha_publicacion', 'destacada', 'visitas'];

    protected $casts = [
        'fecha_publicacion' => 'datetime',
        'destacada' => 'boolean',
        'publicada' => 'boolean',
    ];
}
