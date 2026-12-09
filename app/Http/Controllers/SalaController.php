<?php

namespace App\Http\Controllers;

use App\Models\Sala;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Imagen;
use Illuminate\Support\Facades\DB;

class SalaController extends Controller
{
    // Mostrar pantalla dividida (Formulario izq / Tabla der)
    public function index()
    {
        $salas = Sala::all();
        $imagenesAcervo = Imagen::all(); 
        return view('salas.index', compact('salas', 'imagenesAcervo'));
    }

    // Almacenar nueva sala y generar su URL y Código QR
    public function store(Request $request)
    {
        $request->validate([
            'Nombre' => 'required|string|max:45',
            'Descripción' => 'nullable|string',
            'Portada' => 'nullable|string', // 📌 Cambiado a string porque viene del selector del acervo
        ]);

        // Creamos la sala guardando la ruta seleccionada (o null si no eligió ninguna)
        $sala = Sala::create([
            'Nombre' => $request->Nombre,
            'Descripción' => $request->Descripción,
            'Portada' => $request->input('Portada'), // 📌 Recibe directamente la ruta del acervo
            'CodigoQR' => '' 
        ]);

        // Generar la URL pública del código QR
        $urlPublica = url("/museo/sala/{$sala->idSala}");
        $sala->update(['CodigoQR' => $urlPublica]);

        return redirect()->route('salas.index')->with('success', 'Sala registrada y código QR generado exitosamente.');
    }

    // Cargar datos para edición
    public function edit(Sala $sala)
    {
        $salas = Sala::all();
        $imagenesAcervo = Imagen::all();
        return view('salas.index', compact('sala', 'salas', 'imagenesAcervo'));
    }

    // Actualizar sala existente (sin romper ligas o cambiar portada si se desea)
    public function update(Request $request, Sala $sala)
    {
        $request->validate([
            'Nombre' => 'required|string|max:45',
            'Descripción' => 'nullable|string',
            'Portada' => 'nullable|string', 
        ]);

        $datosActualizar = [
            'Nombre' => $request->Nombre,
            'Descripción' => $request->Descripción,
        ];

        // Si el usuario seleccionó una imagen del acervo en el menú desplegable
        if ($request->filled('Portada')) {
            $datosActualizar['Portada'] = $request->input('Portada');
        } 

        $sala->update($datosActualizar);

        return redirect()->route('salas.index')->with('success', 'Sala actualizada correctamente.');
    }

    // Baja / Eliminación validando restricciones relacionales (evitar registros huérfanos con imágenes)
    public function destroy(Sala $sala)
    {
        // Restricción relacional solicitada por el comité: Validar que la sala no contenga imágenes asociadas
        // Asumiendo que tu modelo Sala tiene la relación 'imagenes'
        if ($sala->imagenes()->count() > 0) {
            return redirect()->route('salas.index')->with('error', 'Restricción relacional: No se puede eliminar la sala porque contiene imágenes activas asociadas. Elimine las imágenes primero.');
        }

        // Eliminar archivo físico de portada
        if ($sala->Portada) {
            Storage::disk('public')->delete($sala->Portada);
        }

        $sala->delete();

        return redirect()->route('salas.index')->with('success', 'Sala eliminada y deshabilitada correctamente.');
    }

    public function juega($id)
    {
        $sala = Sala::findOrFail($id);

        // Obtener las preguntas y los identificadores
        // reales de cada opción.
        $preguntas = DB::table('preguntas_trivia as p')

            ->leftJoin('opciones_trivia as oa', function ($join) {
                $join->on('oa.idPregunta', '=', 'p.idPregunta')
                    ->on('oa.Texto_opcion', '=', 'p.opcion_a');
            })

            ->leftJoin('opciones_trivia as ob', function ($join) {
                $join->on('ob.idPregunta', '=', 'p.idPregunta')
                    ->on('ob.Texto_opcion', '=', 'p.opcion_b');
            })

            ->leftJoin('opciones_trivia as oc', function ($join) {
                $join->on('oc.idPregunta', '=', 'p.idPregunta')
                    ->on('oc.Texto_opcion', '=', 'p.opcion_c');
            })

            ->leftJoin('opciones_trivia as od', function ($join) {
                $join->on('od.idPregunta', '=', 'p.idPregunta')
                    ->on('od.Texto_opcion', '=', 'p.opcion_d');
            })

            ->leftJoin('opciones_trivia as onr', function ($join) {
                $join->on('onr.idPregunta', '=', 'p.idPregunta')
                    ->where('onr.Texto_opcion', '=', 'Sin respuesta');
            })

            ->where('p.idSala', $id)

            ->select(
                'p.*',
                'oa.idOpciones_trivia as id_opcion_a',
                'ob.idOpciones_trivia as id_opcion_b',
                'oc.idOpciones_trivia as id_opcion_c',
                'od.idOpciones_trivia as id_opcion_d',
                'onr.idOpciones_trivia as id_opcion_sin_respuesta'
            )

            ->get();

        return view('trivias.juega', compact('sala', 'preguntas'));
    }

    // Mostrar la sala en el sitio público con su galería y su trivia conectada
    public function publica($id)
    {
        $sala = Sala::findOrFail($id);
        
        // 1. Registrar la entrada a la sala para los reportes
        DB::table('metricas_visitas')->insert([
            'idSala' => $id,
            'fecha_interaccion' => now(),
            'token_visitante' => session()->getId(),
        ]);

        // 2. Consultar las preguntas de la trivia asociadas a esta sala
        $preguntas = \App\Models\PreguntaTrivia::where('idSala', $id)->get();
        $imagenesAcervo = $sala->imagenes; 

        // 3. Enviar todas las variables necesarias a la vista
        return view('salas.publica', compact('sala', 'imagenesAcervo', 'preguntas'));
    }

    public function guardarResultadoTrivia(Request $request)
    {
        try {
            // 1. Insertar el intento en intento_trivia
            $idIntento = DB::table('intento_trivia')->insertGetId([
                'idSala' => $request->input('idSala'),
                'token_visitante' => session()->getId() ?: 'visitante_' . uniqid(),
                'puntaje_obtenido' => (int) $request->input('puntaje_obtenido', 0),
                'estrellas_ganadas' => (int) $request->input('estrellas_ganadas', 0),
                'fecha_intento' => now(),
            ]);

            // 2. Insertar cada respuesta en respuesta_trivia
            $respuestas = $request->input('respuestas', []);
            foreach ($respuestas as $resp) {
                // Buscamos el idOpciones_trivia real si existe en BD, si no lo dejamos null
                $opcionId = DB::table('opciones_trivia')
                    ->where('idPregunta', $resp['idPregunta'])
                    ->value('idOpciones_trivia');

                DB::table('respuesta_trivia')->insert([
                    'idIntento' => $idIntento,
                    'idPregunta' => $resp['idPregunta'],
                    'idOpciones_trivia' => $opcionId, // null si no existe, evita error de FK
                    'es_correcta' => isset($resp['es_correcta']) ? (int) $resp['es_correcta'] : 0,
                ]);
            }

            return response()->json([
                'success' => true,
                'idIntento' => $idIntento
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function registrarAudioguia(Request $request)
    {
        try {
            DB::table('metricas_audioguia')->insert([
                'idSala' => $request->input('idSala'),
                'idioma' => $request->input('idioma', 'es-MX'),
                'estado_reproduccion' => $request->input('estado_reproduccion', 'Interrumpida'),
                'fecha_reproduccion' => now(),
                'duracion_segundos' => $request->input('duracion_segundos', 0)
            ]);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

}