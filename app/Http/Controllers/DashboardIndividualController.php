<?php

namespace App\Http\Controllers;

use App\Helpers\DebugHelper;
use App\Models\Asistencia;
use App\Models\Docente;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DashboardIndividualController extends Controller
{
    public function show(Request $request, $id_docente)
    {
        $docente = Docente::findOrFail($id_docente);

        $mes = (int) $request->get('mes', 4);
        $year = (int) $request->get('year', 2026);

        $opciones = [
            ['mes' => 12, 'year' => 2025, 'label' => 'Diciembre 2025 — Pre-Test'],
            ['mes' => 4, 'year' => 2026, 'label' => 'Abril 2026 — Post-Test'],
        ];

        try {
            $kpis = $this->calcularKPIsDocente((int) $id_docente, $mes, $year);
            $kpisPreTest = $this->calcularKPIsDocente((int) $id_docente, 12, 2025);
            $kpisPostTest = $this->calcularKPIsDocente((int) $id_docente, 4, 2026);

            $historial = Asistencia::where('id_docente', $id_docente)
                ->whereMonth('fecha', $mes)
                ->whereYear('fecha', $year)
                ->whereRaw('duplicado IS FALSE')
                ->orderBy('fecha', 'desc')
                ->orderBy('hora_escaneo', 'desc')
                ->get();

            $promedioInstitucional = $this->calcularPromedioInstitucional($mes, $year);

            if ($request->has('debug')) {
                DebugHelper::logState('dashboard_individual', [
                    'id_docente' => $id_docente,
                    'mes' => $mes,
                    'year' => $year,
                    'kpis' => $kpis,
                    'count_historial' => $historial->count(),
                ]);
            }

            return view('dashboard.individual', compact(
                'docente',
                'kpis',
                'kpisPreTest',
                'kpisPostTest',
                'historial',
                'mes',
                'year',
                'opciones',
                'promedioInstitucional'
            ));
        } catch (\Throwable $e) {
            Log::error('Error en Dashboard Individual: ' . $e->getMessage(), [
                'docente_id' => $id_docente,
            ]);
            throw $e;
        }
    }

    private function calcularKPIsDocente(int $id, int $mes, int $year): array
    {
        $r = Asistencia::where('id_docente', $id)
            ->whereMonth('fecha', $mes)
            ->whereYear('fecha', $year)
            ->whereRaw('duplicado IS FALSE')
            ->selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN estado_asist = 'PUNTUAL' THEN 1 ELSE 0 END) as puntuales,
                SUM(CASE WHEN estado_asist = 'TARDANZA' THEN 1 ELSE 0 END) as tardanzas,
                SUM(CASE WHEN estado_asist = 'FALTA' THEN 1 ELSE 0 END) as faltas,
                SUM(CASE WHEN estado_asist = 'JUSTIFICADO' THEN 1 ELSE 0 END) as justificados
            ")
            ->first();

        $total = (int) ($r->total ?? 0);
        $puntuales = (int) ($r->puntuales ?? 0);
        $tardanzas = (int) ($r->tardanzas ?? 0);
        $faltas = (int) ($r->faltas ?? 0);
        $justific = (int) ($r->justificados ?? 0);

        if ($total === 0) {
            return [
                'asistencia' => 0,
                'puntualidad' => 0,
                'tardanza' => 0,
                'ausentismo' => 0,
                'total' => 0,
                'puntuales' => 0,
                'tardanzas' => 0,
                'faltas' => 0,
                'justificados' => 0,
            ];
        }

        return [
            'asistencia' => round(($puntuales + $tardanzas + $justific) / $total * 100, 1),
            'puntualidad' => round($puntuales / $total * 100, 1),
            'tardanza' => round($tardanzas / $total * 100, 1),
            'ausentismo' => round($faltas / $total * 100, 1),
            'total' => $total,
            'puntuales' => $puntuales,
            'tardanzas' => $tardanzas,
            'faltas' => $faltas,
            'justificados' => $justific,
        ];
    }

    private function calcularPromedioInstitucional(int $mes, int $year): array
    {
        $r = Asistencia::whereMonth('fecha', $mes)
            ->whereYear('fecha', $year)
            ->whereRaw('duplicado IS FALSE')
            ->selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN estado_asist = 'PUNTUAL' THEN 1 ELSE 0 END) as puntuales,
                SUM(CASE WHEN estado_asist = 'TARDANZA' THEN 1 ELSE 0 END) as tardanzas,
                SUM(CASE WHEN estado_asist = 'FALTA' THEN 1 ELSE 0 END) as faltas,
                SUM(CASE WHEN estado_asist = 'JUSTIFICADO' THEN 1 ELSE 0 END) as justificados
            ")
            ->first();

        $total = (int) ($r->total ?? 0);
        $puntuales = (int) ($r->puntuales ?? 0);
        $tardanzas = (int) ($r->tardanzas ?? 0);
        $faltas = (int) ($r->faltas ?? 0);
        $justific = (int) ($r->justificados ?? 0);

        if ($total === 0) {
            return ['asistencia' => 0, 'puntualidad' => 0, 'tardanza' => 0, 'ausentismo' => 0];
        }

        return [
            'asistencia' => round(($puntuales + $tardanzas + $justific) / $total * 100, 1),
            'puntualidad' => round($puntuales / $total * 100, 1),
            'tardanza' => round($tardanzas / $total * 100, 1),
            'ausentismo' => round($faltas / $total * 100, 1),
        ];
    }

    public function generarPDF(Request $request, $id_docente)
    {
        $docente = Docente::findOrFail($id_docente);
        $mes = (int) $request->get('mes', 4);
        $year = (int) $request->get('year', 2026);

        $kpis = $this->calcularKPIsDocente((int) $id_docente, $mes, $year);
        $kpisPreTest = $this->calcularKPIsDocente((int) $id_docente, 12, 2025);
        $kpisPostTest = $this->calcularKPIsDocente((int) $id_docente, 4, 2026);

        $historial = Asistencia::where('id_docente', $id_docente)
            ->whereMonth('fecha', $mes)
            ->whereYear('fecha', $year)
            ->whereRaw('duplicado IS FALSE')
            ->orderBy('fecha', 'desc')
            ->get();

        $promedioInstitucional = $this->calcularPromedioInstitucional($mes, $year);

        $pdf = Pdf::loadView('dashboard.pdf-individual', compact(
            'docente',
            'kpis',
            'kpisPreTest',
            'kpisPostTest',
            'historial',
            'mes',
            'year',
            'promedioInstitucional'
        ));

        return $pdf->download('Reporte_Asistencia_' . $docente->apellidos . '_' . $mes . '-' . $year . '.pdf');
    }
}
