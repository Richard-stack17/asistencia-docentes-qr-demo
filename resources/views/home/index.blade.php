@extends('layouts.app')

@section('title', config('app.institution_name') . ' — Sistema de Asistencia QR')

@section('content')
@if(session('usuario_id'))
    {{-- ════════════════════════════════════════════════════════════════
         VISTA AUTENTICADA — Espacio de trabajo limpio (sin navbar/logo duplicado)
         ════════════════════════════════════════════════════════════════ --}}
    @php
        $rolLower = strtolower((string) session('nombre_rol'));
        $esDirector = in_array($rolLower, ['director', 'administrador']);
    @endphp
    <div class="pg-wrap">
        <div class="mx-auto max-w-7xl space-y-6">

            {{-- Encabezado ejecutivo con identidad visual --}}
            <div class="relative overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 px-6 py-6 text-white shadow-sm"
                 style="background: linear-gradient(125deg, #0f172a 0%, #1e293b 65%, #0f172a 100%);">
                <div class="pointer-events-none absolute -right-12 -top-12 h-48 w-48 rounded-full opacity-20"
                     style="background: radial-gradient(circle, #f97316, transparent 70%);"></div>
                <div class="relative z-10 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-orange-400">
                            {{ config('app.institution_name') }} · Rol {{ ucfirst($rolLower ?: 'usuario') }}
                        </p>
                        <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-white">
                            Resumen Institucional
                        </h1>
                        <p class="mt-1 text-sm text-slate-300">
                            Panorama en vivo de puntualidad, asistencia efectiva y últimas marcaciones QR.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        @if($esDirector)
                            <a href="{{ route('director.justificaciones') }}"
                               class="inline-flex h-9 items-center gap-2 rounded-lg border border-amber-400/30 bg-amber-500/15 px-3.5 text-xs font-semibold text-amber-200 transition hover:bg-amber-500/25">
                                Justificaciones
                                @if($justificacionesPendientes > 0)
                                    <span class="rounded-full bg-amber-400 px-1.5 py-0.5 text-[10px] font-extrabold text-slate-950 tabular-nums">
                                        {{ $justificacionesPendientes }}
                                    </span>
                                @endif
                            </a>
                            <a href="{{ route('asistencias.index') }}"
                               class="inline-flex h-9 items-center gap-2 rounded-lg border border-slate-600 bg-slate-800 px-3.5 text-xs font-semibold text-slate-100 transition hover:bg-slate-700">
                                Ver asistencias
                            </a>
                            <a href="{{ route('dashboard.tesis') }}"
                               class="inline-flex h-9 items-center gap-2 rounded-lg bg-orange-500 px-4 text-xs font-bold text-white shadow-sm transition hover:bg-orange-600">
                                Dashboard Tesis →
                            </a>
                        @else
                            <a href="{{ route('asistencias.personal') }}"
                               class="inline-flex h-9 items-center gap-2 rounded-lg border border-slate-600 bg-slate-800 px-3.5 text-xs font-semibold text-slate-100 transition hover:bg-slate-700">
                                Mis asistencias
                            </a>
                            <a href="{{ route('asistencia.escanear') }}"
                               class="inline-flex h-9 items-center gap-2 rounded-lg bg-orange-500 px-4 text-xs font-bold text-white shadow-sm transition hover:bg-orange-600">
                                Abrir escáner QR →
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            {{-- KPIs con la paleta ejecutiva del Dashboard Tesis --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                {{-- Asistencia efectiva --}}
                <div class="relative overflow-hidden rounded-2xl p-5 text-white shadow-md transition-transform duration-200 hover:-translate-y-0.5"
                     style="background: linear-gradient(135deg, #10B981, #0D9488);">
                    <div class="pointer-events-none absolute -right-4 -top-4 opacity-15">
                        <svg class="h-24 w-24" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p class="relative z-10 text-[11px] font-bold uppercase tracking-widest text-emerald-100">Asistencia efectiva</p>
                    <p class="relative z-10 mt-2 text-4xl font-black tracking-tight tabular-nums">{{ number_format($asistenciaPost, 1) }}%</p>
                    <div class="relative z-10 mt-3 flex items-center justify-between border-t border-white/20 pt-2.5 text-[11px] font-semibold text-emerald-50">
                        <span>{{ $periodoPostLabel }}</span>
                        <span class="rounded bg-black/15 px-1.5 py-0.5 tabular-nums">{{ number_format($totalAsistencias) }} reg.</span>
                    </div>
                </div>

                {{-- Puntualidad --}}
                <div class="relative overflow-hidden rounded-2xl p-5 text-white shadow-md transition-transform duration-200 hover:-translate-y-0.5"
                     style="background: linear-gradient(135deg, #3B82F6, #4F46E5);">
                    <div class="pointer-events-none absolute -right-4 -top-4 opacity-15">
                        <svg class="h-24 w-24" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p class="relative z-10 text-[11px] font-bold uppercase tracking-widest text-blue-100">Puntualidad</p>
                    <p class="relative z-10 mt-2 text-4xl font-black tracking-tight tabular-nums">{{ number_format($puntualidadPost, 1) }}%</p>
                    <div class="relative z-10 mt-3 flex items-center justify-between border-t border-white/20 pt-2.5 text-[11px] font-semibold text-blue-50">
                        <span>vs. {{ $periodoPreLabel }}</span>
                        <span class="rounded bg-black/15 px-1.5 py-0.5 tabular-nums">{{ $deltaPuntualidad >= 0 ? '+' : '' }}{{ number_format($deltaPuntualidad, 1) }} pts</span>
                    </div>
                </div>

                {{-- Personal activo --}}
                <div class="relative overflow-hidden rounded-2xl p-5 text-white shadow-md transition-transform duration-200 hover:-translate-y-0.5"
                     style="background: linear-gradient(135deg, #0F172A, #334155);">
                    <div class="pointer-events-none absolute -right-4 -top-4 opacity-15">
                        <svg class="h-24 w-24" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <p class="relative z-10 text-[11px] font-bold uppercase tracking-widest text-slate-300">Personal activo</p>
                    <p class="relative z-10 mt-2 text-4xl font-black tracking-tight tabular-nums">{{ $totalDocentes }}</p>
                    <div class="relative z-10 mt-3 flex items-center justify-between border-t border-white/15 pt-2.5 text-[11px] font-semibold text-slate-300">
                        <span>Padrón habilitado</span>
                        <span class="rounded bg-orange-500/25 px-1.5 py-0.5 text-orange-200">QR Base64</span>
                    </div>
                </div>

                {{-- Justificaciones pendientes --}}
                <div class="relative overflow-hidden rounded-2xl p-5 text-white shadow-md transition-transform duration-200 hover:-translate-y-0.5"
                     style="background: linear-gradient(135deg, #F59E0B, #EA580C);">
                    <div class="pointer-events-none absolute -right-4 -top-4 opacity-15">
                        <svg class="h-24 w-24" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <p class="relative z-10 text-[11px] font-bold uppercase tracking-widest text-amber-100">Por revisar</p>
                    <p class="relative z-10 mt-2 text-4xl font-black tracking-tight tabular-nums">{{ $justificacionesPendientes }}</p>
                    <div class="relative z-10 mt-3 flex items-center justify-between border-t border-white/20 pt-2.5 text-[11px] font-semibold text-amber-50">
                        <span>Justificaciones</span>
                        <span class="rounded bg-black/15 px-1.5 py-0.5">Pendientes</span>
                    </div>
                </div>
            </div>

            {{-- Últimas marcaciones + Accesos rápidos --}}
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <div class="lg:col-span-8 rounded-xl border border-slate-200 bg-white shadow-2xs overflow-hidden">
                    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3.5">
                        <h2 class="text-sm font-bold text-slate-900">Últimas marcaciones registradas</h2>
                        @if($esDirector)
                            <a href="{{ route('asistencias.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">
                                Ver todas →
                            </a>
                        @endif
                    </div>
                    <div class="overflow-x-auto">
                        <table class="pg-table">
                            <thead>
                                <tr>
                                    <th style="cursor:default;">Personal</th>
                                    <th style="cursor:default;">Fecha</th>
                                    <th style="cursor:default;">Hora</th>
                                    <th style="cursor:default;text-align:right;">Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentMarcaciones as $m)
                                    @php
                                        $doc = $m->docente;
                                        $stMap = ['PUNTUAL' => 'badge-green', 'TARDANZA' => 'badge-yellow', 'FALTA' => 'badge-red', 'JUSTIFICADO' => 'badge-blue'];
                                        $stBadge = $stMap[strtoupper((string) $m->estado_asist)] ?? 'badge-gray';
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="flex items-center gap-2.5">
                                                @if($doc?->foto_url)
                                                    <img src="{{ $doc->foto_url }}" alt="{{ $doc->nombre_completo }}" class="h-8 w-8 rounded-lg object-cover border border-slate-200 shrink-0" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                                                    <div class="pg-avatar-initials h-8 w-8 rounded-lg text-[10px]" style="display:none;">{{ $doc->iniciales }}</div>
                                                @else
                                                    <div class="pg-avatar-initials h-8 w-8 rounded-lg text-[10px]">{{ $doc?->iniciales ?? '??' }}</div>
                                                @endif
                                                <div class="min-w-0">
                                                    <p class="truncate font-semibold text-slate-900">{{ $doc?->nombres ?? '—' }} {{ $doc?->apellidos ?? '' }}</p>
                                                    <p class="text-[11px] font-medium text-slate-400">{{ ucfirst($doc?->cargo ?? 'Personal') }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="whitespace-nowrap text-slate-600 tabular-nums">{{ \Carbon\Carbon::parse($m->fecha)->format('d/m/Y') }}</td>
                                        <td class="whitespace-nowrap text-slate-600 tabular-nums">{{ $m->hora_escaneo ? \Carbon\Carbon::parse($m->hora_escaneo)->format('H:i:s') : '—' }}</td>
                                        <td style="text-align:right;">
                                            <span class="badge {{ $stBadge }}">{{ ucfirst(strtolower((string) $m->estado_asist)) }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-10 text-center text-xs text-slate-400">Sin marcaciones disponibles.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="lg:col-span-4 rounded-xl border border-slate-200 bg-white p-5 shadow-2xs">
                    <h2 class="text-sm font-bold text-slate-900">Accesos del módulo</h2>
                    <div class="mt-4 divide-y divide-slate-100 text-sm">
                        @if($esDirector)
                            <a href="{{ route('docentes.index') }}" class="flex items-center justify-between py-3 text-slate-700 hover:text-slate-950 transition">
                                <span>Personal educativo</span>
                                <span class="text-xs font-semibold text-slate-400 tabular-nums">{{ $totalDocentes }} →</span>
                            </a>
                            <a href="{{ route('dashboard.metricas') }}" class="flex items-center justify-between py-3 text-slate-700 hover:text-slate-950 transition">
                                <span>Métricas por docente</span>
                                <span class="text-xs font-semibold text-slate-400">Abrir →</span>
                            </a>
                            <a href="{{ route('director.justificaciones') }}" class="flex items-center justify-between py-3 text-slate-700 hover:text-slate-950 transition">
                                <span>Cola de justificaciones</span>
                                <span class="text-xs font-semibold text-amber-700 tabular-nums">{{ $justificacionesPendientes }} pend. →</span>
                            </a>
                            <a href="{{ route('auditorias.index') }}" class="flex items-center justify-between py-3 text-slate-700 hover:text-slate-950 transition">
                                <span>Registro de auditorías</span>
                                <span class="text-xs font-semibold text-slate-400">Abrir →</span>
                            </a>
                            <a href="{{ route('usuarios.index') }}" class="flex items-center justify-between py-3 text-slate-700 hover:text-slate-950 transition">
                                <span>Usuarios y roles</span>
                                <span class="text-xs font-semibold text-slate-400">Abrir →</span>
                            </a>
                        @else
                            <a href="{{ route('asistencia.escanear') }}" class="flex items-center justify-between py-3 text-slate-700 hover:text-slate-950 transition">
                                <span>Escáner QR de ingreso</span>
                                <span class="text-xs font-semibold text-slate-400">Abrir →</span>
                            </a>
                            <a href="{{ route('asistencias.personal') }}" class="flex items-center justify-between py-3 text-slate-700 hover:text-slate-950 transition">
                                <span>Mi historial de asistencias</span>
                                <span class="text-xs font-semibold text-slate-400">Abrir →</span>
                            </a>
                        @endif
                    </div>

                    <div class="mt-5 rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-xs text-slate-600">
                        <span class="font-semibold text-slate-800">Entorno protegido:</span> PostgreSQL Supabase con RLS activo y middleware de solo lectura.
                    </div>
                </div>
            </div>
        </div>
    </div>
@else
    {{-- ════════════════════════════════════════════════════════════════
         VISTA PÚBLICA EDITORIAL (sin sidebar, cero clichés de IA)
         ════════════════════════════════════════════════════════════════ --}}
    <div class="min-h-screen bg-white text-slate-900">

        {{-- Navbar superior limpia --}}
        <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur-sm">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-3.5">
                <a href="{{ route('home') }}" class="flex items-center gap-3 text-slate-900 no-underline">
                    <img src="{{ asset('images/logo-brand-dark.svg') }}"
                         alt="{{ config('app.institution_name') }}"
                         class="h-9 w-9 shrink-0">
                    <div class="leading-tight">
                        <span class="block text-sm font-bold tracking-tight text-slate-900">
                            {{ config('app.institution_name') }}
                        </span>
                        <span class="block text-[11px] font-medium text-slate-500">
                            Control de asistencia QR
                        </span>
                    </div>
                </a>

                <nav class="hidden items-center gap-7 text-sm font-medium text-slate-600 md:flex">
                    <a href="#capacidades" class="transition-colors hover:text-slate-950">Capacidades</a>
                    <a href="#indicadores" class="transition-colors hover:text-slate-950">Indicadores</a>
                    <a href="#arquitectura" class="transition-colors hover:text-slate-950">Arquitectura</a>
                </nav>

                <a href="{{ route('login') }}"
                   class="inline-flex h-9 items-center gap-2 rounded-lg bg-slate-900 px-4 text-sm font-semibold text-white shadow-2xs transition hover:bg-slate-800">
                    Intranet · Probar Demo
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/>
                    </svg>
                </a>
            </div>
        </header>

        {{-- Hero editorial de 2 columnas con vista previa real de la BD --}}
        <section class="border-b border-slate-200 bg-slate-50/70">
            <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-12 px-6 py-16 lg:grid-cols-12 lg:py-20">

                {{-- Columna izquierda --}}
                <div class="lg:col-span-6">
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-orange-600">
                        Sistema Académico · Demo de Solo Lectura
                    </p>

                    <h1 class="mt-4 text-4xl font-extrabold leading-[1.08] tracking-tight text-slate-950 sm:text-5xl">
                        Asistencia docente por QR con analítica e historial auditable
                    </h1>

                    <p class="mt-5 max-w-xl text-base leading-relaxed text-slate-600">
                        Plataforma construida en <strong class="font-semibold text-slate-900">Laravel 12</strong> y <strong class="font-semibold text-slate-900">PostgreSQL (Supabase)</strong> para registrar marcaciones en tiempo real, priorizar justificaciones y comparar el impacto entre el control manual y QR.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <a href="{{ route('login') }}"
                           class="inline-flex h-11 items-center gap-2 rounded-lg bg-orange-500 px-6 text-sm font-semibold text-white shadow-xs transition hover:bg-orange-600">
                            Ingresar a Intranet (Demo)
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/>
                            </svg>
                        </a>

                        @if(config('app.demo_mode'))
                            <form method="POST" action="{{ route('demo.login', 'director') }}">
                                @csrf
                                <button type="submit"
                                        class="inline-flex h-11 cursor-pointer items-center gap-2 rounded-lg border border-slate-300 bg-white px-6 text-sm font-semibold text-slate-800 shadow-2xs transition hover:bg-slate-50">
                                    Acceso Directo Director
                                </button>
                            </form>
                        @endif
                    </div>

                    <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-2 border-t border-slate-200 pt-5 text-xs font-medium text-slate-500">
                        <span class="tabular-nums">{{ $totalDocentes }} docentes activos</span>
                        <span class="tabular-nums">{{ number_format($totalAsistencias) }} marcaciones válidas</span>
                        <span>Datos 100% ficticios</span>
                        <span>RLS 21/21 tablas</span>
                    </div>
                </div>

                {{-- Columna derecha: Vista previa realista con datos reales de Supabase --}}
                <div class="lg:col-span-6">
                    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 bg-slate-50 px-5 py-3">
                            <div class="flex items-center gap-2">
                                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                <span class="text-xs font-semibold text-slate-800">Marcaciones recientes · Post-Test</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700 tabular-nums">
                                    Puntualidad {{ number_format($puntualidadPost, 1) }}%
                                </span>
                                <span class="text-[11px] font-semibold text-slate-500 tabular-nums">
                                    {{ $deltaPuntualidad >= 0 ? '+' : '' }}{{ number_format($deltaPuntualidad, 1) }} pts
                                </span>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full border-collapse text-left text-xs">
                                <thead>
                                    <tr class="border-b border-slate-100 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                                        <th class="px-5 py-2.5">Docente / Personal</th>
                                        <th class="px-3 py-2.5">Fecha</th>
                                        <th class="px-3 py-2.5">Hora</th>
                                        <th class="px-5 py-2.5 text-right">Estado</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse($recentMarcaciones as $m)
                                        @php
                                            $doc = $m->docente;
                                            $pillClass = match(strtoupper((string) $m->estado_asist)) {
                                                'PUNTUAL'     => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                                'TARDANZA'    => 'bg-amber-50 text-amber-800 border-amber-200',
                                                'FALTA'       => 'bg-rose-50 text-rose-700 border-rose-200',
                                                'JUSTIFICADO' => 'bg-blue-50 text-blue-700 border-blue-200',
                                                default       => 'bg-slate-50 text-slate-600 border-slate-200',
                                            };
                                        @endphp
                                        <tr class="hover:bg-slate-50/60">
                                            <td class="px-5 py-3">
                                                <div class="flex items-center gap-2.5">
                                                    @if($doc?->foto_url)
                                                        <img src="{{ $doc->foto_url }}" alt="{{ $doc->nombre_completo }}" class="h-7 w-7 rounded-md object-cover border border-slate-200 shrink-0" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                                                        <span class="hidden h-7 w-7 shrink-0 items-center justify-center rounded-md bg-slate-100 text-[10px] font-bold text-slate-700">{{ $doc->iniciales }}</span>
                                                    @else
                                                        <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-md bg-slate-100 text-[10px] font-bold text-slate-700">{{ $doc?->iniciales ?? '??' }}</span>
                                                    @endif
                                                    <div class="min-w-0">
                                                        <p class="truncate font-semibold text-slate-900">{{ $doc?->nombres ?? '—' }} {{ $doc?->apellidos ?? '' }}</p>
                                                        <p class="text-[10px] text-slate-400">{{ ucfirst($doc?->cargo ?? 'Docente') }}</p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-3 text-slate-500 tabular-nums">{{ \Carbon\Carbon::parse($m->fecha)->format('d/m/Y') }}</td>
                                            <td class="whitespace-nowrap px-3 py-3 font-mono text-[11px] text-slate-600">{{ $m->hora_escaneo ? \Carbon\Carbon::parse($m->hora_escaneo)->format('H:i') : '—' }}</td>
                                            <td class="whitespace-nowrap px-5 py-3 text-right">
                                                <span class="inline-flex items-center rounded-full border px-2 py-0.5 text-[10px] font-semibold {{ $pillClass }}">
                                                    {{ ucfirst(strtolower((string) $m->estado_asist)) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-5 py-8 text-center text-xs text-slate-400">
                                                Consulta en vivo disponible al conectar la base de datos.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="flex items-center justify-between border-t border-slate-100 bg-slate-50/60 px-5 py-2.5 text-[11px] text-slate-500">
                            <span>Consulta en vivo desde PostgreSQL (Supabase)</span>
                            <span class="font-medium text-slate-700">Solo lectura</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Capacidades en lista editorial numerada (01–04) --}}
        <section id="capacidades" class="bg-white py-20">
            <div class="mx-auto max-w-7xl px-6">
                <div class="flex flex-col justify-between gap-4 border-b border-slate-200 pb-6 md:flex-row md:items-end">
                    <div class="max-w-2xl">
                        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">Capacidades principales</p>
                        <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">
                            Flujo completo de gestión y auditoría docente
                        </h2>
                    </div>
                    <p class="text-xs font-medium text-slate-500">
                        Control por roles: Director y Auxiliar / Escáner QR
                    </p>
                </div>

                @php
                    $capabilities = [
                        [
                            'num' => '01',
                            'title' => 'Escaneo QR e identificación dinámica',
                            'desc' => 'Lectura por cámara web y simulador de prueba integrado. Los códigos QR se generan en memoria en Base64 sin depender de symlinks ni disco persistente.',
                            'metric' => $totalDocentes . ' credenciales activas',
                        ],
                        [
                            'num' => '02',
                            'title' => 'Analítica comparativa Pre-Test vs. Post-Test',
                            'desc' => 'Indicadores institucionales e individuales de asistencia, puntualidad, tardanza y ausentismo calculados directamente desde las marcaciones válidas.',
                            'metric' => number_format($totalAsistencias) . ' registros evaluados',
                        ],
                        [
                            'num' => '03',
                            'title' => 'Justificaciones con prioridad operativa',
                            'desc' => 'Cola de revisión ordenada por estado para atender primero solicitudes pendientes, trazando observación de Dirección y cambio de estado en auditoría.',
                            'metric' => $justificacionesPendientes . ' pendientes en cola',
                        ],
                        [
                            'num' => '04',
                            'title' => 'Reportes PDF y exportación Excel sin Chromium',
                            'desc' => 'Generación ligera de fichas con QR, padrón docente, métricas, auditorías y justificaciones mediante DomPDF dentro de un contenedor serverless.',
                            'metric' => '7 plantillas DomPDF activas',
                        ],
                    ];
                @endphp

                <div class="grid grid-cols-1 md:grid-cols-2">
                    @foreach($capabilities as $idx => $cap)
                        <div class="border-b border-slate-200 py-8 {{ $idx % 2 === 0 ? 'md:pr-10 md:border-r' : 'md:pl-10' }}">
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex items-start gap-4">
                                    <span class="font-mono text-xs font-bold text-orange-600 pt-1">{{ $cap['num'] }}</span>
                                    <div>
                                        <h3 class="text-base font-bold text-slate-900">{{ $cap['title'] }}</h3>
                                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $cap['desc'] }}</p>
                                    </div>
                                </div>
                            </div>
                            <p class="mt-4 pl-8 text-xs font-semibold text-slate-500 tabular-nums">
                                {{ $cap['metric'] }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Franja de indicadores reales --}}
        <section id="indicadores" class="border-t border-slate-200 bg-slate-50/70 py-14">
            <div class="mx-auto max-w-7xl px-6">
                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end mb-8">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">Indicadores del dataset</p>
                        <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-950">Resultados Post-Test ({{ $periodoPostLabel }})</h2>
                    </div>
                    <span class="text-xs font-medium text-slate-500">Base comparativa: {{ $periodoPreLabel }}</span>
                </div>

                <div class="grid grid-cols-2 gap-6 lg:grid-cols-4 border-t border-slate-200 pt-6">
                    <div>
                        <p class="text-xs font-medium text-slate-500">Asistencia efectiva</p>
                        <p class="mt-1.5 text-3xl font-bold tracking-tight text-slate-950 tabular-nums">{{ number_format($asistenciaPost, 1) }}%</p>
                        <p class="mt-1 text-xs text-slate-500">Puntual + Tardanza + Justif.</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-500">Puntualidad</p>
                        <p class="mt-1.5 text-3xl font-bold tracking-tight text-emerald-700 tabular-nums">{{ number_format($puntualidadPost, 1) }}%</p>
                        <p class="mt-1 text-xs font-medium text-emerald-700 tabular-nums">{{ $deltaPuntualidad >= 0 ? '+' : '' }}{{ number_format($deltaPuntualidad, 1) }} pts vs. Pre-Test</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-500">Tardanza</p>
                        <p class="mt-1.5 text-3xl font-bold tracking-tight text-slate-950 tabular-nums">{{ number_format($tardanzaPost, 1) }}%</p>
                        <p class="mt-1 text-xs text-slate-500">Marcaciones fuera de tolerancia</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-500">Ausentismo</p>
                        <p class="mt-1.5 text-3xl font-bold tracking-tight text-slate-950 tabular-nums">{{ number_format($ausentismoPost, 1) }}%</p>
                        <p class="mt-1 text-xs font-medium {{ $deltaAusentismo <= 0 ? 'text-emerald-700' : 'text-rose-600' }} tabular-nums">{{ $deltaAusentismo > 0 ? '+' : '' }}{{ number_format($deltaAusentismo, 1) }} pts vs. Pre-Test</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Franja técnica sobria --}}
        <section id="arquitectura" class="border-t border-slate-200 bg-white py-10">
            <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-4 px-6 md:flex-row md:items-center">
                <p class="text-xs font-semibold tracking-wide text-slate-600">
                    Laravel 12 <span class="mx-1.5 text-slate-300">·</span> PostgreSQL Supabase <span class="mx-1.5 text-slate-300">·</span> Row Level Security <span class="mx-1.5 text-slate-300">·</span> DomPDF <span class="mx-1.5 text-slate-300">·</span> Docker/FrankenPHP
                </p>
                <a href="{{ route('login') }}" class="text-xs font-semibold text-slate-900 hover:text-orange-600 transition">
                    Explorar intranet demo →
                </a>
            </div>
        </section>

    </div>

    @include('layouts.footer')
@endif
@endsection
