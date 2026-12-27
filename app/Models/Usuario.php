<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Usuario extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'usuarios';
    protected $primaryKey = 'id_usuario';
    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'correo',
        'contrasenia_hash',
        'id_rol',
        'activo',
        'ult_acceso',
        'fecha_registro',
    ];

    protected $hidden = [
        'contrasenia_hash',
    ];

    protected $casts = [
        'activo' => 'boolean',
        'ult_acceso' => 'datetime',
        'fecha_registro' => 'datetime',
    ];

    public function getAuthPassword()
    {
        return $this->contrasenia_hash;
    }

    public function rol()
    {
        return $this->belongsTo(Rol::class, 'id_rol', 'id_rol');
    }
}
