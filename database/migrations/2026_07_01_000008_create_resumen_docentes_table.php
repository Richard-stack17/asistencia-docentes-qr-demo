<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resumen_docentes', function (Blueprint $table) {
            $table->id('id_resumen');
            $table->string('periodo', 20)->nullable();
            $table->integer('anio')->nullable();
            $table->integer('mes')->nullable();
            $table->integer('tot_asistencias')->default(0);
            $table->integer('tot_tardanzas')->default(0);
            $table->integer('tot_faltas')->default(0);
            $table->integer('tot_justificaciones')->default(0);
            $table->integer('dias_laborables')->default(0);
            $table->decimal('porcentaje_asistencia', 5, 2)->default(0);
            $table->decimal('indice_ausentismo', 5, 2)->default(0);
            $table->decimal('porcentaje_tardanza', 5, 2)->default(0);
            $table->decimal('porcentaje_puntualidad', 5, 2)->default(0);
            $table->string('formato', 10)->default('PDF');
            $table->foreignId('id_docente')
                ->constrained('docentes', 'id_docente')
                ->cascadeOnDelete();
            $table->foreignId('id_usuario')
                ->nullable()
                ->constrained('usuarios', 'id_usuario')
                ->nullOnDelete();
            $table->timestamp('fecha_generado')->nullable();
            $table->string('direccion_ip', 45)->nullable();
            $table->string('dispositivo_de_generacion', 255)->nullable();
            $table->time('hora_generado')->nullable();

            $table->index(['id_docente', 'anio', 'mes']);
            $table->index('id_usuario');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resumen_docentes');
    }
};
