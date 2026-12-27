<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Métricas por Personal Educativo — Reporte</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 11px; color: #1e293b; background: #fff; }
        .header { background-color: #0f172a; background: linear-gradient(135deg, #0f172a, #1e3a5f); color: #fff; padding: 20px 30px; margin-bottom: 20px; }
        .header h1 { font-size: 20px; font-weight: bold; letter-spacing: 1px; }
        .header p  { font-size: 11px; opacity: 0.8; margin-top: 4px; }
        .meta { display: flex; justify-content: space-between; font-size: 10px; margin-top: 8px; opacity: 0.7; }
        .body { padding: 0 30px 30px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        thead tr { background: #1e3a5f; color: #fff; }
        thead th { padding: 10px 8px; text-align: left; font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px; }
        tbody tr:nth-child(even) { background: #f8fafc; }
        tbody tr:hover { background: #eff6ff; }
        tbody td { padding: 8px 8px; border-bottom: 1px solid #e2e8f0; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 99px; font-size: 9px; font-weight: bold; }
        .badge-docente  { background: #dbeafe; color: #1e40af; }
        .badge-auxiliar { background: #ede9fe; color: #6d28d9; }
        .footer { text-align: center; font-size: 9px; color: #94a3b8; margin-top: 20px; border-top: 1px solid #e2e8f0; padding-top: 10px; }
        .summary-box { background: #f0f9ff; border-left: 4px solid #0284c7; padding: 10px 15px; margin-bottom: 15px; border-radius: 4px; }
        .summary-box p { font-size: 11px; color: #0c4a6e; }
        .metric-cell { text-align: right; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        @php
            $logoPdf = 'data:image/svg+xml;base64,' . base64_encode(file_get_contents(public_path('images/logo-brand.svg')));
        @endphp
        <img src="{{ $logoPdf }}" alt="Logo" style="width: 34px; height: 34px; float: left; margin-right: 12px;">
        <h1>Reporte — Métricas por Personal Educativo</h1>
        <p>{{ config('app.institution_name') }} — Sistema de Asistencia QR</p>
        <div class="meta">
            <span>Generado: {{ now()->format('d/m/Y H:i') }}</span>
            <span>Período/Fecha: {{ $fecha ?? ($mes . '/' . $year) }}</span>
            <span>Total de registros: {{ $docentesConMetricas->count() }}</span>
        </div>
    </div>

    <div class="body">
        <div class="summary-box">
            <p>Listado de desempeño de indicadores (Asistencia, Puntualidad, Tardanza, Ausentismo) correspondiente al período seleccionado.</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>DNI</th>
                    <th>Personal Educativo</th>
                    <th>Cargo</th>
                    <th>Especialidad</th>
                    <th style="text-align: right;">Asistencia</th>
                    <th style="text-align: right;">Puntualidad</th>
                    <th style="text-align: right;">Tardanza</th>
                    <th style="text-align: right;">Ausentismo</th>
                </tr>
            </thead>
            <tbody>
                @forelse($docentesConMetricas as $i => $d)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><strong>{{ $d->dni }}</strong></td>
                    <td>{{ $d->apellidos }}, {{ $d->nombres }}</td>
                    <td>
                        <span class="badge {{ $d->cargo === 'docente' ? 'badge-docente' : 'badge-auxiliar' }}">
                            {{ ucfirst($d->cargo) }}
                        </span>
                    </td>
                    <td>{{ $d->especialidad ?? '—' }}</td>
                    <td class="metric-cell" style="color: {{ $d->pct_asistencia >= 90 ? '#166534' : '#1e293b' }}">{{ $d->pct_asistencia }}%</td>
                    <td class="metric-cell" style="color: {{ $d->pct_puntualidad >= 90 ? '#166534' : '#1e293b' }}">{{ $d->pct_puntualidad }}%</td>
                    <td class="metric-cell" style="color: {{ $d->pct_tardanza > 15 ? '#991b1b' : '#1e293b' }}">{{ $d->pct_tardanza }}%</td>
                    <td class="metric-cell" style="color: {{ $d->pct_ausentismo > 5 ? '#991b1b' : '#1e293b' }}">{{ $d->pct_ausentismo }}%</td>
                </tr>
                @empty
                <tr><td colspan="9" style="text-align:center; padding:20px; color:#94a3b8;">Sin registros para el filtro aplicado.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="footer">
            Sistema de Asistencia Escolar QR — {{ config('app.institution_name') }} &bull; Reporte generado automáticamente
        </div>
    </div>
</body>
</html>
