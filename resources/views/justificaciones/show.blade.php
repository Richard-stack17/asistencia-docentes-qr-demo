@extends('layouts.app')

@section('title', 'Detalle de Justificación #' . $justificacion->id_justificacion)

@section('content')
@php
    $docente = $justificacion->asistencia?->docente;
    $asistencia = $justificacion->asistencia;
    $revision = $justificacion->revisiones->last();
    $estadoLower = strtolower((string) $justificacion->estado);
    $esDirector = in_array(strtolower((string) session('nombre_rol')), ['director', 'administrador']);
    $volverUrl = $esDirector ? route('director.justificaciones') : route('asistencias.personal');

    $estadoStyle = match($estadoLower) {
        'aprobado' => [
            'pill' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'dot' => 'bg-emerald-500',
            'stripe' => 'from-emerald-500 via-teal-500 to-emerald-600',
            'revCard' => 'bg-emerald-50/70 border-emerald-200',
            'revIcon' => 'bg-emerald-100 text-emerald-700',
            'revTitle' => 'text-emerald-900',
            'revText' => 'text-emerald-950/80',
            'label' => 'Aprobada por Dirección',
        ],
        'rechazado' => [
            'pill' => 'bg-rose-50 text-rose-700 border-rose-200',
            'dot' => 'bg-rose-500',
            'stripe' => 'from-rose-500 via-red-500 to-rose-600',
            'revCard' => 'bg-rose-50/70 border-rose-200',
            'revIcon' => 'bg-rose-100 text-rose-700',
            'revTitle' => 'text-rose-900',
            'revText' => 'text-rose-950/80',
            'label' => 'Rechazada por Dirección',
        ],
        default => [
            'pill' => 'bg-amber-50 text-amber-800 border-amber-200',
            'dot' => 'bg-amber-500',
            'stripe' => 'from-amber-400 via-orange-500 to-amber-500',
            'revCard' => 'bg-amber-50/70 border-amber-200',
            'revIcon' => 'bg-amber-100 text-amber-700',
            'revTitle' => 'text-amber-900',
            'revText' => 'text-amber-950/80',
            'label' => 'Pendiente de evaluación',
        ],
    };

    $asistEst = strtoupper((string) ($asistencia?->estado_asist ?? ''));
    $asistBadge = match($asistEst) {
        'PUNTUAL'     => 'badge-green',
        'TARDANZA'    => 'badge-yellow',
        'FALTA'       => 'badge-red',
        'JUSTIFICADO' => 'badge-blue',
        default       => 'badge-gray',
    };
@endphp

