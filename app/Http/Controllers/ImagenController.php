<?php

namespace App\Http\Controllers;

use App\Models\Imagen;
use App\Models\Sala;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImagenController extends Controller
{
    // Mostrar vista de rejilla (Grid View) con imágenes y formulario (Alta o Edición)
    public function index()
    {
        $imagenes = Imagen::with('sala')->get();
        $salas = Sala::all();
        return view('imagenes.index', compact('imagenes', 'salas'));
    }

    // Almacenar y optimizar la imagen nueva
    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:45',
            'descripcion' => 'nullable|string',
            'archivo' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'idSala' => 'required|exists:sala,idSala',
        ], [
            'archivo.mimes' => 'Solo se permiten formatos de imagen válidos: JPG, JPEG, PNG y WEBP.',
            'archivo.image' => 'El archivo seleccionado debe ser una imagen válida.'
        ]);

        $file = $request->file('archivo');

        $nombreHash = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $pesoBytes = $file->getSize();
        $pesoMb = round($pesoBytes / (1024 * 1024), 2);

        list($ancho, $alto) = getimagesize($file->getRealPath());
        $dimensiones = "{$ancho}x{$alto} px";

        $rutaPath = $file->storeAs('acervo', $nombreHash, 'public');

        Imagen::create([
            'nombre' => $nombreHash,
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'ruta' => $rutaPath,
            'peso_mb' => $pesoMb,
            'dimensiones' => $dimensiones,
            'estatus' => 'Borrador',
            'idSala' => $request->idSala,
            'idUsuario' => Auth::id() ?? 1,
        ]);

        return redirect()->route('imagenes.index')->with('success', 'Fotografía histórica cargada y optimizada exitosamente.');
    }

    // Cargar los datos de la imagen seleccionada para editar
    public function edit(Imagen $imagen)
    {
        $imagenes = Imagen::with('sala')->get();
        $salas = Sala::all();
        // Retornamos la misma vista pero mandando la variable '$imagen' para llenar el formulario de la izquierda
        return view('imagenes.index', compact('imagen', 'imagenes', 'salas'));
    }

    // Actualizar metadatos o archivo de la imagen existente
    public function update(Request $request, Imagen $imagen)
    {
       $request->validate([
            'titulo' => 'required|string|max:45',
            'descripcion' => 'nullable|string',
            'idSala' => 'required|exists:sala,idSala',
            'archivo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'archivo.mimes' => 'Solo se permiten formatos de imagen válidos: JPG, JPEG, PNG y WEBP.'
        ]);

        $datosActualizar = [
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'idSala' => $request->idSala,
        ];

        // Si el usuario subió un archivo nuevo al editar
        if ($request->hasFile('archivo')) {
            // Borrar archivo físico anterior
            if ($imagen->ruta && Storage::disk('public')->exists($imagen->ruta)) {
                Storage::disk('public')->delete($imagen->ruta);
            }

            $file = $request->file('archivo');
            $nombreHash = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $pesoMb = round($file->getSize() / (1024 * 1024), 2);
            list($ancho, $alto) = getimagesize($file->getRealPath());
            
            $datosActualizar['nombre'] = $nombreHash;
            $datosActualizar['ruta'] = $file->storeAs('acervo', $nombreHash, 'public');
            $datosActualizar['peso_mb'] = $pesoMb;
            $datosActualizar['dimensiones'] = "{$ancho}x{$alto} px";
        }

        $imagen->update($datosActualizar);

        return redirect()->route('imagenes.index')->with('success', 'Recurso gráfico actualizado correctamente.');
    }

    // Eliminar / Dar de baja la imagen y referencias físicas
    public function destroy(Imagen $imagen)
    {
        if ($imagen->ruta && Storage::disk('public')->exists($imagen->ruta)) {
            Storage::disk('public')->delete($imagen->ruta);
        }

        $imagen->delete();

        return redirect()->route('imagenes.index')->with('success', 'Recurso gráfico eliminado del sistema.');
    }
}