@extends('layouts.app')

@section('title', config('app.institution_name') . ' — Sistema de Asistencia QR')

@section('content')
<div class="min-h-screen bg-slate-950 text-slate-100">

    {{-- NAVBAR PÚBLICA LIMPIA (sin sidebar) --}}
    <header class="sticky top-0 z-40 border-b border-slate-800/80 bg-slate-950/90 backdrop-blur-md">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3 text-white no-underline">
                <img src="{{ asset('images/logo-brand.svg') }}"
                     alt="{{ config('app.institution_name') }}"
                     class="h-10 w-10 shrink-0">
                <div class="leading-tight">
                    <span class="block text-sm font-extrabold tracking-tight text-white">
                        {{ config('app.institution_name') }}
                    </span>
                    <span class="block text-[11px] font-semibold uppercase tracking-widest text-orange-400">
                        Asistencia QR &amp; KPIs
                    </span>
                </div>
            </a>

            <nav class="hidden items-center gap-8 text-sm font-semibold text-slate-300 md:flex">
                <a href="#modulos" class="transition-colors hover:text-orange-400">Módulos</a>
                <a href="#indicadores" class="transition-colors hover:text-orange-400">Indicadores</a>
                <a href="#arquitectura" class="transition-colors hover:text-orange-400">Arquitectura</a>
            </nav>

            <div class="flex items-center gap-3">
                @if(session('usuario_id'))
                    <a href="{{ route('dashboard.tesis') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-orange-500 px-5 py-2.5 text-sm font-extrabold text-white shadow-lg shadow-orange-500/25 transition hover:bg-orange-600">
                        Ir al Panel
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-orange-500 px-5 py-2.5 text-sm font-extrabold text-white shadow-lg shadow-orange-500/25 transition hover:bg-orange-600">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4"/>
                            <polyline points="10 17 15 12 10 7"/>
                            <line x1="15" y1="12" x2="3" y2="12"/>
                        </svg>
                        Intranet
                    </a>
                @endif
            </div>
        </div>
    </header>

    {{-- HERO DE 2 COLUMNAS: SLATE OSCURO + NARANJA + ESMERALDA --}}
    <section class="relative overflow-hidden border-b border-slate-800/80 bg-slate-900">
        {{-- Subtle geometric background glow (pure CSS, zero real photos) --}}
        <div class="pointer-events-none absolute inset-0"
             style="background: radial-gradient(circle at 18% 20%, rgba(249, 115, 22, 0.16), transparent 42%), radial-gradient(circle at 82% 30%, rgba(16, 185, 129, 0.10), transparent 40%);">
        </div>
        <div class="pointer-events-none absolute inset-0 opacity-[0.06]"
             style="background-image: linear-gradient(to right, #94a3b8 1px, transparent 1px), linear-gradient(to bottom, #94a3b8 1px, transparent 1px); background-size: 40px 40px;">
        </div>

        <div class="relative z-10 mx-auto grid max-w-7xl grid-cols-1 items-center gap-12 px-6 py-20 lg:grid-cols-12 lg:py-24">

            {{-- Columna izquierda: Texto + CTAs --}}
            <div class="lg:col-span-6">
                <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-orange-500/30 bg-orange-500/10 px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-orange-300">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    Plataforma Académica · Demo de Portafolio
                </div>

                <h1 class="text-4xl font-extrabold leading-[1.08] tracking-tight text-white sm:text-5xl lg:text-6xl">
                    Control inteligente de
                    <span class="bg-gradient-to-r from-orange-400 to-orange-500 bg-clip-text text-transparent">
                        asistencia QR
                    </span>
                    para docentes
                </h1>

                <p class="mt-6 max-w-xl text-base leading-relaxed text-slate-300 sm:text-lg">
                    Sistema integral desarrollado con <strong class="text-white">Laravel 12</strong> y
                    <strong class="text-white">PostgreSQL (Supabase)</strong> para automatizar el registro diario mediante código QR, gestionar justificaciones y medir indicadores clave de puntualidad en tiempo real.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-4">
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-orange-500 px-7 py-3.5 text-sm font-extrabold text-white shadow-xl shadow-orange-500/25 transition hover:-translate-y-0.5 hover:bg-orange-600">
                        Ingresar a Intranet
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7l7 7-7 7"/>
                        </svg>
                    </a>

                    @if(config('app.demo_mode'))
                        <form method="POST" action="{{ route('demo.login', 'director') }}">
                            @csrf
                            <button type="submit"
                                    class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-slate-700 bg-slate-800/80 px-7 py-3.5 text-sm font-bold text-white transition hover:border-orange-400/60 hover:bg-slate-800">
                                Probar Demo
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center gap-2 rounded-xl border border-slate-700 bg-slate-800/80 px-7 py-3.5 text-sm font-bold text-white transition hover:border-orange-400/60 hover:bg-slate-800">
                            Probar Demo
                        </a>
                    @endif
                </div>

                <div class="mt-8 flex flex-wrap items-center gap-6 text-xs font-semibold text-slate-400">
                    <span class="inline-flex items-center gap-2">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                        Datos 100% ficticios
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <span class="h-1.5 w-1.5 rounded-full bg-orange-400"></span>
                        Acceso en 1 clic sin registro
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                        RLS + Solo Lectura
                    </span>
                </div>
            </div>

            {{-- Columna derecha: Monitor de Puntualidad en Vivo (HTML/SVG/Tailwind) --}}
            <div class="lg:col-span-6">
                <div class="mx-auto max-w-lg rounded-3xl border border-slate-700/70 bg-slate-800/70 p-6 shadow-2xl shadow-black/40 backdrop-blur-xl sm:p-7">
                    <div class="flex items-center justify-between border-b border-slate-700/70 pb-4">
                        <div class="flex items-center gap-2.5">
                            <span class="relative flex h-3 w-3">
                                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-70"></span>
                                <span class="relative inline-flex h-3 w-3 rounded-full bg-emerald-500"></span>
                            </span>
                            <div>
                                <p class="text-sm font-extrabold text-white">Monitor de Puntualidad en Vivo</p>
                                <p class="text-[11px] font-medium text-slate-400">Post-Test · Abril 2026 · Muestra n=49</p>
                            </div>
                        </div>
                        <span class="rounded-full border border-emerald-500/30 bg-emerald-500/10 px-3 py-1 text-[11px] font-bold text-emerald-400">
                            Puntual
                        </span>
                    </div>

                    <div class="mt-6 flex items-end justify-between gap-4">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Tasa de Puntualidad</p>
                            <p class="mt-1 text-5xl font-black tracking-tight text-white">
                                96.4<span class="text-2xl font-bold text-orange-400">%</span>
                            </p>
                        </div>
                        <div class="rounded-xl border border-emerald-500/20 bg-emerald-500/10 px-3 py-2 text-right">
                            <p class="text-xs font-extrabold text-emerald-400">+13.8 pts</p>
                            <p class="text-[10px] font-medium text-slate-300">vs. Pre-Test manual</p>
                        </div>
                    </div>

                    {{-- Lectura QR verificada --}}
                    <div class="mt-5 flex items-center justify-between rounded-2xl border border-slate-700/80 bg-slate-900/90 px-4 py-3">
                        <div class="flex items-center gap-3">
                            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-orange-500/15 text-orange-400">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <rect x="3" y="3" width="7" height="7" rx="1"/>
                                    <rect x="14" y="3" width="7" height="7" rx="1"/>
                                    <rect x="3" y="14" width="7" height="7" rx="1"/>
                                    <path d="M14 14h3v3h-3zM19 14h2v2M14 19h2v2M19 19h2v2"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-white">Lectura QR verificada</p>
                                <p class="font-mono text-[10px] text-slate-400">DEMO-QR-0014 · 07:22:08 AM</p>
                            </div>
                        </div>
                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-500/15 px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wide text-emerald-400">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                            Puntual
                        </span>
                    </div>

                    {{-- Tendencia semanal SVG --}}
                    <div class="mt-6 rounded-2xl border border-slate-700/60 bg-slate-900/60 p-4">
                        <div class="mb-3 flex items-center justify-between text-[11px] font-bold">
                            <span class="text-slate-300">Tendencia semanal de puntualidad</span>
                            <span class="text-emerald-400">Lun – Vie</span>
                        </div>
                        <svg viewBox="0 0 320 96" class="h-24 w-full" role="img" aria-label="Tendencia semanal de puntualidad">
                            <line x1="0" y1="20" x2="320" y2="20" stroke="#334155" stroke-width="1" stroke-dasharray="3 4"/>
                            <line x1="0" y1="50" x2="320" y2="50" stroke="#334155" stroke-width="1" stroke-dasharray="3 4"/>
                            <line x1="0" y1="80" x2="320" y2="80" stroke="#334155" stroke-width="1"/>
                            <rect x="20" y="24" width="32" height="56" rx="7" fill="#F97316" fill-opacity="0.85"/>
                            <rect x="82" y="18" width="32" height="62" rx="7" fill="#10B981" fill-opacity="0.9"/>
                            <rect x="144" y="14" width="32" height="66" rx="7" fill="#10B981"/>
                            <rect x="206" y="20" width="32" height="60" rx="7" fill="#F97316" fill-opacity="0.9"/>
                            <rect x="268" y="10" width="32" height="70" rx="7" fill="#10B981"/>
                            <text x="36" y="93" text-anchor="middle" fill="#94A3B8" font-size="10" font-weight="700">Lun</text>
                            <text x="98" y="93" text-anchor="middle" fill="#94A3B8" font-size="10" font-weight="700">Mar</text>
                            <text x="160" y="93" text-anchor="middle" fill="#94A3B8" font-size="10" font-weight="700">Mié</text>
                            <text x="222" y="93" text-anchor="middle" fill="#94A3B8" font-size="10" font-weight="700">Jue</text>
                            <text x="284" y="93" text-anchor="middle" fill="#94A3B8" font-size="10" font-weight="700">Vie</text>
                        </svg>
                    </div>

                    {{-- Métricas compactas --}}
                    <div class="mt-4 grid grid-cols-3 gap-3 text-center">
                        <div class="rounded-xl border border-slate-700/60 bg-slate-900/70 p-3">
                            <p class="text-lg font-extrabold text-white">56</p>
                            <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Docentes</p>
                        </div>
                        <div class="rounded-xl border border-slate-700/60 bg-slate-900/70 p-3">
                            <p class="text-lg font-extrabold text-white">2,520</p>
                            <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Registros</p>
                        </div>
                        <div class="rounded-xl border border-emerald-500/25 bg-emerald-500/10 p-3">
                            <p class="text-lg font-extrabold text-emerald-400">RLS</p>
                            <p class="text-[10px] font-semibold uppercase tracking-wide text-emerald-300">Solo Lectura</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SECCIÓN MÓDULOS (4 TARJETAS LIMPIAS) --}}
    <section id="modulos" class="bg-slate-950 py-20">
        <div class="mx-auto max-w-7xl px-6">
            <div class="max-w-2xl">
                <p class="text-xs font-extrabold uppercase tracking-widest text-orange-400">Módulos del Sistema</p>
                <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                    Flujo completo de control docente
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-slate-400 sm:text-base">
                    Cada módulo opera con control de acceso por roles (<strong>Director</strong>, <strong>Auxiliar / Escáner QR</strong>) y generación dinámica sin dependencia de almacenamiento local.
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
                {{-- Card 1 --}}
                <div class="group rounded-2xl border border-slate-800 bg-slate-900 p-6 transition hover:-translate-y-1 hover:border-orange-500/50">
                    <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-orange-500/15 text-orange-400">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="3" y="3" width="7" height="7" rx="1"/>
                            <rect x="14" y="3" width="7" height="7" rx="1"/>
                            <rect x="3" y="14" width="7" height="7" rx="1"/>
                            <path d="M14 14h3v3h-3zM19 19h2v2M14 19h2M19 14h2"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-extrabold text-white">Escaneo QR Instantáneo</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-400">
                        Lectura por cámara web (<code class="font-mono text-xs text-orange-300">html5-qrcode</code>) y simulador demo integrado. Credenciales QR generadas dinámicamente en Base64.
                    </p>
                </div>

                {{-- Card 2 --}}
                <div class="group rounded-2xl border border-slate-800 bg-slate-900 p-6 transition hover:-translate-y-1 hover:border-emerald-500/50">
                    <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-500/15 text-emerald-400">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-extrabold text-white">Dashboard de Indicadores</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-400">
                        Comparativa estadística Pre-Test vs. Post-Test con métricas de asistencia, puntualidad, tardanza y ausentismo por docente.
                    </p>
                </div>

                {{-- Card 3 --}}
                <div class="group rounded-2xl border border-slate-800 bg-slate-900 p-6 transition hover:-translate-y-1 hover:border-orange-500/50">
                    <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-orange-500/15 text-orange-400">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-extrabold text-white">Flujo de Justificaciones</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-400">
                        Presentación de sustentos por el personal y revisión trazable de Dirección con observaciones y estados auditados.
                    </p>
                </div>

                {{-- Card 4 --}}
                <div class="group rounded-2xl border border-slate-800 bg-slate-900 p-6 transition hover:-translate-y-1 hover:border-emerald-500/50">
                    <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-500/15 text-emerald-400">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-extrabold text-white">Reportes PDF Automatizados</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-400">
                        Exportación ligera en memoria con DomPDF (sin Chromium): fichas con QR, padrón docente, métricas, auditorías y justificaciones.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- SECCIÓN INDICADORES (SLATE + NARANJA + ESMERALDA) --}}
    <section id="indicadores" class="border-t border-slate-800/80 bg-slate-900/70 py-16">
        <div class="mx-auto max-w-7xl px-6">
            <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <div>
                    <p class="text-xs font-extrabold uppercase tracking-widest text-orange-400">Impacto Medido</p>
                    <h2 class="mt-1 text-2xl font-extrabold text-white sm:text-3xl">
                        Indicadores clave (Dataset Demo)
                    </h2>
                </div>
                <span class="inline-flex w-fit items-center gap-2 rounded-full border border-emerald-500/30 bg-emerald-500/10 px-3.5 py-1 text-xs font-bold text-emerald-400">
                    Diciembre 2025 vs. Abril 2026
                </span>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-slate-800 bg-slate-950/70 p-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Asistencia Efectiva</p>
                    <p class="mt-2 text-3xl font-black text-emerald-400">97.2%</p>
                    <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-slate-800">
                        <div class="h-full rounded-full bg-emerald-500" style="width: 97%;"></div>
                    </div>
                </div>
                <div class="rounded-2xl border border-slate-800 bg-slate-950/70 p-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Puntualidad</p>
                    <p class="mt-2 text-3xl font-black text-white">96.4%</p>
                    <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-slate-800">
                        <div class="h-full rounded-full bg-orange-500" style="width: 96%;"></div>
                    </div>
                </div>
                <div class="rounded-2xl border border-slate-800 bg-slate-950/70 p-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Tardanza</p>
                    <p class="mt-2 text-3xl font-black text-orange-400">5.8%</p>
                    <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-slate-800">
                        <div class="h-full rounded-full bg-orange-400" style="width: 18%;"></div>
                    </div>
                </div>
                <div class="rounded-2xl border border-slate-800 bg-slate-950/70 p-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Ausentismo</p>
                    <p class="mt-2 text-3xl font-black text-slate-200">2.8%</p>
                    <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-slate-800">
                        <div class="h-full rounded-full bg-slate-400" style="width: 10%;"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- FRANJA DE ARQUITECTURA --}}
    <section id="arquitectura" class="border-t border-slate-800 bg-slate-950 py-14">
        <div class="mx-auto max-w-7xl px-6">
            <div class="flex flex-col items-center justify-between gap-6 rounded-2xl border border-slate-800 bg-slate-900/90 px-6 py-7 lg:flex-row lg:px-10">
                <div>
                    <p class="text-xs font-extrabold uppercase tracking-widest text-orange-400">Arquitectura en Producción</p>
                    <h3 class="mt-1 text-xl font-extrabold text-white">
                        Laravel 12 · PostgreSQL Supabase · Row Level Security · Modo Demo
                    </h3>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <span class="rounded-lg border border-slate-700 bg-slate-800 px-3 py-1.5 text-xs font-bold text-slate-200">FrankenPHP 8.4</span>
                    <span class="rounded-lg border border-slate-700 bg-slate-800 px-3 py-1.5 text-xs font-bold text-slate-200">Vercel Container</span>
                    <span class="rounded-lg border border-emerald-500/30 bg-emerald-500/10 px-3 py-1.5 text-xs font-bold text-emerald-400">RLS 21/21 Tablas</span>
                    <a href="{{ route('login') }}"
                       class="rounded-lg bg-orange-500 px-4 py-1.5 text-xs font-extrabold text-white transition hover:bg-orange-600">
                        Explorar Demo →
                    </a>
                </div>
            </div>
        </div>
    </section>

</div>

@include('layouts.footer')
@endsection
