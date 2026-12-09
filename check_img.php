<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

foreach (['imagen', 'sala', 'recursos_didacticos', 'metricas_visitas', 'notificaciones'] as $t) {
    echo "=== $t ===\n";
    try {
        foreach (DB::select("SHOW COLUMNS FROM `$t`") as $c) {
            echo " - {$c->Field} | {$c->Type} | null={$c->Null} | key={$c->Key} | default={$c->Default}\n";
        }
        echo "   FKs: ";
        $fks = DB::select("SELECT COLUMN_NAME, REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME
                           FROM information_schema.KEY_COLUMN_USAGE
                           WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = '$t'
                           AND REFERENCED_TABLE_NAME IS NOT NULL");
        echo empty($fks) ? "(ninguna)\n" : "\n";
        foreach ($fks as $f) {
            echo "     {$f->COLUMN_NAME} -> {$f->REFERENCED_TABLE_NAME}.{$f->REFERENCED_COLUMN_NAME}\n";
        }
        $n = DB::table($t)->count();
        echo "   Filas: $n\n";
    } catch (\Throwable $e) {
        echo '   ERROR: '.$e->getMessage()."\n";
    }
    echo "\n";
}

echo "=== MUESTRA DE IMAGEN ===\n";
foreach (DB::table('imagen')->limit(5)->get() as $i) {
    echo json_encode($i, JSON_UNESCAPED_UNICODE)."\n";
}

echo "\n=== MUESTRA DE SALA ===\n";
foreach (DB::table('sala')->limit(10)->get() as $s) {
    echo json_encode($s, JSON_UNESCAPED_UNICODE)."\n";
}

echo "\n=== STORAGE LINK ===\n";
echo 'public/storage existe: '.(is_link(public_path('storage')) || is_dir(public_path('storage')) ? 'si' : 'no')."\n";
echo 'filesystems default: '.config('filesystems.default')."\n";
