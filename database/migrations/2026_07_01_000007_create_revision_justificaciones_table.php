<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('revision_justificaciones', function (Blueprint $table) {
            $table->id('id_revision');
            $table->timestamp('fecha_revision')->useCurrent();
            $table->string('resultado', 20);
            $table->text('observacion');
            $table->foreignId('id_director')
                ->nullable()
                ->constrained('usuarios', 'id_usuario')
                ->nullOnDelete();
            $table->foreignId('id_justificacion')
                ->constrained('justificaciones', 'id_justificacion')
                ->cascadeOnDelete();

            $table->index('id_director');
            $table->index('id_justificacion');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE revision_justificaciones ADD CONSTRAINT revision_justificaciones_resultado_check CHECK (resultado IN ('Aprobado', 'Rechazado'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('revision_justificaciones');
    }
};
