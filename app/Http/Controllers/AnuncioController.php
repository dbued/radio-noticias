<?php

namespace App\Http\Controllers;

use App\Models\Anuncio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnuncioController extends Controller
{
    public function admin()
    {
        $anuncios = Anuncio::orderBy('created_at', 'desc')->get();
        return view('admin.anuncios.index', compact('anuncios'));
    }

    public function create()
    {
        return view('admin.anuncios.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|max:255',
            'tipo' => 'required|in:banner,texto',
            'posicion' => 'required|in:header,sidebar,entre_noticias,footer',
        ]);

        $data = $request->all();

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('anuncios', 'public');
        }

        Anuncio::create($data);

        return redirect()->route('admin.anuncios.index')->with('success', 'Anuncio creado correctamente');
    }

    public function edit($id)
    {
        $anuncio = Anuncio::findOrFail($id);
        return view('admin.anuncios.edit', compact('anuncio'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'titulo' => 'required|max:255',
            'tipo' => 'required|in:banner,texto',
            'posicion' => 'required|in:header,sidebar,entre_noticias,footer',
        ]);

        $anuncio = Anuncio::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('imagen')) {
            if ($anuncio->imagen) {
                Storage::disk('public')->delete($anuncio->imagen);
            }
            $data['imagen'] = $request->file('imagen')->store('anuncios', 'public');
        }

        $anuncio->update($data);

        return redirect()->route('admin.anuncios.index')->with('success', 'Anuncio actualizado correctamente');
    }

    public function destroy($id)
    {
        $anuncio = Anuncio::findOrFail($id);
        
        if ($anuncio->imagen) {
            Storage::disk('public')->delete($anuncio->imagen);
        }
        
        $anuncio->delete();

        return redirect()->route('admin.anuncios.index')->with('success', 'Anuncio eliminado correctamente');
    }

    public function toggleActivo($id)
    {
        $anuncio = Anuncio::findOrFail($id);
        $anuncio->activo = !$anuncio->activo;
        $anuncio->save();

        return redirect()->route('admin.anuncios.index')->with('success', 'Estado actualizado');
    }
}