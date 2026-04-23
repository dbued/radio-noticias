<?php

namespace Database\Seeders;

use App\Models\HorarioProgramacion;
use Illuminate\Database\Seeder;

class HorarioProgramacionSeeder extends Seeder
{
    public function run()
    {
        $horarios = [
            ['dia_semana' => 1, 'hora_inicio' => '06:00', 'hora_fin' => '09:00', 'programa' => 'Buenos Días Radio', 'presentador' => 'Carlos Mendoza', 'descripcion' => 'Noticias de la mañana', 'orden' => 1, 'activo' => true],
            ['dia_semana' => 1, 'hora_inicio' => '09:00', 'hora_fin' => '12:00', 'programa' => 'Mujeres de Fe', 'presentador' => 'María Elena', 'descripcion' => 'Programa para mujeres', 'orden' => 2, 'activo' => true],
            ['dia_semana' => 2, 'hora_inicio' => '06:00', 'hora_fin' => '09:00', 'programa' => 'Buenos Días Radio', 'presentador' => 'Carlos Mendoza', 'descripcion' => 'Noticias de la mañana', 'orden' => 1, 'activo' => true],
            ['dia_semana' => 2, 'hora_inicio' => '09:00', 'hora_fin' => '12:00', 'programa' => 'Mujeres de Fe', 'presentador' => 'María Elena', 'descripcion' => 'Programa para mujeres', 'orden' => 2, 'activo' => true],
            ['dia_semana' => 3, 'hora_inicio' => '06:00', 'hora_fin' => '09:00', 'programa' => 'Buenos Días Radio', 'presentador' => 'Carlos Mendoza', 'descripcion' => 'Noticias de la mañana', 'orden' => 1, 'activo' => true],
            ['dia_semana' => 3, 'hora_inicio' => '09:00', 'hora_fin' => '12:00', 'programa' => 'Mujeres de Fe', 'presentador' => 'María Elena', 'descripcion' => 'Programa para mujeres', 'orden' => 2, 'activo' => true],
            ['dia_semana' => 4, 'hora_inicio' => '06:00', 'hora_fin' => '09:00', 'programa' => 'Buenos Días Radio', 'presentador' => 'Carlos Mendoza', 'descripcion' => 'Noticias de la mañana', 'orden' => 1, 'activo' => true],
            ['dia_semana' => 4, 'hora_inicio' => '09:00', 'hora_fin' => '12:00', 'programa' => 'Mujeres de Fe', 'presentador' => 'María Elena', 'descripcion' => 'Programa para mujeres', 'orden' => 2, 'activo' => true],
            ['dia_semana' => 5, 'hora_inicio' => '06:00', 'hora_fin' => '09:00', 'programa' => 'Buenos Días Radio', 'presentador' => 'Carlos Mendoza', 'descripcion' => 'Noticias de la mañana', 'orden' => 1, 'activo' => true],
            ['dia_semana' => 5, 'hora_inicio' => '09:00', 'hora_fin' => '12:00', 'programa' => 'Mujeres de Fe', 'presentador' => 'María Elena', 'descripcion' => 'Programa para mujeres', 'orden' => 2, 'activo' => true],
            ['dia_semana' => 6, 'hora_inicio' => '08:00', 'hora_fin' => '12:00', 'programa' => 'Sábado de Alabanza', 'presentador' => 'José García', 'descripcion' => 'Música cristiana todo el día', 'orden' => 1, 'activo' => true],
            ['dia_semana' => 7, 'hora_inicio' => '08:00', 'hora_fin' => '12:00', 'programa' => 'Domingo de Adoración', 'presentador' => 'Pedro Sánchez', 'descripcion' => 'Servicio en vivo', 'orden' => 1, 'activo' => true],
            ['dia_semana' => 7, 'hora_inicio' => '18:00', 'hora_fin' => '20:00', 'programa' => 'Noche de Poder', 'presentador' => 'Luis Fernández', 'descripcion' => 'Servicio vespertino', 'orden' => 2, 'activo' => true],
        ];

        foreach ($horarios as $horario) {
            HorarioProgramacion::create($horario);
        }
    }
}