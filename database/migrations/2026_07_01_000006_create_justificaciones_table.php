<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('justificaciones', function (Blueprint $table) {
            $table->id('id_justificacion');
            $table->string('ruta_archivo', 255)->nullable();
            $table->timestamp('fecha_envio')->useCurrent();
            $table->string('estado', 20)->default('Pendiente');
            $table->string('motivo', 255);
            $table->foreignId('id_asistencia')
                ->constrained('asistencias', 'id_asistencia')
                ->cascadeOnDelete();
            $table->foreignId('id_auxiliar')
                ->nullable()
                ->constrained('usuarios', 'id_usuario')
                ->nullOnDelete();
            $table->text('observacion_auxiliar')->nullable();

            $table->index('estado');
            $table->index('id_asistencia');
            $table->index('id_auxiliar');
            $table->index('fecha_envio');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE justificaciones ADD CONSTRAINT justificaciones_estado_check CHECK (estado IN ('Pendiente', 'Aprobado', 'Rechazado'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('justificaciones');
    }
};
