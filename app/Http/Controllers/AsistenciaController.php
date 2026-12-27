<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Docente;
use App\Models\Usuario;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AsistenciaController extends Controller
{
    public function index(Request $request)
    {
        $cargos = ['docente', 'auxiliar'];
        $query = Asistencia::with(['docente', 'justificacion.revisiones'])
            ->orderBy('fecha', 'desc')
            ->orderByRaw('hora_escaneo DESC NULLS LAST');

        if (strtolower((string) session('nombre_rol')) === 'auxiliar') {
            $usuario = Usuario::find(session('usuario_id'));
            $dni = $usuario ? explode('@', $usuario->correo)[0] : '';
            $docenteObj = $dni ? Docente::where('dni', $dni)->first() : null;
            $query->where('id_docente', $docenteObj?->id_docente ?? -1);
        }

        if ($request->filled('estado')) {
            $query->where('estado_asist', strtoupper($request->estado));
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('docente', function ($q) use ($search) {
                $q->where('nombres', 'ILIKE', "%{$search}%")
                    ->orWhere('apellidos', 'ILIKE', "%{$search}%")
                    ->orWhere('dni', 'ILIKE', "%{$search}%")
                    ->orWhere('codigo_qr', 'ILIKE', "%{$search}%");
            });
        }
        if ($request->filled('cargo')) {
            $cargo = $request->cargo;
            $query->whereHas('docente', function ($q) use ($cargo) {
                $q->where('cargo', $cargo);
            });
        }
        if ($request->filled('pendiente') && (string) $request->pendiente === '1') {
            $query->whereHas('justificacion', function ($q) {
                $q->where('estado', 'Pendiente');
            });
        }
        if ($request->filled('fecha')) {
            $query->whereDate('fecha', $request->fecha);
        }

        $perPage = $request->get('per_page', 10);
        $asistencias = $query->paginate($perPage)->withQueryString();

        return view('asistencias.index', compact('asistencias', 'cargos'));
    }

    public function personalIndex(Request $request)
    {
        $cargos = ['docente', 'auxiliar'];
        $usuario = Usuario::find(session('usuario_id'));
        $correo = $usuario ? $usuario->correo : '';
        $dni = explode('@', $correo)[0];

        $docenteObj = Docente::where('dni', $dni)->first();

        $query = Asistencia::with(['docente', 'justificacion.revisiones']);
        if ($docenteObj) {
            $query->where('id_docente', $docenteObj->id_docente);
        } else {
            $query->where('id_docente', -1);
        }
        $query->orderBy('fecha', 'desc')
            ->orderByRaw('hora_escaneo DESC NULLS LAST');

        if ($request->filled('estado')) {
            $query->where('estado_asist', strtoupper($request->estado));
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('docente', function ($q) use ($search) {
                $q->where('nombres', 'ILIKE', "%{$search}%")
                    ->orWhere('apellidos', 'ILIKE', "%{$search}%")
                    ->orWhere('codigo_qr', 'ILIKE', "%{$search}%");
            });
        }
        if ($request->filled('cargo')) {
            $cargo = $request->cargo;
            $query->whereHas('docente', function ($q) use ($cargo) {
                $q->where('cargo', $cargo);
            });
        }
        if ($request->filled('pendiente') && (string) $request->pendiente === '1') {
            $query->whereHas('justificacion', function ($q) {
                $q->where('estado', 'Pendiente');
            });
        }
        if ($request->filled('fecha')) {
            $query->whereDate('fecha', $request->fecha);
        }

        $stats = [
            'asistencias' => 0,
            'tardanzas' => 0,
            'faltas' => 0,
        ];

        if ($docenteObj) {
            // In demo mode, summarize the latest seeded period if current month has no rows.
            $mesActual = now()->month;
            $anioActual = now()->year;
            $baseQuery = Asistencia::where('id_docente', $docenteObj->id_docente)
                ->whereMonth('fecha', $mesActual)
                ->whereYear('fecha', $anioActual);

            if ((clone $baseQuery)->count() === 0) {
                $latest = Asistencia::where('id_docente', $docenteObj->id_docente)
                    ->orderBy('fecha', 'desc')
                    ->first();
                if ($latest) {
                    $baseQuery = Asistencia::where('id_docente', $docenteObj->id_docente)
                        ->whereMonth('fecha', Carbon::parse($latest->fecha)->month)
                        ->whereYear('fecha', Carbon::parse($latest->fecha)->year);
                }
            }

            $stats['asistencias'] = (clone $baseQuery)->whereIn('estado_asist', ['PUNTUAL', 'JUSTIFICADO'])->count();
            $stats['tardanzas'] = (clone $baseQuery)->where('estado_asist', 'TARDANZA')->count();
            $stats['faltas'] = (clone $baseQuery)->where('estado_asist', 'FALTA')->count();
        }

        $perPage = $request->get('per_page', 10);
        $asistencias = $query->paginate($perPage)->withQueryString();

        return view('asistencias.personal', compact('asistencias', 'cargos', 'stats'));
    }

    public function escanear()
    {
        $docenteDemo = config('app.demo_mode')
            ? Docente::where('estado', 'Activo')->orderBy('apellidos')->first()
            : null;

        return view('asistencias.escanear', compact('docenteDemo'));
    }

    public function registrar(Request $request)
    {
        $codigo = trim((string) $request->input('codigo_qr', ''));

        if ($codigo === '') {
            return redirect()->route('asistencia.escanear')
                ->with('error', 'Debe ingresar o escanear un código QR válido.');
        }

        if (config('app.demo_mode')) {
            $docente = Docente::where('codigo_qr', $codigo)->first()
                ?? Docente::where('codigo_qr', 'ILIKE', "%{$codigo}%")->first();

            $mensaje = $docente
                ? "Modo Demo (Solo Lectura): escaneo validado para {$docente->nombre_completo}, escritura deshabilitada por seguridad"
                : 'Modo Demo (Solo Lectura): escaneo validado, escritura deshabilitada por seguridad';

            return redirect()->route('asistencia.escanear')->with('demo_warning', $mensaje);
        }

        $docente = Docente::where('codigo_qr', 'ILIKE', "%{$codigo}%")->first();
        if (!$docente) {
            return redirect()->route('asistencia.escanear')->with('error', 'QR no válido o personal no registrado');
        }

        if ($docente->estado !== 'Activo') {
            return redirect()->route('asistencia.escanear')->with('error', 'Este personal se encuentra INACTIVO');
        }

        $now = Carbon::now('America/Lima');
        $fechaActual = $now->toDateString();
        $horaActual = $now->format('H:i');

        if ($horaActual < '06:00') {
            return redirect()->route('asistencia.escanear')->with('error', 'No es horario permitido de ingreso');
        }

        $yaRegistrado = Asistencia::where('id_docente', $docente->id_docente)
            ->whereDate('fecha', $fechaActual)
            ->first();

        if ($yaRegistrado) {
            if (!$yaRegistrado->duplicado) {
                $yaRegistrado->duplicado = true;
                $yaRegistrado->save();
            }

            return redirect()->route('asistencia.exitosa', [
                'id' => $yaRegistrado->id_asistencia,
                'duplicado' => 1,
            ]);
        }

        $horarioEntrada = $docente->horario_entrada;
        $limiteTolerancia = Carbon::parse($horarioEntrada)->addMinutes(10)->format('H:i');
        $limiteTardanza = Carbon::parse($horarioEntrada)->addHours(5)->format('H:i');

        if ($horaActual <= $limiteTolerancia) {
            $estado = 'PUNTUAL';
        } elseif ($horaActual > $limiteTolerancia && $horaActual < $limiteTardanza) {
            $estado = 'TARDANZA';
        } else {
            $estado = 'FALTA';
        }

        $asistencia = Asistencia::create([
            'fecha' => $fechaActual,
            'hora_escaneo' => $horaActual,
            'estado_asist' => $estado,
            'duplicado' => false,
            'id_docente' => $docente->id_docente,
            'fecha_registro' => $now->toDateTimeString(),
            'id_usuario' => session('usuario_id') ?? 1,
        ]);

        return redirect()->route('asistencia.exitosa', ['id' => $asistencia->id_asistencia]);
    }

    public function exitosa(Request $request, $id)
    {
        $asistencia = Asistencia::with('docente')->findOrFail($id);

        Carbon::setLocale('es');
        $fechaFormateada = Carbon::parse($asistencia->fecha)->locale('es')->isoFormat('D [de] MMMM [de] YYYY');
        $horaFormateada = $asistencia->hora_escaneo
            ? Carbon::parse($asistencia->hora_escaneo)->locale('es')->isoFormat('h:mm a')
            : '—';

        $duplicado = (int) ($request->duplicado ?? 0);

        return view('asistencias.exitosa', compact('asistencia', 'fechaFormateada', 'horaFormateada', 'duplicado'));
    }

    public function resumenPorDocente($id)
    {
        $docente = Docente::findOrFail($id);

        $primeraAsistencia = Asistencia::where('id_docente', $id)->min('fecha');
        $ultimaAsistencia = Asistencia::where('id_docente', $id)->max('fecha');

        $diasLaborables = 0;
        if ($primeraAsistencia && $ultimaAsistencia) {
            $inicio = Carbon::parse($primeraAsistencia);
            $fin = Carbon::parse($ultimaAsistencia);
            while ($inicio <= $fin) {
                if ($inicio->isWeekday()) {
                    $diasLaborables++;
                }
                $inicio->addDay();
            }
        }

        if ($diasLaborables === 0) {
            $diasLaborables = Asistencia::where('id_docente', $id)->count();
        }

        $puntual = Asistencia::where('id_docente', $id)->where('estado_asist', 'PUNTUAL')->count();
        $tardanza = Asistencia::where('id_docente', $id)->where('estado_asist', 'TARDANZA')->count();
        $falta = Asistencia::where('id_docente', $id)->where('estado_asist', 'FALTA')->count();
        $justificado = Asistencia::where('id_docente', $id)->where('estado_asist', 'JUSTIFICADO')->count();

        $asistenciaTotal = $puntual + $tardanza + $justificado;

        $porcAsistencia = $diasLaborables > 0 ? round(($asistenciaTotal / $diasLaborables) * 100, 2) : 0;
        $porcPuntualidad = $diasLaborables > 0 ? round(($puntual / $diasLaborables) * 100, 2) : 0;
        $porcTardanza = $diasLaborables > 0 ? round(($tardanza / $diasLaborables) * 100, 2) : 0;
        $porcAusentismo = $diasLaborables > 0 ? round(($falta / $diasLaborables) * 100, 2) : 0;

        return view('asistencias.resumen', compact(
            'docente',
            'diasLaborables',
            'puntual',
            'tardanza',
            'falta',
            'justificado',
            'porcAsistencia',
            'porcPuntualidad',
            'porcTardanza',
            'porcAusentismo'
        ));
    }

    public function exportarPDF(Request $request)
    {
        $query = Asistencia::with(['docente', 'justificacion'])
            ->orderBy('fecha', 'desc')
            ->orderBy('hora_escaneo', 'desc');

        if ($request->filled('estado')) {
            $query->where('estado_asist', strtoupper($request->estado));
        }
        if ($request->filled('fecha')) {
            $query->whereDate('fecha', $request->fecha);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('docente', function ($q) use ($search) {
                $q->where('nombres', 'ILIKE', "%{$search}%")
                    ->orWhere('apellidos', 'ILIKE', "%{$search}%");
            });
        }

        if ($request->filled('cargo')) {
            $cargo = $request->cargo;
            $query->whereHas('docente', function ($q) use ($cargo) {
                $q->where('cargo', $cargo);
            });
        }

        $asistencias = $query->limit(1000)->get();

        $pdf = Pdf::loadView('reportes.asistencia-pdf', compact('asistencias'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('asistencias_' . now()->format('Ymd') . '.pdf');
    }
}
