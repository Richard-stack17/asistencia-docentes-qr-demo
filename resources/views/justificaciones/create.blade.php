@extends('layouts.app')

@section('title', 'Enviar Justificación')

@section('content')
@php
    $docente = $asistencia->docente ?? null;
    $asistEst = strtoupper((string) ($asistencia->estado_asist ?? ''));
    $asistBadge = match($asistEst) {
        'TARDANZA' => 'badge-yellow',
        'FALTA'    => 'badge-red',
        default    => 'badge-gray',
    };
@endphp

<div class="pg-wrap">
    <div class="mx-auto max-w-4xl space-y-6">

        {{-- BREADCRUMB --}}
        <nav class="flex items-center gap-2 text-xs font-medium text-slate-500">
            <a href="{{ route('asistencias.personal') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 font-semibold text-slate-700 shadow-2xs transition hover:bg-slate-50">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
                Volver al historial
            </a>
            <span class="text-slate-300">/</span>
            <span class="font-semibold text-slate-700">Nueva justificación</span>
        </nav>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">

            {{-- FORMULARIO --}}
            <div class="lg:col-span-8 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
                <div class="h-1.5 w-full bg-gradient-to-r from-orange-500 via-amber-500 to-orange-600"></div>
                <div class="p-6 sm:p-7">
                    <div class="mb-6 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-50 border border-orange-200/70 text-orange-600 shrink-0">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-xl font-bold tracking-tight text-slate-900">Envío de Justificación</h1>
                            <p class="text-xs text-slate-500">La solicitud será evaluada por la Dirección Académica.</p>
                        </div>
                    </div>

                    @if ($errors->any())
                        <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-800">
                            <p class="font-bold mb-1">Revisa los campos antes de continuar:</p>
                            <ul class="list-disc list-inside space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('justificaciones.store') }}" enctype="multipart/form-data" class="space-y-5">
                        @csrf
                        <input type="hidden" name="id_asistencia" value="{{ $asistencia->id_asistencia }}">

                        <div>
                            <label for="motivo" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                Motivo de la justificación <span class="text-orange-600">*</span>
                            </label>
                            <input id="motivo"
                                   type="text"
                                   name="motivo"
                                   value="{{ old('motivo') }}"
                                   required
                                   placeholder="Ej. Cita médica programada, comisión oficial..."
                                   class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-orange-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/15 transition">
                        </div>

                        <div>
                            <label for="archivo" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                Documento de sustento (PDF / JPG / PNG) <span class="text-orange-600">*</span>
                            </label>
                            <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50/70 p-4 transition hover:border-orange-400">
                                <input id="archivo"
                                       type="file"
                                       name="archivo"
                                       accept=".pdf,.jpg,.jpeg,.png"
                                       required
                                       class="block w-full text-xs text-slate-600 file:mr-4 file:cursor-pointer file:rounded-lg file:border-0 file:bg-slate-900 file:px-3.5 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-slate-800 transition">
                                <p class="mt-2 text-[11px] text-slate-500">Tamaño máximo permitido: 5 MB.</p>
                            </div>
                        </div>

                        <div>
                            <label for="observacion_auxiliar" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                Observación adicional <span class="font-medium normal-case text-slate-400">(opcional)</span>
                            </label>
                            <textarea id="observacion_auxiliar"
                                      name="observacion_auxiliar"
                                      rows="3"
                                      placeholder="Agrega cualquier detalle relevante para facilitar la evaluación..."
                                      class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-orange-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/15 transition">{{ old('observacion_auxiliar') }}</textarea>
                        </div>

                        <div class="flex items-center justify-end gap-2.5 pt-5 border-t border-slate-100">
                            <a href="{{ route('asistencias.personal') }}" class="pg-btn-export-excel">
                                Cancelar
                            </a>
                            <button type="submit" class="inline-flex h-9 items-center gap-2 rounded-lg bg-orange-500 px-5 text-xs font-semibold text-white shadow-2xs transition hover:bg-orange-600 cursor-pointer">
                                Enviar justificación
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- CONTEXTO DE LA ASISTENCIA --}}
            <aside class="lg:col-span-4 space-y-5">
                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-4">Incidencia seleccionada</h2>
                    @if($docente)
                        <div class="flex items-center gap-3 pb-4 mb-4 border-b border-slate-100">
                            @if($docente->foto_url)
                                <img src="{{ $docente->foto_url }}" alt="{{ $docente->nombre_completo }}" class="h-10 w-10 rounded-lg object-cover border border-slate-200 shrink-0" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                                <div class="pg-avatar-initials h-10 w-10 rounded-lg" style="display:none;">{{ $docente->iniciales }}</div>
                            @else
                                <div class="pg-avatar-initials h-10 w-10 rounded-lg">{{ $docente->iniciales }}</div>
                            @endif
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-slate-900">{{ $docente->nombre_completo }}</p>
                                <p class="text-[11px] text-slate-500">{{ ucfirst($docente->cargo ?? 'Personal') }}</p>
                            </div>
                        </div>
                    @endif
                    <dl class="space-y-3 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-slate-500">Fecha</dt>
                            <dd class="font-semibold text-slate-900 tabular-nums">{{ \Carbon\Carbon::parse($asistencia->fecha)->format('d M, Y') }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-slate-500">Hora escaneo</dt>
                            <dd class="font-semibold text-slate-900 tabular-nums">{{ $asistencia->hora_escaneo ? \Carbon\Carbon::parse($asistencia->hora_escaneo)->format('h:i A') : 'Sin marcación' }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-slate-500">Estado</dt>
                            <dd><span class="badge {{ $asistBadge }}">{{ ucfirst(strtolower($asistEst)) }}</span></dd>
                        </div>
                    </dl>
                </section>

                <section class="rounded-2xl border border-slate-200 bg-slate-50/80 p-5">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-600 mb-3">Proceso de revisión</h3>
                    <ul class="space-y-2.5 text-xs text-slate-600">
                        <li class="flex items-start gap-2">
                            <span class="mt-1 h-1.5 w-1.5 rounded-full bg-orange-500 shrink-0"></span>
                            <span>Tu solicitud ingresará con prioridad como <strong>Pendiente</strong>.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="mt-1 h-1.5 w-1.5 rounded-full bg-slate-400 shrink-0"></span>
                            <span>Podrás editarla o eliminarla antes de que Dirección emita respuesta.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="mt-1 h-1.5 w-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                            <span>Al aprobarse, la asistencia pasará automáticamente a <strong>Justificado</strong>.</span>
                        </li>
                    </ul>
                </section>
            </aside>
        </div>

    </div>
</div>
@endsection
