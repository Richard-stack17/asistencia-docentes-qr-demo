<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ficha del Personal Educativo</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            text-align: center;
            margin: 0;
            padding: 20px;
        }
        .card {
            border: 2px solid #0f172a;
            border-top: 6px solid #f97316;
            padding: 25px;
            border-radius: 10px;
            width: 80%;
            margin: auto;
            page-break-inside: avoid;
        }
        .qr {
            width: 180px;
            margin-top: 15px;
        }
        h2 {
            color: #0f172a;
            margin-bottom: 15px;
            page-break-after: avoid;
        }
        p {
            font-size: 14px;
            margin: 2px 0;
        }
        .cargo-badge {
            display: inline-block;
            background-color: #EBF4FF;
            color: #2563EB;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-top: 5px;
        }
    </style>
</head>
<body>

<div class="card">
    @php
        $logoPdf = 'data:image/svg+xml;base64,' . base64_encode(file_get_contents(public_path('images/logo-brand-dark.svg')));
    @endphp
    <div style="margin-bottom: 10px;">
        <img src="{{ $logoPdf }}" alt="{{ config('app.institution_name') }}" style="width: 46px; height: 46px;">
    </div>
    <h2>Personal Educativo Registrado</h2>

    {{-- DATOS --}}
    <p><strong>{{ $docente->nombres }} {{ $docente->apellidos }}</strong></p>
    <p>DNI: {{ $docente->dni }}</p>
    <p>
        <span class="cargo-badge">{{ ucfirst($docente->cargo) }}</span>
    </p>
    <p>Especialidad: {{ $docente->especialidad ?? '—' }}</p>
    <p>Horario: {{ $docente->horario_entrada }} - {{ $docente->horario_salida }}</p>

    {{-- QR Base64 (in-memory, no filesystem dependency) --}}
    @php
        $qrSrc = $qrDataUri ?? $docente->codigo_qr_base64;
    @endphp
    @if($qrSrc)
        <img src="{{ $qrSrc }}" alt="Código QR de {{ $docente->nombre_completo }}" class="qr">
    @endif
    <p style="font-size: 10px; color: #64748b; margin-top: 8px;">{{ config('app.institution_name') }} — Token: {{ $docente->codigo_qr }}</p>

</div>

</body>
</html>
