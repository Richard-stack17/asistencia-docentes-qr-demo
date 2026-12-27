@extends('layouts.app')

@section('title', 'Dashboard Comparativo Avanzado - Tesis')

@section('content')
<style>
    @media print {
        * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        body, .bg-gray-50\/50 { background-color: #ffffff !important; }
        .sidebar, .demo-top-banner, #demoWarningBanner, .flash-banner, #btn-print, #btn-export-pdf, .print\:hidden { display: none !important; }
        .main-wrapper { margin-left: 0 !important; width: 100% !important; }
        #scorecards-container { display: grid !important; grid-template-columns: repeat(4, minmax(0, 1fr)) !important; gap: 0.75rem !important; }
        .rounded-2xl, .rounded-3xl, .rounded-xl { border-radius: 8px !important; border: 1px solid #cbd5e1 !important; box-shadow: none !important; }
        .print-conclusion-card { background: #ffffff !important; border: 1px solid #cbd5e1 !important; border-left: 4px solid #059669 !important; box-shadow: none !important; }
        .print-conclusion-card h2 { color: #0f172a !important; }
        .print-conclusion-card p { color: #334155 !important; }
        .grid > div, #scorecards-container > div { break-inside: avoid !important; page-break-inside: avoid !important; }
        @page { size: A4 landscape; margin: 12mm; }
    }
</style>

<div class="px-6 py-10 mx-auto max-w-7xl bg-gray-50/50 min-h-screen">

    {{-- Encabezado PDF formal --}}
    <div class="hidden print:block border-b-2 border-slate-800 pb-4 mb-8">
        <h2 class="text-xl font-bold text-slate-900 uppercase tracking-widest text-center" style="font-family: 'Plus Jakarta Sans', sans-serif;">
            Análisis de Desempeño: Variable Asistencia y Puntualidad
        </h2>
        <p class="text-center text-sm text-slate-600 mt-2" style="font-family: 'Plus Jakarta Sans', sans-serif;">
            Reporte Analítico Comparativo · Muestra Aleatoria: {{ $tamañoMuestra }} de {{ $totalDocentes }} trabajadores
        </p>
    </div>

    {{-- ── HEADER WEB ──────────────────────────────────────────────── --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4 print:hidden">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Dashboard Comparativo de Resultados</h1>
            <p class="text-gray-500 mt-1 text-sm font-medium">
                Análisis de impacto QR — Pre-Test vs Post-Test
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            {{-- Selector Mes/Año --}}
            <form method="GET" action="{{ route('dashboard.tesis') }}" class="flex items-center gap-2">
                <select name="mes" onchange="this.form.submit()"
                    class="text-sm border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 font-medium bg-white shadow-sm cursor-pointer hidden">
                    @foreach($opciones as $op)
                        <option value="{{ $op['mes'] }}" {{ ($mes == $op['mes']) ? 'selected' : '' }}
                            data-year="{{ $op['year'] }}">{{ $op['label'] }}</option>
                    @endforeach
                </select>
                <input type="hidden" name="year" id="year-input" value="{{ $year }}">
                <select id="selector-mes-año" class="text-sm border border-gray-300 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-blue-500 font-semibold bg-white shadow-sm cursor-pointer"
                    onchange="
                        var opt = this.options[this.selectedIndex];
                        this.form.elements['mes'].value = opt.value;
                        document.getElementById('year-input').value = opt.dataset.year;
                        this.form.submit();
                    ">
                    @foreach($opciones as $op)
                        <option value="{{ $op['mes'] }}" data-year="{{ $op['year'] }}"
                            {{ ($mes == $op['mes'] && $year == $op['year']) ? 'selected' : '' }}>
                            {{ $op['label'] }}
                        </option>
                    @endforeach
                </select>
            </form>

            {{-- Exportar PDF --}}
            <button onclick="window.print()" id="btn-print" class="pg-btn-export-xl">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3M6 20h12a2 2 0 002-2V8l-6-6H6a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                Exportar PDF
            </button>
        </div>
    </div>

    {{-- ── BADGE DE MUESTRA ALEATORIA ──────────────────────────────── --}}
    <div class="mb-8 print:hidden">
        <div class="inline-flex items-center gap-3 bg-indigo-50 border border-indigo-200 rounded-2xl px-5 py-3">
            <div class="w-2.5 h-2.5 rounded-full bg-indigo-500 animate-pulse"></div>
            <span class="text-sm font-semibold text-indigo-800">
                Muestreo Aleatorio Simple: <strong>{{ $tamañoMuestra }} de {{ $totalDocentes }}</strong> trabajadores activos
            </span>
            <span class="text-xs text-indigo-500 bg-indigo-100 px-2 py-0.5 rounded-full font-medium">
                {{ collect($opciones)->firstWhere('mes', $mes)['label'] ?? "Mes $mes/$year" }}
            </span>
            <span class="text-xs text-indigo-400 italic">Muestra regenerada en cada recarga</span>
        </div>
    </div>

    @php
        $preA   = $kpisPreTest['asistencia']  ?? 0;
        $postA  = $kpis['asistencia']         ?? 0;
        $preAus = $kpisPreTest['ausentismo']  ?? 0;
        $postAus= $kpis['ausentismo']         ?? 0;
        $preT   = $kpisPreTest['tardanza']    ?? 0;
        $postT  = $kpis['tardanza']           ?? 0;
        $preP   = $kpisPreTest['puntualidad'] ?? 0;
        $postP  = $kpis['puntualidad']        ?? 0;

        $deltaA   = round($postA - $preA, 2);
        $deltaAus = round($postAus - $preAus, 2);
        $deltaT   = round($postT - $preT, 2);
        $deltaP   = round($postP - $preP, 2);
    @endphp

    {{-- ── 4 KPI CARDS SUPERIORES (muestra aleatoria) ─────────────── --}}
    <div id="scorecards-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">

        {{-- Asistencia --}}
        <div class="rounded-2xl p-6 shadow-xl text-white relative overflow-hidden group hover:scale-[1.02] transition-transform duration-300"
            style="background: linear-gradient(135deg, #10B981, #0D9488);">
            <div class="absolute opacity-10 pointer-events-none" style="right:-10px;top:-10px;">
                <svg class="w-32 h-32" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h3 class="text-xs font-bold uppercase tracking-widest text-green-100 flex items-center gap-2 relative z-10">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Asistencia
            </h3>
            <div class="mt-3 flex items-baseline gap-2 relative z-10">
                <span class="text-4xl font-black">{{ number_format($postA, 1) }}%</span>
                <span class="text-xs uppercase tracking-wider text-green-100">Post-Test</span>
            </div>
            <div class="mt-3 pt-3 border-t border-white/20 flex justify-between text-xs text-green-50 relative z-10">
                <span>Pre-Test: {{ number_format($preA, 1) }}%</span>
                <span class="bg-black/20 px-2 py-0.5 rounded font-bold">{{ $deltaA > 0 ? '+' : '' }}{{ number_format($deltaA, 1) }}%</span>
            </div>
        </div>

        {{-- Ausentismo --}}
        <div class="rounded-2xl p-6 shadow-xl text-white relative overflow-hidden group hover:scale-[1.02] transition-transform duration-300"
            style="background: linear-gradient(135deg, #F43F5E, #E11D48);">
            <div class="absolute opacity-10 pointer-events-none" style="right:-10px;top:-10px;">
                <svg class="w-32 h-32" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <h3 class="text-xs font-bold uppercase tracking-widest text-red-100 flex items-center gap-2 relative z-10">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                Ausentismo
            </h3>
            <div class="mt-3 flex items-baseline gap-2 relative z-10">
                <span class="text-4xl font-black">{{ number_format($postAus, 1) }}%</span>
                <span class="text-xs uppercase tracking-wider text-red-100">Post-Test</span>
            </div>
            <div class="mt-3 pt-3 border-t border-white/20 flex justify-between text-xs text-red-50 relative z-10">
                <span>Pre-Test: {{ number_format($preAus, 1) }}%</span>
                <span class="bg-black/20 px-2 py-0.5 rounded font-bold">{{ $deltaAus > 0 ? '+' : '' }}{{ number_format($deltaAus, 1) }}%</span>
            </div>
        </div>

        {{-- Tardanza --}}
        <div class="rounded-2xl p-6 shadow-xl text-white relative overflow-hidden group hover:scale-[1.02] transition-transform duration-300"
            style="background: linear-gradient(135deg, #FBBF24, #EA580C);">
            <div class="absolute opacity-10 pointer-events-none" style="right:-10px;top:-10px;">
                <svg class="w-32 h-32" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h3 class="text-xs font-bold uppercase tracking-widest text-orange-100 flex items-center gap-2 relative z-10">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Tardanza
            </h3>
            <div class="mt-3 flex items-baseline gap-2 relative z-10">
                <span class="text-4xl font-black">{{ number_format($postT, 1) }}%</span>
                <span class="text-xs uppercase tracking-wider text-orange-100">Post-Test</span>
            </div>
            <div class="mt-3 pt-3 border-t border-white/20 flex justify-between text-xs text-orange-50 relative z-10">
                <span>Pre-Test: {{ number_format($preT, 1) }}%</span>
                <span class="bg-black/20 px-2 py-0.5 rounded font-bold">{{ $deltaT > 0 ? '+' : '' }}{{ number_format($deltaT, 1) }}%</span>
            </div>
        </div>

        {{-- Puntualidad --}}
        <div class="rounded-2xl p-6 shadow-xl text-white relative overflow-hidden group hover:scale-[1.02] transition-transform duration-300"
            style="background: linear-gradient(135deg, #3B82F6, #4F46E5);">
            <div class="absolute opacity-10 pointer-events-none" style="right:-10px;top:-10px;">
                <svg class="w-32 h-32" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
            </div>
            <h3 class="text-xs font-bold uppercase tracking-widest text-blue-100 flex items-center gap-2 relative z-10">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                Puntualidad
            </h3>
            <div class="mt-3 flex items-baseline gap-2 relative z-10">
                <span class="text-4xl font-black">{{ number_format($postP, 1) }}%</span>
                <span class="text-xs uppercase tracking-wider text-blue-100">Post-Test</span>
            </div>
            <div class="mt-3 pt-3 border-t border-white/20 flex justify-between text-xs text-blue-50 relative z-10">
                <span>Pre-Test: {{ number_format($preP, 1) }}%</span>
                <span class="bg-black/20 px-2 py-0.5 rounded font-bold">{{ $deltaP > 0 ? '+' : '' }}{{ number_format($deltaP, 1) }}%</span>
            </div>
        </div>
    </div>

    {{-- ── PRIMERA FILA DE GRÁFICOS (Barras + Donut) ───────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 flex flex-col">
            <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                Comparativa de Indicadores de Investigación (%)
            </h3>
            <div class="w-full h-80 relative flex-grow"><canvas id="barChart"></canvas></div>
            <div class="mt-6 bg-green-50 border-l-4 border-green-500 rounded-lg p-5">
                <h4 class="text-green-800 font-bold text-sm uppercase tracking-wide mb-1">Interpretación de Resultados</h4>
                <p class="text-gray-700 text-sm leading-relaxed">
                    La evaluación evidencia el impacto positivo del uso del Código QR. La integración del sistema generó
                    un cambio del <span class="font-bold text-green-700">{{ $deltaA > 0 ? '+' : '' }}{{ number_format($deltaA, 1) }}% en asistencia general</span>
                    y {{ $deltaP > 0 ? '+' : '' }}{{ number_format($deltaP, 1) }}% en puntualidad.
                </p>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 flex flex-col">
            <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/></svg>
                Densidad de Puntualidad
            </h3>
            <div class="flex-grow flex justify-center items-center gap-8 lg:gap-16">
                <div class="w-40 h-40 relative">
                    <p class="absolute inset-0 flex items-center justify-center font-bold text-xl text-gray-800">{{ number_format($preP, 1) }}%</p>
                    <canvas id="donutPreChart"></canvas>
                    <p class="text-center font-bold text-sm text-red-500 mt-4">Pre-Test</p>
                </div>
                <div class="w-40 h-40 relative">
                    <p class="absolute inset-0 flex items-center justify-center font-bold text-xl text-green-600">{{ number_format($postP, 1) }}%</p>
                    <canvas id="donutPostChart"></canvas>
                    <p class="text-center font-bold text-sm text-green-500 mt-4">Post-Test</p>
                </div>
            </div>
            <div class="mt-8 bg-blue-50 border-l-4 border-blue-500 rounded-lg p-5">
                <h4 class="text-blue-800 font-bold text-sm uppercase tracking-wide mb-1">Impacto en la Puntualidad</h4>
                <p class="text-gray-700 text-sm leading-relaxed">
                    La variación porcentual demuestra que el control QR agilizó los ingresos, logrando que el personal
                    consolide su registro a tiempo con mayor frecuencia.
                </p>
            </div>
        </div>
    </div>

    {{-- ── SEGUNDA FILA: RADAR + PIE ASISTENCIA ───────────────────── --}}
    <div class="mb-10">
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 flex flex-col">
            <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                <svg class="w-6 h-6 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-2 1m2-1l-2-1m2 1v2.5M14 4l-2-1-2 1M4 7l2-1M4 7l2 1M4 7v2.5M12 21l-2-1m2 1l2-1m-2 1v-2.5M6 18l-2-1v-2.5M18 18l2-1v-2.5"/></svg>
                Área de Eficiencia (Radar de Impacto)
            </h3>
            <div class="w-full h-[450px] relative flex-grow flex justify-center"><canvas id="radarChart"></canvas></div>
            <div class="mt-6 bg-purple-50 border-l-4 border-purple-500 rounded-lg p-5">
                <h4 class="text-purple-800 font-bold text-sm uppercase tracking-wide mb-1">Observación Multivariable</h4>
                <p class="text-gray-700 text-sm leading-relaxed">
                    El polígono Post-Test se expande hacia los ejes positivos (asistencia, puntualidad) y se retrae en
                    los negativos (tardanza, ausentismo), marcando una curva de mejora sólida.
                </p>
            </div>
        </div>
    </div>

    {{-- ── EVOLUCIÓN: COMPARATIVA PRE vs POST ── --}}
    <div class="mb-10">
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
                <div>
                    <h3 class="text-xl font-bold text-gray-900 flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-indigo-50 flex items-center justify-center">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                        </span>
                        Evolución de Métricas: Pre-Test &rarr; Post-Test
                    </h3>
                    <p class="text-sm text-gray-400 mt-1.5 ml-12">Impacto directo del Sistema QR en cada indicador de asistencia</p>
                </div>
                <div class="flex gap-2 shrink-0">
                    <span class="inline-flex items-center gap-1.5 text-xs font-bold text-rose-500 bg-rose-50 border border-rose-100 px-3 py-1.5 rounded-full"><span class="w-2 h-2 rounded-full bg-rose-400 inline-block"></span> Dic 2025 — Pre-Test</span>
                    <span class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-600 bg-emerald-50 border border-emerald-100 px-3 py-1.5 rounded-full"><span class="w-2 h-2 rounded-full bg-emerald-400 inline-block"></span> Abr 2026 — Post-Test</span>
                </div>
            </div>
            @php
                $evo = [
                    ['label'=>'Asistencia','pre'=>$preA,'post'=>$postA,'delta'=>$deltaA,'good'=>true,'bg'=>'#ecfdf5','border'=>'#a7f3d0','txt'=>'#059669','bar'=>'#10b981'],
                    ['label'=>'Ausentismo','pre'=>$preAus,'post'=>$postAus,'delta'=>$deltaAus,'good'=>false,'bg'=>'#fff1f2','border'=>'#fecdd3','txt'=>'#e11d48','bar'=>'#f43f5e'],
                    ['label'=>'Tardanza','pre'=>$preT,'post'=>$postT,'delta'=>$deltaT,'good'=>false,'bg'=>'#fffbeb','border'=>'#fde68a','txt'=>'#d97706','bar'=>'#f59e0b'],
                    ['label'=>'Puntualidad','pre'=>$preP,'post'=>$postP,'delta'=>$deltaP,'good'=>true,'bg'=>'#eef2ff','border'=>'#c7d2fe','txt'=>'#4f46e5','bar'=>'#6366f1'],
                ];
            @endphp
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                @foreach($evo as $e)
                    @php
                        $improved = $e['good'] ? ($e['delta'] >= 0) : ($e['delta'] <= 0);
                        $dBg  = $improved ? '#ecfdf5' : '#fff1f2';
                        $dTxt = $improved ? '#059669' : '#e11d48';
                        $arrow = $e['delta'] > 0 ? '↑' : ($e['delta'] < 0 ? '↓' : '→');
                    @endphp
                    <div class="rounded-2xl p-4 border" style="background:{{ $e['bg'] }};border-color:{{ $e['border'] }}">
                        <p class="text-xs font-black uppercase tracking-widest mb-3" style="color:{{ $e['txt'] }}">{{ $e['label'] }}</p>
                        <div class="flex items-end justify-between">
                            <div>
                                <p class="text-3xl font-black text-gray-900 leading-none">{{ number_format($e['post'],1) }}<span class="text-base font-bold">%</span></p>
                                <p class="text-[11px] text-gray-400 mt-0.5">Post-Test</p>
                            </div>
                            <div class="text-right">
                                <span class="inline-flex items-center text-sm font-black px-2 py-1 rounded-lg" style="color:{{ $dTxt }};background:{{ $dBg }}">{{ $arrow }} {{ number_format(abs($e['delta']),1) }}%</span>
                                <p class="text-[11px] text-gray-400 mt-1">desde {{ number_format($e['pre'],1) }}%</p>
                            </div>
                        </div>
                        <div class="mt-3 h-1.5 rounded-full bg-white">
                            <div class="h-1.5 rounded-full" style="width:{{ min(100,max(0,$e['post'])) }}%;background:{{ $e['bar'] }}"></div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div id="apexEvolucion" style="min-height:380px;"></div>
            <div class="mt-6 p-5 rounded-2xl border-l-4 border-indigo-400" style="background:linear-gradient(to right,#eef2ff,#f8fafc)">
                <h4 class="text-indigo-700 font-bold text-sm uppercase tracking-wider mb-1">Análisis de Tendencia</h4>
                <p class="text-gray-600 text-sm leading-relaxed">La comparativa muestra la variación directa entre el período Pre-Test (Dic 2025) y el Post-Test (Abr 2026). Los indicadores positivos evidencian mejora sostenida, mientras los negativos disminuyen significativamente con el Sistema QR.</p>
            </div>
        </div>
    </div>

    {{-- ── TRANSICIÓN
    {{-- ── TRANSICIÓN DE IMPACTO (4 donas/pie) ────────────────────── --}}
    <div class="mb-8 mt-10">
        <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight flex items-center gap-3">
            <svg class="w-8 h-8 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/></svg>
            Transición de Impacto por Indicador
        </h2>
        <p class="text-base text-gray-500 mt-2 ml-11">Comparación proporcional directa entre Pre-Test y Post-Test para cada métrica.</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-10 mb-16">
        @foreach([
            ['id' => 'pieAsistencia',  'label' => 'Asistencia',  'pre' => $preA,   'post' => $postA,   'delta' => $deltaA,   'positive_is_good' => true],
            ['id' => 'pieAusentismo', 'label' => 'Ausentismo', 'pre' => $preAus, 'post' => $postAus, 'delta' => $deltaAus, 'positive_is_good' => false],
            ['id' => 'pieTardanza',   'label' => 'Tardanza',   'pre' => $preT,   'post' => $postT,   'delta' => $deltaT,   'positive_is_good' => false],
            ['id' => 'piePuntualidad','label' => 'Puntualidad','pre' => $preP,   'post' => $postP,   'delta' => $deltaP,   'positive_is_good' => true],
        ] as $ind)
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 flex flex-col items-center hover:shadow-xl transition-all duration-300 relative overflow-hidden group">
            <h3 class="text-xl font-extrabold text-gray-800 mb-1 uppercase tracking-widest">{{ $ind['label'] }}</h3>
            <p class="text-sm text-gray-400 font-semibold mb-8 uppercase tracking-widest">Pre-Test vs Post-Test</p>
            <div class="w-full max-w-[280px] aspect-square relative flex justify-center items-center flex-grow"><canvas id="{{ $ind['id'] }}"></canvas></div>
            <div class="mt-4 text-center w-full pt-4 border-t border-gray-100">
                <p class="text-xs text-gray-400 font-bold uppercase tracking-widest mb-1">Variación (%)</p>
                @php
                    $isGood = $ind['positive_is_good'] ? $ind['delta'] >= 0 : $ind['delta'] <= 0;
                @endphp
                <p class="text-2xl font-black {{ $isGood ? 'text-green-600' : 'text-red-500' }}">
                    {{ $ind['delta'] > 0 ? '+' : '' }}{{ number_format($ind['delta'], 2) }}%
                </p>
            </div>
        </div>
        @endforeach
    </div>

    {{-- ── SÍNTESIS EJECUTIVA ───────────────────────────────────────── --}}
    <div class="print-conclusion-card bg-white border border-slate-200 border-l-4 border-l-emerald-600 rounded-xl shadow-xs p-6 md:p-7 mb-16">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div class="max-w-2xl">
                <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-emerald-700">
                    Síntesis estadística · Pre-Test vs. Post-Test
                </p>
                <h2 class="mt-1.5 text-xl font-bold text-slate-900 tracking-tight">
                    Impacto del Control QR
                </h2>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                    Comparando el registro manual previo (Dic 2025) frente al escaneo con código QR (Abr 2026) sobre una muestra de {{ $tamañoMuestra }} trabajadores activos, la automatización consolida la puntualidad y reduce la incidencia de inasistencias.
                </p>
            </div>

            <div class="flex flex-wrap sm:flex-nowrap items-stretch gap-3 shrink-0">
                <div class="rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 min-w-[152px]">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Puntualidad</p>
                    <p class="mt-1 text-2xl font-bold tabular-nums {{ $deltaP >= 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                        {{ $deltaP > 0 ? '+' : '' }}{{ number_format($deltaP, 1) }} <span class="text-xs font-semibold text-slate-500">pts</span>
                    </p>
                    <p class="mt-0.5 text-[11px] text-slate-500 tabular-nums">
                        {{ number_format($preP, 1) }}% → {{ number_format($postP, 1) }}%
                    </p>
                </div>

                <div class="rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 min-w-[152px]">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Ausentismo</p>
                    <p class="mt-1 text-2xl font-bold tabular-nums {{ $deltaAus <= 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                        {{ $deltaAus > 0 ? '+' : '' }}{{ number_format($deltaAus, 1) }} <span class="text-xs font-semibold text-slate-500">pts</span>
                    </p>
                    <p class="mt-0.5 text-[11px] text-slate-500 tabular-nums">
                        {{ number_format($preAus, 1) }}% → {{ number_format($postAus, 1) }}%
                    </p>
                </div>
            </div>
        </div>
    </div>

</div>{{-- /max-w-7xl --}}

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0"></script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    // ── Colores base ─────────────────────────────────────────────────
    if (typeof Chart !== 'undefined' && typeof ChartDataLabels !== 'undefined') {
        Chart.register(ChartDataLabels);
    }

    const colorPre  = '#F43F5E';
    const colorPost = '#10B981';

    const preData  = [{{ number_format($preA, 2, '.', '') }}, {{ number_format($preAus, 2, '.', '') }}, {{ number_format($preT, 2, '.', '') }}, {{ number_format($preP, 2, '.', '') }}];
    const postData = [{{ number_format($postA, 2, '.', '') }}, {{ number_format($postAus, 2, '.', '') }}, {{ number_format($postT, 2, '.', '') }}, {{ number_format($postP, 2, '.', '') }}];

    // ── 1. BARRAS DOBLES ─────────────────────────────────────────────
    new Chart(document.getElementById('barChart').getContext('2d'), {
        type: 'bar',
        plugins: [ChartDataLabels],
        data: {
            labels: ['Asistencia', 'Ausentismo', 'Tardanza', 'Puntualidad'],
            datasets: [
                { label: 'Pre-Test (Dic 2025)', data: preData,  backgroundColor: colorPre,  borderRadius: 6, barPercentage: 0.6, categoryPercentage: 0.8 },
                { label: 'Post-Test (Abr 2026)', data: postData, backgroundColor: colorPost, borderRadius: 6, barPercentage: 0.6, categoryPercentage: 0.8 },
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: {
                datalabels: { display: false },
                legend: { position:'top', labels:{ font:{weight:'600'}, color:'#374151' } },
                tooltip: { backgroundColor:'rgba(15,23,42,.95)', padding:12, cornerRadius:8, callbacks:{ label: ctx => ctx.dataset.label+': '+Number(ctx.raw).toFixed(1)+'%' } }
            },
            scales: { y:{max:110, border:{display:false}, grid:{color:'#F3F4F6'}}, x:{grid:{display:false}} },
            animation: { duration:2000, easing:'easeOutBounce' }
        }
    });

    // ── 2. RADAR ─────────────────────────────────────────────────────
    new Chart(document.getElementById('radarChart').getContext('2d'), {
        type: 'radar',
        data: {
            labels: ['Asistencia (+)', 'Ausentismo (−)', 'Tardanza (−)', 'Puntualidad (+)'],
            datasets: [
                { label:'Pre-Test',  data:preData,  backgroundColor:'rgba(244,63,94,.15)',  borderColor:colorPre,  pointBackgroundColor:colorPre,  borderWidth:2 },
                { label:'Post-Test', data:postData, backgroundColor:'rgba(16,185,129,.15)', borderColor:colorPost, pointBackgroundColor:colorPost, borderWidth:2 },
            ]
        },
        options: {
            responsive:true, maintainAspectRatio:false,
            plugins: { datalabels: { display: false }, legend: { position:'bottom' } },
            scales:{ r:{ angleLines:{color:'rgba(0,0,0,.05)'}, grid:{color:'rgba(0,0,0,.05)'}, pointLabels:{font:{size:11,weight:'bold'},color:'#4B5563'}, ticks:{display:false,max:100} } },
            animation:{ duration:2500, easing:'easeOutQuart' }
        }
    });

    // ── 3 & 4. DONUTS PUNTUALIDAD ────────────────────────────────────
    const donutOpts = { cutout:'75%', plugins:{ legend:{display:false}, tooltip:{enabled:false}, datalabels:{display:false} }, animation:{duration:1500} };
    new Chart(document.getElementById('donutPreChart').getContext('2d'), {
        type:'doughnut', data:{ labels:['Puntualidad','Resto'], datasets:[{ data:[{{ number_format($preP, 2, '.', '') }}, 100-{{ number_format($preP, 2, '.', '') }}], backgroundColor:[colorPre,'#E5E7EB'], borderWidth:0 }] }, options:donutOpts
    });
    new Chart(document.getElementById('donutPostChart').getContext('2d'), {
        type:'doughnut', data:{ labels:['Puntualidad','Resto'], datasets:[{ data:[{{ number_format($postP, 2, '.', '') }}, 100-{{ number_format($postP, 2, '.', '') }}], backgroundColor:[colorPost,'#E5E7EB'], borderWidth:0 }] }, options:{...donutOpts, animation:{duration:1500,delay:500}}
    });

    // ── 5. PIE CHARTS ────────────────────────────────────────────────
    const createPie = (id, pre, post, baseColor) => {
        const el = document.getElementById(id);
        if(!el) return;
        new Chart(el.getContext('2d'), {
            type:'pie',
            plugins:[ChartDataLabels],
            data:{ labels:['Pre-Test','Post-Test'], datasets:[{ data:[pre,post], backgroundColor:['#E5E7EB', baseColor], borderWidth:2, borderColor:'#fff', hoverOffset:12 }] },
            options:{
                responsive:true, maintainAspectRatio:false, layout:{padding:15},
                plugins:{
                    legend:{position:'bottom', labels:{font:{size:13,weight:'700'}, color:'#374151', padding:20, usePointStyle:true, pointStyle:'circle'}},
                    datalabels:{color:'#fff', font:{weight:'900',size:16}, formatter:v=>Number(v).toFixed(1)+'%', textShadowBlur:6, textShadowColor:'rgba(0,0,0,.5)', align:'center', anchor:'center'},
                    tooltip:{backgroundColor:'rgba(15,23,42,.95)', padding:12, cornerRadius:8}
                },
                animation:{animateScale:true, animateRotate:true, duration:2000}
            }
        });
    };

    createPie('pieAsistencia',  {{ number_format($preA, 2, '.', '') }},   {{ number_format($postA, 2, '.', '') }},   '#16A34A');
    createPie('pieAusentismo',  {{ number_format($preAus, 2, '.', '') }}, {{ number_format($postAus, 2, '.', '') }}, '#DC2626');
    createPie('pieTardanza',    {{ number_format($preT, 2, '.', '') }},   {{ number_format($postT, 2, '.', '') }},   '#EA580C');
    createPie('piePuntualidad', {{ number_format($preP, 2, '.', '') }},   {{ number_format($postP, 2, '.', '') }},   '#16A34A');

    // ── 6. APEX CHART: GROUPED BAR PRE vs POST ──
    if (document.getElementById('apexEvolucion')) {
        new ApexCharts(document.getElementById('apexEvolucion'), {
            chart: { 
                type: 'line', 
                height: 380, 
                toolbar: { show: false }, 
                fontFamily: 'Plus Jakarta Sans, sans-serif',
                dropShadow: { enabled: true, color: '#000', top: 18, left: 7, blur: 10, opacity: 0.1 },
                animations: { enabled: true, easing: 'easeinout', speed: 900 } 
            },
            stroke: { width: 4, curve: 'smooth' },
            series: [
                { name: 'Pre-Test (Dic 2025)', data: [{{ number_format($preA, 2, '.', '') }}, {{ number_format($preAus, 2, '.', '') }}, {{ number_format($preT, 2, '.', '') }}, {{ number_format($preP, 2, '.', '') }}] },
                { name: 'Post-Test (Abr 2026)', data: [{{ number_format($postA, 2, '.', '') }}, {{ number_format($postAus, 2, '.', '') }}, {{ number_format($postT, 2, '.', '') }}, {{ number_format($postP, 2, '.', '') }}] }
            ],
            colors: ['#f43f5e', '#10b981'],
            markers: { size: 6, strokeWidth: 3, hover: { size: 8 } },
            xaxis: { 
                categories: ['Asistencia', 'Ausentismo', 'Tardanza', 'Puntualidad'], 
                labels: { style: { fontSize: '13px', fontWeight: '700', colors: '#475569', fontFamily: 'Plus Jakarta Sans, sans-serif' } } 
            },
            yaxis: { 
                max: 110, min: 0, tickAmount: 5, 
                labels: { formatter: v => v.toFixed(0) + '%', style: { fontSize: '12px', colors: '#94a3b8', fontFamily: 'Plus Jakarta Sans, sans-serif' } } 
            },
            dataLabels: { 
                enabled: true, 
                background: { enabled: true, padding: 4, borderRadius: 4, borderWidth: 0, opacity: 0.9 },
                formatter: v => v.toFixed(1) + '%', 
                style: { fontSize: '11px', fontWeight: '800', fontFamily: 'Plus Jakarta Sans, sans-serif' } 
            },
            legend: { position: 'top', horizontalAlign: 'right', fontWeight: '600', fontSize: '13px', fontFamily: 'Plus Jakarta Sans, sans-serif' },
            grid: { borderColor: '#f1f5f9', strokeDashArray: 4 },
            tooltip: { y: { formatter: v => v.toFixed(1) + '%' }, style: { fontSize: '13px', fontFamily: 'Plus Jakarta Sans, sans-serif' } }
        }).render();
    }

    // ── DataTables: Tabla Métricas ────────────────────────────────────
    $('#tabla-metricas').DataTable({
        dom: '<"flex flex-wrap items-center justify-between mb-4"<"text-sm text-gray-600"i><"flex gap-2"Bf>>tip',
        language: { url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json' },
        buttons: [{
            extend: 'excelHtml5',
            title: 'Métricas Personal Educativo — {{ collect($opciones)->firstWhere("mes", $mes)["label"] ?? "Reporte" }}',
            exportOptions: { columns: [1,2,3,4,5,6,7] }
        }],
        columnDefs: [{ orderable: false, targets: [0, 8] }],
        order: [[4, 'desc']],
        pageLength: 25,
    });
});
</script>
@endpush