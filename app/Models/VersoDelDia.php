<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VersoDelDia extends Model
{
    protected $table = 'verso_del_dia';
    
    protected $fillable = [
        'libro',
        'capitulo',
        'versiculo',
        'contenido',
        'reflexion',
        'activo',
        'fecha',
    ];

    protected $casts = [
        'activo' => 'boolean',
        'fecha' => 'date',
    ];

    public function scopeActivo($query)
    {
        return $query->where('activo', true);
    }

    public function getReferenciaAttribute()
    {
        return "{$this->libro} {$this->capitulo}:{$this->versiculo}";
    }
}