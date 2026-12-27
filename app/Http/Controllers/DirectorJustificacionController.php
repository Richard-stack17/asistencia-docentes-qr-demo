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
        $estado = $request->estado;

        $justificaciones = Justificacion::with(['asistencia.docente', 'revision'])
            ->when($estado, fn ($q) => $q->where('estado', $estado))
            ->when($request->filled('fecha'), function ($q) use ($request) {
                $q->whereHas('asistencia', function ($sub) use ($request) {
                    $sub->whereDate('fecha', $request->fecha);
                });
            })
            ->orderBy('fecha_envio', 'desc')
            ->get();

        return view('director.justificaciones', compact('justificaciones'));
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
        $estado = $request->estado;

        $justificaciones = Justificacion::with(['asistencia.docente', 'revision'])
            ->when($estado, fn ($q) => $q->where('estado', $estado))
            ->orderBy('fecha_envio', 'desc')
            ->get();

        $pdf = Pdf::loadView('exports.justificaciones-pdf', compact('justificaciones'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('justificaciones_' . now()->format('Ymd') . '.pdf');
    }
}
