<?php

namespace App\Http\Controllers;

use App\Models\Anuncio;
use App\Models\Noticia;
use App\Models\HorarioProgramacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NoticiaController extends Controller
{
    public function index(Request $request)
    {
        $categoria = $request->get('cat', '');
        
        $query = Noticia::where('publicada', true)->orderBy('created_at', 'desc');
        
        if ($categoria) {
            $query->where('categoria', $categoria);
        }
        
        $noticiasHoy = (clone $query)->where('created_at', '>=', now()->startOfDay())->get();
        $noticiasSemana = (clone $query)->where('created_at', '<', now()->startOfDay())->where('created_at', '>=', now()->startOfWeek())->get();
        $noticiasMes = (clone $query)->where('created_at', '<', now()->startOfWeek())->where('created_at', '>=', now()->startOfMonth())->get();
        $noticiasAnteriores = (clone $query)->where('created_at', '<', now()->startOfMonth())->limit(10)->get();
        
        $anuncios = Anuncio::where('activo', true)
            ->where('posicion', 'entre_noticias')
            ->where(function ($q) {
                $q->whereNull('fecha_inicio')
                    ->orWhere('fecha_inicio', '<=', now()->toDateString());
            })
            ->where(function ($q) {
                $q->whereNull('fecha_fin')
                    ->orWhere('fecha_fin', '>=', now()->toDateString());
            })
            ->get();

        $diasSemana = HorarioProgramacion::getDiasSemana();
        $horariosPorDia = [];
        foreach ($diasSemana as $diaNum => $diaNombre) {
            $horariosPorDia[$diaNum] = HorarioProgramacion::where('dia_semana', $diaNum)
                ->where('activo', true)
                ->orderBy('hora_inicio')
                ->orderBy('orden')
                ->get();
        }
        
        return view('noticias.index', compact('noticiasHoy', 'noticiasSemana', 'noticiasMes', 'noticiasAnteriores', 'anuncios', 'categoria', 'diasSemana', 'horariosPorDia'));
    }

    public function show($id)
    {
        $noticia = Noticia::findOrFail($id);
        $noticia->increment('visitas');
        return view('noticias.show', compact('noticia'));
    }

    public function sobreNosotros()
    {
        $mision = \App\Models\Setting::get('mision', '');
        $vision = \App\Models\Setting::get('vision', '');
        $historia = \App\Models\Setting::get('historia', '');
        
        return view('nosotros.index', compact('mision', 'vision', 'historia'));
    }

    public function admin()
    {
        $noticias = Noticia::orderBy('id', 'desc')->get();
        return view('admin.noticias.index', compact('noticias'));
    }

    public function create()
    {
        return view('admin.noticias.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|max:255',
            'categoria' => 'required|max:100',
        ]);

        $data = [
            'titulo' => $request->titulo,
            'resumen' => $request->resumen ?? '',
            'contenido' => $request->contenido ?? '',
            'video_url' => $request->video_url ?? '',
            'categoria' => $request->categoria,
            'publicada' => $request->has('publicada') ? 1 : 0,
            'hashtags' => $request->hashtags ?? '',
            'autor' => $request->autor ?? 'Administración',
            'fuente' => $request->fuente ?? '',
            'destacada' => $request->has('destacada') ? 1 : 0,
            'fecha_publicacion' => $request->fecha_publicacion ?? null,
        ];

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('noticias', 'public');
        }

        Noticia::create($data);

        return redirect()->route('admin.noticias.index')->with('success', 'Noticia creada correctamente');
    }

    public function edit($id)
    {
        $noticia = Noticia::findOrFail($id);
        return view('admin.noticias.edit', compact('noticia'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'titulo' => 'required|max:255',
            'contenido' => 'required',
            'categoria' => 'required|max:100',
        ]);

        $noticia = Noticia::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('imagen')) {
            if ($noticia->imagen) {
                Storage::disk('public')->delete($noticia->imagen);
            }
            $data['imagen'] = $request->file('imagen')->store('noticias', 'public');
        }

        $noticia->update($data);

        return redirect()->route('admin.noticias.index')->with('success', 'Noticia actualizada correctamente');
    }

    public function destroy($id)
    {
        $noticia = Noticia::findOrFail($id);
        
        if ($noticia->imagen) {
            Storage::disk('public')->delete($noticia->imagen);
        }
        
        $noticia->delete();

        return redirect()->route('admin.noticias.index')->with('success', 'Noticia eliminada correctamente');
    }

    public function togglePublicada($id)
    {
        $noticia = Noticia::findOrFail($id);
        $noticia->publicada = !$noticia->publicada;
        $noticia->save();

        return redirect()->route('admin.noticias.index')->with('success', 'Estado actualizado');
    }
}
