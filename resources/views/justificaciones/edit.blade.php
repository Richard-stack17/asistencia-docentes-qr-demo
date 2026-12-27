@extends('layouts.app')

@section('title', 'Editar Justificación #' . $justificacion->id_justificacion)

@section('content')
@php
    $docente = $justificacion->asistencia?->docente;
    $asistencia = $justificacion->asistencia;
    $revision = $justificacion->revisiones->last();
    $estadoLower = strtolower((string) $justificacion->estado);
    $estadoBadge = match($estadoLower) {
        'aprobado'  => ['pill' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'dot' => 'bg-emerald-500', 'stripe' => 'from-emerald-500 to-teal-500'],
        'rechazado' => ['pill' => 'bg-rose-50 text-rose-700 border-rose-200', 'dot' => 'bg-rose-500', 'stripe' => 'from-rose-500 to-red-500'],
        default     => ['pill' => 'bg-amber-50 text-amber-800 border-amber-200', 'dot' => 'bg-amber-500', 'stripe' => 'from-amber-400 to-orange-500'],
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
            <nav class="flex items-center gap-2 text-xs font-medium text-slate-500">
                <a href="{{ route('asistencias.personal') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 font-semibold text-slate-700 shadow-2xs transition hover:bg-slate-50">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Volver al historial
                </a>
                <span class="text-slate-300">/</span>
                <span class="font-semibold text-slate-700">Editar justificación #{{ str_pad($justificacion->id_justificacion, 3, '0', STR_PAD_LEFT) }}</span>
            </nav>

            <span class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-semibold {{ $estadoBadge['pill'] }}">
                <span class="h-1.5 w-1.5 rounded-full {{ $estadoBadge['dot'] }}"></span>
                {{ $justificacion->estado }}
            </span>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">

            {{-- FORMULARIO PRINCIPAL --}}
            <div class="lg:col-span-8 space-y-5">
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
                    <div class="h-1.5 w-full bg-gradient-to-r {{ $estadoBadge['stripe'] }}"></div>
                    <div class="p-6 sm:p-7">
                        <div class="mb-6 flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 border border-blue-200/70 text-blue-600 shrink-0">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </div>
                            <div>
                                <h1 class="text-xl font-bold tracking-tight text-slate-900">Editar Justificación</h1>
                                <p class="text-xs text-slate-500">Modifica el motivo o reemplaza la evidencia mientras esté pendiente.</p>
                            </div>
                        </div>

                        @if ($errors->any())
                            <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-800">
                                <p class="font-bold mb-1">Por favor corrige los siguientes errores:</p>
                                <ul class="list-disc list-inside space-y-0.5">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST"
                              action="{{ route('justificaciones.update', $justificacion->id_justificacion) }}"
                              enctype="multipart/form-data"
                              class="space-y-5">
                            @csrf
                            @method('PUT')

                            <div>
                                <label for="motivo" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                    Motivo <span class="text-orange-600">*</span>
                                </label>
                                <input id="motivo"
                                       type="text"
                                       name="motivo"
                                       value="{{ old('motivo', $justificacion->motivo) }}"
                                       required
                                       class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-orange-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/15 transition">
                            </div>

                            <div>
                                <label for="observacion_auxiliar" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                    Nota adicional <span class="font-medium normal-case text-slate-400">(opcional)</span>
                                </label>
                                <textarea id="observacion_auxiliar"
                                          name="observacion_auxiliar"
                                          rows="2"
                                          class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-orange-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/15 transition">{{ old('observacion_auxiliar', $justificacion->observacion_auxiliar) }}</textarea>
                            </div>

                            <div class="rounded-xl border border-slate-200 bg-slate-50/80 p-4">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-2">Archivo actual</p>
                                @if($justificacion->ruta_archivo && Str::startsWith($justificacion->ruta_archivo, ['http://', 'https://']))
                                    <a href="{{ $justificacion->ruta_archivo }}" target="_blank" rel="noopener noreferrer"
                                       class="inline-flex items-center gap-2 text-sm font-semibold text-blue-600 hover:text-blue-800 hover:underline">
                                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                                        </svg>
                                        Ver documento adjunto
                                    </a>
                                @elseif($justificacion->ruta_archivo)
                                    <p class="text-xs text-slate-600">Documento registrado: <strong>{{ basename($justificacion->ruta_archivo) }}</strong> (vista previa deshabilitada en modo demo)</p>
                                @else
                                    <p class="text-xs text-slate-500 italic">No hay archivo adjunto actualmente.</p>
                                @endif
                            </div>

                            <div>
                                <label for="archivo" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                    Reemplazar archivo <span class="font-medium normal-case text-slate-400">(opcional)</span>
                                </label>
                                <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50/70 p-4 transition hover:border-orange-400">
                                    <input id="archivo"
                                           type="file"
                                           name="archivo"
                                           accept=".pdf,.jpg,.jpeg,.png"
                                           class="block w-full text-xs text-slate-600 file:mr-4 file:cursor-pointer file:rounded-lg file:border-0 file:bg-slate-900 file:px-3.5 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-slate-800 transition">
                                    <p class="mt-2 text-[11px] text-slate-500">Formatos permitidos: PDF, JPG, PNG (Máx. 5 MB).</p>
                                </div>
                            </div>

                            <div class="flex items-center justify-end gap-2.5 pt-5 border-t border-slate-100">
                                <button type="button" onclick="abrirModal('modal-cancelar')" class="pg-btn-export-excel">
                                    Cancelar
                                </button>
                                <button type="submit" class="inline-flex h-9 items-center gap-2 rounded-lg bg-orange-500 px-5 text-xs font-semibold text-white shadow-2xs transition hover:bg-orange-600 cursor-pointer">
                                    Guardar cambios
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- ZONA DE ELIMINACIÓN --}}
                <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-rose-200/80 bg-rose-50/40 px-5 py-4">
                    <div>
                        <p class="text-xs font-bold text-rose-900">Eliminar solicitud</p>
                        <p class="text-[11px] text-rose-700/80">Esta acción borra la justificación y su evidencia de forma permanente.</p>
                    </div>
                    <button type="button"
                            onclick="abrirModal('modal-eliminar')"
                            class="inline-flex h-9 items-center gap-1.5 rounded-lg border border-rose-300 bg-white px-3.5 text-xs font-semibold text-rose-700 hover:bg-rose-50 transition cursor-pointer">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Eliminar
                    </button>
                </div>
            </div>

            {{-- COLUMNA DERECHA --}}
            <aside class="lg:col-span-4 space-y-5">
                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-4">Asistencia asociada</h2>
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
                                <p class="text-[11px] text-slate-500">DNI {{ $docente->dni }}</p>
                            </div>
                        </div>
                    @endif
                    <dl class="space-y-3 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-slate-500">Fecha</dt>
                            <dd class="font-semibold text-slate-900 tabular-nums">{{ $asistencia ? \Carbon\Carbon::parse($asistencia->fecha)->format('d M, Y') : '—' }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-slate-500">Hora escaneo</dt>
                            <dd class="font-semibold text-slate-900 tabular-nums">{{ $asistencia?->hora_escaneo ? \Carbon\Carbon::parse($asistencia->hora_escaneo)->format('h:i A') : 'Sin marcación' }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-slate-500">Estado</dt>
                            <dd><span class="badge {{ $asistBadge }}">{{ ucfirst(strtolower($asistEst ?: 'N/A')) }}</span></dd>
                        </div>
                    </dl>
                </section>

                <section class="rounded-2xl border border-amber-200/80 bg-amber-50/60 p-5">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-amber-900 mb-2">Respuesta de Dirección</h3>
                    @if($revision && !empty($revision->observacion))
                        <p class="text-xs leading-relaxed text-amber-950/80">{{ $revision->observacion }}</p>
                    @else
                        <p class="text-xs leading-relaxed text-amber-900/75">Aún no hay observación de Dirección. Tu solicitud continúa en cola de revisión.</p>
                    @endif
                </section>
            </aside>

        </div>
    </div>
</div>

{{-- MODAL 1: CANCELAR EDICIÓN --}}
<div id="modal-cancelar" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs" onclick="cerrarModal('modal-cancelar')"></div>
        <div class="relative z-10 w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-xl">
            <div class="flex items-start gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600 shrink-0">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-900">¿Cancelar edición?</h3>
                    <p class="mt-1 text-xs leading-relaxed text-slate-500">Si sales ahora, perderás los cambios no guardados.</p>
                </div>
            </div>
            <div class="mt-5 flex items-center justify-end gap-2">
                <button type="button" onclick="cerrarModal('modal-cancelar')" class="pg-btn-export-excel">Seguir editando</button>
                <a href="{{ route('asistencias.personal') }}" class="pg-btn-new">Sí, salir</a>
            </div>
        </div>
    </div>
</div>

{{-- MODAL 2: ELIMINAR JUSTIFICACIÓN --}}
<div id="modal-eliminar" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs" onclick="cerrarModal('modal-eliminar')"></div>
        <div class="relative z-10 w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-xl">
            <div class="flex items-start gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-rose-50 text-rose-600 shrink-0">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-900">Eliminar Justificación</h3>
                    <p class="mt-1 text-xs leading-relaxed text-slate-500">Esta acción eliminará el registro y su evidencia de forma permanente.</p>
                </div>
            </div>
            <div class="mt-5 flex items-center justify-end gap-2">
                <button type="button" onclick="cerrarModal('modal-eliminar')" class="pg-btn-export-excel">Cancelar</button>
                <form method="POST" action="{{ route('justificaciones.destroy', $justificacion->id_justificacion) }}" class="m-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex h-9 items-center rounded-lg bg-rose-600 px-4 text-xs font-semibold text-white hover:bg-rose-700 transition cursor-pointer">
                        Sí, eliminar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function abrirModal(id) { document.getElementById(id).classList.remove('hidden'); }
    function cerrarModal(id) { document.getElementById(id).classList.add('hidden'); }
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            cerrarModal('modal-cancelar');
            cerrarModal('modal-eliminar');
        }
    });
</script>
@endsection
