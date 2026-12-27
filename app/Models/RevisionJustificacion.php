<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RevisionJustificacion extends Model
{
    protected $table = 'revision_justificaciones';
    protected $primaryKey = 'id_revision';
    public $timestamps = false;

    protected $fillable = [
        'fecha_revision',
        'resultado',
        'observacion',
        'id_director',
        'id_justificacion',
    ];

    protected $casts = [
        'fecha_revision' => 'datetime',
    ];

    public function director()
    {
        return $this->belongsTo(Usuario::class, 'id_director', 'id_usuario');
    }

    public function justificacion()
    {
        return $this->belongsTo(Justificacion::class, 'id_justificacion', 'id_justificacion');
    }
}
