<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anuncio extends Model
{
    protected $fillable = [
        'titulo',
        'contenido',
        'imagen',
        'tipo',
        'enlace',
        'posicion',
        'activo',
        'fecha_inicio',
        'fecha_fin',
        'color_fondo',
        'color_texto',
        'color_borde',
        'color_boton',
        'texto_boton',
        'estilo',
        'tamano'
    ];

    protected $casts = [
        'activo' => 'boolean',
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
    ];

    public function scopeActivos($query)
    {
        return $query->where('activo', true)
            ->where(function ($q) {
                $q->whereNull('fecha_inicio')
                    ->orWhere('fecha_inicio', '<=', now()->toDateString());
            })
            ->where(function ($q) {
                $q->whereNull('fecha_fin')
                    ->orWhere('fecha_fin', '>=', now()->toDateString());
            });
    }

    public function scopePorPosicion($query, $posicion)
    {
        return $query->where('posicion', $posicion);
    }
}