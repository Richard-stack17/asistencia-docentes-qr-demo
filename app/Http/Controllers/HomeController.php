<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Docente;
use App\Models\Justificacion;
use Throwable;

class HomeController extends Controller
{
    public function index()
    {
        $stats = [
            'totalDocentes' => 0,
            'totalAsistencias' => 0,
            'justificacionesPendientes' => 0,
            'asistenciaPost' => 0.0,
            'puntualidadPost' => 0.0,
            'tardanzaPost' => 0.0,
            'ausentismoPost' => 0.0,
            'puntualidadPre' => 0.0,
            'ausentismoPre' => 0.0,
            'deltaPuntualidad' => 0.0,
            'deltaAusentismo' => 0.0,
            'periodoPostLabel' => 'Abr 2026',
            'periodoPreLabel' => 'Dic 2025',
            'recentMarcaciones' => collect(),
        ];

        try {
            $stats['totalDocentes'] = Docente::where('estado', 'Activo')->count();
            $stats['totalAsistencias'] = Asistencia::whereRaw('duplicado IS FALSE')->count();
            $stats['justificacionesPendientes'] = Justificacion::whereRaw("LOWER(estado) = 'pendiente'")->count();

            $calcPeriodo = function (int $mes, int $anio): array {
                $row = Asistencia::whereMonth('fecha', $mes)
                    ->whereYear('fecha', $anio)
                    ->whereRaw('duplicado IS FALSE')
                    ->selectRaw("
                        COUNT(*) as total,
                        SUM(CASE WHEN estado_asist = 'PUNTUAL' THEN 1 ELSE 0 END) as puntuales,
                        SUM(CASE WHEN estado_asist = 'TARDANZA' THEN 1 ELSE 0 END) as tardanzas,
                        SUM(CASE WHEN estado_asist = 'FALTA' THEN 1 ELSE 0 END) as faltas,
                        SUM(CASE WHEN estado_asist = 'JUSTIFICADO' THEN 1 ELSE 0 END) as justificados
                    ")
                    ->first();

                $total = (int) ($row->total ?? 0);
                if ($total === 0) {
                    return ['asistencia' => 0.0, 'puntualidad' => 0.0, 'tardanza' => 0.0, 'ausentismo' => 0.0];
                }

                $p = (int) ($row->puntuales ?? 0);
                $t = (int) ($row->tardanzas ?? 0);
                $f = (int) ($row->faltas ?? 0);
                $j = (int) ($row->justificados ?? 0);

                return [
                    'asistencia' => round(($p + $t + $j) / $total * 100, 1),
                    'puntualidad' => round($p / $total * 100, 1),
                    'tardanza' => round($t / $total * 100, 1),
                    'ausentismo' => round($f / $total * 100, 1),
                ];
            };

            $pre = $calcPeriodo(12, 2025);
            $post = $calcPeriodo(4, 2026);

            $stats['asistenciaPost'] = $post['asistencia'];
            $stats['puntualidadPost'] = $post['puntualidad'];
            $stats['tardanzaPost'] = $post['tardanza'];
            $stats['ausentismoPost'] = $post['ausentismo'];
            $stats['puntualidadPre'] = $pre['puntualidad'];
            $stats['ausentismoPre'] = $pre['ausentismo'];
            $stats['deltaPuntualidad'] = round($post['puntualidad'] - $pre['puntualidad'], 1);
            $stats['deltaAusentismo'] = round($post['ausentismo'] - $pre['ausentismo'], 1);

            $stats['recentMarcaciones'] = Asistencia::with('docente')
                ->whereRaw('duplicado IS FALSE')
                ->orderBy('fecha', 'desc')
                ->orderByRaw('hora_escaneo DESC NULLS LAST')
                ->limit(5)
                ->get();
        } catch (Throwable $e) {
            report($e);
        }

        return response()
            ->view('home.index', $stats)
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, private')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }
}
