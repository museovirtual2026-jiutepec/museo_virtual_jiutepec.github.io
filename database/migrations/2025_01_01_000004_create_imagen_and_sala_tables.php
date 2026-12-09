<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tablas del acervo multimedia: `sala` e `imagen`.
 *
 * Se protege cada creación con `hasTable` para no romper una base de datos
 * existente, ya que el esquema original se creó de forma manual.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('sala')) {
            Schema::create('sala', function (Blueprint $table) {
                $table->increments('idSala');
                $table->string('Nombre', 45);
                $table->text('Descripción')->nullable();
                $table->string('Portada', 255)->nullable();
                $table->string('CodigoQR', 255)->nullable();
            });
        }

        if (! Schema::hasTable('imagen')) {
            Schema::create('imagen', function (Blueprint $table) {
                $table->increments('idImagen');
                $table->string('nombre', 45);
                $table->string('titulo', 45);
                $table->string('ruta', 255);
                $table->decimal('peso_mb', 5, 2);
                $table->string('dimensiones', 45)->nullable();
                $table->enum('estatus', ['Publicado', 'Borrador'])->default('Borrador');
                $table->unsignedInteger('idSala');
                $table->unsignedInteger('idUsuario');

                $table->foreign('idSala')->references('idSala')->on('sala');
                $table->foreign('idUsuario')->references('idUsuario')->on('usuario');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('imagen');
        Schema::dropIfExists('sala');
    }
};
