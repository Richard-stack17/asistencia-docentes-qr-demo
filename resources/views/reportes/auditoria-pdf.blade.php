<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Auditorías — Reporte</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 10px; color: #1e293b; }
        .header { background-color: #0f172a; background: linear-gradient(135deg, #0f172a, #1e3a5f); color: #fff; padding: 20px 30px; margin-bottom: 20px; }
        .header h1 { font-size: 20px; font-weight: bold; }
        .header p  { font-size: 11px; opacity: 0.8; margin-top: 4px; }
        .meta { display: flex; justify-content: space-between; font-size: 10px; margin-top: 8px; opacity: 0.7; }
        .body { padding: 0 30px 30px; }
        table { width: 100%; border-collapse: collapse; }
        thead tr { background: #1e3a5f; color: #fff; }
        thead th { padding: 9px 6px; text-align: left; font-size: 9px; text-transform: uppercase; }
        tbody tr:nth-child(even) { background: #f8fafc; }
        tbody td { padding: 7px 6px; border-bottom: 1px solid #e2e8f0; font-size: 9px; }
        .badge { display: inline-block; padding: 2px 7px; border-radius: 99px; font-size: 9px; font-weight: bold; }
        .crear       { background: #dcfce7; color: #166534; }
        .actualizar  { background: #fef9c3; color: #854d0e; }
        .editar      { background: #dbeafe; color: #1e40af; }
        .eliminar    { background: #fee2e2; color: #991b1b; }
        .footer { text-align: center; font-size: 9px; color: #94a3b8; margin-top: 20px; border-top: 1px solid #e2e8f0; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        @php
            $logoPdf = 'data:image/svg+xml;base64,' . base64_encode(file_get_contents(public_path('images/logo-brand.svg')));
        @endphp
        <img src="{{ $logoPdf }}" alt="Logo" style="width: 34px; height: 34px; float: left; margin-right: 12px;">
        <h1>Reporte — Auditorías del Sistema</h1>
        <p>{{ config('app.institution_name') }} — Sistema de Asistencia QR</p>
        <div class="meta">
            <span>Generado: {{ now()->format('d/m/Y H:i') }}</span>
            <span>Total: {{ $auditorias->count() }} registros</span>
        </div>
    </div>

    <div class="body">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Fecha / Hora</th>
                    <th>Usuario</th>
                    <th>Tabla Afectada</th>
                    <th>Acción</th>
                    <th>Registro ID</th>
                    <th>IP</th>
                </tr>
            </thead>
            <tbody>
                @forelse($auditorias as $i => $a)
                @php
                    $accionClass = match($a->accion) {
                        'CREAR'      => 'crear',
                        'ACTUALIZAR' => 'actualizar',
                        'EDITAR'     => 'editar',
                        'ELIMINAR'   => 'eliminar',
                        default      => '',
                    };
                @endphp
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($a->created_at)->format('d/m/Y H:i') }}</td>
                    <td>{{ $a->usuario->nombre ?? 'Sistema' }}</td>
                    <td>{{ $a->tabla_afectada }}</td>
                    <td><span class="badge {{ $accionClass }}">{{ $a->accion }}</span></td>
                    <td>#{{ $a->registro_id }}</td>
                    <td>{{ $a->ip_address ?? '—' }}</td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center; padding:20px; color:#94a3b8;">Sin registros.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="footer">Sistema de Asistencia Escolar QR — {{ config('app.institution_name') }}</div>
    </div>
</body>
</html>
