<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Distrito;
use App\Models\Justificacion;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DirectorController extends Controller
{
    public function reporteGeneral(Request $request)
    {
        $fechaInicio = $request->fecha_inicio ?? Carbon::today()->toDateString();
        $fechaFin = $request->fecha_fin ?? Carbon::today()->toDateString();

        $asistencias = Asistencia::with(['docente.distrito'])
            ->whereBetween('fecha', [$fechaInicio, $fechaFin])
            ->get();

        $totalAsistencias = $asistencias->count();

        $cargosList = $asistencias->pluck('docente.cargo')->filter()->unique();

        $asistenciaCargo = $cargosList->mapWithKeys(function ($cargo) use ($asistencias) {
            $total = $asistencias->where('docente.cargo', $cargo)->count();
            $presentes = $asistencias->where('docente.cargo', $cargo)
                ->whereIn('estado_asist', ['PUNTUAL', 'JUSTIFICADO'])->count();
            return [$cargo => $total ? round(($presentes / $total) * 100, 2) : 0];
        });

        $tardanzaCargo = $cargosList->mapWithKeys(function ($cargo) use ($asistencias) {
            $total = $asistencias->where('docente.cargo', $cargo)->count();
            $tardanzas = $asistencias->where('docente.cargo', $cargo)
                ->where('estado_asist', 'TARDANZA')->count();
            return [$cargo => $total ? round(($tardanzas / $total) * 100, 2) : 0];
        });

        $ausenciaCargo = $cargosList->mapWithKeys(function ($cargo) use ($asistencias) {
            $total = $asistencias->where('docente.cargo', $cargo)->count();
            $ausentes = $asistencias->where('docente.cargo', $cargo)
                ->where('estado_asist', 'FALTA')->count();
            return [$cargo => $total ? round(($ausentes / $total) * 100, 2) : 0];
        });

        $distritoData = $asistencias->groupBy(fn ($item) => $item->docente->distrito->nombre_distrito ?? 'Sin distrito')
            ->map(fn ($items) => $totalAsistencias ? round(($items->count() / $totalAsistencias) * 100, 2) : 0);

        $distritos = Distrito::all();

        $justificaciones = Justificacion::with('asistencia.docente')
            ->whereBetween('fecha_envio', [$fechaInicio, $fechaFin])
            ->get()
            ->groupBy(fn ($item) => ucfirst($item->asistencia->docente->cargo ?? 'Sin cargo'))
            ->map(fn ($items) => $totalAsistencias ? round(($items->count() / $totalAsistencias) * 100, 2) : 0);

        return view('director.reporte_general', [
            'asistenciaCargo' => ['labels' => $asistenciaCargo->keys(), 'data' => $asistenciaCargo->values()],
            'tardanzaCargo' => ['labels' => $tardanzaCargo->keys(), 'data' => $tardanzaCargo->values()],
            'ausenciaCargo' => ['labels' => $ausenciaCargo->keys(), 'data' => $ausenciaCargo->values()],
            'distrito' => ['labels' => $distritoData->keys(), 'data' => $distritoData->values()],
            'justificaciones' => ['labels' => $justificaciones->keys(), 'data' => $justificaciones->values()],
            'distritos' => $distritos,
            'fechaInicio' => $fechaInicio,
            'fechaFin' => $fechaFin,
        ]);
    }
}