<div class="pg-wrap">
    <div class="mx-auto max-w-5xl space-y-6">

        {{-- BREADCRUMB --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <nav class="flex items-center gap-2 text-xs font-medium text-slate-500" aria-label="Breadcrumb">
                <a href="{{ $volverUrl }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 font-semibold text-slate-700 shadow-2xs transition hover:bg-slate-50 hover:text-slate-900">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Volver al historial
                </a>
                <span class="text-slate-300">/</span>
                <span class="font-semibold text-slate-700">Justificación #{{ str_pad($justificacion->id_justificacion, 3, '0', STR_PAD_LEFT) }}</span>
            </nav>

            <span class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-semibold {{ $estadoStyle['pill'] }}">
                <span class="h-1.5 w-1.5 rounded-full {{ $estadoStyle['dot'] }}"></span>
                {{ $justificacion->estado }}
            </span>
        </div>

        {{-- HERO HEADER CARD --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
            <div class="h-1.5 w-full bg-gradient-to-r {{ $estadoStyle['stripe'] }}"></div>
            <div class="flex flex-col gap-5 p-6 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-4 min-w-0">
                    @if($docente?->foto_url)
                        <img src="{{ $docente->foto_url }}"
                             alt="{{ $docente->nombre_completo }}"
                             class="h-14 w-14 rounded-xl object-cover border border-slate-200 shadow-2xs shrink-0"
                             onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                        <div class="h-14 w-14 rounded-xl bg-slate-900 text-white items-center justify-center text-lg font-bold shrink-0" style="display:none;">
                            {{ $docente->iniciales }}
                        </div>
                    @else
                        <div class="flex h-14 w-14 rounded-xl bg-slate-900 text-white items-center justify-center text-lg font-bold shrink-0">
                            {{ $docente?->iniciales ?? '??' }}
                        </div>
                    @endif

                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-xl font-bold tracking-tight text-slate-900 truncate">
                                {{ $docente?->nombre_completo ?? 'Personal Educativo' }}
                            </h1>
                            @if($docente?->cargo)
                                <span class="badge {{ strtolower($docente->cargo) === 'docente' ? 'badge-orange' : 'badge-purple' }}">
                                    {{ ucfirst($docente->cargo) }}
                                </span>
                            @endif
                        </div>
                        <p class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-500">
                            <span>DNI {{ $docente?->dni ?? '—' }}</span>
                            @if($docente?->especialidad)
                                <span class="text-slate-300">·</span>
                                <span>{{ $docente->especialidad }}</span>
                            @endif
                            <span class="text-slate-300">·</span>
                            <span>Enviada el {{ $justificacion->fecha_envio ? \Carbon\Carbon::parse($justificacion->fecha_envio)->format('d/m/Y H:i') : '—' }}</span>
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2 shrink-0 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5">
                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-white border border-slate-200 text-slate-600">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <div class="leading-tight">
                        <p class="text-[11px] font-bold text-slate-800">Solo lectura</p>
                        <p class="text-[10px] text-slate-500">Registro cerrado</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- GRID PRINCIPAL: 2 COLUMNAS --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">

            {{-- COLUMNA IZQUIERDA (Detalle principal) --}}
            <div class="lg:col-span-8 space-y-5">

                {{-- MOTIVO --}}
                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-orange-50 border border-orange-200/70 text-orange-600 shrink-0">
                            <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10M7 12h6m-2 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">Motivo declarado</h2>
                            <p class="text-xs text-slate-500">Sustento presentado por el personal educativo</p>
                        </div>
                    </div>

                    <p class="rounded-xl border border-slate-100 bg-slate-50 px-4 py-3.5 text-sm font-medium leading-relaxed text-slate-800">
                        {{ $justificacion->motivo }}
                    </p>

                    @if(!empty($justificacion->observacion_auxiliar))
                        <div class="mt-4 pt-4 border-t border-slate-100">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Nota adicional del remitente</p>
                            <p class="text-sm leading-relaxed text-slate-600">{{ $justificacion->observacion_auxiliar }}</p>
                        </div>
                    @endif
                </section>

                {{-- RESPUESTA DE DIRECCIÓN --}}
                <section class="rounded-2xl border p-6 shadow-2xs {{ $estadoStyle['revCard'] }}">
                    <div class="flex flex-wrap items-start justify-between gap-3 mb-4">
                        <div class="flex items-center gap-3">
                            <div class="flex h-9 w-9 items-center justify-center rounded-lg shrink-0 {{ $estadoStyle['revIcon'] }}">
                                @if($estadoLower === 'aprobado')
                                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                @elseif($estadoLower === 'rechazado')
                                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                @else
                                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                @endif
                            </div>
                            <div>
                                <h2 class="text-sm font-bold {{ $estadoStyle['revTitle'] }}">Respuesta de Dirección</h2>
                                <p class="text-xs {{ $estadoStyle['revText'] }} opacity-80">{{ $estadoStyle['label'] }}</p>
                            </div>
                        </div>

                        @if($revision?->fecha_revision)
                            <span class="rounded-full bg-white/80 px-2.5 py-1 text-[11px] font-semibold text-slate-700 border border-white tabular-nums">
                                {{ \Carbon\Carbon::parse($revision->fecha_revision)->format('d/m/Y H:i') }}
                            </span>
                        @endif
                    </div>

                    @if($revision && !empty($revision->observacion))
                        <blockquote class="rounded-xl bg-white/90 border border-white px-4 py-3.5 text-sm leading-relaxed text-slate-800 shadow-2xs">
                            "{{ $revision->observacion }}"
                        </blockquote>
                        <p class="mt-3 text-xs font-medium text-slate-600">
                            Revisado por <strong class="font-semibold text-slate-900">{{ $revision->director?->nombre ?? 'Dirección Académica' }}</strong>
                        </p>
                    @else
                        <p class="rounded-xl bg-white/70 border border-dashed border-amber-300 px-4 py-3 text-sm text-amber-900/80">
                            Esta solicitud aún no cuenta con una resolución registrada por Dirección.
                        </p>
                    @endif
                </section>

                {{-- DOCUMENTO ADJUNTO --}}
                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 border border-slate-200 text-slate-600 shrink-0">
                            <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">Documento de sustento</h2>
                            <p class="text-xs text-slate-500">Evidencia adjunta para validación académica</p>
                        </div>
                    </div>

                    @if($justificacion->ruta_archivo && Str::startsWith($justificacion->ruta_archivo, ['http://', 'https://']))
                        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600 shrink-0">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </span>
                                <span class="truncate text-sm font-semibold text-slate-800">{{ basename($justificacion->ruta_archivo) }}</span>
                            </div>
                            <a href="{{ $justificacion->ruta_archivo }}" target="_blank" rel="noopener noreferrer"
                               class="pg-btn-new">
                                Abrir documento →
                            </a>
                        </div>
                    @elseif($justificacion->ruta_archivo)
                        <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-xs text-slate-600">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-white border border-slate-200 text-slate-500 shrink-0">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </span>
                            <div>
                                <p class="font-semibold text-slate-800">{{ basename($justificacion->ruta_archivo) }}</p>
                                <p class="text-slate-500">Vista previa de archivos privados deshabilitada en el entorno demo.</p>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center gap-3 rounded-xl border border-dashed border-slate-200 bg-slate-50/60 px-4 py-3.5 text-xs text-slate-500">
                            <svg width="18" height="18" class="text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>No se adjuntó ningún archivo complementario a esta solicitud.</span>
                        </div>
                    @endif
                </section>
            </div>

            {{-- COLUMNA DERECHA (Contexto y trazabilidad) --}}
            <aside class="lg:col-span-4 space-y-5">

                {{-- REGISTRO ASOCIADO --}}
                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-4">Asistencia asociada</h3>
                    <dl class="space-y-3 text-sm">
                        <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
                            <dt class="text-xs font-medium text-slate-500">Fecha</dt>
                            <dd class="font-semibold text-slate-900 tabular-nums">
                                {{ $asistencia ? \Carbon\Carbon::parse($asistencia->fecha)->format('d M, Y') : '—' }}
                            </dd>
                        </div>
                        <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
                            <dt class="text-xs font-medium text-slate-500">Hora de escaneo</dt>
                            <dd class="font-semibold text-slate-900 tabular-nums">
                                {{ $asistencia?->hora_escaneo ? \Carbon\Carbon::parse($asistencia->hora_escaneo)->format('h:i A') : 'Sin marcación' }}
                            </dd>
                        </div>
                        <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
                            <dt class="text-xs font-medium text-slate-500">Estado actual</dt>
                            <dd><span class="badge {{ $asistBadge }}">{{ ucfirst(strtolower($asistEst ?: 'N/A')) }}</span></dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-xs font-medium text-slate-500">Código QR</dt>
                            <dd class="font-mono text-xs font-semibold text-slate-700">{{ $docente?->codigo_qr ?? '—' }}</dd>
                        </div>
                    </dl>
                </section>

                {{-- LÍNEA DE TIEMPO --}}
                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-4">Trazabilidad</h3>
                    <ol class="relative border-l border-slate-200 ml-2 space-y-5">
                        <li class="pl-5 relative">
                            <span class="absolute -left-[5px] top-1 h-2.5 w-2.5 rounded-full bg-orange-500 ring-4 ring-orange-50"></span>
                            <p class="text-xs font-bold text-slate-900">Solicitud registrada</p>
                            <p class="mt-0.5 text-[11px] text-slate-500 tabular-nums">
                                {{ $justificacion->fecha_envio ? \Carbon\Carbon::parse($justificacion->fecha_envio)->format('d/m/Y · H:i') : '—' }}
                            </p>
                        </li>
                        <li class="pl-5 relative">
                            @if($revision)
                                <span class="absolute -left-[5px] top-1 h-2.5 w-2.5 rounded-full {{ $estadoLower === 'aprobado' ? 'bg-emerald-500 ring-4 ring-emerald-50' : 'bg-rose-500 ring-4 ring-rose-50' }}"></span>
                                <p class="text-xs font-bold text-slate-900">{{ $revision->resultado }} por Dirección</p>
                                <p class="mt-0.5 text-[11px] text-slate-500 tabular-nums">
                                    {{ $revision->fecha_revision ? \Carbon\Carbon::parse($revision->fecha_revision)->format('d/m/Y · H:i') : '—' }}
                                </p>
                                <p class="mt-0.5 text-[11px] text-slate-600">{{ $revision->director?->nombre ?? 'Dirección Académica' }}</p>
                            @else
                                <span class="absolute -left-[5px] top-1 h-2.5 w-2.5 rounded-full bg-amber-400 ring-4 ring-amber-50"></span>
                                <p class="text-xs font-bold text-slate-700">En espera de revisión</p>
                                <p class="mt-0.5 text-[11px] text-slate-500">Pendiente de evaluación por Dirección</p>
                            @endif
                        </li>
                    </ol>
                </section>
            </aside>
        </div>

    </div>
</div>
@endsection
