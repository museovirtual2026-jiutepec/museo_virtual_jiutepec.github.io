<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Instalaciones que ya tenían intento_trivia creada manualmente
        if (Schema::hasTable('intento_trivia') && ! Schema::hasColumn('intento_trivia', 'estrellas_ganadas')) {
            Schema::table('intento_trivia', function (Blueprint $table) {
                $table->unsignedInteger('estrellas_ganadas')->default(0)->after('puntaje_obtenido');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('intento_trivia') && Schema::hasColumn('intento_trivia', 'estrellas_ganadas')) {
            Schema::table('intento_trivia', function (Blueprint $table) {
                $table->dropColumn('estrellas_ganadas');
            });
        }
    }
};
