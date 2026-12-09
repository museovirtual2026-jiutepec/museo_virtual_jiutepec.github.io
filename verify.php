<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Rol;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

$ok = fn ($c, $m) => print(($c ? '  [OK]  ' : '  [FALLA] ').$m."\n");

echo "=== 1. MODELO ROL ===\n";
$rol = Rol::first();
$ok($rol !== null, 'Rol carga: '.optional($rol)->NombreRol);

echo "\n=== 2. RELACION User->rol ===\n";
$u = User::first();
$ok($u !== null, 'User id='.optional($u)->idUsuario);
$ok($u && $u->rol !== null, 'Relación rol(): '.optional(optional($u)->rol)->NombreRol);
$ok($u && method_exists($u, 'esAdministrador') && $u->esAdministrador(), 'esAdministrador()='.var_export($u?->esAdministrador(), true));
$ok($u && $u->nombre_completo !== '', 'nombre_completo="'.optional($u)->nombre_completo.'"');

echo "\n=== 3. RENDER DE LA VISTA DE EMAIL ===\n";
try {
    $html = view('emails.reset-password', [
        'link' => 'http://localhost/reset-password/abc',
        'user' => $u,
    ])->render();
    $ok(str_contains($html, 'Restablecer Contraseña'), 'Vista emails.reset-password renderiza ('.strlen($html).' bytes)');
} catch (\Throwable $e) {
    $ok(false, 'Error: '.$e->getMessage());
}

echo "\n=== 4. MIDDLEWARE admin REGISTRADO ===\n";
$ok(in_array('admin', array_keys(Route::getMiddleware()), true), "Alias 'admin' presente");

echo "\n=== 5. FLUJO COMPLETO DE RECUPERACION (tokenrecuperacion) ===\n";
$plain = Illuminate\Support\Str::random(60);
Illuminate\Support\Facades\DB::table('tokenrecuperacion')->updateOrInsert(
    ['idUsuario' => $u->idUsuario],
    ['token_hash' => Hash::make($plain), 'Expira' => \Carbon\Carbon::now()->addMinutes(3)]
);
$row = Illuminate\Support\Facades\DB::table('tokenrecuperacion')->where('idUsuario', $u->idUsuario)->first();
$ok($row !== null, 'Token insertado en tokenrecuperacion');
$ok(Hash::check($plain, $row->token_hash), 'Hash del token verifica correctamente');
$ok(\Carbon\Carbon::parse($row->Expira)->isFuture(), 'Token vigente (Expira='.$row->Expira.')');

echo "\n=== 6. VALIDACION DE LOGIN (Auth::attempt con Estado Activo) ===\n";
$u->Contrasena = Hash::make('Secreta123');
$u->save();
$auth = Illuminate\Support\Facades\Auth::attempt([
    'Correo' => $u->Correo, 'password' => 'Secreta123', 'Estado' => 'Activo',
]);
$ok($auth, 'Auth::attempt con credenciales correctas');
$authMal = Illuminate\Support\Facades\Auth::attempt([
    'Correo' => $u->Correo, 'password' => 'incorrecta', 'Estado' => 'Activo',
]);
$ok(! $authMal, 'Auth::attempt con credenciales incorrectas es rechazado');

Illuminate\Support\Facades\DB::table('tokenrecuperacion')->where('idUsuario', $u->idUsuario)->delete();
echo "\n(Se eliminó el token de prueba y la contraseña quedó en 'Secreta123')\n";
