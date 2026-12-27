<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('docentes', function (Blueprint $table) {
            $table->id('id_docente');
            $table->string('dni', 8)->unique();
            $table->string('nombres', 100);
            $table->string('apellidos', 100);
            $table->string('genero', 20)->default('No especificado');
            $table->string('cargo', 20)->default('docente');
            $table->string('especialidad', 100)->nullable();
            $table->time('horario_entrada')->default('07:30:00');
            $table->time('horario_salida')->default('15:30:00');
            $table->date('fecha_ingreso_laboral')->nullable();
            $table->string('direccion', 255)->nullable();
            $table->string('telefono', 20)->nullable();
            $table->string('estado', 20)->default('Activo');
            $table->string('codigo_qr', 100)->unique();
            $table->string('foto', 255)->nullable();
            $table->foreignId('id_distrito')
                ->nullable()
                ->constrained('distritos', 'id_distrito')
                ->nullOnDelete();
            $table->timestamp('fecha_registro')->useCurrent();

            $table->index('cargo');
            $table->index('estado');
            $table->index('id_distrito');
            $table->index('apellidos');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE docentes ADD CONSTRAINT docentes_cargo_check CHECK (cargo IN ('docente', 'auxiliar'))");
            DB::statement("ALTER TABLE docentes ADD CONSTRAINT docentes_estado_check CHECK (estado IN ('Activo', 'Inactivo'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('docentes');
    }
};
