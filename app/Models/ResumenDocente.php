<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResumenDocente extends Model
{
    protected $table = 'resumen_docentes';
    protected $primaryKey = 'id_resumen';
    public $timestamps = false;

    protected $fillable = [
        'periodo',
        'anio',
        'mes',
        'tot_asistencias',
        'tot_tardanzas',
        'tot_faltas',
        'tot_justificaciones',
        'dias_laborables',
        'porcentaje_asistencia',
        'indice_ausentismo',
        'porcentaje_tardanza',
        'porcentaje_puntualidad',
        'formato',
        'id_docente',
        'id_usuario',
        'fecha_generado',
        'direccion_ip',
        'dispositivo_de_generacion',
        'hora_generado',
    ];

    protected $casts = [
        'fecha_generado' => 'datetime',
        'hora_generado' => 'datetime:H:i',
        'porcentaje_asistencia' => 'decimal:2',
        'indice_ausentismo' => 'decimal:2',
        'porcentaje_tardanza' => 'decimal:2',
        'porcentaje_puntualidad' => 'decimal:2',
    ];

    public function docente()
    {
        return $this->belongsTo(Docente::class, 'id_docente', 'id_docente');
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }
}
