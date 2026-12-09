<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Encapsula el almacenamiento físico del acervo multimedia.
 *
 * Responsabilidades (SRP):
 *  - Comprimir/optimizar la imagen en el backend antes de guardarla.
 *  - Calcular dimensiones y peso reales en megabytes.
 *  - Persistir el binario en el disco `public` con un nombre seudonimizado.
 *  - Liberar el archivo físico cuando el recurso se declara en desuso.
 */
class ImageStorageService
{
    /**
     * Disco donde se almacena el acervo multimedia.
     */
    private const DISK = 'public';

    /**
     * Carpeta raíz dentro del disco.
     */
    private const FOLDER = 'acervo';

    /**
     * Ancho máximo al que se reescala la imagen (mantiene proporción).
     */
    private const MAX_WIDTH = 1920;

    /**
     * Calidad de compresión (0-100). WebP/JPEG aceptan valor de calidad.
     */
    private const QUALITY = 72;

    /**
     * Procesa, comprime y almacena un archivo subido.
     *
     * @return array{ruta: string, peso_mb: float, dimensiones: ?string}
     */
    public function store(UploadedFile $file): array
    {
        $this->ensureGdAvailable();

        $source = $this->createImageResource($file);
        [$width, $height] = [imagesx($source), imagesy($source)];

        // Reescalado proporcional si excede el ancho máximo.
        if ($width > self::MAX_WIDTH) {
            $newWidth = self::MAX_WIDTH;
            $newHeight = (int) round($height * (self::MAX_WIDTH / $width));

            $resized = imagecreatetruecolor($newWidth, $newHeight);

            // Conserva transparencia para PNG/WebP.
            imagealphablending($resized, false);
            imagesavealpha($resized, true);

            imagecopyresampled($resized, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

            imagedestroy($source);
            $source = $resized;

            $width = $newWidth;
            $height = $newHeight;
        }

        // El nombre físico seudonimiza el recurso con un hash único.
        $filename = self::FOLDER.'/'.Str::uuid().'.webp';
        $absolutePath = Storage::disk(self::DISK)->path($filename);

        Storage::disk(self::DISK)->makeDirectory(self::FOLDER);

        if (! imagewebp($source, $absolutePath, self::QUALITY)) {
            imagedestroy($source);

            throw new RuntimeException('No fue posible comprimir la imagen.');
        }

        imagedestroy($source);

        return [
            'ruta' => $filename,
            'peso_mb' => round(filesize($absolutePath) / 1048576, 2),
            'dimensiones' => "{$width}x{$height}",
        ];
    }

    /**
     * Elimina el archivo físico asociado a un recurso.
     */
    public function delete(?string $ruta): void
    {
        if ($ruta && Storage::disk(self::DISK)->exists($ruta)) {
            Storage::disk(self::DISK)->delete($ruta);
        }
    }

    /**
     * Nombre enmascarado y estable que se muestra en la interfaz (hash único).
     *
     * Se usa MD5 (32 caracteres hex) porque la columna `imagen.nombre` es
     * varchar(45); el nombre real del recurso nunca se expone.
     */
    public function maskedName(string $ruta): string
    {
        return hash('md5', $ruta);
    }

    private function ensureGdAvailable(): void
    {
        if (! function_exists('imagecreatefromstring') || ! function_exists('imagewebp')) {
            throw new RuntimeException(
                'La extensión GD de PHP con soporte WebP es requerida para optimizar imágenes.'
            );
        }
    }

    /**
     * Crea un recurso GD a partir del archivo subido (soporta JPG/PNG/GIF/WebP).
     *
     * @return \GdImage
     */
    private function createImageResource(UploadedFile $file)
    {
        $contents = file_get_contents($file->getRealPath());
        $resource = @imagecreatefromstring($contents);

        if ($resource === false) {
            throw new RuntimeException('El archivo no es una imagen válida o su formato no está soportado.');
        }

        return $resource;
    }
}
