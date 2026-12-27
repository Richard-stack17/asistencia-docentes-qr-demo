<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AsistenciaTesisSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(202607);

        $this->truncateDemoTables();

        $now = Carbon::now('America/Lima');
        $emailDomain = config('app.demo_email_domain', 'demo-educativa.edu.pe');
        $configuredPassword = (string) config('app.demo_default_password', '');
        $passwordHash = Hash::make($configuredPassword !== '' ? $configuredPassword : Str::random(32));

        // 1. Roles
        $roleNames = [
            ['nombre_rol' => 'administrador', 'descripcion' => 'Administración general del sistema'],
            ['nombre_rol' => 'auxiliar', 'descripcion' => 'Apoyo operativo, registro personal y estación de escaneo QR'],
            ['nombre_rol' => 'director', 'descripcion' => 'Supervisión, dashboards de indicadores y revisión de justificaciones'],
            ['nombre_rol' => 'estacion_escaneo', 'descripcion' => 'Estación dedicada exclusivamente al escaneo de códigos QR'],
            ['nombre_rol' => 'docente', 'descripcion' => 'Consulta de asistencia personal y envío de justificaciones'],
        ];
        DB::table('roles')->insert($roleNames);
        $roles = DB::table('roles')->pluck('id_rol', 'nombre_rol');

        // 2. Distritos (fictional demo coverage in Lima)
        $distritosData = [
            ['nombre_distrito' => 'Miraflores', 'provincia' => 'Lima', 'region' => 'Lima', 'created_at' => $now, 'updated_at' => $now],
            ['nombre_distrito' => 'San Isidro', 'provincia' => 'Lima', 'region' => 'Lima', 'created_at' => $now, 'updated_at' => $now],
            ['nombre_distrito' => 'Santiago de Surco', 'provincia' => 'Lima', 'region' => 'Lima', 'created_at' => $now, 'updated_at' => $now],
            ['nombre_distrito' => 'La Molina', 'provincia' => 'Lima', 'region' => 'Lima', 'created_at' => $now, 'updated_at' => $now],
            ['nombre_distrito' => 'Pueblo Libre', 'provincia' => 'Lima', 'region' => 'Lima', 'created_at' => $now, 'updated_at' => $now],
            ['nombre_distrito' => 'Magdalena del Mar', 'provincia' => 'Lima', 'region' => 'Lima', 'created_at' => $now, 'updated_at' => $now],
            ['nombre_distrito' => 'Jesús María', 'provincia' => 'Lima', 'region' => 'Lima', 'created_at' => $now, 'updated_at' => $now],
            ['nombre_distrito' => 'San Borja', 'provincia' => 'Lima', 'region' => 'Lima', 'created_at' => $now, 'updated_at' => $now],
        ];
        DB::table('distritos')->insert($distritosData);
        $distritoIds = DB::table('distritos')->pluck('id_distrito')->all();

        // 3. Docentes y Auxiliares (56 registros con nombres y apellidos 100% únicos + retratos formales determinísticos)
        $uniqueNames = [
            // 50 Docentes (alternando M/F para retratos equilibrados)
            ['Mateo', 'Vargas Quispe', 'Masculino'],
            ['Valeria', 'Mendoza Castillo', 'Femenino'],
            ['Sebastián', 'Rojas Flores', 'Masculino'],
            ['Camila', 'Torres Salazar', 'Femenino'],
            ['Alejandro', 'Herrera Navarro', 'Masculino'],
            ['Sofía', 'Paredes Guzmán', 'Femenino'],
            ['Diego', 'Ramos Aguilar', 'Masculino'],
            ['Lucía', 'Ortega Delgado', 'Femenino'],
            ['Gabriel', 'Sánchez Medina', 'Masculino'],
            ['Mariana', 'Romero Cabrera', 'Femenino'],
            ['Daniel', 'Vega Campos', 'Masculino'],
            ['Isabella', 'Morales Silva', 'Femenino'],
            ['Samuel', 'Núñez Chávez', 'Masculino'],
            ['Fernanda', 'Cordero Pinto', 'Femenino'],
            ['Joaquín', 'Espinoza Lara', 'Masculino'],
            ['Natalia', 'Bautista León', 'Femenino'],
            ['Martín', 'Carrillo Peña', 'Masculino'],
            ['Daniela', 'Córdova Rivas', 'Femenino'],
            ['Lucas', 'Figueroa Cruz', 'Masculino'],
            ['Gabriela', 'Montoya Ríos', 'Femenino'],
            ['Emilio', 'Palacios Soto', 'Masculino'],
            ['Andrea', 'Benítez Meza', 'Femenino'],
            ['Adrián', 'Zamora Huamán', 'Masculino'],
            ['Paula', 'Arévalo Tapia', 'Femenino'],
            ['Hugo', 'Maldonado Vera', 'Masculino'],
            ['Elena', 'Villanueva Paz', 'Femenino'],
            ['Rodrigo', 'Cárdenas Milla', 'Masculino'],
            ['Renata', 'Fuentes Ochoa', 'Femenino'],
            ['Tomás', 'Pacheco Luján', 'Masculino'],
            ['Alessandra', 'Serrano Quiroz', 'Femenino'],
            ['Nicolás', 'Lozano Dávila', 'Masculino'],
            ['Jimena', 'Alvarado Cornejo', 'Femenino'],
            ['Bruno', 'Suárez Valencia', 'Masculino'],
            ['Carolina', 'Benavides Bravo', 'Femenino'],
            ['Iván', 'Gallegos Acosta', 'Masculino'],
            ['Adriana', 'Sandoval Reyes', 'Femenino'],
            ['Rafael', 'Márquez Lozano', 'Masculino'],
            ['Claudia', 'Escobar Pineda', 'Femenino'],
            ['Óscar', 'Quiñones Zevallos', 'Masculino'],
            ['Beatriz', 'Talledo Barrios', 'Femenino'],
            ['Esteban', 'Coronado Merino', 'Masculino'],
            ['Patricio', 'Becerra Solís', 'Masculino'],
            ['Mónica', 'Chumpitaz Prado', 'Femenino'],
            ['Alonso', 'Gamarra Tovar', 'Masculino'],
            ['Fiorella', 'Ugarte Salas', 'Femenino'],
            ['César', 'Peñaloza Farfán', 'Masculino'],
            ['Milagros', 'Becerra Rosales', 'Femenino'],
            ['Renzo', 'Castañeda Véliz', 'Masculino'],
            ['Verónica', 'Orellana Gálvez', 'Femenino'],
            ['Guillermo', 'Zúñiga Hidalgo', 'Masculino'],
            // 6 Auxiliares (también 100% únicos)
            ['Fabián', 'Ledesma Cueva', 'Masculino'],
            ['Rocío', 'Salgado Aranda', 'Femenino'],
            ['Héctor', 'Valdivia Mora', 'Masculino'],
            ['Silvia', 'Céspedes Llanos', 'Femenino'],
            ['Mauricio', 'Peralta Obregón', 'Masculino'],
            ['Lorena', 'Ibarra Santillán', 'Femenino'],
        ];

        $fullNameCheck = array_map(fn ($r) => mb_strtolower("{$r[0]} {$r[1]}"), $uniqueNames);
        if (count($uniqueNames) !== 56 || count(array_unique($fullNameCheck)) !== 56) {
            throw new \RuntimeException('Se requieren exactamente 56 nombres y apellidos únicos.');
        }

        $especialidades = ['Matemáticas', 'Comunicación', 'Ciencia y Tecnología', 'Inglés', 'Historia y Geografía', 'Educación Física', 'Arte y Cultura', 'Informática', 'Tutoría', 'Educación para el Trabajo'];

        $docentesRows = [];
        $menIdx = 11;
        $womenIdx = 11;

        foreach ($uniqueNames as $idx => [$nombres, $apellidos, $genero]) {
            $i = $idx + 1;
            $cargo = $i > 50 ? 'auxiliar' : 'docente';
            $especialidad = $cargo === 'auxiliar'
                ? 'Auxiliar de Laboratorio y Convivencia'
                : $especialidades[$idx % count($especialidades)];

            if ($genero === 'Femenino') {
                $avatarUrl = "https://randomuser.me/api/portraits/women/{$womenIdx}.jpg";
                $womenIdx++;
            } else {
                $avatarUrl = "https://randomuser.me/api/portraits/men/{$menIdx}.jpg";
                $menIdx++;
            }

            $docentesRows[] = [
                'dni' => str_pad((string) (90000000 + $i), 8, '0', STR_PAD_LEFT),
                'nombres' => $nombres,
                'apellidos' => $apellidos,
                'genero' => $genero,
                'cargo' => $cargo,
                'especialidad' => $especialidad,
                'horario_entrada' => $cargo === 'auxiliar' ? '07:15:00' : '07:30:00',
                'horario_salida' => $cargo === 'auxiliar' ? '15:15:00' : '15:30:00',
                'fecha_ingreso_laboral' => Carbon::create(2020 + ($i % 5), ($i % 12) + 1, 1)->toDateString(),
                'direccion' => 'Av. Innovación Educativa ' . (100 + $i * 4),
                'telefono' => '900' . str_pad((string) (100000 + $i), 6, '0', STR_PAD_LEFT),
                'estado' => 'Activo',
                'codigo_qr' => sprintf('DEMO-QR-%04d-%s', $i, strtoupper(substr(md5('demo-' . $i), 0, 8))),
                'foto' => $avatarUrl,
                'id_distrito' => $distritoIds[$idx % count($distritoIds)],
                'fecha_registro' => $now->copy()->subMonths(8)->addDays($i),
            ];
        }
        DB::table('docentes')->insert($docentesRows);
        $docentes = DB::table('docentes')->orderBy('id_docente')->get();

        // 4. Usuarios demo (sin contraseñas quemadas; usa DEMO_DEFAULT_PASSWORD o clave aleatoria)
        $auxiliarDemoDocente = $docentes->firstWhere('cargo', 'auxiliar');
        $docenteDemoRecord = $docentes->firstWhere('cargo', 'docente');

        $usuariosRows = [
            [
                'nombre' => 'Administrador Demo',
                'correo' => "admin@{$emailDomain}",
                'contrasenia_hash' => $passwordHash,
                'id_rol' => $roles['administrador'],
                'activo' => true,
                'ult_acceso' => null,
                'fecha_registro' => $now->copy()->subMonths(8),
            ],
            [
                'nombre' => $auxiliarDemoDocente ? "{$auxiliarDemoDocente->nombres} {$auxiliarDemoDocente->apellidos}" : 'Auxiliar Demo',
                'correo' => ($auxiliarDemoDocente->dni ?? '90000051') . "@{$emailDomain}",
                'contrasenia_hash' => $passwordHash,
                'id_rol' => $roles['auxiliar'],
                'activo' => true,
                'ult_acceso' => null,
                'fecha_registro' => $now->copy()->subMonths(8),
            ],
            [
                'nombre' => 'Director Demo',
                'correo' => "director@{$emailDomain}",
                'contrasenia_hash' => $passwordHash,
                'id_rol' => $roles['director'],
                'activo' => true,
                'ult_acceso' => null,
                'fecha_registro' => $now->copy()->subMonths(8),
            ],
            [
                'nombre' => 'Estación QR Demo',
                'correo' => "escaner@{$emailDomain}",
                'contrasenia_hash' => $passwordHash,
                'id_rol' => $roles['estacion_escaneo'],
                'activo' => true,
                'ult_acceso' => null,
                'fecha_registro' => $now->copy()->subMonths(8),
            ],
            [
                'nombre' => $docenteDemoRecord ? "{$docenteDemoRecord->nombres} {$docenteDemoRecord->apellidos}" : 'Docente Demo',
                'correo' => ($docenteDemoRecord->dni ?? '90000001') . "@{$emailDomain}",
                'contrasenia_hash' => $passwordHash,
                'id_rol' => $roles['docente'],
                'activo' => true,
                'ult_acceso' => null,
                'fecha_registro' => $now->copy()->subMonths(8),
            ],
        ];
        DB::table('usuarios')->insert($usuariosRows);

        $directorId = DB::table('usuarios')->where('id_rol', $roles['director'])->value('id_usuario');
        $auxiliarId = DB::table('usuarios')->where('id_rol', $roles['auxiliar'])->value('id_usuario');
        $escanerId = DB::table('usuarios')->where('id_rol', $roles['estacion_escaneo'])->value('id_usuario');

        // 5. Asistencias Pre-Test (Diciembre 2025) y Post-Test (Abril 2026)
        $periodos = [
            ['mes' => 12, 'anio' => 2025, 'fase' => 'PRE', 'label' => 'Diciembre 2025 — Pre-Test', 'limite_puntual' => 78, 'limite_tardanza' => 92],
            ['mes' => 4, 'anio' => 2026, 'fase' => 'POST', 'label' => 'Abril 2026 — Post-Test', 'limite_puntual' => 91, 'limite_tardanza' => 97],
        ];

        $asistencias = [];
        foreach ($periodos as $periodo) {
            $diasEnMes = Carbon::createFromDate($periodo['anio'], $periodo['mes'], 1)->daysInMonth;

            for ($dia = 1; $dia <= $diasEnMes; $dia++) {
                $fecha = Carbon::create($periodo['anio'], $periodo['mes'], $dia);
                if (!$fecha->isWeekday()) {
                    continue;
                }

                foreach ($docentes as $docente) {
                    $prob = mt_rand(1, 100);
                    $horaBase = Carbon::parse($docente->horario_entrada);

                    if ($prob <= $periodo['limite_puntual']) {
                        $horaLlegada = $horaBase->copy()->subMinutes(mt_rand(0, 18))->format('H:i:s');
                        $estado = 'PUNTUAL';
                    } elseif ($prob <= $periodo['limite_tardanza']) {
                        $horaLlegada = $horaBase->copy()->addMinutes(mt_rand(11, 35))->format('H:i:s');
                        $estado = 'TARDANZA';
                    } else {
                        $horaLlegada = null;
                        $estado = 'FALTA';
                    }

                    $asistencias[] = [
                        'id_docente' => $docente->id_docente,
                        'fecha' => $fecha->toDateString(),
                        'hora_escaneo' => $horaLlegada,
                        'estado_asist' => $estado,
                        'duplicado' => false,
                        'fecha_registro' => $fecha->copy()->setTime(16, 0, 0),
                        'id_usuario' => $escanerId,
                    ];
                }
            }
        }

        foreach (array_chunk($asistencias, 500) as $chunk) {
            DB::table('asistencias')->insert($chunk);
        }

        // 6. Justificaciones y revisiones realistas
        $incidencias = DB::table('asistencias')
            ->whereIn('estado_asist', ['TARDANZA', 'FALTA'])
            ->orderBy('fecha', 'desc')
            ->limit(18)
            ->get();

        $motivos = [
            'Cita médica programada en centro de salud',
            'Congestión vehicular por obras en vía principal',
            'Comisión de coordinación pedagógica externa',
            'Permiso por trámite documentario personal',
            'Indisposición temporal debidamente comunicada',
            'Emergencia familiar atendida a primera hora',
        ];

        $observacionesDirector = [
            'Se aprueba la justificación conforme al sustento presentado.',
            'Procede la regularización del registro según reglamento interno.',
            'No cumple con el plazo máximo de presentación de sustento.',
        ];

        foreach ($incidencias as $idx => $incidencia) {
            $estadoJust = match ($idx % 3) {
                0 => 'Aprobado',
                1 => 'Pendiente',
                default => 'Rechazado',
            };

            $fechaEnvio = Carbon::parse($incidencia->fecha)->addDay()->setTime(9, 15 + ($idx % 40), 0);
            $idJust = DB::table('justificaciones')->insertGetId([
                'ruta_archivo' => null,
                'fecha_envio' => $fechaEnvio,
                'estado' => $estadoJust,
                'motivo' => $motivos[$idx % count($motivos)],
                'id_asistencia' => $incidencia->id_asistencia,
                'id_auxiliar' => $auxiliarId,
                'observacion_auxiliar' => 'Registro verificado en mesa de partes digital (entorno demo).',
            ], 'id_justificacion');

            if ($estadoJust !== 'Pendiente') {
                DB::table('revision_justificaciones')->insert([
                    'fecha_revision' => $fechaEnvio->copy()->addHours(4),
                    'resultado' => $estadoJust,
                    'observacion' => $estadoJust === 'Aprobado'
                        ? $observacionesDirector[$idx % 2]
                        : $observacionesDirector[2],
                    'id_director' => $directorId,
                    'id_justificacion' => $idJust,
                ]);

                if ($estadoJust === 'Aprobado') {
                    DB::table('asistencias')
                        ->where('id_asistencia', $incidencia->id_asistencia)
                        ->update(['estado_asist' => 'JUSTIFICADO']);
                }
            }
        }

        // 7. Indicadores agregados (dashboard_indicadores) y resúmenes (resumen_docentes)
        $indicadoresRows = [];
        foreach ($periodos as $periodo) {
            $stats = DB::table('asistencias')
                ->whereMonth('fecha', $periodo['mes'])
                ->whereYear('fecha', $periodo['anio'])
                ->where('duplicado', false)
                ->selectRaw("
                    COUNT(*) as total,
                    SUM(CASE WHEN estado_asist = 'PUNTUAL' THEN 1 ELSE 0 END) as puntuales,
                    SUM(CASE WHEN estado_asist = 'TARDANZA' THEN 1 ELSE 0 END) as tardanzas,
                    SUM(CASE WHEN estado_asist = 'FALTA' THEN 1 ELSE 0 END) as faltas,
                    SUM(CASE WHEN estado_asist = 'JUSTIFICADO' THEN 1 ELSE 0 END) as justificados
                ")
                ->first();

            $total = max(1, (int) $stats->total);
            $asistenciaPct = round(((int) $stats->puntuales + (int) $stats->tardanzas + (int) $stats->justificados) / $total * 100, 2);
            $puntualidadPct = round((int) $stats->puntuales / $total * 100, 2);
            $tardanzaPct = round((int) $stats->tardanzas / $total * 100, 2);
            $ausentismoPct = round((int) $stats->faltas / $total * 100, 2);

            $phaseSuffix = $periodo['fase'];
            $indicadoresRows[] = [
                'codigo' => "KPI-ASIST-{$phaseSuffix}",
                'nombre' => 'Porcentaje de Asistencia',
                'fase' => $periodo['fase'],
                'periodo' => $periodo['label'],
                'anio' => $periodo['anio'],
                'mes' => $periodo['mes'],
                'muestra' => 49,
                'poblacion' => 56,
                'valor' => $asistenciaPct,
                'meta' => 95.00,
                'unidad' => '%',
                'descripcion' => 'Porcentaje consolidado de asistencia efectiva (Puntual + Tardanza + Justificado).',
                'calculado_en' => $now,
            ];
            $indicadoresRows[] = [
                'codigo' => "KPI-PUNT-{$phaseSuffix}",
                'nombre' => 'Índice de Puntualidad',
                'fase' => $periodo['fase'],
                'periodo' => $periodo['label'],
                'anio' => $periodo['anio'],
                'mes' => $periodo['mes'],
                'muestra' => 49,
                'poblacion' => 56,
                'valor' => $puntualidadPct,
                'meta' => 90.00,
                'unidad' => '%',
                'descripcion' => 'Proporción de marcaciones realizadas dentro de la tolerancia horaria.',
                'calculado_en' => $now,
            ];
            $indicadoresRows[] = [
                'codigo' => "KPI-TARD-{$phaseSuffix}",
                'nombre' => 'Índice de Tardanza',
                'fase' => $periodo['fase'],
                'periodo' => $periodo['label'],
                'anio' => $periodo['anio'],
                'mes' => $periodo['mes'],
                'muestra' => 49,
                'poblacion' => 56,
                'valor' => $tardanzaPct,
                'meta' => 3.00,
                'unidad' => '%',
                'descripcion' => 'Proporción de ingresos registrados fuera de tolerancia.',
                'calculado_en' => $now,
            ];
            $indicadoresRows[] = [
                'codigo' => "KPI-AUSE-{$phaseSuffix}",
                'nombre' => 'Índice de Ausentismo',
                'fase' => $periodo['fase'],
                'periodo' => $periodo['label'],
                'anio' => $periodo['anio'],
                'mes' => $periodo['mes'],
                'muestra' => 49,
                'poblacion' => 56,
                'valor' => $ausentismoPct,
                'meta' => 3.00,
                'unidad' => '%',
                'descripcion' => 'Proporción de inasistencias injustificadas sobre días laborables.',
                'calculado_en' => $now,
            ];
        }
        DB::table('dashboard_indicadores')->insert($indicadoresRows);

        // Resúmenes para los primeros 10 docentes en Post-Test (abril 2026)
        $resumenRows = [];
        foreach ($docentes->take(10) as $docente) {
            $s = DB::table('asistencias')
                ->where('id_docente', $docente->id_docente)
                ->whereMonth('fecha', 4)
                ->whereYear('fecha', 2026)
                ->selectRaw("
                    COUNT(*) as total,
                    SUM(CASE WHEN estado_asist = 'PUNTUAL' THEN 1 ELSE 0 END) as puntuales,
                    SUM(CASE WHEN estado_asist = 'TARDANZA' THEN 1 ELSE 0 END) as tardanzas,
                    SUM(CASE WHEN estado_asist = 'FALTA' THEN 1 ELSE 0 END) as faltas,
                    SUM(CASE WHEN estado_asist = 'JUSTIFICADO' THEN 1 ELSE 0 END) as justificados
                ")
                ->first();

            $dias = max(1, (int) $s->total);
            $asist = (int) $s->puntuales + (int) $s->tardanzas + (int) $s->justificados;

            $resumenRows[] = [
                'periodo' => '2026-POST',
                'anio' => 2026,
                'mes' => 4,
                'tot_asistencias' => $asist,
                'tot_tardanzas' => (int) $s->tardanzas,
                'tot_faltas' => (int) $s->faltas,
                'tot_justificaciones' => (int) $s->justificados,
                'dias_laborables' => $dias,
                'porcentaje_asistencia' => round($asist / $dias * 100, 2),
                'indice_ausentismo' => round((int) $s->faltas / $dias * 100, 2),
                'porcentaje_tardanza' => round((int) $s->tardanzas / $dias * 100, 2),
                'porcentaje_puntualidad' => round((int) $s->puntuales / $dias * 100, 2),
                'formato' => 'PDF',
                'id_docente' => $docente->id_docente,
                'id_usuario' => $directorId,
                'fecha_generado' => $now,
                'direccion_ip' => '127.0.0.1',
                'dispositivo_de_generacion' => 'Seeder Demo',
                'hora_generado' => $now->format('H:i:s'),
            ];
        }
        DB::table('resumen_docentes')->insert($resumenRows);

        // 8. Auditorías ficticias de muestra
        $auditoriaRows = [];
        $acciones = ['CREAR', 'ACTUALIZAR', 'EDITAR'];
        foreach ($docentes->take(10) as $idx => $docente) {
            $accion = $acciones[$idx % count($acciones)];
            $auditoriaRows[] = [
                'id_usuario' => $idx % 2 === 0 ? $directorId : $auxiliarId,
                'tabla_afectada' => $idx % 3 === 0 ? 'justificaciones' : 'docentes',
                'registro_id' => $docente->id_docente,
                'accion' => $accion,
                'cambios' => json_encode([
                    'origen' => 'seed_demo',
                    'cargo' => $docente->cargo,
                    'estado' => $docente->estado,
                    'detalle' => "Registro de auditoría ficticio #{$idx}",
                ]),
                'ip_address' => '10.0.0.' . (10 + $idx),
                'user_agent' => 'PortfolioDemoSeeder/1.0',
                'created_at' => $now->copy()->subDays(15 - $idx),
            ];
        }
        DB::table('auditorias')->insert($auditoriaRows);

        $this->command?->info('Demo dataset seeded: 5 roles, 8 distritos, 56 docentes, 5 usuarios, ' . count($asistencias) . ' asistencias.');
    }

    private function truncateDemoTables(): void
    {
        $tables = [
            'revision_justificaciones',
            'justificaciones',
            'resumen_docentes',
            'asistencias',
            'auditorias',
            'dashboard_indicadores',
            'log_sesiones',
            'docentes',
            'usuarios',
            'distritos',
            'roles',
        ];

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('TRUNCATE TABLE ' . implode(', ', $tables) . ' RESTART IDENTITY CASCADE');
            return;
        }

        foreach ($tables as $table) {
            DB::table($table)->delete();
        }
    }
}
