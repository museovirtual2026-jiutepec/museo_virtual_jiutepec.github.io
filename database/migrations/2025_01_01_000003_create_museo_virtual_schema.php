<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Esquema real del Museo Virtual.
 *
 * Reproduce las tablas existentes en la base de datos `museo_virtual`
 * (creadas originalmente de forma manual) para que el entorno sea
 * reproducible desde migraciones. Cada creación se protege con
 * `hasTable` para no romper una base de datos ya existente.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('rol')) {
            Schema::create('rol', function (Blueprint $table) {
                $table->increments('idRol');
                $table->string('NombreRol', 45);
                $table->string('Descripcion', 255)->nullable();
            });
        }

        if (! Schema::hasTable('usuario')) {
            Schema::create('usuario', function (Blueprint $table) {
                $table->increments('idUsuario');
                $table->string('Nombre', 45);
                $table->string('ApellidoPaterno', 45);
                $table->string('ApellidoMaterno', 45)->nullable();
                $table->string('Correo', 100)->unique();
                $table->string('Contrasena');
                $table->string('Estado', 20)->default('Activo');
                $table->unsignedInteger('idRol');

                $table->foreign('idRol')->references('idRol')->on('rol');
            });
        }

        if (! Schema::hasTable('tokenrecuperacion')) {
            Schema::create('tokenrecuperacion', function (Blueprint $table) {
                $table->increments('idTokenRecuperacion');
                $table->unsignedInteger('idUsuario');
                $table->string('token_hash');
                $table->dateTime('Expira');

                $table->foreign('idUsuario')->references('idUsuario')->on('usuario');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tokenrecuperacion');
        Schema::dropIfExists('usuario');
        Schema::dropIfExists('rol');
    }
};
