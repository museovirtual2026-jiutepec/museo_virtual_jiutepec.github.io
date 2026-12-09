<?php

namespace App\Http\Controllers;

use App\Models\PreguntaTrivia;
use App\Models\Sala;
use Illuminate\Http\Request;

class RecursoDidacticoController extends Controller
{
    // Mostrar pantalla dividida con el catálogo completo de reactivos educativos
    public function index()
    {
        $preguntas = PreguntaTrivia::with('sala')->get();
        $salas = Sala::all();
        // Si tu vista está en resources/views/admin/recursos_educativos/index.blade.php
        return view('recursos.index', compact('preguntas', 'salas'));
    }

    // Almacenar nuevo reactivo educativo enlazado a una sala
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

        return redirect()->route('recursos.index')->with('success', 'Reactivo educativo y pregunta de trivia registrado exitosamente.');
    }

    // Cargar datos para edición
    public function edit(PreguntaTrivia $recurso)
    {
        $preguntas = PreguntaTrivia::with('sala')->get();
        $salas = Sala::all();
        $trivia = $recurso; // Para mapear correctamente en la vista de edición
        return view('recursos.index', compact('trivia', 'preguntas', 'salas'));
    }

    // Actualizar metadatos del reactivo
    public function update(Request $request, PreguntaTrivia $recurso)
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

        $recurso->update($request->all());

        return redirect()->route('recursos.index')->with('success', 'Reactivo educativo actualizado correctamente.');
    }

    // Eliminar el reactivo rompiendo el vínculo relacional de forma segura
    public function destroy(PreguntaTrivia $recurso)
    {
        $recurso->delete();
        return redirect()->route('recursos.index')->with('success', 'Reactivo educativo eliminado del sistema sin registros huérfanos.');
    }
    // 📌 Registrar de forma asíncrona el intento y puntaje obtenido en la trivia
    public function guardarResultadoTrivia(Request $request)
    {
        $request->validate([
            'idSala' => 'required|exists:sala,idSala',
            'puntaje_obtenido' => 'required|integer',
        ]);

        DB::table('intento_trivia')->insert([
            'idSala' => $request->idSala,
            'puntaje_obtenido' => $request->puntaje_obtenido,
            'fecha_intento' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => '¡Intento de trivia registrado correctamente!'
        ]);
    }
}