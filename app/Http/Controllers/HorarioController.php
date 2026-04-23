<?php

namespace App\Http\Controllers;

use App\Models\HorarioProgramacion;
use Illuminate\Http\Request;

class HorarioController extends Controller
{
    public function index()
    {
        $dias = HorarioProgramacion::getDiasSemana();
        $horarios = HorarioProgramacion::orderBy('dia_semana')
            ->orderBy('hora_inicio')
            ->orderBy('orden')
            ->get();
        
        return view('admin.horarios.index', compact('horarios', 'dias'));
    }

    public function publicIndex()
    {
        $diasSemana = HorarioProgramacion::getDiasSemana();
        $horariosPorDia = [];
        foreach ($diasSemana as $diaNum => $diaNombre) {
            $horariosPorDia[$diaNum] = HorarioProgramacion::where('dia_semana', $diaNum)
                ->where('activo', true)
                ->orderBy('hora_inicio')
                ->orderBy('orden')
                ->get();
        }
        
        return view('horarios.index', compact('diasSemana', 'horariosPorDia'));
    }

    public function create()
    {
        $dias = HorarioProgramacion::getDiasSemana();
        
        return view('admin.horarios.create', compact('dias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'dia_semana' => 'required|integer|min:1|max:7',
            'hora_inicio' => 'required',
            'hora_fin' => 'required',
            'programa' => 'required|max:255',
        ]);

        HorarioProgramacion::create([
            'dia_semana' => $request->dia_semana,
            'hora_inicio' => $request->hora_inicio,
            'hora_fin' => $request->hora_fin,
            'programa' => $request->programa,
            'presentador' => $request->presentador,
            'descripcion' => $request->descripcion,
            'orden' => $request->orden ?? 0,
            'activo' => $request->has('activo'),
        ]);

        return redirect()->route('admin.horarios.index')->with('success', 'Horario agregado correctamente');
    }

    public function edit($id)
    {
        $horario = HorarioProgramacion::findOrFail($id);
        $dias = HorarioProgramacion::getDiasSemana();
        
        return view('admin.horarios.edit', compact('horario', 'dias'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'dia_semana' => 'required|integer|min:1|max:7',
            'hora_inicio' => 'required',
            'hora_fin' => 'required',
            'programa' => 'required|max:255',
        ]);

        $horario = HorarioProgramacion::findOrFail($id);
        $horario->update([
            'dia_semana' => $request->dia_semana,
            'hora_inicio' => $request->hora_inicio,
            'hora_fin' => $request->hora_fin,
            'programa' => $request->programa,
            'presentador' => $request->presentador,
            'descripcion' => $request->descripcion,
            'orden' => $request->orden ?? 0,
            'activo' => $request->has('activo'),
        ]);

        return redirect()->route('admin.horarios.index')->with('success', 'Horario actualizado correctamente');
    }

    public function destroy($id)
    {
        $horario = HorarioProgramacion::findOrFail($id);
        $horario->delete();

        return redirect()->route('admin.horarios.index')->with('success', 'Horario eliminado correctamente');
    }

    public function toggle($id)
    {
        $horario = HorarioProgramacion::findOrFail($id);
        $horario->update(['activo' => !$horario->activo]);

        return redirect()->route('admin.horarios.index')->with('success', 'Estado actualizado');
    }
}