<?php

namespace App\Http\Controllers;

use App\Models\Distrito;
use App\Models\Docente;
use App\Models\Rol;
use App\Models\Usuario;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocenteController extends Controller
{
    public function index(Request $request)
    {
        $estado = $request->estado;
        $cargo = $request->cargo;
        $search = $request->search;

        $cargos = ['docente', 'auxiliar'];

        $docentes = Docente::query();

        if ($estado) {
            $docentes->where('estado', $estado);
        }

        if ($cargo) {
            $docentes->where('cargo', $cargo);
        }

        if ($search) {
            $docentes->where(function ($q) use ($search) {
                $q->where('nombres', 'ILIKE', "%{$search}%")
                    ->orWhere('apellidos', 'ILIKE', "%{$search}%")
                    ->orWhere('dni', 'ILIKE', "%{$search}%")
                    ->orWhere('especialidad', 'ILIKE', "%{$search}%");
            });
        }

        $perPage = $request->get('per_page', 10);
        $docentes = $docentes->orderBy('apellidos')->paginate($perPage)->withQueryString();

        return view('docentes.index', compact('docentes', 'estado', 'cargos'));
    }

    public function create()
    {
        $distritos = Distrito::orderBy('nombre_distrito')->get();
        return view('docentes.create', compact('distritos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'dni' => 'required|unique:docentes,dni|max:8',
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'genero' => 'required|in:Masculino,Femenino',
            'cargo' => 'required|in:docente,auxiliar',
            'especialidad' => 'nullable|string|max:100',
            'horario_entrada' => 'required',
            'horario_salida' => 'required',
            'telefono' => 'required|max:20',
            'direccion' => 'required|string|max:255',
            'id_distrito' => 'required|integer|exists:distritos,id_distrito',
            'fecha_ingreso_laboral' => 'nullable|date',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        DB::beginTransaction();
        try {
            // Store only the unique QR payload token; PNG/SVG images are generated dynamically in base64.
            $uuid = Str::uuid()->toString();

            $fotoPath = null;
            if ($request->hasFile('foto') && !config('app.demo_mode')) {
                $fotoPath = $request->file('foto')->store('docentes', 'public');
            }

            $docente = Docente::create([
                'dni' => $request->dni,
                'nombres' => $request->nombres,
                'apellidos' => $request->apellidos,
                'genero' => $request->genero,
                'cargo' => $request->cargo,
                'especialidad' => $request->especialidad,
                'horario_entrada' => $request->horario_entrada,
                'horario_salida' => $request->horario_salida,
                'telefono' => $request->telefono,
                'direccion' => $request->direccion,
                'id_distrito' => $request->id_distrito,
                'fecha_ingreso_laboral' => $request->fecha_ingreso_laboral,
                'estado' => 'Activo',
                'codigo_qr' => $uuid,
                'foto' => $fotoPath,
                'fecha_registro' => Carbon::now(),
            ]);

            $nombreCompleto = trim($request->nombres . ' ' . $request->apellidos);
            $domain = config('app.demo_email_domain', 'demo-educativa.edu.pe');
            $correo = $request->dni . '@' . $domain;
            $roleName = $request->cargo === 'auxiliar' ? 'auxiliar' : 'docente';
            $rolId = Rol::whereRaw('LOWER(nombre_rol) = ?', [$roleName])->value('id_rol')
                ?? ($request->cargo === 'auxiliar' ? 2 : 5);

            $defaultPassword = (string) config('app.demo_default_password', '');
            $passwordToHash = $defaultPassword !== '' ? $defaultPassword : Str::random(24);

            Usuario::create([
                'nombre' => $nombreCompleto,
                'correo' => $correo,
                'contrasenia_hash' => Hash::make($passwordToHash),
                'id_rol' => $rolId,
                'activo' => true,
                'fecha_registro' => now(),
            ]);

            DB::commit();

            return redirect()->route('docentes.exito', $docente->id_docente);
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show($id)
    {
        $docente = Docente::with('distrito')->findOrFail($id);
        return view('docentes.show', compact('docente'));
    }

    public function edit($id)
    {
        $docente = Docente::findOrFail($id);
        $distritos = Distrito::orderBy('nombre_distrito')->get();
        return view('docentes.edit', compact('docente', 'distritos'));
    }

    public function update(Request $request, $id)
    {
        $docente = Docente::findOrFail($id);

        $request->validate([
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'cargo' => 'required|in:docente,auxiliar',
            'especialidad' => 'nullable|string|max:100',
            'horario_entrada' => 'required',
            'horario_salida' => 'required',
            'telefono' => 'required|max:20',
            'direccion' => 'required|string|max:255',
            'estado' => 'required|in:Activo,Inactivo',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('foto') && !config('app.demo_mode')) {
            if ($docente->foto && Storage::disk('public')->exists($docente->foto)) {
                Storage::disk('public')->delete($docente->foto);
            }
            $docente->foto = $request->file('foto')->store('docentes', 'public');
        }

        $docente->update([
            'nombres' => $request->nombres,
            'apellidos' => $request->apellidos,
            'cargo' => $request->cargo,
            'especialidad' => $request->especialidad,
            'horario_entrada' => $request->horario_entrada,
            'horario_salida' => $request->horario_salida,
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
            'estado' => $request->estado,
        ]);

        return redirect()
            ->route('docentes.index')
            ->with('success', 'Personal educativo actualizado correctamente');
    }

    public function destroy($id)
    {
        $docente = Docente::findOrFail($id);
        $docente->estado = 'Inactivo';
        $docente->save();

        return redirect()->route('docentes.index')
            ->with('success', 'El personal fue marcado como INACTIVO');
    }

    public function exito($id)
    {
        $docente = Docente::findOrFail($id);
        return view('docentes.exito', compact('docente'));
    }

    public function generarPDF($id)
    {
        $docente = Docente::findOrFail($id);
        $qrDataUri = $docente->codigo_qr_base64;

        $pdf = Pdf::loadView('docentes.pdf-docente', compact('docente', 'qrDataUri'));
        return $pdf->download('docente_' . $docente->dni . '.pdf');
    }

    public function exportarPDF(Request $request)
    {
        $estado = $request->estado;
        $cargo = $request->cargo;
        $search = $request->search;

        $query = Docente::query();
        if ($estado) {
            $query->where('estado', $estado);
        }
        if ($cargo) {
            $query->where('cargo', $cargo);
        }
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nombres', 'ILIKE', "%{$search}%")
                    ->orWhere('apellidos', 'ILIKE', "%{$search}%")
                    ->orWhere('dni', 'ILIKE', "%{$search}%");
            });
        }
        $docentes = $query->orderBy('apellidos')->get();

        $pdf = Pdf::loadView('exports.docentes-pdf', compact('docentes'))
            ->setPaper('a4', 'landscape');
        return $pdf->download('personal_educativo_' . now()->format('Ymd') . '.pdf');
    }
}
