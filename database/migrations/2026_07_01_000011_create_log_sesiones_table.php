<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_sesiones', function (Blueprint $table) {
            $table->id('id_sesion');
            $table->timestamp('fecha_ingreso')->useCurrent();
            $table->timestamp('fecha_fin')->nullable();
            $table->time('hora_ingreso');
            $table->time('hora_salida')->nullable();
            $table->string('estado', 20)->default('ACTIVO');
            $table->string('direccion_ip', 45)->nullable();
            $table->foreignId('id_usuario')
                ->constrained('usuarios', 'id_usuario')
                ->cascadeOnDelete();
            $table->string('token', 100)->unique();
            $table->text('dispositivo')->nullable();

            $table->index('id_usuario');
            $table->index('estado');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE log_sesiones ADD CONSTRAINT log_sesiones_estado_check CHECK (estado IN ('ACTIVO', 'CERRADO'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('log_sesiones');
    }
};
