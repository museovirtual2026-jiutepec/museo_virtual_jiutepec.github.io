<?php

namespace App\Http\Controllers;

use App\Models\PreguntaTrivia;
use App\Models\Sala;
use Illuminate\Http\Request;

class TriviaAdminController extends Controller
{
    public function index()
    {
        $preguntas = PreguntaTrivia::with('sala')->get();
        $salas = Sala::all();
        return view('admin.trivias.index', compact('preguntas', 'salas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'idSala' => 'required|exists:sala,idSala',
            'pregunta' => 'required|string',
            'opcion_a' => 'required|string',
            'opcion_b' => 'required|string',
            'opcion_c' => 'required|string',
            'opcion_d' => 'required|string',
            'correcta' => 'required|in:A,B,C,D',
            'retroalimentacion' => 'nullable|string',
        ]);

        PreguntaTrivia::create($request->all());

        return redirect()->route('admin.trivias.index')->with('success', 'Pregunta de trivia registrada exitosamente.');
    }

    public function edit(PreguntaTrivia $trivia)
    {
        $preguntas = PreguntaTrivia::with('sala')->get();
        $salas = Sala::all();
        return view('admin.trivias.index', compact('trivia', 'preguntas', 'salas'));
    }

    public function update(Request $request, PreguntaTrivia $trivia)
    {
        $request->validate([
            'idSala' => 'required|exists:sala,idSala',
            'pregunta' => 'required|string',
            'opcion_a' => 'required|string',
            'opcion_b' => 'required|string',
            'opcion_c' => 'required|string',
            'opcion_d' => 'required|string',
            'correcta' => 'required|in:A,B,C,D',
            'retroalimentacion' => 'nullable|string',
        ]);

        $trivia->update($request->all());

        return redirect()->route('admin.trivias.index')->with('success', 'Pregunta actualizada correctamente.');
    }

    public function destroy(PreguntaTrivia $trivia)
    {
        $trivia->delete();
        return redirect()->route('admin.trivias.index')->with('success', 'Pregunta eliminada y vínculo roto exitosamente.');
    }
}