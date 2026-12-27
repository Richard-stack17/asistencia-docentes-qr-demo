<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ficha Técnica — {{ $indicador['nombre'] ?? 'Indicador' }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        corporate: {
                            main: '#001E7A',
                            dark: '#00145A',
                            success: '#16A34A',
                            warning: '#FACC15',
                            danger: '#DC2626',
                            bg: '#F5F7FA',
                            border: '#D1D5DB'
                        }
                    },
                    fontFamily: {
                        sans: ['Arial', 'Helvetica', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            background-color: #F5F7FA;
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #001E7A;
            padding: 6px 10px;
            text-align: left;
            vertical-align: middle;
        }

        .th-bg {
            background-color: #F5F7FA;
            font-weight: bold;
            width: 18%;
        }

        .section-title {
            background-color: #001E7A;
            color: white;
            font-weight: bold;
            text-transform: uppercase;
            text-align: center;
            padding: 6px;
            margin-top: 15px;
            margin-bottom: 0;
            border: 1px solid #001E7A;
        }

        .header-table th,
        .header-table td {
            border: 1px solid #001E7A;
        }

        @media print {
            body {
                background: white !important;
            }

            body * {
                visibility: hidden;
            }

            #ficha-tecnica-wrapper, #ficha-tecnica-wrapper * {
                visibility: visible;
            }

            #ficha-tecnica-wrapper {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                margin: 0;
                padding: 0;
                border: none;
                box-shadow: none;
            }

            .no-print, .no-print * {
                display: none !important;
                visibility: hidden !important;
            }

            * {
                -webkit-print-color-adjust: exact !important;
                color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>

<body class="p-4 md:p-8">

    @php
        $isBadMetric = in_array($indicador['kpi_key'] ?? 'asistencia', ['ausentismo', 'tardanza']);

        if (!$isBadMetric) {
            $cumplimiento = $indicador['meta'] > 0 ? ($valorPostTest / $indicador['meta']) * 100 : 0;
            if ($cumplimiento >= 100)
                $cumplimientoText = "Meta Superada";
            else
                $cumplimientoText = number_format(min($cumplimiento, 100), 1) . "% de cumplimiento";
            $gaugeColor = $cumplimiento >= 90 ? '#16A34A' : ($cumplimiento >= 70 ? '#FACC15' : '#DC2626');
        } else {
            if ($valorPostTest <= $indicador['meta']) {
                $cumplimiento = 100;
                $cumplimientoText = "Óptimo ✓";
                $gaugeColor = '#16A34A';
            } else {
                $cumplimiento = ($indicador['meta'] / max($valorPostTest, 0.01)) * 100;
                $cumplimientoText = number_format($cumplimiento, 1) . "% de cumplimiento";
                $gaugeColor = $cumplimiento >= 90 ? '#16A34A' : ($cumplimiento >= 70 ? '#FACC15' : '#DC2626');
            }
        }
        $gaugeValue = min($cumplimiento, 100);

        $mejora = $valorPreTest > 0 ? (($valorPostTest - $valorPreTest) / $valorPreTest) * 100 : 0;

        $mejoresCount = 0;
        $intermediosCount = 0;
        $criticosCount = 0;
        $keyToUse = $indicador['pct_key'] ?? 'pct_asistencia';

        foreach ($docentesConMetricas as $d) {
            $val = $d->$keyToUse ?? 0;
            if ($isHighGood) {
                if ($val >= 90)
                    $mejoresCount++;
                elseif ($val >= 70)
                    $intermediosCount++;
                else
                    $criticosCount++;
            } else {
                if ($val <= 5)
                    $mejoresCount++;
                elseif ($val <= 15)
                    $intermediosCount++;
                else
                    $criticosCount++;
            }
        }

        // Variables de impacto y color (usadas desde la sección 3 en adelante)
        $preColor = '#94a3b8';
        if (!$isBadMetric) {
            $postColor = $valorPostTest >= $valorPreTest ? '#16A34A' : '#DC2626';
            $impactColor = $diferencia >= 0 ? '#16A34A' : '#DC2626';
            $impactLabel = $diferencia >= 0 ? 'Mejora' : 'Retroceso';
            $impactVerb = $diferencia >= 0 ? 'aumentó' : 'disminuyó';
        } else {
            $postColor = $valorPostTest <= $valorPreTest ? '#16A34A' : '#DC2626';
            $impactColor = $diferencia <= 0 ? '#16A34A' : '#DC2626';
            $impactLabel = $diferencia <= 0 ? 'Reducción' : 'Incremento';
            $impactVerb = $diferencia <= 0 ? 'se redujo' : 'se incrementó';
        }

        $absDiff = abs($diferencia);
        $mejoraAbs = abs($mejora);

        if ($absDiff >= 10) {
            $nivelImpacto = 'Alto';
            $nivelColor = '#16A34A';
            $nivelBg = '#f0fdf4';
        } elseif ($absDiff >= 5) {
            $nivelImpacto = 'Moderado';
            $nivelColor = '#d97706';
            $nivelBg = '#fffbeb';
        } else {
            $nivelImpacto = 'Bajo';
            $nivelColor = '#64748b';
            $nivelBg = '#f8fafc';
        }

        $impactDonutVal = min($absDiff, 100);
    @endphp

    <div id="ficha-tecnica-wrapper" class="ficha-wrapper max-w-[1000px] mx-auto bg-white p-6 shadow-sm border border-slate-300 relative">
        @if(!request('iframe'))
            <div class="no-print mb-4 absolute -top-10 left-0">
                <a href="javascript:history.back()" class="flex items-center gap-2 text-corporate-main hover:text-corporate-dark transition text-sm font-bold">
                    ← Volver al Dashboard
                </a>
            </div>
        @endif

        <!-- 1. ENCABEZADO -->
        <table class="header-table mb-2">
            <tr>
                <td width="20%" class="text-center p-2">
                    <img src="{{ asset('images/logo-brand-dark.svg') }}" alt="{{ config('app.institution_name') }}" class="h-12 w-12 mx-auto">
                </td>
                <td width="55%" class="text-center bg-white p-2">
                    <h1 class="text-corporate-main font-bold text-2xl uppercase tracking-wide m-0">Ficha Técnica de
                        Indicador</h1>
                    <h2 class="text-lg font-bold mt-1 text-slate-800">{{ $indicador['nombre'] }}</h2>
                </td>
                <td width="25%" class="p-0 align-top">
                    <table class="w-full h-full border-0">
                        <tr>
                            <td class="th-bg border-0 border-b border-corporate-main p-1 px-2 text-[11px]">Código</td>
                            <td class="border-0 border-b border-l border-corporate-main p-1 px-2 font-bold text-[11px]">
                                {{ $indicador['codigo'] }}
                            </td>
                        </tr>
                        <tr>
                            <td class="th-bg border-0 border-b border-corporate-main p-1 px-2 text-[11px]">Fecha</td>
                            <td class="border-0 border-b border-l border-corporate-main p-1 px-2 font-bold text-[11px]">
                                {{ now()->format('d/m/Y') }}
                            </td>
                        </tr>
                        <tr>
                            <td class="th-bg border-0 border-corporate-main p-1 px-2 text-[11px]">Responsable</td>
                            <td class="border-0 border-l border-corporate-main p-1 px-2 font-bold text-[11px]">
                                {{ $indicador['responsable'] }}
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <!-- 1. DEFINICIÓN DEL INDICADOR -->
        <div class="section-title">1. DEFINICIÓN DEL INDICADOR</div>
        <div class="flex flex-col lg:flex-row items-stretch border border-t-0 border-corporate-main">
            <!-- Tabla Izquierda -->
            <div class="w-full lg:w-[70%]">
                <table class="border-0 w-full h-full">
                    <tr>
                        <td class="th-bg border-t-0 border-l-0">Proceso</td>
                        <td class="border-t-0">Gestión Académica</td>
                        <td class="th-bg border-t-0">Tipo de Indicador</td>
                        <td class="border-t-0 border-r-0">{{ $indicador['tipo'] }}</td>
                    </tr>
                    <tr>
                        <td class="th-bg border-l-0">Indicador</td>
                        <td class="font-bold text-corporate-main">{{ $indicador['nombre'] }}</td>
                        <td class="th-bg">Unidad de Medida</td>
                        <td class="border-r-0">{{ $indicador['unidad'] }}</td>
                    </tr>
                    <tr>
                        <td class="th-bg border-l-0">Objetivo</td>
                        <td colspan="3" class="border-r-0">{{ $indicador['objetivo'] }}</td>
                    </tr>
                    <tr>
                        <td class="th-bg border-l-0">Fórmula</td>
                        <td colspan="3" class="font-bold text-corporate-main bg-slate-50 border-r-0">
                            {{ $indicador['formula'] }}
                        </td>
                    </tr>
                    <tr>
                        <td class="th-bg border-b-0 border-l-0">Línea Base</td>
                        <td class="font-bold border-b-0">{{ number_format($valorPreTest, 1) }}%</td>
                        <td class="th-bg border-b-0">Meta Esperada</td>
                        <td class="font-bold border-b-0 border-r-0">{{ number_format($indicador['meta'], 1) }}%</td>
                    </tr>
                </table>
            </div>

            <!-- Panel Derecho Meta -->
            <div class="w-full lg:w-[30%] border-l border-corporate-main p-0 flex flex-col bg-white">
                <div class="bg-corporate-main text-white text-center font-bold p-1 text-[11px] uppercase">
                    META DEL INDICADOR
                </div>
                <div class="flex-1 flex flex-col p-2 w-full justify-center">

                    <!-- Layout Horizontal Compacto -->
                    <div class="flex flex-col sm:flex-row items-center sm:items-stretch gap-4 flex-1">

                        <div class="w-full sm:w-[45%] flex flex-col justify-center items-center pt-2">
                            <!-- Gauge (Aumentado aprox 20%) -->
                            <div class="w-full relative mx-auto" style="max-width: 135px;">
                                <canvas id="gaugeSmall"></canvas>
                            </div>
                        </div>

                        <!-- Columna Derecha: Datos -->
                        <div class="w-full sm:w-[55%] flex flex-col justify-center text-[10px] pl-2">
                            <div class="flex justify-between items-center py-1 border-b border-slate-100">
                                <span class="text-slate-500 font-bold uppercase text-[9px]">L. Base</span>
                                <span
                                    class="font-bold text-slate-800 text-[10px]">{{ number_format($valorPreTest, 1) }}%</span>
                            </div>
                            <div class="flex justify-between items-center py-1 border-b border-slate-100">
                                <span class="text-slate-500 font-bold uppercase text-[9px]">Meta</span>
                                <span
                                    class="font-bold text-slate-800 text-[10px]">{{ number_format($indicador['meta'], 1) }}%</span>
                            </div>
                            <div class="flex justify-between items-center py-1 border-b border-slate-100">
                                <span class="text-corporate-main font-bold uppercase text-[9px]">Actual</span>
                                <span
                                    class="font-bold text-slate-800 text-[11px]">{{ number_format($valorPostTest, 1) }}%</span>
                            </div>
                            <div class="flex justify-between items-center pt-1.5">
                                <span class="text-slate-500 font-bold uppercase text-[9px]">Estado</span>
                                @php
                                    $estadoLabel = '';
                                    $estadoBorder = '';
                                    $estadoBg = '';
                                    $estadoText = '';
                                    if (!$isBadMetric) {
                                        if ($valorPostTest >= ($indicador['rango_optimo'][0] ?? 90)) {
                                            $estadoLabel = 'Óptimo';
                                            $estadoBorder = 'border-green-600';
                                            $estadoBg = 'bg-green-50';
                                            $estadoText = 'text-green-700';
                                        } elseif ($valorPostTest >= ($indicador['rango_tolerable'][0] ?? 75)) {
                                            $estadoLabel = 'Tolerable';
                                            $estadoBorder = 'border-yellow-500';
                                            $estadoBg = 'bg-yellow-50';
                                            $estadoText = 'text-yellow-700';
                                        } else {
                                            $estadoLabel = 'Deficiente';
                                            $estadoBorder = 'border-red-600';
                                            $estadoBg = 'bg-red-50';
                                            $estadoText = 'text-red-700';
                                        }
                                    } else {
                                        if ($valorPostTest <= $indicador['meta']) {
                                            $estadoLabel = 'Óptimo';
                                            $estadoBorder = 'border-green-600';
                                            $estadoBg = 'bg-green-50';
                                            $estadoText = 'text-green-700';
                                        } elseif ($valorPostTest <= ($indicador['rango_tolerable'][1] ?? 15)) {
                                            $estadoLabel = 'Tolerable';
                                            $estadoBorder = 'border-yellow-500';
                                            $estadoBg = 'bg-yellow-50';
                                            $estadoText = 'text-yellow-700';
                                        } else {
                                            $estadoLabel = 'Deficiente';
                                            $estadoBorder = 'border-red-600';
                                            $estadoBg = 'bg-red-50';
                                            $estadoText = 'text-red-700';
                                        }
                                    }
                                @endphp
                                <span
                                    class="font-bold uppercase text-[9px] px-1.5 py-0.5 rounded border {{ $estadoBorder }} {{ $estadoBg }} {{ $estadoText }}">{{ $estadoLabel }}</span>
                            </div>
                        </div>

                    </div>

                    <!-- Leyenda de rangos -->
                    <div
                        class="w-full mt-3 pt-2 text-[9px] flex flex-row justify-center gap-2 text-slate-600 font-bold border-t border-slate-100">
                        @if(!$isBadMetric)
                            <span class="flex items-center gap-0.5"><span
                                    class="text-corporate-success text-[14px] leading-none">&bull;</span> Óptimo &ge;
                                {{ round($indicador['rango_optimo'][0] ?? 90) }}%</span>
                            <span class="flex items-center gap-0.5"><span
                                    class="text-corporate-warning text-[14px] leading-none">&bull;</span> Tol.
                                {{ round($indicador['rango_tolerable'][0] ?? 75) }}% -
                                {{ round(($indicador['rango_optimo'][0] ?? 90) - 0.01) }}%</span>
                            <span class="flex items-center gap-0.5"><span
                                    class="text-corporate-danger text-[14px] leading-none">&bull;</span> Def. &lt;
                                {{ round($indicador['rango_tolerable'][0] ?? 75) }}%</span>
                        @else
                            <span class="flex items-center gap-0.5"><span
                                    class="text-corporate-success text-[14px] leading-none">&bull;</span> Óptimo &le;
                                {{ round($indicador['meta']) }}%</span>
                            <span class="flex items-center gap-0.5"><span
                                    class="text-corporate-warning text-[14px] leading-none">&bull;</span> Tol. &gt;
                                {{ round($indicador['meta']) }}% a
                                {{ round($indicador['rango_tolerable'][1] ?? 15) }}%</span>
                            <span class="flex items-center gap-0.5"><span
                                    class="text-corporate-danger text-[14px] leading-none">&bull;</span> Def. &gt;
                                {{ round($indicador['rango_tolerable'][1] ?? 15) }}%</span>
                        @endif
                    </div>

                    <!-- Barra inferior de Cumplimiento Integrada -->
                    <div class="w-full mt-1.5">
                        <div class="w-full text-center font-bold text-[10px]" style="color: {{ $gaugeColor }};">
                            {{ $cumplimientoText }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SEMAFORO RANGOS (dinámico y consistente con META DEL INDICADOR) -->
        <table class="w-full border-t-0 mt-1 text-center text-xs">
            <tr>
                <td class="th-bg w-[22%] font-bold">Rangos de evaluación</td>
                @if(!$isBadMetric)
                    <td class="bg-corporate-success text-white font-bold w-[26%]">
                        Óptimo &ge; {{ number_format($indicador['rango_optimo'][0] ?? 90, 0) }}%
                    </td>
                    <td class="bg-corporate-warning text-slate-800 font-bold w-[26%]">
                        Tolerable {{ number_format($indicador['rango_tolerable'][0] ?? 75, 0) }}% &ndash;
                        {{ number_format(($indicador['rango_optimo'][0] ?? 90) - 0.01, 0) }}%
                    </td>
                    <td class="bg-corporate-danger text-white font-bold w-[26%]">
                        Deficiente &lt; {{ number_format($indicador['rango_tolerable'][0] ?? 75, 0) }}%
                    </td>
                @else
                    <td class="bg-corporate-success text-white font-bold w-[26%]">
                        Óptimo &le; {{ number_format($indicador['rango_optimo'][1] ?? $indicador['meta'], 0) }}%
                    </td>
                    <td class="bg-corporate-warning text-slate-800 font-bold w-[26%]">
                        Tolerable &gt; {{ number_format($indicador['rango_optimo'][1] ?? $indicador['meta'], 0) }}% a
                        {{ number_format($indicador['rango_tolerable'][1] ?? 15, 0) }}%
                    </td>
                    <td class="bg-corporate-danger text-white font-bold w-[26%]">
                        Deficiente &gt; {{ number_format($indicador['rango_tolerable'][1] ?? 15, 0) }}%
                    </td>
                @endif
            </tr>
        </table>

        <!-- 2. SEGUIMIENTO AL INDICADOR -->
        <div class="section-title">2. SEGUIMIENTO AL INDICADOR</div>
        <div class="flex flex-col lg:flex-row items-stretch border border-t-0 border-corporate-main">
            <div class="w-full lg:w-[70%] p-0">
                <table class="w-full h-full border-0 text-center text-[11px]">
                    <thead>
                        <tr class="th-bg">
                            <th class="border-t-0 border-l-0 text-center">Período</th>
                            <th class="border-t-0 text-center">Valor</th>
                            <th class="border-t-0 text-center">Variación Absoluta</th>
                            <th class="border-t-0 text-center">Mejora %</th>
                            <th class="border-t-0 text-center border-r-0">Cumplimiento</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="border-l-0 font-bold">Pre-Test</td>
                            <td class="font-bold">{{ number_format($valorPreTest, 1) }}%</td>
                            <td>-</td>
                            <td>-</td>
                            <td class="border-r-0">-</td>
                        </tr>
                        <tr>
                            <td class="border-b-0 border-l-0 font-bold text-corporate-main">Post-Test</td>
                            <td class="border-b-0 font-bold text-corporate-main">{{ number_format($valorPostTest, 1) }}%
                            </td>
                            <td
                                class="border-b-0 font-bold {{ $diferencia >= 0 ? 'text-corporate-success' : 'text-corporate-danger' }}">
                                {{ $diferencia >= 0 ? '+' : '' }}{{ number_format($diferencia, 1) }}
                            </td>
                            <td
                                class="border-b-0 font-bold {{ $mejora >= 0 ? 'text-corporate-success' : 'text-corporate-danger' }}">
                                {{ $mejora >= 0 ? '+' : '' }}{{ number_format($mejora, 1) }}%
                            </td>
                            @php
                                $colorCell = $cumplimiento >= 90 ? 'bg-corporate-success text-white' : ($cumplimiento >= 70 ? 'bg-corporate-warning text-slate-800' : 'bg-corporate-danger text-white');
                            @endphp
                            <td class="border-b-0 border-r-0 font-bold {{ $colorCell }}">
                                {{ number_format($cumplimiento, 1) }}%
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div
                class="w-full lg:w-[30%] border-l border-corporate-main p-3 text-[11px] text-justify bg-slate-50 flex flex-col justify-center">
                <strong>Monitoreo y Comparación:</strong>
                <span class="mt-1">
                    La tabla refleja el desempeño del indicador <strong
                        class="text-corporate-main uppercase">{{ $indicador['nombre'] }}</strong> evaluando el impacto
                    entre la etapa inicial (Pre-Test) y los resultados actuales (Post-Test).
                </span>
                <div class="mt-2 text-[11px] text-justify">
                    <strong class="text-corporate-main">Interpretación:</strong>
                    @if($cumplimiento > 100)
                        la escuela está {{ number_format($cumplimiento - 100, 1) }} % mejor que la meta establecida. En la
                        tabla se muestra “{{ number_format($cumplimiento, 1) }} % de cumplimiento”, lo cual es exacto bajo
                        esa fórmula.
                    @elseif($cumplimiento == 100)
                        la escuela alcanzó la meta establecida. En la tabla se muestra
                        “{{ number_format($cumplimiento, 1) }} % de cumplimiento”.
                    @else
                        la escuela está {{ number_format(100 - $cumplimiento, 1) }} % por debajo de la meta establecida. En
                        la tabla se muestra “{{ number_format($cumplimiento, 1) }} % de cumplimiento”.
                    @endif
                </div>
            </div>
        </div>

        <!-- 3. ANÁLISIS DEL INDICADOR -->
        <div class="section-title">3. ANÁLISIS DEL INDICADOR</div>
        <div class="flex flex-col border border-t-0 border-corporate-main">

            <!-- Fila superior: Gráficos (70%) | Panel lateral (30%) -->
            <div class="flex flex-col lg:flex-row items-stretch">

                <!-- Gráficos Izquierda -->
                <div class="w-full lg:w-[70%] p-4 bg-white grid grid-cols-2 gap-x-6 gap-y-6">

                    <!-- G1: Pre vs Post -->
                    <div class="flex flex-col items-center justify-between">
                        <h4 class="text-[11px] font-bold mb-2 text-slate-700 text-center uppercase">Comparativa Pre vs
                            Post<br><span class="text-[9px] font-normal text-slate-500">{{ $indicador['nombre'] }}
                                (%)</span></h4>
                        <div class="w-full h-[150px]"><canvas id="chartG1"></canvas></div>
                    </div>

                    <!-- G2: Meta vs Resultado -->
                    <div class="flex flex-col items-center justify-between">
                        <h4 class="text-[11px] font-bold mb-2 text-slate-700 text-center uppercase">Meta vs Resultado
                            Actual<br><span class="text-[9px] font-normal text-slate-500">Logro del Objetivo (%)</span>
                        </h4>
                        <div class="w-full h-[150px]"><canvas id="chartG2"></canvas></div>
                    </div>

                    <!-- G3: Variación Absoluta -->
                    <div class="flex flex-col items-center justify-between">
                        <h4 class="text-[11px] font-bold mb-2 text-slate-700 text-center uppercase">Variación
                            Absoluta<br><span class="text-[9px] font-normal text-slate-500">Post-Test - Pre-Test
                                (puntos)</span></h4>
                        <div class="w-full h-[120px]"><canvas id="chartG3"></canvas></div>
                    </div>

                    <!-- G4: Variación Porcentual -->
                    <div class="flex flex-col items-center justify-between">
                        <h4 class="text-[11px] font-bold mb-2 text-slate-700 text-center uppercase">Variación
                            Relativa<br><span class="text-[9px] font-normal text-slate-500">% de
                                {{ $isBadMetric ? 'Reducción' : 'Mejora' }}</span></h4>
                        <div class="w-full h-[120px]"><canvas id="chartG4"></canvas></div>
                    </div>

                </div>

                <!-- Panel Lateral Derecho -->
                <div class="w-full lg:w-[30%] border-l border-corporate-main bg-slate-50 p-3 flex flex-col text-[11px]">
                    <h4 class="font-bold border-b border-slate-300 pb-1 mb-2 text-xs">Distribución del Personal:</h4>

                    <div class="bg-green-100 border border-green-300 p-2 mb-2 rounded-sm">
                        <div class="flex items-center gap-1 font-bold text-green-800 mb-1">
                            <div class="w-3 h-3 rounded-full bg-corporate-success shadow-sm"></div> Óptimo:
                        </div>
                        <p>Personal cumpliendo el objetivo.<br><strong>Total: {{ $mejoresCount }} personas</strong></p>
                    </div>

                    <div class="bg-yellow-100 border border-yellow-300 p-2 mb-2 rounded-sm">
                        <div class="flex items-center gap-1 font-bold text-yellow-800 mb-1">
                            <div class="w-3 h-3 rounded-full bg-corporate-warning shadow-sm"></div> Intermedio:
                        </div>
                        <p>Personal en nivel regular.<br><strong>Total: {{ $intermediosCount }} personas</strong></p>
                    </div>

                    <div class="bg-red-100 border border-red-300 p-2 mb-2 rounded-sm">
                        <div class="flex items-center gap-1 font-bold text-red-800 mb-1">
                            <div class="w-3 h-3 rounded-full bg-corporate-danger shadow-sm"></div> Crítico:
                        </div>
                        <p>Personal con desempeño deficiente.<br><strong>Total: {{ $criticosCount }} personas</strong>
                        </p>
                    </div>



                    <div
                        class="mt-auto border-t border-slate-300 pt-2 text-[11px] text-justify text-slate-700 bg-white p-2 border">
                        <strong class="text-corporate-main block mb-1">Interpretación Automática:</strong>
                        @if(!$isBadMetric)
                            El indicador {{ strtolower($indicador['nombre']) }}
                            {{ $valorPostTest >= $valorPreTest ? 'aumentó' : 'disminuyó' }} de
                            {{ number_format($valorPreTest, 1) }}% a {{ number_format($valorPostTest, 1) }}%.
                            @if($cumplimiento >= 100)
                                La meta de {{ number_format($indicador['meta'], 1) }}% fue superada con éxito.
                            @else
                                La meta de {{ number_format($indicador['meta'], 1) }}% aún no se ha alcanzado.
                            @endif
                            Se obtuvo una {{ $diferencia >= 0 ? 'mejora' : 'reducción' }} de
                            {{ number_format(abs($diferencia), 1) }} puntos.
                        @else
                            El indicador {{ strtolower($indicador['nombre']) }}
                            {{ $valorPostTest <= $valorPreTest ? 'se redujo' : 'aumentó' }} de
                            {{ number_format($valorPreTest, 1) }}% a {{ number_format($valorPostTest, 1) }}%.
                            @if($cumplimiento >= 100)
                                El resultado es mejor que la meta de {{ number_format($indicador['meta'], 1) }}%.
                            @else
                                El resultado actual no alcanza la meta de {{ number_format($indicador['meta'], 1) }}%.
                            @endif
                            La {{ $diferencia <= 0 ? 'reducción' : 'variación' }} obtenida fue de
                            {{ number_format(abs($diferencia), 1) }} puntos absolutos.
                        @endif
                    </div>
                </div>

            </div>

            <!-- Fila inferior: Donuts + KPIs (70%) | Interpretación extendida (30%) -->
            <div class="flex flex-col lg:flex-row items-stretch border-t border-corporate-main">

                <!-- Columna izquierda (70%): Indicador seleccionado + Donuts + 4 tarjetas -->
                <div class="w-full lg:w-[70%] p-4 bg-white border-b lg:border-b-0">

                    <!-- Subtítulo del indicador -->
                    <div class="text-center mb-3 pb-2 border-b border-slate-100">
                        <span class="text-[9px] font-bold text-slate-400 uppercase tracking-[.15em] block">Indicador
                            Seleccionado</span>
                        <span class="text-sm font-bold uppercase tracking-wide"
                            style="color: {{ $indicador['color_primary'] }};">{{ $indicador['nombre'] }}</span>
                    </div>

                    <!-- 3 Donuts -->
                    <div class="grid grid-cols-3 gap-0 mb-4 border border-slate-100 rounded-sm">

                        <!-- Donut 1: PRE-TEST -->
                        <div class="flex flex-col items-center justify-center p-3 border-r border-slate-100">
                            <span
                                class="text-[9px] font-bold text-slate-400 uppercase tracking-[.12em] mb-2">Pre-Test</span>
                            <div class="relative" style="width: 100px; height: 100px;">
                                <canvas id="donutPreTest"></canvas>
                                <div class="absolute inset-0 flex flex-col items-center justify-center">
                                    <span
                                        class="text-base font-bold text-slate-800">{{ number_format($valorPreTest, 1) }}%</span>
                                    <span class="text-[8px] font-bold text-slate-400 uppercase">Dic. 2025</span>
                                </div>
                            </div>
                            <span class="mt-1.5 text-[9px] font-bold uppercase px-2 py-0.5 rounded-full"
                                style="background: #f1f5f9; color: #64748b;">Línea Base</span>
                        </div>

                        <!-- Donut 2: POST-TEST -->
                        <div class="flex flex-col items-center justify-center p-3 border-r border-slate-100">
                            <span
                                class="text-[9px] font-bold text-slate-400 uppercase tracking-[.12em] mb-2">Post-Test</span>
                            <div class="relative" style="width: 100px; height: 100px;">
                                <canvas id="donutPostTest"></canvas>
                                <div class="absolute inset-0 flex flex-col items-center justify-center">
                                    <span
                                        class="text-base font-bold text-slate-800">{{ number_format($valorPostTest, 1) }}%</span>
                                    <span class="text-[8px] font-bold text-slate-400 uppercase">Abr. 2026</span>
                                </div>
                            </div>
                            <span class="mt-1.5 text-[9px] font-bold uppercase px-2 py-0.5 rounded-full"
                                style="background: {{ $postColor }}15; color: {{ $postColor }};">Resultado Actual</span>
                        </div>

                        <!-- Donut 3: IMPACTO -->
                        <div class="flex flex-col items-center justify-center p-3">
                            <span
                                class="text-[9px] font-bold text-slate-400 uppercase tracking-[.12em] mb-2">Impacto</span>
                            <div class="relative" style="width: 100px; height: 100px;">
                                <canvas id="donutImpact"></canvas>
                                <div class="absolute inset-0 flex flex-col items-center justify-center">
                                    <span class="text-base font-bold"
                                        style="color: {{ $impactColor }};">{{ $diferencia >= 0 ? '+' : '' }}{{ number_format($diferencia, 1) }}</span>
                                    <span class="text-[8px] font-bold uppercase"
                                        style="color: {{ $impactColor }};">puntos</span>
                                </div>
                            </div>
                            <span class="mt-1.5 text-[9px] font-bold uppercase px-2 py-0.5 rounded-full"
                                style="background: {{ $impactColor }}15; color: {{ $impactColor }};">{{ $impactLabel }}</span>
                        </div>

                    </div>

                    <!-- 4 tarjetas KPI -->
                    <div class="grid grid-cols-4 gap-2">
                        <div class="text-center p-2.5 rounded-lg"
                            style="background: #f8fafc; border: 1px solid #e2e8f0;">
                            <span
                                class="text-[8px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Variación
                                Absoluta</span>
                            <span class="text-sm font-bold"
                                style="color: {{ $impactColor }};">{{ $diferencia >= 0 ? '+' : '' }}{{ number_format($diferencia, 1) }}
                                pts</span>
                        </div>
                        <div class="text-center p-2.5 rounded-lg"
                            style="background: #f8fafc; border: 1px solid #e2e8f0;">
                            <span
                                class="text-[8px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Variación
                                %</span>
                            <span class="text-sm font-bold"
                                style="color: {{ $impactColor }};">{{ $mejora >= 0 ? '+' : '' }}{{ number_format($mejora, 1) }}%</span>
                        </div>
                        <div class="text-center p-2.5 rounded-lg"
                            style="background: #f8fafc; border: 1px solid #e2e8f0;">
                            <span class="text-[8px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Nivel
                                de Impacto</span>
                            <span class="text-xs font-bold px-2 py-0.5 rounded-full"
                                style="background: {{ $nivelBg }}; color: {{ $nivelColor }};">{{ $nivelImpacto }}</span>
                        </div>
                        <div class="text-center p-2.5 rounded-lg"
                            style="background: #f8fafc; border: 1px solid #e2e8f0;">
                            <span
                                class="text-[8px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Cumplimiento
                                Meta</span>
                            <span class="text-sm font-bold"
                                style="color: {{ $gaugeColor }};">{{ number_format(min($cumplimiento, 100), 1) }}%</span>
                        </div>
                    </div>

                </div>

                <!-- Columna derecha (30%): Interpretación extendida -->
                <div
                    class="w-full lg:w-[30%] border-l border-corporate-main bg-slate-50 p-3 flex flex-col justify-center text-[11px]">
                    <div class="p-3 rounded-lg text-[11px] text-slate-700 leading-relaxed text-justify h-full flex flex-col justify-center"
                        style="background: linear-gradient(135deg, {{ $impactColor }}06, {{ $impactColor }}02); border: 1px solid {{ $impactColor }}18;">
                        <div class="flex items-start gap-2">
                            <div class="flex-shrink-0 mt-0.5">
                                <div class="w-5 h-5 rounded-full flex items-center justify-center"
                                    style="background: {{ $impactColor }}15;">
                                    <svg width="11" height="11" fill="none" stroke="{{ $impactColor }}"
                                        stroke-width="2.5" viewBox="0 0 24 24">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                        <polyline points="14 2 14 8 20 8" />
                                        <line x1="16" y1="13" x2="8" y2="13" />
                                        <line x1="16" y1="17" x2="8" y2="17" />
                                    </svg>
                                </div>
                            </div>
                            <div>
                                <strong class="block mb-1.5" style="color: {{ $impactColor }};">Interpretación
                                    Detallada:</strong>
                                El indicador <strong class="uppercase"
                                    style="color: {{ $indicador['color_primary'] }};">{{ $indicador['nombre'] }}</strong>
                                {{ $impactVerb }} de <strong>{{ number_format($valorPreTest, 1) }}%</strong> a
                                <strong>{{ number_format($valorPostTest, 1) }}%</strong>,
                                evidenciando una {{ strtolower($impactLabel) }}
                                {{ $absDiff >= 10 ? 'significativa' : ($absDiff >= 5 ? 'moderada' : 'leve') }}
                                de <strong>{{ number_format($absDiff, 1) }}</strong> puntos porcentuales
                                (variación relativa del <strong>{{ number_format($mejoraAbs, 1) }}%</strong>)
                                tras la implementación del sistema QR.
                                @if($cumplimiento >= 100)
                                    La meta establecida de {{ number_format($indicador['meta'], 1) }}% fue superada con
                                    éxito.
                                @else
                                    El resultado actual representa un {{ number_format(min($cumplimiento, 100), 1) }}% de
                                    cumplimiento respecto a la meta de {{ number_format($indicador['meta'], 1) }}%.
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const vPre = {{ $valorPreTest }};
            const vPost = {{ $valorPostTest }};
            const diffAbs = {{ $diferencia }};
            const mejoraRel = {{ $mejora }};
            const meta = {{ $indicador['meta'] }};
            const isBadMetric = {{ $isBadMetric ? 'true' : 'false' }};
            const gaugeValue = {{ $gaugeValue }};
            const gaugeColorStr = '{{ $gaugeColor }}';

            const colors = {
                main: '#001E7A',
                success: '#16A34A',
                warning: '#FACC15',
                danger: '#DC2626',
                bg: '#F5F7FA'
            };

            Chart.defaults.font.family = "'Arial', sans-serif";
            Chart.defaults.color = '#333';
            Chart.defaults.font.size = 10;

            // ═══ PLUGIN: GAUGE NEEDLE ═══
            const gaugeNeedle = {
                id: 'gaugeNeedle',
                afterDraw(chart, args, options) {
                    const { ctx, chartArea: { width, height } } = chart;
                    if (!chart._metasets[0] || !chart._metasets[0].data[0]) return;

                    const cx = chart._metasets[0].data[0].x;
                    const cy = chart._metasets[0].data[0].y;
                    const outerRadius = chart._metasets[0].data[0].outerRadius;

                    let value = options.value || 0;
                    if (value > 100) value = 100;
                    if (value < 0) value = 0;

                    // Angle calculation: 0 is at -180 deg (Math.PI), 100 is at 0 deg (2*Math.PI)
                    const angle = Math.PI + (value / 100) * Math.PI;

                    ctx.save();
                    ctx.translate(cx, cy);
                    ctx.rotate(angle);

                    // Draw Needle
                    ctx.beginPath();
                    ctx.moveTo(0, -3);
                    ctx.lineTo(outerRadius - 4, 0);
                    ctx.lineTo(0, 3);
                    ctx.fillStyle = '#1e293b'; // slate-800
                    ctx.fill();

                    // Draw Needle Base
                    ctx.beginPath();
                    ctx.arc(0, 0, 6, 0, Math.PI * 2);
                    ctx.fill();
                    ctx.beginPath();
                    ctx.arc(0, 0, 2, 0, Math.PI * 2);
                    ctx.fillStyle = '#ffffff';
                    ctx.fill();

                    ctx.restore();
                }
            };

            // GAUGE PRINCIPAL (Meta Header)
            const ro0 = {{ $indicador['rango_optimo'][0] ?? 90 }};
            const rt0 = {{ $indicador['rango_tolerable'][0] ?? 75 }};
            const rt1 = {{ $indicador['rango_tolerable'][1] ?? 15 }};

            // Usar segmentos visuales idénticos (33.3% cada uno)
            let gData = [33.33, 33.33, 33.34];
            let gColors = [];
            let mappedValue = 0;

            if (isBadMetric) {
                gColors = [colors.success, colors.warning, colors.danger];
                const vOpt = meta; // ej: 5
                const vTol = rt1;  // ej: 15
                const maxRed = vTol + (vTol - vOpt) * 2; // ej: 15 + 20 = 35

                if (vPost <= vOpt) {
                    mappedValue = (vPost / vOpt) * 33.33;
                } else if (vPost <= vTol) {
                    mappedValue = 33.33 + ((vPost - vOpt) / (vTol - vOpt)) * 33.33;
                } else {
                    mappedValue = 66.66 + ((vPost - vTol) / (maxRed - vTol)) * 33.34;
                }
            } else {
                gColors = [colors.danger, colors.warning, colors.success];
                const vDef = rt0; // ej: 75
                const vTol = ro0; // ej: 90
                const minRed = Math.max(0, vDef - (vTol - vDef) * 2); // ej: 75 - 30 = 45

                if (vPost <= vDef) {
                    let fraction = (vPost - minRed) / (vDef - minRed);
                    if (fraction < 0) fraction = 0;
                    mappedValue = fraction * 33.33;
                } else if (vPost <= vTol) {
                    mappedValue = 33.33 + ((vPost - vDef) / (vTol - vDef)) * 33.33;
                } else {
                    mappedValue = 66.66 + ((vPost - vTol) / (100 - vTol)) * 33.34;
                }
            }

            new Chart(document.getElementById('gaugeSmall'), {
                type: 'doughnut',
                plugins: [gaugeNeedle],
                data: {
                    datasets: [{
                        data: gData,
                        backgroundColor: gColors,
                        borderWidth: 2,
                        borderColor: '#ffffff',
                        cutout: '65%',
                        circumference: 180,
                        rotation: -90
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        tooltip: { enabled: false },
                        gaugeNeedle: { value: mappedValue }
                    },
                    animation: { animateRotate: true, duration: 1000 }
                }
            });

            // G1: BARRAS PRE vs POST
            new Chart(document.getElementById('chartG1'), {
                type: 'bar',
                data: {
                    labels: ['Pre-Test', 'Post-Test'],
                    datasets: [{
                        label: 'Resultados (%)',
                        data: [vPre, vPost],
                        backgroundColor: [colors.warning, colors.success],
                        borderWidth: 1, borderColor: '#666', barThickness: 35
                    }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true } },
                    animation: { duration: 0 }
                }
            });

            // G2: META VS RESULTADO
            new Chart(document.getElementById('chartG2'), {
                type: 'bar',
                data: {
                    labels: ['Meta', 'Resultado'],
                    datasets: [{
                        label: 'Logro',
                        data: [meta, vPost],
                        backgroundColor: ['#001E7A', gaugeColorStr],
                        borderWidth: 1, borderColor: '#666', barThickness: 35
                    }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true } },
                    animation: { duration: 0 }
                }
            });

            // G3: VARIACIÓN ABSOLUTA
            const diffColor = diffAbs > 0 ? (isBadMetric ? colors.danger : colors.success) : (isBadMetric ? colors.success : colors.danger);
            new Chart(document.getElementById('chartG3'), {
                type: 'bar',
                data: {
                    labels: ['Diferencia'],
                    datasets: [{
                        label: 'Variación Absoluta',
                        data: [diffAbs],
                        backgroundColor: diffColor,
                        borderWidth: 1, borderColor: '#666', barThickness: 25
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } },
                    scales: { x: { beginAtZero: true } },
                    animation: { duration: 0 }
                }
            });

            // G4: VARIACIÓN PORCENTUAL
            const relColor = mejoraRel > 0 ? (isBadMetric ? colors.danger : colors.success) : (isBadMetric ? colors.success : colors.danger);
            new Chart(document.getElementById('chartG4'), {
                type: 'bar',
                data: {
                    labels: ['% Mejora/Red.'],
                    datasets: [{
                        label: 'Variación Relativa',
                        data: [mejoraRel],
                        backgroundColor: relColor,
                        borderWidth: 1, borderColor: '#666', barThickness: 25
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } },
                    scales: { x: { beginAtZero: true } },
                    animation: { duration: 0 }
                }
            });

            // ═══ SECTION 4: DONUT CHARTS ═══
            const preTestColor = '{{ $preColor }}';
            const postTestColor = '{{ $postColor }}';
            const impactChartColor = '{{ $impactColor }}';
            const preVal = {{ $valorPreTest }};
            const postVal = {{ $valorPostTest }};
            const impactVal = {{ $impactDonutVal }};

            const donutBaseOpts = {
                responsive: true,
                maintainAspectRatio: true,
                plugins: { tooltip: { enabled: false }, legend: { display: false } },
                cutout: '72%',
                animation: { animateRotate: true, duration: 800 }
            };

            // Donut Pre-Test
            new Chart(document.getElementById('donutPreTest'), {
                type: 'doughnut',
                data: {
                    datasets: [{
                        data: [preVal, Math.max(0, 100 - preVal)],
                        backgroundColor: [preTestColor, '#f1f5f9'],
                        borderWidth: 0,
                        borderRadius: 4
                    }]
                },
                options: donutBaseOpts
            });

            // Donut Post-Test
            new Chart(document.getElementById('donutPostTest'), {
                type: 'doughnut',
                data: {
                    datasets: [{
                        data: [postVal, Math.max(0, 100 - postVal)],
                        backgroundColor: [postTestColor, '#f1f5f9'],
                        borderWidth: 0,
                        borderRadius: 4
                    }]
                },
                options: donutBaseOpts
            });

            // Donut Impact
            new Chart(document.getElementById('donutImpact'), {
                type: 'doughnut',
                data: {
                    datasets: [{
                        data: [impactVal, Math.max(0, 100 - impactVal)],
                        backgroundColor: [impactChartColor, '#f1f5f9'],
                        borderWidth: 0,
                        borderRadius: 4
                    }]
                },
                options: donutBaseOpts
            });
        });
    </script>

</body>

</html>