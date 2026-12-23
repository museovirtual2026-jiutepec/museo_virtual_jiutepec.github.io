<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audioteca', function (Blueprint $table) {
            $table->increments('idAudio');
            $table->unsignedInteger('idSala')->nullable()->index();
            $table->string('titulo');
            $table->text('descripcion')->nullable();
            $table->string('tipo_fuente', 30)->default('archivo');
            $table->string('archivo_ruta')->nullable();
            $table->string('youtube_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audioteca');
    }
};