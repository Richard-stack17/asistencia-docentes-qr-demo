<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Asistencia - {{ $docente->nombres }} {{ $docente->apellidos }}</title>
    <style>
        @page { margin: 22px 28px 36px; }
        * { box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', 'Helvetica', 'Arial', sans-serif; color: #1e293b; line-height: 1.45; margin: 0; font-size: 11px; }

        .header {
            background-color: #0f172a;
            color: #ffffff;
            padding: 18px 22px;
            border-radius: 8px;
            margin-bottom: 18px;
            page-break-inside: avoid;
        }
        .header table { width: 100%; border-collapse: collapse; }
        .header h1 { margin: 0; color: #ffffff; font-size: 17px; letter-spacing: 0.4px; }
        .header p { margin: 3px 0 0; color: #cbd5e1; font-size: 10px; }
        .header-accent { color: #fb923c; font-weight: bold; }

        .section { margin-bottom: 18px; page-break-inside: avoid; }
        .section-title {
            font-size: 12px;
            font-weight: bold;
            color: #0f172a;
            border-left: 4px solid #f97316;
            padding-left: 8px;
            margin: 0 0 10px;
            page-break-after: avoid;
        }

        .profile-box {
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
            border-radius: 8px;
            padding: 12px 14px;
        }
        .profile-table { width: 100%; border-collapse: collapse; }
        .avatar-initials {
            width: 44px;
            height: 44px;
            border-radius: 22px;
            background-color: #0f172a;
            color: #f97316;
            font-weight: bold;
            font-size: 15px;
            text-align: center;
            line-height: 44px;
        }
        .profile-name { font-size: 14px; font-weight: bold; color: #0f172a; margin: 0; }
        .profile-meta { font-size: 10px; color: #64748b; margin: 2px 0 0; }

        /* Symmetric 4-column KPI row (25% each) */
        .kpi-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 8px 0;
            margin: 0 -8px;
            page-break-inside: avoid;
        }
        .kpi-cell {
            width: 25%;
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-top: 3px solid #0f172a;
            border-radius: 8px;
            padding: 12px 8px;
            text-align: center;
            vertical-align: top;
        }
        .kpi-cell.asist { border-top-color: #10b981; }
        .kpi-cell.punt  { border-top-color: #f97316; }
        .kpi-cell.tard  { border-top-color: #64748b; }
        .kpi-cell.aus   { border-top-color: #0f172a; }
        .kpi-label { font-size: 9px; font-weight: bold; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px; }
        .kpi-value { font-size: 19px; font-weight: bold; color: #0f172a; }
        .kpi-sub   { font-size: 8px; color: #94a3b8; margin-top: 2px; }

        .data-table { width: 100%; border-collapse: collapse; font-size: 10px; }
        .data-table thead { display: table-header-group; }
        .data-table tr { page-break-inside: avoid; }
        .data-table th {
            background-color: #0f172a;
            color: #ffffff;
            padding: 8px;
            text-align: left;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .data-table td {
            padding: 7px 8px;
            border-bottom: 1px solid #e2e8f0;
        }
        .data-table tbody tr:nth-child(even) td { background-color: #f8fafc; }

        .status-puntual     { color: #059669; font-weight: bold; }
        .status-tardanza    { color: #ea580c; font-weight: bold; }
        .status-falta       { color: #475569; font-weight: bold; }
        .status-justificado { color: #0f172a; font-weight: bold; }

        .footer {
            position: fixed;
            bottom: -24px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 8.5px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 6px;
        }
    </style>
</head>
<body>

    @php
        $logoPdf = 'data:image/svg+xml;base64,' . base64_encode(file_get_contents(public_path('images/logo-brand.svg')));
        $periodoTxt = str_pad((string) $mes, 2, '0', STR_PAD_LEFT) . '/' . $year;
    @endphp

    <div class="header">
        <table>
            <tr>
                <td style="width: 48px; vertical-align: middle;">
                    <img src="{{ $logoPdf }}" alt="Logo" style="width: 38px; height: 38px;">
                </td>
                <td style="vertical-align: middle;">
                    <h1>Reporte Individual de Asistencia Docente</h1>
                    <p><span class="header-accent">{{ config('app.institution_name') }}</span> · Control de Asistencia QR · Período {{ $periodoTxt }}</p>
                </td>
                <td style="text-align: right; vertical-align: middle; width: 120px;">
                    <p style="margin:0; font-size:9px; color:#94a3b8;">Generado</p>
                    <p style="margin:2px 0 0; font-size:10px; color:#ffffff; font-weight:bold;">{{ now()->format('d/m/Y H:i') }}</p>
                </td>
            </tr>
        </table>
    </div>

    {{-- Perfil institucional (iniciales limpias en DomPDF) --}}
    <div class="section">
        <div class="profile-box">
            <table class="profile-table">
                <tr>
                    <td style="width: 56px; vertical-align: middle;">
                        <div class="avatar-initials">{{ $docente->iniciales }}</div>
                    </td>
                    <td style="vertical-align: middle;">
                        <p class="profile-name">{{ $docente->nombres }} {{ $docente->apellidos }}</p>
                        <p class="profile-meta">
                            DNI: <strong>{{ $docente->dni }}</strong> &nbsp;|&nbsp;
                            Cargo: <strong>{{ ucfirst($docente->cargo) }}</strong> &nbsp;|&nbsp;
                            Especialidad: <strong>{{ $docente->especialidad ?? 'General' }}</strong>
                        </p>
                    </td>
                    <td style="text-align: right; vertical-align: middle; width: 140px;">
                        <p class="profile-meta">Horario asignado</p>
                        <p style="margin:2px 0 0; font-size:11px; font-weight:bold; color:#0f172a;">
                            {{ $docente->horario_entrada }} – {{ $docente->horario_salida }}
                        </p>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    {{-- 4 Tarjetas KPI en UNA sola fila simétrica (table 4 columnas × 25%) --}}
    <div class="section">
        <h2 class="section-title">Indicadores del Período ({{ $periodoTxt }})</h2>
        <table class="kpi-table">
            <tr>
                <td class="kpi-cell asist">
                    <div class="kpi-label">Asistencia</div>
                    <div class="kpi-value">{{ number_format($kpis['asistencia'], 1) }}%</div>
                    <div class="kpi-sub">Efectiva</div>
                </td>
                <td class="kpi-cell punt">
                    <div class="kpi-label">Puntualidad</div>
                    <div class="kpi-value">{{ number_format($kpis['puntualidad'], 1) }}%</div>
                    <div class="kpi-sub">En tolerancia</div>
                </td>
                <td class="kpi-cell tard">
                    <div class="kpi-label">Tardanza</div>
                    <div class="kpi-value">{{ number_format($kpis['tardanza'], 1) }}%</div>
                    <div class="kpi-sub">Fuera de hora</div>
                </td>
                <td class="kpi-cell aus">
                    <div class="kpi-label">Ausentismo</div>
                    <div class="kpi-value">{{ number_format($kpis['ausentismo'], 1) }}%</div>
                    <div class="kpi-sub">Inasistencias</div>
                </td>
            </tr>
        </table>
    </div>

    {{-- Comparativo Pre vs Post --}}
    <div class="section">
        <h2 class="section-title">Análisis Comparativo (Impacto del Sistema QR)</h2>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 34%;">Indicador</th>
                    <th style="width: 22%; text-align: center;">Pre-Test (Manual)</th>
                    <th style="width: 22%; text-align: center;">Post-Test (QR)</th>
                    <th style="width: 22%; text-align: center;">Variación</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $diffAsist = $kpisPostTest['asistencia'] - $kpisPreTest['asistencia'];
                    $diffPunt  = $kpisPostTest['puntualidad'] - $kpisPreTest['puntualidad'];
                    $diffTard  = $kpisPostTest['tardanza'] - $kpisPreTest['tardanza'];
                    $diffAus   = $kpisPostTest['ausentismo'] - $kpisPreTest['ausentismo'];
                @endphp
                <tr>
                    <td><strong>Asistencia Efectiva</strong></td>
                    <td style="text-align: center;">{{ number_format($kpisPreTest['asistencia'], 1) }}%</td>
                    <td style="text-align: center;">{{ number_format($kpisPostTest['asistencia'], 1) }}%</td>
                    <td style="text-align: center; font-weight: bold; color: {{ $diffAsist >= 0 ? '#059669' : '#ea580c' }};">{{ $diffAsist >= 0 ? '+' : '' }}{{ number_format($diffAsist, 1) }}%</td>
                </tr>
                <tr>
                    <td><strong>Puntualidad</strong></td>
                    <td style="text-align: center;">{{ number_format($kpisPreTest['puntualidad'], 1) }}%</td>
                    <td style="text-align: center;">{{ number_format($kpisPostTest['puntualidad'], 1) }}%</td>
                    <td style="text-align: center; font-weight: bold; color: {{ $diffPunt >= 0 ? '#059669' : '#ea580c' }};">{{ $diffPunt >= 0 ? '+' : '' }}{{ number_format($diffPunt, 1) }}%</td>
                </tr>
                <tr>
                    <td><strong>Tardanza</strong></td>
                    <td style="text-align: center;">{{ number_format($kpisPreTest['tardanza'], 1) }}%</td>
                    <td style="text-align: center;">{{ number_format($kpisPostTest['tardanza'], 1) }}%</td>
                    <td style="text-align: center; font-weight: bold; color: {{ $diffTard <= 0 ? '#059669' : '#ea580c' }};">{{ $diffTard >= 0 ? '+' : '' }}{{ number_format($diffTard, 1) }}%</td>
                </tr>
                <tr>
                    <td><strong>Ausentismo</strong></td>
                    <td style="text-align: center;">{{ number_format($kpisPreTest['ausentismo'], 1) }}%</td>
                    <td style="text-align: center;">{{ number_format($kpisPostTest['ausentismo'], 1) }}%</td>
                    <td style="text-align: center; font-weight: bold; color: {{ $diffAus <= 0 ? '#059669' : '#ea580c' }};">{{ $diffAus >= 0 ? '+' : '' }}{{ number_format($diffAus, 1) }}%</td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- Historial detallado --}}
    <div style="margin-top: 10px;">
        <h2 class="section-title">Historial de Marcaciones Detallado</h2>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 24%;">Fecha</th>
                    <th style="width: 24%;">Hora de Escaneo</th>
                    <th style="width: 22%;">Estado</th>
                    <th style="width: 30%;">Referencia</th>
                </tr>
            </thead>
            <tbody>
                @forelse($historial as $h)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($h->fecha)->format('d/m/Y') }}</td>
                    <td>{{ $h->hora_escaneo ? \Carbon\Carbon::parse($h->hora_escaneo)->format('h:i A') : '—' }}</td>
                    <td class="status-{{ strtolower($h->estado_asist) }}">
                        {{ strtoupper($h->estado_asist) }}
                    </td>
                    <td>{{ $h->duplicado ? 'Escaneo duplicado' : 'Registro válido' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align:center; padding:16px; color:#94a3b8;">Sin marcaciones registradas para este período.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="footer">
        {{ config('app.institution_name') }} · Reporte generado automáticamente el {{ now()->format('d/m/Y H:i') }} · Usuario: {{ session('nombre_usuario', 'Director') }}
    </div>

</body>
</html>
