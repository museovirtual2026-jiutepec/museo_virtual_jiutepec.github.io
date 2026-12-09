<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Registro de cada trivia completada en una sala (base de los reportes)
        if (! Schema::hasTable('intento_trivia')) {
            Schema::create('intento_trivia', function (Blueprint $table) {
                $table->id('idIntento');
                $table->unsignedBigInteger('idSala');
                $table->string('token_visitante')->nullable();
                $table->unsignedInteger('puntaje_obtenido')->default(0);
                $table->unsignedInteger('estrellas_ganadas')->default(0);
                $table->dateTime('fecha_intento');
                $table->timestamps();

                $table->foreign('idSala')->references('idSala')->on('sala')->onDelete('cascade');
            });
        }

        // Detalle de cada respuesta dada dentro de un intento
        if (! Schema::hasTable('respuesta_trivia')) {
            Schema::create('respuesta_trivia', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('idIntento');
                $table->unsignedBigInteger('idPregunta');
                $table->unsignedBigInteger('idOpciones_trivia')->nullable();
                $table->boolean('es_correcta')->default(0);
                $table->timestamps();

                $table->foreign('idIntento')->references('idIntento')->on('intento_trivia')->onDelete('cascade');
                $table->foreign('idPregunta')->references('idPregunta')->on('preguntas_trivia')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('respuesta_trivia');
        Schema::dropIfExists('intento_trivia');
    }
};
