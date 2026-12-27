<?php

namespace App\Observers;

use App\Models\Auditoria;
use App\Models\Docente;

class DocenteObserver
{
    public function created(Docente $docente): void
    {
        if (config('app.demo_mode')) {
            return;
        }

        Auditoria::create([
            'id_usuario' => session('usuario_id'),
            'tabla_afectada' => 'docentes',
            'registro_id' => $docente->id_docente,
            'accion' => 'CREAR',
            'cambios' => [
                'nuevo' => $docente->getAttributes(),
            ],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    public function updated(Docente $docente): void
    {
        if (config('app.demo_mode')) {
            return;
        }

        Auditoria::create([
            'id_usuario' => session('usuario_id'),
            'tabla_afectada' => 'docentes',
            'registro_id' => $docente->id_docente,
            'accion' => 'EDITAR',
            'cambios' => [
                'antes' => $docente->getOriginal(),
                'despues' => $docente->getAttributes(),
            ],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    public function deleted(Docente $docente): void
    {
        if (config('app.demo_mode')) {
            return;
        }

        Auditoria::create([
            'id_usuario' => session('usuario_id'),
            'tabla_afectada' => 'docentes',
            'registro_id' => $docente->id_docente,
            'accion' => 'ELIMINAR',
            'cambios' => [
                'antes' => $docente->getOriginal(),
            ],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
