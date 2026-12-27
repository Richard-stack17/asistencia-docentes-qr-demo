<?php

namespace App\Http\Controllers;

use App\Models\Auditoria;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AuditoriaController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'tabla' => 'nullable|string|max:255',
            'accion' => 'nullable|in:CREAR,ACTUALIZAR,EDITAR,ELIMINAR',
            'fecha' => 'nullable|date',
            'search' => 'nullable|string|max:255',
        ]);

        $query = Auditoria::with('usuario')->orderBy('created_at', 'desc');

        if ($request->filled('tabla')) {
            $query->where('tabla_afectada', 'ILIKE', '%' . $request->tabla . '%');
        }

        if ($request->filled('accion')) {
            $query->where('accion', $request->accion);
        }

        if ($request->filled('fecha')) {
            $query->whereDate('created_at', $request->fecha);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('usuario', function ($q) use ($search) {
                $q->where('nombre', 'ILIKE', "%{$search}%");
            });
        }

        $perPage = $request->get('per_page', 10);
        $auditorias = $query->paginate($perPage)->withQueryString();

        return view('auditorias.index', compact('auditorias'));
    }

    public function show($id)
    {
        $auditoria = Auditoria::with('usuario')->findOrFail($id);
        return view('auditorias.show', compact('auditoria'));
    }

    public function exportarPDF(Request $request)
    {
        $query = Auditoria::with('usuario')->orderBy('created_at', 'desc');

        if ($request->filled('tabla')) {
            $query->where('tabla_afectada', 'ILIKE', '%' . $request->tabla . '%');
        }
        if ($request->filled('accion')) {
            $query->where('accion', $request->accion);
        }
        if ($request->filled('fecha')) {
            $query->whereDate('created_at', $request->fecha);
        }

        $auditorias = $query->get();

        $pdf = Pdf::loadView('reportes.auditoria-pdf', compact('auditorias'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('auditorias_' . now()->format('Ymd') . '.pdf');
    }
}
