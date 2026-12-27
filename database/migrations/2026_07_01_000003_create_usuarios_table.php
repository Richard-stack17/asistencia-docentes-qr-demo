<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id('id_usuario');
            $table->string('nombre', 120);
            $table->string('correo', 150)->unique();
            $table->string('contrasenia_hash', 255);
            $table->foreignId('id_rol')
                ->constrained('roles', 'id_rol')
                ->restrictOnDelete();
            $table->boolean('activo')->default(true);
            $table->timestamp('ult_acceso')->nullable();
            $table->timestamp('fecha_registro')->useCurrent();

            $table->index('id_rol');
            $table->index('activo');
            $table->index('nombre');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
