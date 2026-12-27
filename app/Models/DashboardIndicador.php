<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DashboardIndicador extends Model
{
    protected $table = 'dashboard_indicadores';
    public $timestamps = false;

    protected $fillable = [
        'codigo',
        'nombre',
        'fase',
        'periodo',
        'anio',
        'mes',
        'muestra',
        'poblacion',
        'valor',
        'meta',
        'unidad',
        'descripcion',
        'calculado_en',
    ];

    protected $casts = [
        'anio' => 'integer',
        'mes' => 'integer',
        'muestra' => 'integer',
        'poblacion' => 'integer',
        'valor' => 'decimal:2',
        'meta' => 'decimal:2',
        'calculado_en' => 'datetime',
    ];
}
