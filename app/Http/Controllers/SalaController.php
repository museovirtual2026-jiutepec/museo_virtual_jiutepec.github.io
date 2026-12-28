<?php

namespace App\Http\Controllers;

use App\Models\Sala;
use App\Models\Imagen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SalaController extends Controller
{
    // Mostrar pantalla dividida (Formulario izq / Tabla der)
    public function index()
    {
        $salas = Sala::with('imagenes')->get();
        $imagenesAcervo = Imagen::all();
        return view('salas.index', compact('salas', 'imagenesAcervo'));
    }

    // Almacenar nueva sala y generar su URL y Código QR
    public function store(Request $request)
    {
        $request->validate([
            'Nombre' => 'required|string|max:45',
            'Descripción' => 'nullable|string',
            'Portada' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $portadaPath = null;
        if ($request->hasFile('Portada')) {
            $portadaPath = $request->file('Portada')->store('portadas_salas', 'public');
        }

        $sala = Sala::create([
            'Nombre' => $request->Nombre,
            'Descripción' => $request->Descripción,
            'Portada' => $portadaPath,
            'CodigoQR' => '',
        ]);

        $urlPublica = route('salas.publica', ['id' => $sala->idSala]);
        $sala->update(['CodigoQR' => $urlPublica]);

        return redirect()->route('salas.index')->with('success', 'Sala registrada y código QR generado exitosamente.');
    }

    // Cargar datos para edición
    public function edit(Sala $sala)
    {
        $sala->load('imagenes');
        $salas = Sala::with('imagenes')->get();
        $imagenesAcervo = Imagen::all();
        return view('salas.index', compact('sala', 'salas', 'imagenesAcervo'));
    }

    // Actualizar sala existente (sin romper ligas o cambiar portada si se desea)
    public function update(Request $request, Sala $sala)
    {
        $request->validate([
            'Nombre' => 'required|string|max:45',
            'Descripción' => 'nullable|string',
            'Portada' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $datosActualizar = [
            'Nombre' => $request->Nombre,
            'Descripción' => $request->Descripción,
        ];

        if ($request->hasFile('Portada')) {
            if ($sala->Portada && Storage::disk('public')->exists($sala->Portada)) {
                Storage::disk('public')->delete($sala->Portada);
            }
            $datosActualizar['Portada'] = $request->file('Portada')->store('portadas_salas', 'public');
        }

        $sala->update($datosActualizar);

        return redirect()->route('salas.index')->with('success', 'Sala actualizada correctamente.');
    }

    // Baja / Eliminación validando restricciones relacionales (evitar registros huérfanos con imágenes)
    public function destroy(Sala $sala)
    {
        // Restricción relacional solicitada por el comité: Validar que la sala no contenga imágenes asociadas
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

    // Subir nueva imagen directamente desde la gestión de la sala
    public function storeImagen(Request $request, Sala $sala)
    {
        $request->validate([
            'titulo' => 'required|string|max:45',
            'descripcion' => 'nullable|string',
            'archivo' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'estatus' => 'nullable|in:Borrador,Publicado',
        ]);

        $file = $request->file('archivo');
        $nombreHash = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $pesoMb = round($file->getSize() / (1024 * 1024), 2);
        $infoImagen = @getimagesize($file->getRealPath());
        $dimensiones = $infoImagen ? "{$infoImagen[0]}x{$infoImagen[1]} px" : null;
        $rutaPath = $file->storeAs('acervo', $nombreHash, 'public');

        Imagen::create([
            'nombre' => $nombreHash,
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'ruta' => $rutaPath,
            'peso_mb' => $pesoMb,
            'dimensiones' => $dimensiones,
            'estatus' => $request->estatus ?? 'Publicado',
            'idSala' => $sala->idSala,
            'idUsuario' => Auth::id() ?? 1,
        ]);

        return redirect()->route('salas.index')->with('success', 'Imagen agregada a la sala.');
    }

    // Actualizar metadatos y/o reemplazar archivo de una imagen de la sala
    public function updateImagen(Request $request, Sala $sala, Imagen $imagen)
    {
        abort_if((int) $imagen->idSala !== (int) $sala->idSala, 404);

        $request->validate([
            'titulo' => 'required|string|max:45',
            'descripcion' => 'nullable|string',
            'archivo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'estatus' => 'nullable|in:Borrador,Publicado',
        ]);

        $datos = [
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'estatus' => $request->estatus ?? $imagen->estatus,
        ];

        if ($request->hasFile('archivo')) {
            if ($imagen->ruta && Storage::disk('public')->exists($imagen->ruta)) {
                Storage::disk('public')->delete($imagen->ruta);
            }

            $file = $request->file('archivo');
            $nombreHash = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $pesoMb = round($file->getSize() / (1024 * 1024), 2);
            $infoImagen = @getimagesize($file->getRealPath());

            $datos['nombre'] = $nombreHash;
            $datos['ruta'] = $file->storeAs('acervo', $nombreHash, 'public');
            $datos['peso_mb'] = $pesoMb;
            $datos['dimensiones'] = $infoImagen ? "{$infoImagen[0]}x{$infoImagen[1]} px" : $imagen->dimensiones;

            if ($sala->Portada === $imagen->ruta) {
                $sala->update(['Portada' => $datos['ruta']]);
            }
        }

        $imagen->update($datos);

        return redirect()->route('salas.index')->with('success', 'Imagen de la sala actualizada.');
    }

    // Eliminar una imagen de la sala y su archivo en storage
    public function destroyImagen(Sala $sala, Imagen $imagen)
    {
        abort_if((int) $imagen->idSala !== (int) $sala->idSala, 404);

        if ($sala->Portada === $imagen->ruta) {
            $sala->update(['Portada' => null]);
        }

        if ($imagen->ruta && Storage::disk('public')->exists($imagen->ruta)) {
            Storage::disk('public')->delete($imagen->ruta);
        }

        $imagen->delete();

        return redirect()->route('salas.index')->with('success', 'Imagen eliminada de la sala.');
    }

    public function juega($id)
    {
        $sala = Sala::findOrFail($id);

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
                $opcionId = DB::table('opciones_trivia')
                    ->where('idPregunta', $resp['idPregunta'])
                    ->value('idOpciones_trivia');

                DB::table('respuesta_trivia')->insert([
                    'idIntento' => $idIntento,
                    'idPregunta' => $resp['idPregunta'],
                    'idOpciones_trivia' => $opcionId,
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