<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asistencia extends Model
{
    protected $table = 'asistencias';
    protected $primaryKey = 'id_asistencia';
    public $timestamps = false;

    protected $fillable = [
        'fecha',
        'hora_escaneo',
        'estado_asist',
        'duplicado',
        'id_docente',
        'fecha_registro',
        'id_usuario',
    ];

    protected $casts = [
        'duplicado' => 'boolean',
        'fecha' => 'date',
        'hora_escaneo' => 'datetime:H:i:s',
        'fecha_registro' => 'datetime',
    ];

    public function docente()
    {
        return $this->belongsTo(Docente::class, 'id_docente', 'id_docente');
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }

    public function justificacion()
    {
        return $this->hasOne(Justificacion::class, 'id_asistencia', 'id_asistencia');
    }
}
