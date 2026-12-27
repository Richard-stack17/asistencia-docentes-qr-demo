<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asistencias', function (Blueprint $table) {
            $table->id('id_asistencia');
            $table->date('fecha');
            $table->time('hora_escaneo')->nullable();
            $table->string('estado_asist', 20);
            $table->boolean('duplicado')->default(false);
            $table->foreignId('id_docente')
                ->constrained('docentes', 'id_docente')
                ->cascadeOnDelete();
            $table->foreignId('id_usuario')
                ->nullable()
                ->constrained('usuarios', 'id_usuario')
                ->nullOnDelete();
            $table->timestamp('fecha_registro')->useCurrent();

            $table->unique(['id_docente', 'fecha'], 'asistencias_docente_fecha_unique');
            $table->index(['fecha', 'estado_asist']);
            $table->index('duplicado');
            $table->index('id_usuario');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE asistencias ADD CONSTRAINT asistencias_estado_check CHECK (estado_asist IN ('PUNTUAL', 'TARDANZA', 'FALTA', 'JUSTIFICADO'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('asistencias');
    }
};
