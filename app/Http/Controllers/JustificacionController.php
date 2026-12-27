<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Justificacion;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JustificacionController extends Controller
{
    public function create($id_asistencia)
    {
        $asistencia = Asistencia::with('docente')->findOrFail($id_asistencia);
        return view('justificaciones.create', compact('asistencia'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_asistencia' => 'required|integer|exists:asistencias,id_asistencia',
            'motivo' => 'required|string|max:255',
            'archivo' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'observacion_auxiliar' => 'nullable|string|max:1000',
        ]);

        $ruta = config('app.demo_mode')
            ? null
            : $request->file('archivo')->store('justificaciones', 'public');

        Justificacion::create([
            'ruta_archivo' => $ruta,
            'fecha_envio' => Carbon::now(),
            'estado' => 'Pendiente',
            'motivo' => $request->motivo,
            'id_asistencia' => $request->id_asistencia,
            'id_auxiliar' => session('usuario_id'),
            'observacion_auxiliar' => $request->observacion_auxiliar,
        ]);

        return redirect()->back()->with('success', 'Justificación enviada correctamente');
    }

    public function edit($id)
    {
        $justificacion = Justificacion::with(['revisiones.director', 'asistencia.docente'])->findOrFail($id);
        $editable = $justificacion->revisiones->isEmpty();

        return view('justificaciones.edit', compact('justificacion', 'editable'));
    }

    public function update(Request $request, $id)
    {
        $justificacion = Justificacion::findOrFail($id);

        $request->validate([
            'motivo' => 'required|string|max:255',
            'archivo' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'observacion_auxiliar' => 'nullable|string|max:1000',
        ]);

        if ($request->hasFile('archivo') && !config('app.demo_mode')) {
            if ($justificacion->ruta_archivo && Storage::disk('public')->exists($justificacion->ruta_archivo)) {
                Storage::disk('public')->delete($justificacion->ruta_archivo);
            }
            $justificacion->ruta_archivo = $request->file('archivo')->store('justificaciones', 'public');
        }

        $justificacion->motivo = $request->motivo;
        $justificacion->observacion_auxiliar = $request->observacion_auxiliar;
        $justificacion->save();

        return redirect()->back()->with('success', 'Justificación actualizada correctamente');
    }

    public function destroy($id)
    {
        $justificacion = Justificacion::findOrFail($id);

        if (!config('app.demo_mode') && $justificacion->ruta_archivo && Storage::disk('public')->exists($justificacion->ruta_archivo)) {
            Storage::disk('public')->delete($justificacion->ruta_archivo);
        }

        $justificacion->delete();

        return redirect()->route('asistencias.personal')->with('success', 'Justificación eliminada correctamente');
    }

    public function show($id)
    {
        $justificacion = Justificacion::with(['revisiones.director', 'asistencia.docente'])->findOrFail($id);
        return view('justificaciones.show', compact('justificacion'));
    }
}
