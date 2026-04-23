<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HorarioProgramacion extends Model
{
    protected $table = 'horario_programacion';
    
    protected $fillable = ['dia_semana', 'hora_inicio', 'hora_fin', 'programa', 'presentador', 'descripcion', 'orden', 'activo'];

    protected $casts = [
        'activo' => 'boolean',
    ];

    public static function getDiasSemana()
    {
        return [
            1 => 'Lunes',
            2 => 'Martes',
            3 => 'Miércoles',
            4 => 'Jueves',
            5 => 'Viernes',
            6 => 'Sábado',
            7 => 'Domingo',
        ];
    }
}