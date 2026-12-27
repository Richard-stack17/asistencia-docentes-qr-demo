<?php

namespace App\Console\Commands;

use App\Models\Docente;
use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class SyncUsuariosDocentes extends Command
{
    protected $signature = 'app:sync-usuarios-docentes';

    protected $description = 'Sincroniza los registros de la tabla docentes hacia la tabla usuarios.';

    public function handle(): int
    {
        $defaultPassword = (string) config('app.demo_default_password', '');
        if ($defaultPassword === '') {
            $this->error('DEMO_DEFAULT_PASSWORD no está configurada en el entorno.');
            return self::FAILURE;
        }

        $domain = config('app.demo_email_domain', 'demo-educativa.edu.pe');
        $rolesMap = Rol::pluck('id_rol', 'nombre_rol')
            ->mapWithKeys(fn ($id, $name) => [strtolower($name) => $id]);

        $this->info('Iniciando sincronización de docentes...');

        $docentes = Docente::orderBy('id_docente')->get();
        $created = 0;

        foreach ($docentes as $docente) {
            $correo = $docente->dni . '@' . $domain;
            if (Usuario::where('correo', $correo)->exists()) {
                continue;
            }

            $cargo = strtolower($docente->cargo);
            $idRol = $rolesMap->get($cargo);
            if (!$idRol) {
                $this->warn("Rol no encontrado para cargo {$docente->cargo} (DNI {$docente->dni}).");
                continue;
            }

            Usuario::create([
                'nombre' => trim($docente->nombres . ' ' . $docente->apellidos),
                'contrasenia_hash' => Hash::make($defaultPassword),
                'ult_acceso' => null,
                'correo' => $correo,
                'fecha_registro' => now(),
                'id_rol' => $idRol,
                'activo' => true,
            ]);

            $created++;
            $this->info("Usuario creado para DNI {$docente->dni}");
        }

        $this->info("Sincronización completada. {$created} cuentas nuevas creadas.");

        return self::SUCCESS;
    }
}
