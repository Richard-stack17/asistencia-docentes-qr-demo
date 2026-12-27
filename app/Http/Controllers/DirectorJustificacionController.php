<?php

namespace App\Http\Controllers;

use App\Models\Justificacion;
use App\Models\RevisionJustificacion;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class DirectorJustificacionController extends Controller
{
    public function index(Request $request)
    {
        $estadoInput = trim((string) $request->get('estado', ''));
        $estadoActivo = strtolower($estadoInput) === 'todos' ? '' : $estadoInput;

        $countsBase = Justificacion::query()
            ->when($request->filled('fecha'), function ($q) use ($request) {
                $q->whereHas('asistencia', function ($sub) use ($request) {
                    $sub->whereDate('fecha', $request->fecha);
                });
            });

        $rawCounts = (clone $countsBase)
            ->selectRaw('LOWER(estado) as estado_key, COUNT(*) as total')
            ->groupByRaw('LOWER(estado)')
            ->pluck('total', 'estado_key');

        $counts = [
            'Pendiente' => (int) ($rawCounts['pendiente'] ?? 0),
            'Aprobado' => (int) ($rawCounts['aprobado'] ?? 0),
            'Rechazado' => (int) ($rawCounts['rechazado'] ?? 0),
        ];
        $counts['Todos'] = array_sum($counts);

        $baseQuery = Justificacion::with(['asistencia.docente', 'revision'])
            ->when($estadoActivo !== '', fn ($q) => $q->whereRaw('LOWER(estado) = ?', [strtolower($estadoActivo)]))
            ->when($request->filled('fecha'), function ($q) use ($request) {
                $q->whereHas('asistencia', function ($sub) use ($request) {
                    $sub->whereDate('fecha', $request->fecha);
                });
            })
            ->orderByRaw("CASE WHEN LOWER(estado) = 'pendiente' THEN 1 WHEN LOWER(estado) = 'aprobado' THEN 2 ELSE 3 END")
            ->orderBy('fecha_envio', 'desc');

        $justificacionesExport = (clone $baseQuery)->get();
        $justificaciones = $baseQuery->paginate(5)->withQueryString();

        return view('director.justificaciones', compact('justificaciones', 'justificacionesExport', 'counts', 'estadoActivo'));
    }

    public function resolver(Request $request, $id)
    {
        $request->validate([
            'accion' => 'required|in:aprobar,rechazar',
            'observacion' => 'required|string|min:5',
        ]);

        $justificacion = Justificacion::with('asistencia')->findOrFail($id);

        if ($request->accion === 'aprobar') {
            $justificacion->update(['estado' => 'Aprobado']);
            $justificacion->asistencia->update([
                'estado_asist' => 'JUSTIFICADO',
            ]);
        } else {
            $justificacion->update(['estado' => 'Rechazado']);
        }

        RevisionJustificacion::create([
            'fecha_revision' => now(),
            'resultado' => $request->accion === 'aprobar' ? 'Aprobado' : 'Rechazado',
            'observacion' => $request->observacion,
            'id_director' => session('usuario_id'),
            'id_justificacion' => $id,
        ]);

        return redirect()
            ->route('director.justificaciones')
            ->with('success', 'Justificación resuelta correctamente');
    }

    public function exportarPDF(Request $request)
    {
        $estado = trim((string) $request->get('estado', ''));
        $estadoActivo = strtolower($estado) === 'todos' ? '' : $estado;

        $justificaciones = Justificacion::with(['asistencia.docente', 'revision'])
            ->when($estadoActivo !== '', fn ($q) => $q->whereRaw('LOWER(estado) = ?', [strtolower($estadoActivo)]))
            ->when($request->filled('fecha'), function ($q) use ($request) {
                $q->whereHas('asistencia', function ($sub) use ($request) {
                    $sub->whereDate('fecha', $request->fecha);
                });
            })
            ->orderByRaw("CASE WHEN LOWER(estado) = 'pendiente' THEN 1 WHEN LOWER(estado) = 'aprobado' THEN 2 ELSE 3 END")
            ->orderBy('fecha_envio', 'desc')
            ->get();

        $pdf = Pdf::loadView('exports.justificaciones-pdf', compact('justificaciones'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('justificaciones_' . now()->format('Ymd') . '.pdf');
    }
}
