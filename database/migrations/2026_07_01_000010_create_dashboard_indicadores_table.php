<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dashboard_indicadores', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 40)->unique();
            $table->string('nombre', 120);
            $table->string('fase', 10);
            $table->string('periodo', 40);
            $table->integer('anio');
            $table->integer('mes');
            $table->integer('muestra')->default(49);
            $table->integer('poblacion')->default(56);
            $table->decimal('valor', 6, 2);
            $table->decimal('meta', 6, 2);
            $table->string('unidad', 10)->default('%');
            $table->text('descripcion')->nullable();
            $table->timestamp('calculado_en')->useCurrent();

            $table->index(['fase', 'anio', 'mes']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE dashboard_indicadores ADD CONSTRAINT dashboard_indicadores_fase_check CHECK (fase IN ('PRE', 'POST'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('dashboard_indicadores');
    }
};
