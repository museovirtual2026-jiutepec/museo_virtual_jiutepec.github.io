<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Imagen;
use App\Models\Sala;
use App\Models\User;
use App\Services\ImageStorageService;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

$ok = fn ($c, $m) => print(($c ? '  [OK]  ' : '  [FALLA] ').$m.PHP_EOL);

echo "=== PREPARACIÓN ===\n";
$user = User::first();
$user->Contrasena = Hash::make('Secreta123');
$user->Estado = 'Activo';
$user->save();
$sala = Sala::firstOrCreate(['Nombre' => 'Sala HTTP'], []);
Auth::login($user);

// Las peticiones se ejecutan con el kernel real. Los middleware se desactivan
// (igual que withoutMiddleware() en las pruebas de Laravel) para no depender
// del token CSRF de una sesión simulada; el usuario se autentica en el guard.
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$app->instance('middleware.disable', true);

$cookies = [];
$request = function (string $method, string $uri, array $params = [], array $files = []) use ($kernel, &$cookies) {
    $req = Request::create($uri, $method, $params, $cookies, $files);
    $req->headers->set('Accept', 'application/json');

    $res = $kernel->handle($req);

    foreach ($res->headers->getCookies() as $cookie) {
        $cookies[$cookie->getName()] = $cookie->getValue();
    }

    return $res;
};

$ok(true, 'Usuario y sala de prueba listos');

echo "\n=== 1. GET /admin/imagenes (Grid View) ===\n";
$res = $request('GET', '/admin/imagenes');
$body = (string) $res->getContent();
$ok($res->getStatusCode() === 200, 'Responde 200 (status real: '.$res->getStatusCode().')');
$ok(str_contains($body, 'Gestion de Imagenes') || str_contains($body, 'Gestión de Imágenes'), 'La vista del acervo renderiza');
$ok(str_contains($body, 'acervo()'), 'Incluye el componente Alpine (grid + subida asincrona)');
$ok(str_contains($body, 'Cargar nueva imagen'), 'Incluye el boton de carga');
$ok(str_contains($body, 'grid-cols'), 'Contiene el contenedor de rejilla (Grid View)');

echo "\n=== 2. POST /admin/imagenes (subida asincrona JSON) ===\n";
$tmp = tempnam(sys_get_temp_dir(), 'http').'.jpg';
$img = imagecreatetruecolor(1000, 700);
imagefill($img, 0, 0, imagecolorallocate($img, 120, 180, 240));
imagejpeg($img, $tmp, 95);
imagedestroy($img);

$res = $request('POST', '/admin/imagenes', [
    'titulo' => 'Subida HTTP de prueba',
    'idSala' => $sala->idSala,
    'estatus' => 'Borrador',
], ['archivo' => new UploadedFile($tmp, 'foto.jpg', 'image/jpeg', null, true)]);

$body = json_decode((string) $res->getContent(), true);
$id = null;
$ok($res->getStatusCode() === 201, 'Responde 201 creado (status real: '.$res->getStatusCode().')');
if ($res->getStatusCode() === 201) {
    $id = $body['imagen']['idImagen'];
    $ok(true, 'JSON con imagen creada: id='.$id);
    $ok($body['imagen']['peso_mb'] > 0, 'Peso reportado: '.$body['imagen']['peso_mb'].' MB');
    $ok($body['imagen']['dimensiones'] === '1000x700', 'Dimensiones: '.$body['imagen']['dimensiones']);
    $ok($body['imagen']['sala'] === 'Sala HTTP', 'Sala asignada: '.$body['imagen']['sala']);
    $ok(is_file(public_path('storage/'.Imagen::find($id)->ruta)), 'Archivo fisico guardado y accesible');
} else {
    echo '    Body: '.substr((string) $res->getContent(), 0, 300)."\n";
}

echo "\n=== 3. VALIDACION: falta el titulo => 422 ===\n";
$res = $request('POST', '/admin/imagenes', ['idSala' => $sala->idSala, 'estatus' => 'Borrador'],
    ['archivo' => new UploadedFile($tmp, 'foto.jpg', 'image/jpeg', null, true)]);
$ok($res->getStatusCode() === 422, 'Responde 422 (status real: '.$res->getStatusCode().')');

echo "\n=== 4. VALIDACION: sala inexistente => 422 (FK) ===\n";
$res = $request('POST', '/admin/imagenes', ['titulo' => 'Sala mala', 'idSala' => 999999, 'estatus' => 'Borrador'],
    ['archivo' => new UploadedFile($tmp, 'foto.jpg', 'image/jpeg', null, true)]);
$ok($res->getStatusCode() === 422, 'La validacion FK rechaza sala inexistente (status real: '.$res->getStatusCode().')');

echo "\n=== 5. POST /admin/imagenes/{id} (reasignacion de sala) ===\n";
if ($id) {
    $sala2 = Sala::firstOrCreate(['Nombre' => 'Sala Alterna HTTP'], []);
    $res = $request('POST', "/admin/imagenes/{$id}", [
        'titulo' => 'Reasignada',
        'idSala' => $sala2->idSala,
        'estatus' => 'Publicado',
    ]);
    $body = json_decode((string) $res->getContent(), true);
    $ok($res->getStatusCode() === 200, 'Responde 200 al actualizar (status real: '.$res->getStatusCode().')');
    $ok(($body['imagen']['sala'] ?? null) === 'Sala Alterna HTTP', 'Sala reasignada a: '.($body['imagen']['sala'] ?? 'n/d'));
    $ok(($body['imagen']['estatus'] ?? null) === 'Publicado', 'Estatus actualizado a Publicado');
    $sala2->delete();
}

echo "\n=== 6. DELETE /admin/imagenes/{id} ===\n";
if ($id) {
    $ruta = Imagen::find($id)->ruta;
    $res = $request('DELETE', "/admin/imagenes/{$id}");
    $ok($res->getStatusCode() === 302, 'Responde 302 tras eliminar (status real: '.$res->getStatusCode().')');
    $ok(! Imagen::where('idImagen', $id)->exists(), 'Registro logico eliminado de la BD');
    $ok(! is_file(public_path('storage/'.$ruta)), 'Archivo fisico eliminado del disco');
}

echo "\n=== LIMPIEZA ===\n";
Imagen::query()->each(fn ($i) => app(ImageStorageService::class)->delete($i->ruta));
Imagen::query()->delete();
$sala->delete();
@unlink($tmp);
$ok(true, 'Datos de prueba limpiados');
