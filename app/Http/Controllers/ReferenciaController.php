<?php

namespace App\Http\Controllers;

use App\Models\Referencia;
use App\Models\Sala;
use Illuminate\Http\Request;

class ReferenciaController extends Controller
{
    public function index()
    {
        $referencias = Referencia::with('sala')->orderBy('idReferencia', 'desc')->get();
        $salas = Sala::all();
        return view('referencias.index', compact('referencias', 'salas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:180',
            'autor_institucion' => 'nullable|string|max:180',
            'anio' => 'nullable|string|max:20',
            'tipo_fuente' => 'required|in:libro,archivo_historico,sitio_web,entrevista,otro',
            'url_referencia' => 'nullable|url|max:255',
            'idSala' => 'nullable|exists:sala,idSala',
            'descripcion' => 'nullable|string',
        ]);

        Referencia::create($request->all());

        return redirect()->route('referencias.index')->with('success', 'Referencia registrada correctamente.');
    }

    public function edit(Referencia $referencia)
    {
        $referencias = Referencia::with('sala')->orderBy('idReferencia', 'desc')->get();
        $salas = Sala::all();
        return view('referencias.index', compact('referencia', 'referencias', 'salas'));
    }

    public function update(Request $request, Referencia $referencia)
    {
        $request->validate([
            'titulo' => 'required|string|max:180',
            'autor_institucion' => 'nullable|string|max:180',
            'anio' => 'nullable|string|max:20',
            'tipo_fuente' => 'required|in:libro,archivo_historico,sitio_web,entrevista,otro',
            'url_referencia' => 'nullable|url|max:255',
            'idSala' => 'nullable|exists:sala,idSala',
            'descripcion' => 'nullable|string',
        ]);

        $referencia->update($request->all());

        return redirect()->route('referencias.index')->with('success', 'Referencia actualizada correctamente.');
    }

    public function destroy(Referencia $referencia)
    {
        $referencia->delete();

        return redirect()->route('referencias.index')->with('success', 'Referencia eliminada correctamente.');
    }
}