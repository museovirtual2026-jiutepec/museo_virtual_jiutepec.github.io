<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('imagen')) {
            Schema::create('imagen', function (Blueprint $table) {
                $table->id('idImagen');
                $table->string('nombre')->nullable();
                $table->string('titulo')->nullable();
                $table->string('ruta');
                $table->decimal('peso_mb', 8, 2)->nullable();
                $table->string('dimensiones')->nullable();
                $table->string('estatus')->default('Borrador');
                $table->unsignedBigInteger('idSala');
                $table->unsignedBigInteger('idUsuario')->nullable();
                
                // Relación foránea con la tabla sala
                $table->foreign('idSala')->references('idSala')->on('sala')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('imagen');
    }
};
