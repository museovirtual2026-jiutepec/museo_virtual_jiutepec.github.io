<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('preguntas_trivia', function (Blueprint $table) {
            $table->id('idPregunta');
            $table->unsignedBigInteger('idSala');
            $table->text('pregunta');
            $table->string('opcion_a');
            $table->string('opcion_b');
            $table->string('opcion_c');
            $table->string('opcion_d');
            $table->char('correcta', 1);
            $table->text('retroalimentacion')->nullable();
            
            $table->foreign('idSala')->references('idSala')->on('sala')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('preguntas_trivia');
    }
};