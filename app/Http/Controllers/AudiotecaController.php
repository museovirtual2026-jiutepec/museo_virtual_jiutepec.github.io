<?php

namespace App\Http\Controllers;

use App\Models\Audioteca;
use App\Models\Sala;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AudiotecaController extends Controller
{
    public function index()
    {
        $audios = Audioteca::with('sala')->orderBy('idAudio', 'desc')->get();
        $salas = Sala::all();
        return view('audioteca.index', compact('audios', 'salas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:150',
            'descripcion' => 'nullable|string',
            'idSala' => 'nullable|integer',
            'tipo_fuente' => 'required|in:archivo,youtube',
            'archivo_audio' => 'nullable|required_if:tipo_fuente,archivo|file|mimes:mp3,wav,ogg,m4a|max:20480',
            'youtube_url' => 'nullable|required_if:tipo_fuente,youtube|url',
        ]);

        $rutaArchivo = null;
        if ($request->tipo_fuente === 'archivo' && $request->hasFile('archivo_audio')) {
            $rutaArchivo = $request->file('archivo_audio')->store('audioteca', 'public');
        }

        Audioteca::create([
            'idSala' => $request->idSala,
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'tipo_fuente' => $request->tipo_fuente,
            'archivo_ruta' => $rutaArchivo,
            'youtube_url' => $request->tipo_fuente === 'youtube' ? $request->youtube_url : null,
        ]);

        return redirect()->route('audioteca.index')->with('success', 'Audio registrado correctamente en la audioteca.');
    }

    public function edit(Audioteca $audioteca)
    {
        $audios = Audioteca::with('sala')->orderBy('idAudio', 'desc')->get();
        $salas = Sala::all();
        return view('audioteca.index', compact('audioteca', 'audios', 'salas'));
    }

    public function update(Request $request, Audioteca $audioteca)
    {
        $request->validate([
            'titulo' => 'required|string|max:150',
            'descripcion' => 'nullable|string',
            'idSala' => 'nullable|integer',
            'tipo_fuente' => 'required|in:archivo,youtube',
            'archivo_audio' => 'nullable|file|mimes:mp3,wav,ogg,m4a|max:20480',
            'youtube_url' => 'nullable|required_if:tipo_fuente,youtube|url',
        ]);

        $datos = [
            'idSala' => $request->idSala,
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'tipo_fuente' => $request->tipo_fuente,
        ];

        if ($request->tipo_fuente === 'archivo') {
            $datos['youtube_url'] = null;
            if ($request->hasFile('archivo_audio')) {
                if ($audioteca->archivo_ruta) {
                    Storage::disk('public')->delete($audioteca->archivo_ruta);
                }
                $datos['archivo_ruta'] = $request->file('archivo_audio')->store('audioteca', 'public');
            }
        } else {
            if ($audioteca->archivo_ruta) {
                Storage::disk('public')->delete($audioteca->archivo_ruta);
                $datos['archivo_ruta'] = null;
            }
            $datos['youtube_url'] = $request->youtube_url;
        }

        $audioteca->update($datos);

        return redirect()->route('audioteca.index')->with('success', 'Audio actualizado correctamente.');
    }

    public function destroy(Audioteca $audioteca)
    {
        if ($audioteca->archivo_ruta) {
            Storage::disk('public')->delete($audioteca->archivo_ruta);
        }
        $audioteca->delete();

        return redirect()->route('audioteca.index')->with('success', 'Audio eliminado de la audioteca.');
    }
}