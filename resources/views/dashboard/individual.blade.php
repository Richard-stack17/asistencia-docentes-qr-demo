@extends('layouts.app')

@section('title', 'Dashboard Individual — ' . $docente->nombres . ' ' . $docente->apellidos)

@section('content')
    @php
        $preA   = $kpisPreTest['asistencia']  ?? 0;
        $postA  = $kpisPostTest['asistencia'] ?? 0;
        $preAus = $kpisPreTest['ausentismo']  ?? 0;
        $postAus= $kpisPostTest['ausentismo'] ?? 0;
        $preT   = $kpisPreTest['tardanza']    ?? 0;
        $postT  = $kpisPostTest['tardanza']   ?? 0;
        $preP   = $kpisPreTest['puntualidad'] ?? 0;
        $postP  = $kpisPostTest['puntualidad'] ?? 0;

        $deltaA   = round($postA - $preA, 2);
        $deltaAus = round($postAus - $preAus, 2);
        $deltaT   = round($postT - $preT, 2);
        $deltaP   = round($postP - $preP, 2);
    @endphp
    <div class="max-w-7xl mx-auto px-6 py-10">
        <style>
            .header-split {
                display: flex;
                background: white;
                border-radius: 2.5rem;
                overflow: hidden;
                box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.08);
                border: 1px solid #f1f5f9;
                min-height: 380px;
            }

            .profile-branding {
                width: 280px;
                background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                padding: 2.5rem 1.5rem;
                position: relative;
                color: white;
                shrink: 0;
            }

            .photo-container {
                position: relative;
                width: 170px;
                height: 190px;
                margin-bottom: 1.5rem;
            }

            .photo-main {
                width: 100%;
                height: 100%;
                object-fit: cover;
                border-radius: 2rem;
                border: 1px solid rgba(255, 255, 255, 0.1);
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            }

            .photo-badge {
                position: absolute;
                bottom: -12px;
                left: 50%;
                transform: translateX(-50%);
                width: 42px;
                height: 42px;
                background: #1e3a8a;
                border-radius: 1rem;
                display: flex;
                align-items: center;
                justify-content: center;
                border: 4px solid #0f172a;
                box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
                z-index: 20;
            }

            .status-card {
                background: rgba(255, 255, 255, 0.05);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.1);
                padding: 1rem 1.5rem;
                border-radius: 1.25rem;
                width: 100%;
                max-width: 180px;
                text-align: center;
            }

            .analytics-content {
                flex: 1;
                padding: 2.5rem 3rem;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                background: #fff;
            }

            .kpi-grid-modern {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 1.25rem;
                margin: 2rem 0;
            }

            .kpi-card-modern {
                background: white;
                border: 1px solid #f1f5f9;
                border-radius: 2rem;
                padding: 1.75rem 1.25rem;
                display: flex;
                flex-direction: column;
                align-items: center;
                text-align: center;
                transition: all 0.3s ease;
            }

            .kpi-card-modern:hover {
                transform: translateY(-5px);
                box-shadow: 0 15px 35px rgba(0, 0, 0, 0.05);
                border-color: #e2e8f0;
            }

            .kpi-icon-circle {
                width: 40px;
                height: 40px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin-bottom: 1.25rem;
            }

            .progress-mini {
                width: 100%;
                height: 5px;
                background: #f1f5f9;
                border-radius: 10px;
                margin: 1.25rem 0;
                overflow: hidden;
            }

            .progress-bar-fill {
                height: 100%;
                border-radius: 10px;
            }

            .btn-report {
                background: #0f172a;
                color: white;
                padding: 0.85rem 2rem;
                border-radius: 1.25rem;
                font-weight: 700;
                display: flex;
                align-items: center;
                gap: 0.75rem;
                transition: all 0.3s;
                cursor: pointer;
            }

            .btn-report:hover {
                background: #1e293b;
                transform: translateX(5px);
            }

            @media (max-width: 1200px) {
                .kpi-grid-modern {
                    grid-template-columns: repeat(2, 1fr);
                }

                .header-split {
                    flex-direction: column;
                }

                .profile-branding {
                    width: 100%;
                    height: auto;
                }
            }
        </style>

        {{-- ââââââââââââââââââââââââââââââââââââââââââââââââââââââââââââââ --}}
        {{-- HEADER: Botón volver + Selector de mes --}}
        {{-- ââââââââââââââââââââââââââââââââââââââââââââââââââââââââââââââ --}}
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 mb-10">
            <a href="{{ route('dashboard.tesis', ['mes' => $mes, 'year' => $year]) }}"
                class="inline-flex items-center gap-3 text-sm font-black text-slate-500 hover:text-indigo-600 transition-all group">
                <div
                    class="w-10 h-10 rounded-xl bg-white shadow-sm border border-slate-100 flex items-center justify-center group-hover:bg-indigo-50 group-hover:border-indigo-200 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </div>
                VOLVER AL DASHBOARD
            </a>

            <form method="GET" action="{{ route('dashboard.individual', $docente->id_docente) }}"
                class="flex items-center gap-4 bg-white px-6 py-3 rounded-2xl shadow-sm border border-slate-100">
                <span class="text-[10px] text-slate-400 font-black uppercase tracking-[0.2em]">Seleccionar Período</span>
                <select name="mes" class="hidden">
                    @foreach($opciones as $op)
                        <option value="{{ $op['mes'] }}" {{ $mes == $op['mes'] ? 'selected' : '' }} data-year="{{ $op['year'] }}">
                            {{ $op['label'] }}
                        </option>
                    @endforeach
                </select>
                <input type="hidden" name="year" id="yi2" value="{{ $year }}">
                <select id="sel-ind"
                    class="text-xs border-none font-black bg-transparent outline-none cursor-pointer text-indigo-600"
                    onchange="
                                            var o=this.options[this.selectedIndex];
                                            this.form.elements['mes'].value=o.value;
                                            document.getElementById('yi2').value=o.dataset.year;
                                            this.form.submit();
                                        ">
                    @foreach($opciones as $op)
                        <option value="{{ $op['mes'] }}" data-year="{{ $op['year'] }}" {{ ($mes == $op['mes'] && $year == $op['year']) ? 'selected' : '' }}>
                            {{ strtoupper($op['label']) }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>

        {{-- ââââââââââââââââââââââââââââââââââââââââââââââââââââââââââââââ --}}
        {{-- PERFIL DEL DOCENTE â Elegant Split Layout --}}
        {{-- ââââââââââââââââââââââââââââââââââââââââââââââââââââââââââââââ --}}
        <div class="header-split mb-14">

            {{-- BLOQUE IZQUIERDO: BRANDING & PROFILE PHOTO --}}
            <div class="profile-branding">
                <div class="photo-container">
                    @if($docente->foto_url)
                        <img src="{{ $docente->foto_url }}" alt="{{ $docente->nombre_completo }}" class="photo-main" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                        <div class="photo-main bg-slate-800 items-center justify-center text-white text-6xl font-black" style="display:none;">
                            {{ $docente->iniciales }}
                        </div>
                    @else
                        <div class="photo-main bg-slate-800 flex items-center justify-center text-white text-6xl font-black">
                            {{ $docente->iniciales }}
                        </div>
                    @endif
                    <div class="photo-badge">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2L3 7v9c0 5 9 8 9 8s9-3 9-8V7l-9-5z" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </div>
                </div>

                <div class="status-card">
                    <p class="text-[10px] font-black text-slate-400 tracking-widest mb-1 uppercase">DOCENTE</p>
                    <div class="flex items-center justify-center gap-2">
                        <div class="w-2 h-2 rounded-full bg-emerald-500 shadow-[0_0_10px_rgba(16,185,129,0.5)]"></div>
                        <span class="text-xs font-bold text-white tracking-wide uppercase">Activo</span>
                    </div>
                </div>
            </div>

            {{-- BLOQUE DERECHO: ANALYTICS & INFO --}}
            <div class="analytics-content">
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <span class="text-amber-500">★</span>
                        <span class="text-[11px] font-black text-amber-600/70 tracking-[0.2em] uppercase">Perfil Docente</span>
                    </div>

                    <h1 class="text-4xl font-black text-slate-900 leading-tight mb-2 tracking-tighter">
                        {{ $docente->nombres }} <br>
                        <span class="text-slate-800 opacity-90">{{ $docente->apellidos }}</span>
                    </h1>

                    <div class="w-16 h-1.5 bg-orange-500 rounded-full mb-6"></div>

                    <div class="flex items-center gap-5 mt-4">
                        <div
                            class="w-[42px] h-[82px] rounded-full border-[2.5px] border-slate-900 bg-transparent flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6 text-slate-900" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 14l9-5-9-5-9 5 9 5z" />
                                <path
                                    d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 14l-.615-1.023A11.977 11.977 0 0012 10a11.977 11.977 0 00.615 2.977L12 14z" />
                            </svg>
                        </div>
                        <div class="flex flex-col justify-center">
                            <span class="text-[15px] font-semibold text-slate-900 uppercase tracking-[0.2em] mb-1">
                                {{ $docente->especialidad ?? 'COMUNICACIÓN' }}
                            </span>
                            <span class="text-[28px] font-black text-slate-900 uppercase tracking-tighter leading-none">
                                DEPARTAMENTO ACADÉMICO
                            </span>
                        </div>
                    </div>
                </div>

                {{-- KPI GRID --}}
                <div class="kpi-grid-modern">
                    @php
                        $modernKpis = [
                            [
                                'label' => 'ASISTENCIA',
                                'val' => $kpis['asistencia'],
                                'icon' => '✓',
                                'color' => '#10b981',
                                'bg' => '#ecfdf5',
                                'status' => $kpis['asistencia'] >= 90 ? 'Excelente asistencia' : ($kpis['asistencia'] >= 70 ? 'Asistencia regular' : 'Atención requerida')
                            ],
                            [
                                'label' => 'PUNTUALIDAD',
                                'val' => $kpis['puntualidad'],
                                'icon' => '🕒',
                                'color' => '#4f46e5',
                                'bg' => '#eef2ff',
                                'status' => $kpis['puntualidad'] >= 80 ? 'Muy puntual' : 'Mejora tu puntualidad'
                            ],
                            [
                                'label' => 'TARDANZA',
                                'val' => $kpis['tardanza'],
                                'icon' => '⚠',
                                'color' => '#f59e0b',
                                'bg' => '#fffbeb',
                                'status' => $kpis['tardanza'] < 10 ? 'Baja tardanza' : 'Atención requerida'
                            ],
                            [
                                'label' => 'AUSENTISMO',
                                'val' => $kpis['ausentismo'],
                                'icon' => '✖',
                                'color' => '#f43f5e',
                                'bg' => '#fff1f2',
                                'status' => $kpis['ausentismo'] < 10 ? 'Compromiso alto' : 'Atención requerida'
                            ],
                        ];
                    @endphp
                    @foreach($modernKpis as $m)
                        <div class="kpi-card-modern">
                            <div class="kpi-icon-circle" style="background: {{ $m['bg'] }}; color: {{ $m['color'] }}">
                                <span class="text-xl font-black">{{ $m['icon'] }}</span>
                            </div>
                            <p class="text-[10px] font-black text-slate-400 tracking-widest mb-1">{{ $m['label'] }}</p>
                            <p class="text-3xl font-black text-slate-800 tracking-tighter">{{ number_format($m['val'], 0) }}%
                            </p>

                            <div class="progress-mini">
                                <div class="progress-bar-fill" style="width: {{ $m['val'] }}%; background: {{ $m['color'] }}">
                                </div>
                            </div>

                            <p class="text-[10px] font-bold text-slate-400 italic">"{{ $m['status'] }}"</p>
                        </div>
                    @endforeach
                </div>

                {{-- BOTTOM BAR --}}
                <div class="flex items-center justify-between pt-6 border-t border-slate-50">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-slate-50 flex items-center justify-center text-slate-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-700">Comprometidos con la excelencia educativa</p>
                            <p class="text-[11px] font-medium text-slate-400">Tu dedicación inspira el futuro de nuestros
                                estudiantes.</p>
                        </div>
                    </div>

                    <a href="{{ route('dashboard.individual.pdf', ['id_docente' => $docente->id_docente, 'mes' => $mes, 'year' => $year]) }}"
                       class="btn-report bg-rose-600 hover:bg-rose-700 shadow-lg shadow-rose-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                        Exportar Reporte PDF
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M4 16v1a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3v-1m-4-4-4 4-4-4m4-4v12" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        {{-- ── 4 KPI CARDS SUPERIORES (DOCENTE) ─────────────────────────── --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">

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

        {{-- Transición de Impacto por Indicador --}}
        <div class="mb-8 mt-12 pt-8">
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight flex items-center gap-3">
                <svg class="w-8 h-8 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/></svg>
                Transición de Impacto por Indicador
            </h2>
            <p class="text-base text-gray-500 mt-2 ml-11">Comparación proporcional directa entre Pre-Test y Post-Test para cada métrica.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-16">
            @foreach([
                ['id' => 'pieAsistenciaIndividual',  'label' => 'Asistencia',  'pre' => $kpisPreTest['asistencia'],   'post' => $kpisPostTest['asistencia'],   'delta' => round($kpisPostTest['asistencia'] - $kpisPreTest['asistencia'], 1),   'positive_is_good' => true],
                ['id' => 'pieAusentismoIndividual', 'label' => 'Ausentismo', 'pre' => $kpisPreTest['ausentismo'], 'post' => $kpisPostTest['ausentismo'], 'delta' => round($kpisPostTest['ausentismo'] - $kpisPreTest['ausentismo'], 1), 'positive_is_good' => false],
                ['id' => 'pieTardanzaIndividual',   'label' => 'Tardanza',   'pre' => $kpisPreTest['tardanza'],   'post' => $kpisPostTest['tardanza'],   'delta' => round($kpisPostTest['tardanza'] - $kpisPreTest['tardanza'], 1),   'positive_is_good' => false],
                ['id' => 'piePuntualidadIndividual', 'label' => 'Puntualidad', 'pre' => $kpisPreTest['puntualidad'],   'post' => $kpisPostTest['puntualidad'],   'delta' => round($kpisPostTest['puntualidad'] - $kpisPreTest['puntualidad'], 1),   'positive_is_good' => true],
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

        {{-- Gráficos de Desempeño Individual --}}
        <div class="mb-8 mt-14 pt-8">
            <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight flex items-center gap-3">
                <svg class="w-7 h-7 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-2 1m2-1l-2-1m2 1v2.5M14 4l-2-1-2 1M4 7l2-1M4 7l2 1M4 7v2.5M12 21l-2-1m2 1l2-1m-2 1v-2.5M6 18l-2-1v-2.5M18 18l2-1v-2.5" />
                </svg>
                Gráficos de Desempeño Individual
            </h2>
            <p class="text-sm text-gray-500 mt-2 ml-10">Representación visual de la eficiencia del docente frente al
                estándar institucional.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">

            {{-- RADAR --}}
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                <h3 class="text-base font-bold text-gray-700 mb-4">Área de Eficiencia — Personal vs Institución</h3>
                <div class="h-80 relative"><canvas id="radarIndividual"></canvas></div>
                <div class="mt-4 flex flex-wrap gap-4 text-xs text-gray-500">
                    <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full inline-block"
                            style="background:#3B82F6"></span>Este docente</span>
                    <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full inline-block"
                            style="background:#D1D5DB"></span>Promedio institucional</span>
                </div>
            </div>

            {{-- DONUTS Pre vs Post --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 flex flex-col justify-center">
                <h3 class="text-base font-bold text-gray-700 mb-6">Puntualidad Pre vs Post</h3>
                <div class="flex flex-col gap-8">
                    <div class="flex flex-col items-center">
                        <div class="relative w-32 h-32">
                            <canvas id="donutIndPre"></canvas>
                            <p class="absolute inset-0 flex items-center justify-center font-black text-lg text-gray-700">
                                {{ number_format($kpisPreTest['puntualidad'], 1) }}%
                            </p>
                        </div>
                        <p class="mt-2 text-sm font-bold text-rose-500">Pre-Test (Dic 2025)</p>
                    </div>
                    <div class="flex flex-col items-center">
                        <div class="relative w-32 h-32">
                            <canvas id="donutIndPost"></canvas>
                            <p
                                class="absolute inset-0 flex items-center justify-center font-black text-lg text-emerald-600">
                                {{ number_format($kpisPostTest['puntualidad'], 1) }}%
                            </p>
                        </div>
                        <p class="mt-2 text-sm font-bold text-emerald-500">Post-Test (Abr 2026)</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- GRÁFICO DE PUNTOS (LÍNEAS) TENDENCIA TEMPORAL --}}
        <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-8 mb-12">
            <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                <svg class="w-6 h-6 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" />
                </svg>
                Evolución Temporal de Asistencias (Gráfico de Puntos)
            </h3>
            <div class="w-full h-[500px] relative">
                <div id="apexEvolucionInd" style="min-height: 500px;"></div>
            </div>
            <div class="mt-6 bg-indigo-50 border-l-4 border-indigo-500 rounded-lg p-5">
                <h4 class="text-indigo-800 font-bold text-sm uppercase tracking-wide mb-1">Análisis de Progreso Individual
                </h4>
                <p class="text-gray-700 text-sm leading-relaxed">
                    Este gráfico de puntos ilustra la evolución mensual de las marcaciones del docente.
                    Se observa el progreso entre la fase previa (Pre-Test) y la posterior a la implementación del QR
                    (Post-Test).
                </p>
            </div>
        </div>

        {{-- HISTORIAL DE MARCACIONES --}}
        <div class="mb-8 mt-14 pt-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight flex items-center gap-3">
                    <svg class="w-7 h-7 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Calendario de Marcaciones
                </h2>
                <p class="text-sm text-gray-500 mt-2 ml-10">Vista cronológica de registros diarios del mes seleccionado.</p>
            </div>
            <span
                class="text-xs text-gray-500 bg-white border border-gray-200 shadow-sm px-4 py-2 rounded-full font-bold uppercase tracking-widest shrink-0">
                {{ $historial->count() }} registros validos
            </span>
        </div>

        @php
            $asistenciaPorDia = [];
            foreach ($historial as $reg) {
                $asistenciaPorDia[$reg->fecha->format('Y-m-d')] = $reg;
            }

            $primerDia = \Carbon\Carbon::create($year, $mes, 1);
            $ultimoDia = $primerDia->copy()->endOfMonth();
            $diasEnMes = $ultimoDia->day;
            $diaSemanaInicio = $primerDia->dayOfWeek;
        @endphp

        <style>
            .calendar-grid {
                display: grid;
                grid-auto-flow: row;
                grid-template-columns: repeat(7, 1fr);
                gap: 12px;
                width: 100%;
            }

            .calendar-cell {
                min-height: 120px;
                border-radius: 20px;
                transition: all 0.2s ease;
                border: 1px solid #F1F5F9;
                background: #FFFFFF;
                display: flex;
                flex-direction: column;
                padding: 1rem;
            }

            .calendar-cell:hover {
                border-color: #E2E8F0;
                background: #F8FAFC;
            }

            .day-header {
                height: 40px;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 12px;
                font-weight: 800;
                font-size: 11px;
                letter-spacing: 0.1em;
                color: white;
                margin-bottom: 4px;
            }

            .status-badge {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 4px 10px;
                border-radius: 8px;
                font-size: 10px;
                font-weight: 700;
            }
        </style>


        <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden mb-12">
            {{-- Header Superior --}}
            <div class="border-b border-gray-100 p-8 flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="flex items-center gap-4">
                    <div
                        class="w-12 h-12 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-100">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Calendario de Marcaciones</h3>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest">
                            {{ \Carbon\Carbon::create($year, $mes, 1)->locale('es')->isoFormat('MMMM [de] YYYY') }}
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-2 bg-gray-50 px-4 py-2 rounded-xl">
                    <span class="text-xs font-bold text-gray-600 uppercase tracking-wider">{{ $historial->count() }}
                        Marcaciones</span>
                </div>
            </div>

            <div class="p-8">
                <div class="calendar-grid">
                    {{-- Headers --}}
                    @php
                        $diasSemana = [
                            ['s' => 'LUN', 'bg' => '#00D1FF'],
                            ['s' => 'MAR', 'bg' => '#00D1FF'],
                            ['s' => 'MIE', 'bg' => '#00D1FF'],
                            ['s' => 'JUE', 'bg' => '#00D1FF'],
                            ['s' => 'VIE', 'bg' => '#00D1FF'],
                            ['s' => 'SAB', 'bg' => '#94A3B8'],
                            ['s' => 'DOM', 'bg' => '#94A3B8'],
                        ];
                    @endphp
                    @foreach($diasSemana as $d)
                        <div class="day-header" style="background-color: {{ $d['bg'] }}">
                            {{ $d['s'] }}
                        </div>
                    @endforeach

                    {{-- Cuerpo --}}
                    @php
                        $ajusteInicio = ($diaSemanaInicio == 0) ? 6 : $diaSemanaInicio - 1;
                    @endphp

                    @for($i = 0; $i < $ajusteInicio; $i++)
                        <div class="bg-gray-50/30 rounded-2xl border border-dashed border-gray-100"></div>
                    @endfor

                    @for($dia = 1; $dia <= $diasEnMes; $dia++)
                        @php
                            $fechaActualObj = \Carbon\Carbon::create($year, $mes, $dia);
                            $fechaKey = $fechaActualObj->format('Y-m-d');
                            $registro = $asistenciaPorDia[$fechaKey] ?? null;
                            $dw = $fechaActualObj->dayOfWeek;
                            $esFinDeSemana = ($dw == 0 || $dw == 6);
                        @endphp

                        <div class="calendar-cell @if($esFinDeSemana && !$registro) bg-gray-50/50 @endif">
                            <span class="text-base font-bold text-gray-800 mb-4">{{ $dia }}</span>

                            <div class="flex-grow flex flex-col justify-end space-y-2">
                                @if($registro)
                                    @php
                                        $est = strtoupper(trim($registro->estado_asist));
                                        $meta = match ($est) {
                                            'PUNTUAL' => ['c' => '#059669', 'bg' => '#ECFDF5', 't' => 'PUNTUAL'],
                                            'TARDANZA' => ['c' => '#D97706', 'bg' => '#FFFBEB', 't' => 'TARDANZA'],
                                            'FALTA' => ['c' => '#DC2626', 'bg' => '#FEF2F2', 't' => 'FALTA'],
                                            'JUSTIFICADO' => ['c' => '#2563EB', 'bg' => '#EFF6FF', 't' => 'JUSTIFICADO'],
                                            default => ['c' => '#4B5563', 'bg' => '#F3F4F6', 't' => $registro->estado_asist]
                                        };
                                    @endphp
                                    <div>
                                        <div class="status-badge"
                                            style="color: {{ $meta['c'] }}; background-color: {{ $meta['bg'] }}">
                                            {{ $meta['t'] }}
                                        </div>
                                    </div>
                                    @if($registro->hora_escaneo)
                                        <div class="flex items-center gap-1.5 text-gray-500 font-medium px-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <span
                                                class="text-[10px]">{{ \Carbon\Carbon::parse($registro->hora_escaneo)->format('h:i A') }}</span>
                                        </div>
                                    @endif
                                @elseif($esFinDeSemana)
                                    <span class="text-[10px] font-bold text-gray-400 tracking-wider">DESCANSO</span>
                                @else
                                    <span class="text-[10px] font-medium text-gray-300">--</span>
                                @endif
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </div>

        {{-- ââ SECCIÃN DE DEPURACIÃN (Solo visible con ?debug=1) ââ --}}
        @if(request('debug'))
            <div class="mt-20 p-6 bg-slate-900 rounded-3xl border border-slate-700 shadow-2xl overflow-hidden">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-3 h-3 bg-red-500 rounded-full animate-pulse"></div>
                    <h2 class="text-xl font-black text-white uppercase tracking-tighter">Panel de Diagnóstico Técnico</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-widest">KPIs Pre-Test (Dic 2025)</p>
                        <pre
                            class="p-4 bg-slate-800 rounded-xl text-emerald-400 text-[10px] font-mono overflow-auto border border-slate-700">{{ json_encode($kpisPreTest, JSON_PRETTY_PRINT) }}</pre>
                    </div>
                    <div class="space-y-2">
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-widest">KPIs Post-Test (Abr 2026)</p>
                        <pre
                            class="p-4 bg-slate-800 rounded-xl text-blue-400 text-[10px] font-mono overflow-auto border border-slate-700">{{ json_encode($kpisPostTest, JSON_PRETTY_PRINT) }}</pre>
                    </div>
                    <div class="md:col-span-2 space-y-2">
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-widest">Metadatos de la Solicitud</p>
                        <div class="p-4 bg-slate-800 rounded-xl border border-slate-700">
                            <ul class="text-[10px] font-mono text-slate-300 space-y-1">
                                <li><strong>ID Docente:</strong> {{ $docente->id_docente }}</li>
                                <li><strong>Mes Seleccionado:</strong> {{ $mes }}</li>
                                <li><strong>Año Seleccionado:</strong> {{ $year }}</li>
                                <li><strong>Registros Historial:</strong> {{ $historial->count() }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>{{-- /max-w-7xl --}}

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const colorDocente = '#3B82F6';
            const colorInst = '#9CA3AF';
            const colorPre = '#F43F5E';
            const colorPost = '#10B981';

            const dataDocente = [{{ $kpis['asistencia'] }}, {{ $kpis['ausentismo'] }}, {{ $kpis['tardanza'] }}, {{ $kpis['puntualidad'] }}];
            const dataInst = [{{ $promedioInstitucional['asistencia'] }}, {{ $promedioInstitucional['ausentismo'] }}, {{ $promedioInstitucional['tardanza'] }}, {{ $promedioInstitucional['puntualidad'] }}];

            // ââ RADAR INDIVIDUAL âââââââââââââââââââââââââââââââââââââââââââââ
            new Chart(document.getElementById('radarIndividual').getContext('2d'), {
                type: 'radar',
                data: {
                    labels: ['Asistencia', 'Ausentismo', 'Tardanza', 'Puntualidad'],
                    datasets: [
                        {
                            label: '{{ $docente->nombres }} {{ $docente->apellidos }}',
                            data: dataDocente,
                            backgroundColor: 'rgba(59,130,246,.2)',
                            borderColor: colorDocente,
                            pointBackgroundColor: colorDocente,
                            pointRadius: 5,
                            borderWidth: 2.5
                        },
                        {
                            label: 'Promedio Inst.',
                            data: dataInst,
                            backgroundColor: 'rgba(156,163,175,.15)',
                            borderColor: colorInst,
                            pointBackgroundColor: colorInst,
                            pointRadius: 4,
                            borderWidth: 2,
                            borderDash: [5, 5]
                        }
                    ]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    scales: {
                        r: {
                            angleLines: { color: 'rgba(0,0,0,.06)' },
                            grid: { color: 'rgba(0,0,0,.06)' },
                            pointLabels: { font: { size: 12, weight: 'bold' }, color: '#374151' },
                            ticks: { display: false, max: 100 }
                        }
                    },
                    plugins: { legend: { position: 'bottom', labels: { font: { weight: '600' }, usePointStyle: true, pointStyle: 'circle' } }, datalabels: { display: false } },
                    animation: { duration: 2000, easing: 'easeOutQuart' }
                }
            });

            // ââ DONUT PRE ââââââââââââââââââââââââââââââââââââââââââââââââââââ
            new Chart(document.getElementById('donutIndPre').getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Puntualidad', 'Resto'],
                    datasets: [{ data: [{{ $kpisPreTest['puntualidad'] }}, Math.max(0, 100 -{{ $kpisPreTest['puntualidad'] }})], backgroundColor: [colorPre, '#E5E7EB'], borderWidth: 0 }]
                },
                options: { cutout: '72%', plugins: { legend: { display: false }, tooltip: { enabled: false }, datalabels: { display: false } }, animation: { duration: 1500 } }
            });

            // ââ DONUT POST âââââââââââââââââââââââââââââââââââââââââââââââââââ
            new Chart(document.getElementById('donutIndPost').getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Puntualidad', 'Resto'],
                    datasets: [{ data: [{{ $kpisPostTest['puntualidad'] }}, Math.max(0, 100 -{{ $kpisPostTest['puntualidad'] }})], backgroundColor: [colorPost, '#E5E7EB'], borderWidth: 0 }]
                },
                options: { cutout: '72%', plugins: { legend: { display: false }, tooltip: { enabled: false }, datalabels: { display: false } }, animation: { duration: 1500, delay: 400 } }
            });

            // ââ PIE CHARTS FOR INDIVIDUAL METRICS âââââââââââââââââââââââââââââââ
            const createPie = (id, pre, post, baseColor) => {
                const el = document.getElementById(id);
                if (!el) return;
                new Chart(el.getContext('2d'), {
                    type: 'pie',
                    plugins: [ChartDataLabels],
                    data: { labels: ['Pre-Test', 'Post-Test'], datasets: [{ data: [pre, post], backgroundColor: ['#E5E7EB', baseColor], borderWidth: 2, borderColor: '#fff', hoverOffset: 12 }] },
                    options: {
                        responsive: true, maintainAspectRatio: false, layout: { padding: 15 },
                        plugins: {
                            legend: { position: 'bottom', labels: { font: { size: 13, weight: '700' }, color: '#374151', padding: 20, usePointStyle: true, pointStyle: 'circle' } },
                            datalabels: { color: '#fff', font: { weight: '900', size: 16 }, formatter: v => Number(v).toFixed(1) + '%', textShadowBlur: 6, textShadowColor: 'rgba(0,0,0,.5)', align: 'center', anchor: 'center' },
                            tooltip: { backgroundColor: 'rgba(15,23,42,.95)', padding: 12, cornerRadius: 8 }
                        },
                        animation: { animateScale: true, animateRotate: true, duration: 2000 }
                    }
                });
            };

            createPie('pieAsistenciaIndividual',  {{ $preA }}, {{ $postA }}, '#16A34A');
            createPie('pieAusentismoIndividual', {{ $preAus }}, {{ $postAus }}, '#DC2626');
            createPie('pieTardanzaIndividual', {{ $preT }}, {{ $postT }}, '#EA580C');
            createPie('piePuntualidadIndividual', {{ $preP }}, {{ $postP }}, '#16A34A');

                        // ââ APEX CHART INDIVIDUAL: GROUPED BAR PRE vs POST ââ
            if (document.getElementById('apexEvolucionInd')) {
                new ApexCharts(document.getElementById('apexEvolucionInd'), {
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
        });
    </script>
@endpush