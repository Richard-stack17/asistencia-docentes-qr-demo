<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Docente;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class DashboardTesisController extends Controller
{
    private function calcularKPIs(array $ids, int $mes, int $year): array
    {
        if (empty($ids)) {
            return ['asistencia' => 0, 'puntualidad' => 0, 'tardanza' => 0, 'ausentismo' => 0, 'total' => 0];
        }

        $registros = Asistencia::whereIn('id_docente', $ids)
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

        $total = (int) ($registros->total ?? 0);
        $puntuales = (int) ($registros->puntuales ?? 0);
        $tardanzas = (int) ($registros->tardanzas ?? 0);
        $faltas = (int) ($registros->faltas ?? 0);
        $justific = (int) ($registros->justificados ?? 0);

        if ($total === 0) {
            return ['asistencia' => 0, 'puntualidad' => 0, 'tardanza' => 0, 'ausentismo' => 0, 'total' => 0];
        }

        return [
            'asistencia' => round(($puntuales + $tardanzas + $justific) / $total * 100, 2),
            'puntualidad' => round($puntuales / $total * 100, 2),
            'tardanza' => round($tardanzas / $total * 100, 2),
            'ausentismo' => round($faltas / $total * 100, 2),
            'total' => $total,
        ];
    }

    private function calcularMetricasPorDocente(array $ids, int $mes, int $year): array
    {
        if (empty($ids)) {
            return [];
        }

        $rows = Asistencia::whereIn('id_docente', $ids)
            ->whereMonth('fecha', $mes)
            ->whereYear('fecha', $year)
            ->whereRaw('duplicado IS FALSE')
            ->selectRaw("
                id_docente,
                COUNT(*) as total,
                SUM(CASE WHEN estado_asist = 'PUNTUAL' THEN 1 ELSE 0 END) as puntuales,
                SUM(CASE WHEN estado_asist = 'TARDANZA' THEN 1 ELSE 0 END) as tardanzas,
                SUM(CASE WHEN estado_asist = 'FALTA' THEN 1 ELSE 0 END) as faltas,
                SUM(CASE WHEN estado_asist = 'JUSTIFICADO' THEN 1 ELSE 0 END) as justificados
            ")
            ->groupBy('id_docente')
            ->get()
            ->keyBy('id_docente');

        return $rows->toArray();
    }

    public function index(Request $request)
    {
        $mes = (int) $request->get('mes', 4);
        $year = (int) $request->get('year', 2026);

        $opciones = [
            ['mes' => 12, 'year' => 2025, 'label' => 'Diciembre 2025 — Pre-Test'],
            ['mes' => 4, 'year' => 2026, 'label' => 'Abril 2026 — Post-Test'],
        ];

        $totalDocentes = Docente::where('estado', 'Activo')->count();
        $tamañoMuestra = min(49, $totalDocentes);

        $muestraIds = Docente::where('estado', 'Activo')
            ->inRandomOrder()
            ->limit($tamañoMuestra)
            ->pluck('id_docente')
            ->toArray();

        if (count($muestraIds) < $tamañoMuestra) {
            $extra = Docente::whereNotIn('id_docente', $muestraIds)
                ->inRandomOrder()
                ->limit($tamañoMuestra - count($muestraIds))
                ->pluck('id_docente')
                ->toArray();
            $muestraIds = array_merge($muestraIds, $extra);
        }

        $kpis = $this->calcularKPIs($muestraIds, $mes, $year);

        $preTestIds = Docente::where('estado', 'Activo')->inRandomOrder()->limit($tamañoMuestra)->pluck('id_docente')->toArray();
        $postTestIds = Docente::where('estado', 'Activo')->inRandomOrder()->limit($tamañoMuestra)->pluck('id_docente')->toArray();

        $kpisPreTest = $this->calcularKPIs($preTestIds, 12, 2025);
        $kpisPostTest = $this->calcularKPIs($postTestIds, 4, 2026);

        $todosDocentes = Docente::orderBy('apellidos')->get();
        $todosIds = $todosDocentes->pluck('id_docente')->toArray();
        $metricasPob = $this->calcularMetricasPorDocente($todosIds, $mes, $year);

        $docentesConMetricas = $todosDocentes->map(function ($d) use ($metricasPob) {
            $m = $metricasPob[$d->id_docente] ?? null;
            if ($m) {
                $total = (int) ($m['total'] ?? 0);
                $puntuales = (int) ($m['puntuales'] ?? 0);
                $tardanzas = (int) ($m['tardanzas'] ?? 0);
                $faltas = (int) ($m['faltas'] ?? 0);
                $justificados = (int) ($m['justificados'] ?? 0);

                $d->pct_asistencia = $total > 0 ? round(($puntuales + $tardanzas + $justificados) / $total * 100, 1) : 0;
                $d->pct_puntualidad = $total > 0 ? round($puntuales / $total * 100, 1) : 0;
                $d->pct_tardanza = $total > 0 ? round($tardanzas / $total * 100, 1) : 0;
                $d->pct_ausentismo = $total > 0 ? round($faltas / $total * 100, 1) : 0;
            } else {
                $d->pct_asistencia = 0;
                $d->pct_puntualidad = 0;
                $d->pct_tardanza = 0;
                $d->pct_ausentismo = 0;
            }
            return $d;
        });

        return view('dashboard.tesis', compact(
            'mes',
            'year',
            'opciones',
            'kpis',
            'kpisPreTest',
            'kpisPostTest',
            'docentesConMetricas',
            'totalDocentes',
            'tamañoMuestra'
        ));
    }

    public function metricas(Request $request)
    {
        $opciones = [
            ['mes' => '12', 'year' => '2025', 'label' => 'Diciembre 2025 — Pre-Test'],
            ['mes' => '04', 'year' => '2026', 'label' => 'Abril 2026 — Post-Test'],
        ];
        $cargos = ['docente', 'auxiliar'];

        if ($request->filled('periodo')) {
            [$mes, $year] = explode('-', $request->get('periodo'));
        } else {
            $mes = $request->get('mes', '12');
            $year = $request->get('year', '2025');
        }
        $fecha = $request->get('fecha');
        $cargo = $request->get('cargo');

        $query = Docente::where('estado', 'Activo');
        if ($cargo) {
            $query->where('cargo', $cargo);
        }

        $docentes = $query->inRandomOrder()->limit(49)->get();
        $totalDocentes = Docente::where('estado', 'Activo')->count();
        $tamañoMuestra = $docentes->count();

        $docentesConMetricas = $docentes->map(function ($d) use ($mes, $year, $fecha) {
            $queryAsis = Asistencia::where('id_docente', $d->id_docente)
                ->whereRaw('duplicado IS FALSE');

            if ($fecha) {
                $queryAsis->whereDate('fecha', $fecha);
            } else {
                $queryAsis->whereMonth('fecha', $mes)
                    ->whereYear('fecha', $year);
            }

            $asisDocente = $queryAsis->get();
            $totalAsis = $asisDocente->count();

            if ($totalAsis === 0) {
                $d->pct_asistencia = 0;
                $d->pct_ausentismo = 0;
                $d->pct_tardanza = 0;
                $d->pct_puntualidad = 0;
                $d->count_total = 0;
                $d->count_puntual = 0;
                $d->count_tardanza = 0;
                $d->count_falta = 0;
                $d->count_justificado = 0;
                $d->count_asistencia = 0;
                return $d;
            }

            $st = $asisDocente->countBy(fn ($item) => strtoupper($item->estado_asist));
            $puntual = $st->get('PUNTUAL', 0);
            $tardanza = $st->get('TARDANZA', 0);
            $falta = $st->get('FALTA', 0);
            $justificado = $st->get('JUSTIFICADO', 0);
            $asistenciaTotal = $puntual + $tardanza + $justificado;

            $d->pct_asistencia = ($asistenciaTotal / $totalAsis) * 100;
            $d->pct_ausentismo = ($falta / $totalAsis) * 100;
            $d->pct_tardanza = ($tardanza / $totalAsis) * 100;
            $d->pct_puntualidad = ($puntual / $totalAsis) * 100;
            $d->count_total = $totalAsis;
            $d->count_puntual = $puntual;
            $d->count_tardanza = $tardanza;
            $d->count_falta = $falta;
            $d->count_justificado = $justificado;
            $d->count_asistencia = $asistenciaTotal;

            return $d;
        });

        $kpis = [
            'asistencia' => $docentesConMetricas->avg('pct_asistencia') ?? 0,
            'ausentismo' => $docentesConMetricas->avg('pct_ausentismo') ?? 0,
            'tardanza' => $docentesConMetricas->avg('pct_tardanza') ?? 0,
            'puntualidad' => $docentesConMetricas->avg('pct_puntualidad') ?? 0,
        ];

        return view('dashboard.metricas', compact(
            'mes',
            'year',
            'opciones',
            'docentesConMetricas',
            'totalDocentes',
            'tamañoMuestra',
            'cargos',
            'kpis'
        ));
    }

    private function getIndicadorConfig(): array
    {
        $fuente = 'Sistema de Asistencia Escolar con Código QR — ' . config('app.institution_name');

        return [
            'asistencia' => [
                'nombre' => 'Porcentaje de Asistencia',
                'codigo' => 'KPI-ASIST-001',
                'tipo' => 'Eficacia',
                'frecuencia' => 'Mensual',
                'unidad' => '%',
                'responsable' => 'Dirección Académica',
                'objetivo' => 'Medir el porcentaje de días asistidos por el personal educativo respecto al total de días laborables del período, como indicador de cumplimiento y compromiso institucional.',
                'formula' => '(N° días asistidos / N° total días laborables) × 100',
                'formula_variables' => 'Días asistidos = Puntual + Tardanza + Justificado. Días laborables = total de registros del período.',
                'interpretacion' => 'Un valor alto indica mayor presencia del personal educativo en la institución. El cumplimiento óptimo garantiza continuidad pedagógica y estabilidad en el servicio educativo.',
                'fuente' => $fuente,
                'meta' => 95,
                'rango_optimo' => [90, 100],
                'rango_tolerable' => [75, 89.99],
                'rango_critico' => [0, 74.99],
                'color_primary' => '#16a34a',
                'color_secondary' => '#059669',
                'color_light' => '#dcfce7',
                'color_lighter' => '#f0fdf4',
                'color_gradient_start' => '#10B981',
                'color_gradient_end' => '#059669',
                'color_good' => 'high',
                'kpi_key' => 'asistencia',
                'count_key' => 'count_asistencia',
                'pct_key' => 'pct_asistencia',
                'insight_mejora' => 'El Sistema QR incrementó el porcentaje de asistencia al facilitar el registro automatizado, reduciendo errores del método manual y generando mayor conciencia en el personal educativo sobre su puntualidad.',
                'insight_deterioro' => 'Se observa una disminución en la asistencia que requiere intervención inmediata para garantizar la continuidad del servicio educativo.',
            ],
            'ausentismo' => [
                'nombre' => 'Índice de Ausentismo',
                'codigo' => 'KPI-AUSE-002',
                'tipo' => 'Gestión / Control',
                'frecuencia' => 'Mensual',
                'unidad' => '%',
                'responsable' => 'Dirección Académica',
                'objetivo' => 'Cuantificar el porcentaje de inasistencias injustificadas del personal educativo como indicador de riesgo en la continuidad del servicio educativo.',
                'formula' => '(N° días ausentes / N° total días laborables) × 100',
                'formula_variables' => 'Días ausentes = registros con estado FALTA. Días laborables = total de registros del período.',
                'interpretacion' => 'Un valor bajo es deseable. Un índice alto de ausentismo impacta negativamente en la calidad educativa, la planificación curricular y el clima institucional.',
                'fuente' => $fuente,
                'meta' => 3,
                'rango_optimo' => [0, 3],
                'rango_tolerable' => [3.01, 15],
                'rango_critico' => [15.01, 100],
                'color_primary' => '#ea580c',
                'color_secondary' => '#c2410c',
                'color_light' => '#ffedd5',
                'color_lighter' => '#fff7ed',
                'color_gradient_start' => '#f97316',
                'color_gradient_end' => '#ea580c',
                'color_good' => 'low',
                'kpi_key' => 'ausentismo',
                'count_key' => 'count_falta',
                'pct_key' => 'pct_ausentismo',
                'insight_mejora' => 'El sistema QR redujo el índice de ausentismo en comparación al método manual, evidenciando una mejora en el control institucional y la responsabilidad del personal educativo.',
                'insight_deterioro' => 'El incremento en ausentismo sugiere factores externos o internos que requieren análisis detallado y planes de acción correctiva.',
            ],
            'tardanza' => [
                'nombre' => 'Índice de Tardanza',
                'codigo' => 'KPI-TARD-003',
                'tipo' => 'Control / Seguimiento',
                'frecuencia' => 'Mensual',
                'unidad' => '%',
                'responsable' => 'Dirección Académica',
                'objetivo' => 'Medir el porcentaje de llegadas tardías del personal educativo como indicador de disciplina horaria y cumplimiento del reglamento interno.',
                'formula' => '(N° días con tardanza / N° total días laborables) × 100',
                'formula_variables' => 'Días con tardanza = registros con estado TARDANZA. Días laborables = total de registros del período.',
                'interpretacion' => 'Un valor bajo indica buen cumplimiento del horario establecido. Las tardanzas recurrentes afectan el inicio de actividades académicas y el modelo de puntualidad institucional.',
                'fuente' => $fuente,
                'meta' => 3,
                'rango_optimo' => [0, 3],
                'rango_tolerable' => [3.01, 15],
                'rango_critico' => [15.01, 100],
                'color_primary' => '#dc2626',
                'color_secondary' => '#b91c1c',
                'color_light' => '#fee2e2',
                'color_lighter' => '#fff1f2',
                'color_gradient_start' => '#f43f5e',
                'color_gradient_end' => '#e11d48',
                'color_good' => 'low',
                'kpi_key' => 'tardanza',
                'count_key' => 'count_tardanza',
                'pct_key' => 'pct_tardanza',
                'insight_mejora' => 'El control automatizado QR generó mayor conciencia horaria en el personal, evidenciando una reducción significativa de tardanzas respecto al control manual.',
                'insight_deterioro' => 'El incremento de tardanzas requiere refuerzo en las políticas de puntualidad y seguimiento individualizado del personal.',
            ],
            'puntualidad' => [
                'nombre' => 'Índice de Puntualidad',
                'codigo' => 'KPI-PUNT-004',
                'tipo' => 'Eficacia / Calidad',
                'frecuencia' => 'Mensual',
                'unidad' => '%',
                'responsable' => 'Dirección Académica',
                'objetivo' => 'Evaluar el porcentaje de llegadas puntuales del personal educativo como indicador de excelencia en el cumplimiento horario institucional.',
                'formula' => '(N° días puntuales / N° total días laborables) × 100',
                'formula_variables' => 'Días puntuales = registros con estado PUNTUAL. Días laborables = total de registros del período.',
                'interpretacion' => 'Un valor alto refleja disciplina y compromiso del personal. La puntualidad es un pilar fundamental para el inicio oportuno de las actividades académicas.',
                'fuente' => $fuente,
                'meta' => 90,
                'rango_optimo' => [85, 100],
                'rango_tolerable' => [70, 84.99],
                'rango_critico' => [0, 69.99],
                'color_primary' => '#2563eb',
                'color_secondary' => '#1d4ed8',
                'color_light' => '#dbeafe',
                'color_lighter' => '#eff6ff',
                'color_gradient_start' => '#3b82f6',
                'color_gradient_end' => '#4f46e5',
                'color_good' => 'high',
                'kpi_key' => 'puntualidad',
                'count_key' => 'count_puntual',
                'pct_key' => 'pct_puntualidad',
                'insight_mejora' => 'El Sistema QR agilizó los registros de ingreso, incentivando al personal a llegar a tiempo y consolidando una cultura de puntualidad institucional.',
                'insight_deterioro' => 'La reducción de puntualidad indica la necesidad de revisar horarios, accesibilidad y motivación del personal.',
            ],
        ];
    }

    public function fichaTecnica(Request $request)
    {
        $indicadorKey = $request->get('indicador', 'asistencia');
        $mes = (int) $request->get('mes', 4);
        $year = (int) $request->get('year', 2026);
        $cargo = $request->get('cargo');

        $indicadores = $this->getIndicadorConfig();
        if (!isset($indicadores[$indicadorKey])) {
            $indicadorKey = 'asistencia';
        }
        $indicador = $indicadores[$indicadorKey];

        $tamañoMuestra = 49;
        if ($request->filled('docente_ids')) {
            $ids = array_filter(explode(',', $request->get('docente_ids')));
            $docentes = Docente::whereIn('id_docente', $ids)->get();
            $tamañoMuestra = $docentes->count();
        } else {
            $query = Docente::where('estado', 'Activo');
            if ($cargo) {
                $query->where('cargo', $cargo);
            }
            $docentes = $query->inRandomOrder()->limit($tamañoMuestra)->get();
        }
        $totalDocentes = Docente::where('estado', 'Activo')->count();
        $muestraIds = $docentes->pluck('id_docente')->toArray();

        $kpisPreTest = $this->calcularKPIs($muestraIds, 12, 2025);
        $kpisPostTest = $this->calcularKPIs($muestraIds, 4, 2026);
        $kpisActual = $this->calcularKPIs($muestraIds, $mes, $year);
        $metricasIndividuales = $this->calcularMetricasPorDocente($muestraIds, $mes, $year);

        $docentesConMetricas = $docentes->map(function ($d) use ($metricasIndividuales) {
            $m = $metricasIndividuales[$d->id_docente] ?? null;
            if ($m) {
                $total = (int) ($m['total'] ?? 0);
                $puntuales = (int) ($m['puntuales'] ?? 0);
                $tardanzas = (int) ($m['tardanzas'] ?? 0);
                $faltas = (int) ($m['faltas'] ?? 0);
                $justificados = (int) ($m['justificados'] ?? 0);

                $d->pct_asistencia = $total > 0 ? round(($puntuales + $tardanzas + $justificados) / $total * 100, 1) : 0;
                $d->pct_puntualidad = $total > 0 ? round($puntuales / $total * 100, 1) : 0;
                $d->pct_tardanza = $total > 0 ? round($tardanzas / $total * 100, 1) : 0;
                $d->pct_ausentismo = $total > 0 ? round($faltas / $total * 100, 1) : 0;
                $d->count_total = $total;
                $d->count_puntual = $puntuales;
                $d->count_tardanza = $tardanzas;
                $d->count_falta = $faltas;
                $d->count_asistencia = $puntuales + $tardanzas + $justificados;
            } else {
                $d->pct_asistencia = $d->pct_puntualidad = $d->pct_tardanza = $d->pct_ausentismo = 0;
                $d->count_total = $d->count_puntual = $d->count_tardanza = $d->count_falta = $d->count_asistencia = 0;
            }
            return $d;
        });

        $valorActual = $kpisActual[$indicadorKey] ?? 0;
        $valorPreTest = $kpisPreTest[$indicadorKey] ?? 0;
        $valorPostTest = $kpisPostTest[$indicadorKey] ?? 0;
        $diferencia = round($valorPostTest - $valorPreTest, 2);

        $esMejora = ($indicador['color_good'] === 'high')
            ? ($diferencia >= 0)
            : ($diferencia <= 0);

        if ($indicador['color_good'] === 'high') {
            $rangoActual = $valorActual >= $indicador['rango_optimo'][0]
                ? 'optimo'
                : ($valorActual >= $indicador['rango_tolerable'][0] ? 'tolerable' : 'critico');
        } else {
            $rangoActual = $valorActual <= $indicador['rango_optimo'][1]
                ? 'optimo'
                : ($valorActual <= $indicador['rango_tolerable'][1] ? 'tolerable' : 'critico');
        }

        $seguimiento = [
            [
                'periodo' => 'Diciembre 2025',
                'etapa' => 'Pre-Test (Manual)',
                'meta' => $indicador['meta'],
                'valor' => $valorPreTest,
                'responsable' => 'Dirección Académica',
                'fecha_limite' => '31/12/2025',
            ],
            [
                'periodo' => 'Abril 2026',
                'etapa' => 'Post-Test (QR)',
                'meta' => $indicador['meta'],
                'valor' => $valorPostTest,
                'responsable' => 'Dirección Académica',
                'fecha_limite' => '30/04/2026',
            ],
        ];

        foreach ($seguimiento as &$s) {
            $s['resultado'] = $s['valor'];
            if ($indicador['color_good'] === 'high') {
                $s['cumplimiento'] = $s['meta'] > 0 ? round(($s['valor'] / $s['meta']) * 100, 1) : 0;
                if ($s['valor'] >= $indicador['rango_optimo'][0]) {
                    $s['estado'] = 'optimo';
                    $s['interpretacion'] = 'Cumple meta establecida';
                    $s['plan'] = 'Mantener estrategias actuales y reforzar buenas prácticas';
                } elseif ($s['valor'] >= $indicador['rango_tolerable'][0]) {
                    $s['estado'] = 'tolerable';
                    $s['interpretacion'] = 'Resultado aceptable, requiere seguimiento';
                    $s['plan'] = 'Implementar acciones de mejora y seguimiento quincenal';
                } else {
                    $s['estado'] = 'critico';
                    $s['interpretacion'] = 'Por debajo de la meta. Requiere intervención';
                    $s['plan'] = 'Convocar reunión de urgencia e implementar plan correctivo';
                }
            } else {
                $cumplimiento = $s['meta'] > 0 ? round((1 - ($s['valor'] / $s['meta'])) * 100 + 100, 1) : 100;
                $s['cumplimiento'] = min(200, max(0, $cumplimiento));
                if ($s['valor'] <= $indicador['rango_optimo'][1]) {
                    $s['estado'] = 'optimo';
                    $s['interpretacion'] = 'Dentro del rango óptimo';
                    $s['plan'] = 'Mantener estrategias de control y monitoreo continuo';
                } elseif ($s['valor'] <= $indicador['rango_tolerable'][1]) {
                    $s['estado'] = 'tolerable';
                    $s['interpretacion'] = 'Requiere atención y seguimiento';
                    $s['plan'] = 'Reforzar políticas de control y seguimiento semanal';
                } else {
                    $s['estado'] = 'critico';
                    $s['interpretacion'] = 'Nivel crítico. Intervención inmediata';
                    $s['plan'] = 'Activar protocolo de emergencia y plan correctivo integral';
                }
            }
        }
        unset($s);

        $insightTexto = $esMejora ? $indicador['insight_mejora'] : $indicador['insight_deterioro'];
        $periodoLabel = ($mes === 12 && $year === 2025) ? 'Diciembre 2025 — Pre-Test' : 'Abril 2026 — Post-Test';
        $isHighGood = $indicador['color_good'] === 'high';

        return view('indicadores.ficha-tecnica', compact(
            'indicador',
            'indicadorKey',
            'valorActual',
            'valorPreTest',
            'valorPostTest',
            'diferencia',
            'esMejora',
            'rangoActual',
            'seguimiento',
            'insightTexto',
            'docentesConMetricas',
            'totalDocentes',
            'tamañoMuestra',
            'periodoLabel',
            'mes',
            'year',
            'cargo',
            'isHighGood'
        ));
    }

    private function collectMetricasForExport(Request $request): array
    {
        if ($request->filled('periodo')) {
            [$mes, $year] = explode('-', $request->get('periodo'));
        } else {
            $mes = $request->get('mes', '12');
            $year = $request->get('year', '2025');
        }
        $fecha = $request->get('fecha');
        $cargo = $request->get('cargo');

        $query = Docente::where('estado', 'Activo');
        if ($cargo) {
            $query->where('cargo', $cargo);
        }
        $docentes = $query->orderBy('apellidos')->get();

        $docentesConMetricas = $docentes->map(function ($d) use ($mes, $year, $fecha) {
            $queryAsis = Asistencia::where('id_docente', $d->id_docente)->whereRaw('duplicado IS FALSE');
            if ($fecha) {
                $queryAsis->whereDate('fecha', $fecha);
            } else {
                $queryAsis->whereMonth('fecha', $mes)->whereYear('fecha', $year);
            }
            $asisDocente = $queryAsis->get();
            if ($asisDocente->count() === 0) {
                $d->pct_asistencia = 0;
                $d->pct_ausentismo = 0;
                $d->pct_tardanza = 0;
                $d->pct_puntualidad = 0;
                return $d;
            }
            $st = $asisDocente->countBy(fn ($item) => strtoupper($item->estado_asist));
            $puntual = $st->get('PUNTUAL', 0);
            $tardanza = $st->get('TARDANZA', 0);
            $falta = $st->get('FALTA', 0);
            $justificado = $st->get('JUSTIFICADO', 0);

            $totalParaPorcentaje = $puntual + $tardanza + $falta + $justificado;
            if ($totalParaPorcentaje > 0) {
                $d->pct_asistencia = round((($puntual + $tardanza + $justificado) / $totalParaPorcentaje) * 100, 1);
                $d->pct_ausentismo = round(($falta / $totalParaPorcentaje) * 100, 1);
                $d->pct_tardanza = round(($tardanza / $totalParaPorcentaje) * 100, 1);
                $d->pct_puntualidad = round(($puntual / $totalParaPorcentaje) * 100, 1);
            } else {
                $d->pct_asistencia = 0;
                $d->pct_ausentismo = 0;
                $d->pct_tardanza = 0;
                $d->pct_puntualidad = 0;
            }
            return $d;
        });

        return compact('docentesConMetricas', 'mes', 'year', 'fecha', 'cargo');
    }

    public function exportarPDF(Request $request)
    {
        $data = $this->collectMetricasForExport($request);

        $pdf = Pdf::loadView('exports.metricas-pdf', $data)
            ->setPaper('a4', 'landscape');

        return $pdf->download('metricas_personal_' . now()->format('Ymd') . '.pdf');
    }

    public function exportarExcel(Request $request)
    {
        $data = $this->collectMetricasForExport($request);
        $docentesConMetricas = $data['docentesConMetricas'];

        $filename = 'metricas_personal_' . now()->format('Ymd_His') . '.csv';
        $headers = [
            'Content-type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename={$filename}",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $columns = ['DNI', 'Apellidos y Nombres', 'Cargo', 'Especialidad', 'Asistencia (%)', 'Puntualidad (%)', 'Tardanza (%)', 'Ausentismo (%)'];

        $callback = function () use ($docentesConMetricas, $columns) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($file, $columns, ';');
            foreach ($docentesConMetricas as $d) {
                fputcsv($file, [
                    $d->dni,
                    $d->apellidos . ', ' . $d->nombres,
                    ucfirst($d->cargo),
                    $d->especialidad ?? '-',
                    $d->pct_asistencia . '%',
                    $d->pct_puntualidad . '%',
                    $d->pct_tardanza . '%',
                    $d->pct_ausentismo . '%',
                ], ';');
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
