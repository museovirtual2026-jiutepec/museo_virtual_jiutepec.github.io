<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Imagen;
use App\Models\Sala;
use App\Models\User;
use App\Services\ImageStorageService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

$ok = fn ($c, $m) => print(($c ? '  [OK]  ' : '  [FALLA] ').$m."\n");

echo "=== 0. DEPENDENCIA GD ===\n";
$ok(extension_loaded('gd'), 'extensión GD cargada');

echo "\n=== 1. CREAR SALA DE PRUEBA ===\n";
$sala = Sala::firstOrCreate(['Nombre' => 'Sala de Verificación'], ['Descripción' => 'Prueba automatizada']);
$ok($sala->exists, "Sala id={$sala->idSala} ({$sala->Nombre})");

echo "\n=== 2. GENERAR IMAGEN GRANDE Y COMPRIMIRLA (backend) ===\n";
// Imagen PNG 2400x1600 ruidosa para que la compresión sea medible.
$tmp = tempnam(sys_get_temp_dir(), 'big').'.png';
$img = imagecreatetruecolor(2400, 1600);
for ($i = 0; $i < 30000; $i++) {
    imagesetpixel($img, random_int(0, 2399), random_int(0, 1599), imagecolorallocate($img, random_int(0, 255), random_int(0, 255), random_int(0, 255)));
}
imagepng($img, $tmp);
imagedestroy($img);
$originalKb = round(filesize($tmp) / 1024, 1);
echo "  Imagen original: {$originalKb} KB\n";

$service = new ImageStorageService;
$uploaded = new UploadedFile($tmp, 'historica.png', 'image/png', null, true);
$res = $service->store($uploaded);
$guardadoKb = round($res['peso_mb'] * 1024, 1);

echo "  Comprimida: {$guardadoKb} KB | dimensiones={$res['dimensiones']} | ruta={$res['ruta']}\n";
$ok($guardadoKb < $originalKb, 'La imagen se comprimió ('.$originalKb.' KB -> '.$guardadoKb.' KB)');
$ok(str_starts_with($res['dimensiones'], '1920x'), 'Se reescaló al ancho máximo ('.$res['dimensiones'].')');
$ok(str_ends_with($res['ruta'], '.webp'), 'Se almacenó en formato WebP optimizado');

echo "\n=== 3. REGISTRO EN LA TABLA imagen (con FK a sala y usuario) ===\n";
$user = User::first();
$imagen = Imagen::create([
    'nombre' => $service->maskedName($res['ruta']),
    'titulo' => 'Fotografía histórica de prueba',
    'ruta' => $res['ruta'],
    'peso_mb' => $res['peso_mb'],
    'dimensiones' => $res['dimensiones'],
    'estatus' => Imagen::ESTATUS_BORRADOR,
    'idSala' => $sala->idSala,
    'idUsuario' => $user->idUsuario,
]);
$ok($imagen->exists, "Imagen id={$imagen->idImagen} registrada");
$ok(strlen($imagen->nombre) === 32, 'Nombre enmascarado por hash único (md5, 32 chars)');
$ok($imagen->sala->Nombre === 'Sala de Verificación', 'Relación sala() => '.$imagen->sala->Nombre);
$ok($imagen->numero_registro === 'IMG-'.str_pad((string) $imagen->idImagen, 6, '0', STR_PAD_LEFT), 'N.º registro = '.$imagen->numero_registro);
$ok(file_exists(public_path('storage/'.$imagen->ruta)), 'Archivo accesible vía storage link');
$ok(str_contains($imagen->url, '/storage/'.$imagen->ruta), 'URL pública = '.$imagen->url);

echo "\n=== 4. VALIDACIÓN DE FK: sala inexistente es rechazada ===\n";
try {
    Imagen::create([
        'nombre' => 'x', 'titulo' => 'x', 'ruta' => 'x', 'peso_mb' => 1,
        'estatus' => 'Borrador', 'idSala' => 999999, 'idUsuario' => $user->idUsuario,
    ]);
    $ok(false, 'La FK no bloqueó una sala inexistente');
} catch (\Throwable $e) {
    $ok(true, 'La llave foránea rechazó idSala inexistente');
}

echo "\n=== 5. REASIGNACIÓN DE SALA (update) ===\n";
$sala2 = Sala::firstOrCreate(['Nombre' => 'Sala Alterna'], []);
$imagen->idSala = $sala2->idSala;
$imagen->estatus = Imagen::ESTATUS_PUBLICADO;
$imagen->save();
$imagen->refresh();
$ok($imagen->idSala === $sala2->idSala, 'Sala reasignada a: '.$imagen->sala->Nombre);
$ok($imagen->estaPublicada(), 'Estatus cambiado a Publicado');

echo "\n=== 6. ELIMINACIÓN FÍSICA + LÓGICA ===\n";
$rutaFisica = $imagen->ruta;
$service->delete($rutaFisica);
$imagen->delete();
$ok(! file_exists(public_path('storage/'.$rutaFisica)), 'Archivo físico eliminado del disco');
$ok(! Imagen::where('idImagen', $imagen->idImagen)->exists(), 'Registro lógico eliminado de la BD');

echo "\n=== 7. LIMPIEZA ===\n";
$sala2->delete();
$sala->delete();
@unlink($tmp);
echo "  Salas de prueba eliminadas.\n";
$ok(DB::table('imagen')->count() === 0, 'Tabla imagen sin residuos de prueba');
