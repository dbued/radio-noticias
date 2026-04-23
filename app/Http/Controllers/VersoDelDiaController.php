<?php

namespace App\Http\Controllers;

use App\Models\VersoDelDia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class VersoDelDiaController extends Controller
{
    private $apiUrl = 'https://dailyverses.net/get/verse';

    public function publicIndex()
    {
        $verso = null;
        $error = null;
        
        try {
            $today = now()->format('Y-m-d');
            $response = Http::get($this->apiUrl, [
                'language' => 'nvi',
                'date' => $today,
            ]);
            
            if ($response->successful()) {
                $html = $response->body();
                
                preg_match('/<div class="dailyVerses bibleText">(.*?)<\/div>/s', $html, $textMatch);
                preg_match('/<div class="dailyVerses bibleVerse">.*?>([^<]+)<\/a>/s', $html, $verseMatch);
                
                if (!empty($textMatch[1]) && !empty($verseMatch[1])) {
                    $contenido = trim($textMatch[1]);
                    $referencia = trim($verseMatch[1]);
                    
                    preg_match('/(\d+)\s+(\w+)\s+(\d+):?(\d+)?/', $referencia, $refMatch);
                    
                    $verso = (object) [
                        'libro' => isset($refMatch[2]) ? $refMatch[2] : 'Unknown',
                        'capitulo' => isset($refMatch[3]) ? $refMatch[3] : '1',
                        'versiculo' => isset($refMatch[4]) ? $refMatch[4] : '1',
                        'contenido' => $contenido,
                        'referencia' => $referencia,
                        'reflexion' => null,
                        'fecha' => $today,
                    ];
                } else {
                    $error = 'No se pudo obtener el verso del día';
                }
            } else {
                $error = 'No se pudo obtener el verso del día';
            }
        } catch (\Exception $e) {
            $error = 'Error al conectar con el servicio';
        }

        return view('verso-del-dia.index', compact('verso', 'error'));
    }

    public function index()
    {
        $versos = VersoDelDia::orderBy('fecha', 'desc')->get();
        
        return view('admin.verso-del-dia.index', compact('versos'));
    }

    public function create()
    {
        return view('admin.verso-del-dia.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'libro' => 'required|max:100',
            'capitulo' => 'required|max:20',
            'versiculo' => 'required|max:20',
            'contenido' => 'required',
        ]);

        VersoDelDia::create([
            'libro' => $request->libro,
            'capitulo' => $request->capitulo,
            'versiculo' => $request->versiculo,
            'contenido' => $request->contenido,
            'reflexion' => $request->reflexion,
            'activo' => $request->has('activo'),
            'fecha' => $request->fecha ?? now()->toDateString(),
        ]);

        return redirect()->route('admin.verso-del-dia.index')->with('success', 'Verso agregado correctamente');
    }

    public function edit($id)
    {
        $verso = VersoDelDia::findOrFail($id);
        
        return view('admin.verso-del-dia.edit', compact('verso'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'libro' => 'required|max:100',
            'capitulo' => 'required|max:20',
            'versiculo' => 'required|max:20',
            'contenido' => 'required',
        ]);

        $verso = VersoDelDia::findOrFail($id);
        $verso->update([
            'libro' => $request->libro,
            'capitulo' => $request->capitulo,
            'versiculo' => $request->versiculo,
            'contenido' => $request->contenido,
            'reflexion' => $request->reflexion,
            'activo' => $request->has('activo'),
            'fecha' => $request->fecha,
        ]);

        return redirect()->route('admin.verso-del-dia.index')->with('success', 'Verso actualizado correctamente');
    }

    public function destroy($id)
    {
        $verso = VersoDelDia::findOrFail($id);
        $verso->delete();

        return redirect()->route('admin.verso-del-dia.index')->with('success', 'Verso eliminado correctamente');
    }

    public function toggle($id)
    {
        $verso = VersoDelDia::findOrFail($id);
        $verso->update(['activo' => !$verso->activo]);

        return redirect()->route('admin.verso-del-dia.index')->with('success', 'Estado actualizado');
    }
}