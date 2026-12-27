@extends('layouts.app')

@section('title', 'Revisión de Justificaciones')

@section('content')
    <div class="pg-wrap">

        {{-- ENCABEZADO --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
            <div class="pg-title">
                <div class="pg-icon" style="background:#f1f5f9;color:#0f172a;border:1px solid #e2e8f0;">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="pg-h1">Revisión de Justificaciones</h1>
                    <p class="pg-sub">Prioridad operativa: solicitudes pendientes primero para resolución de Dirección</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button id="btn-export-excel-just" class="pg-btn-export-excel">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 13h8M8 17h5"/>
                    </svg>
                    Exportar Excel
                </button>
                <a href="{{ route('director.justificaciones.exportar-pdf', request()->query()) }}" class="pg-btn-export-xl">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3M6 20h12a2 2 0 002-2V8l-6-6H6a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    Exportar PDF
                </a>
            </div>
        </div>

        {{-- PESTAÑAS SEGMENTADAS CON CONTADORES REALES + FILTRO FECHA --}}
        @php
            $currentTab = strtolower($estadoActivo ?? '');
            $fechaQuery = request()->filled('fecha') ? ['fecha' => request('fecha')] : [];
            $tabs = [
                ['key' => 'pendiente', 'label' => 'Pendientes', 'count' => $counts['Pendiente'] ?? 0, 'param' => 'Pendiente'],
                ['key' => 'aprobado', 'label' => 'Aprobados', 'count' => $counts['Aprobado'] ?? 0, 'param' => 'Aprobado'],
                ['key' => 'rechazado', 'label' => 'Rechazados', 'count' => $counts['Rechazado'] ?? 0, 'param' => 'Rechazado'],
                ['key' => '', 'label' => 'Todos', 'count' => $counts['Todos'] ?? 0, 'param' => null],
            ];
        @endphp

        <div class="mb-5 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
            <div class="inline-flex flex-wrap items-center gap-1 rounded-lg border border-slate-200 bg-slate-100 p-1 w-fit" role="tablist" aria-label="Filtrar justificaciones por estado">
                @foreach($tabs as $tab)
                    @php
                        $isActive = $currentTab === $tab['key'];
                        $tabUrl = route('director.justificaciones', array_filter(array_merge($fechaQuery, $tab['param'] ? ['estado' => $tab['param']] : [])));
                    @endphp
                    <a href="{{ $tabUrl }}"
                       role="tab"
                       aria-selected="{{ $isActive ? 'true' : 'false' }}"
                       class="inline-flex items-center gap-2 rounded-md px-3 py-1.5 text-xs font-semibold transition {{ $isActive ? 'bg-white text-slate-900 shadow-2xs ring-1 ring-slate-200/80' : 'text-slate-600 hover:text-slate-900' }}">
                        <span>{{ $tab['label'] }}</span>
                        <span class="rounded-full px-1.5 py-0.5 text-[11px] font-bold tabular-nums {{ $isActive ? ($tab['key'] === 'pendiente' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-700') : 'bg-slate-200/70 text-slate-600' }}">
                            {{ $tab['count'] }}
                        </span>
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('director.justificaciones') }}" class="flex flex-wrap items-center gap-2">
                @if(!empty($estadoActivo))
                    <input type="hidden" name="estado" value="{{ $estadoActivo }}">
                @endif
                <label for="filtro-fecha-just" class="text-xs font-medium text-slate-500">Fecha asistencia</label>
                <input id="filtro-fecha-just"
                       type="date"
                       name="fecha"
                       value="{{ request('fecha') }}"
                       class="pg-input"
                       onchange="this.form.submit()">
                @if(request()->filled('fecha') || !empty($estadoActivo))
                    <a href="{{ route('director.justificaciones') }}" class="pg-btn-clear">
                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        Limpiar
                    </a>
                @endif
            </form>
        </div>

        {{-- LISTADO --}}
        <div class="space-y-4">
            @forelse($justificaciones as $j)
                @php
                    $docente = $j->asistencia?->docente;
                    $estadoLower = strtolower((string) $j->estado);
                    $estadoBadge = match($estadoLower) {
                        'pendiente' => ['wrap' => 'bg-amber-50 text-amber-800 border-amber-200', 'dot' => 'bg-amber-500'],
                        'aprobado'  => ['wrap' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'dot' => 'bg-emerald-500'],
                        'rechazado' => ['wrap' => 'bg-rose-50 text-rose-700 border-rose-200', 'dot' => 'bg-rose-500'],
                        default     => ['wrap' => 'bg-slate-50 text-slate-700 border-slate-200', 'dot' => 'bg-slate-400'],
                    };
                    $asistEst = strtoupper((string) ($j->asistencia?->estado_asist ?? ''));
                    $asistBadge = match($asistEst) {
                        'PUNTUAL'     => 'badge-green',
                        'TARDANZA'    => 'badge-yellow',
                        'FALTA'       => 'badge-red',
                        'JUSTIFICADO' => 'badge-blue',
                        default       => 'badge-gray',
                    };
                @endphp

                <article class="rounded-xl border border-slate-200 bg-white shadow-2xs overflow-hidden {{ $estadoLower === 'pendiente' ? 'border-l-4 border-l-amber-400' : '' }}">

                    {{-- HEADER TARJETA --}}
                    <div class="flex flex-wrap items-center justify-between gap-4 px-5 py-4 border-b border-slate-100">
                        <div class="flex items-center gap-3.5 min-w-0">
                            @if($docente?->foto_url)
                                <img src="{{ $docente->foto_url }}"
                                     alt="{{ $docente->nombre_completo }}"
                                     class="h-10 w-10 rounded-lg object-cover border border-slate-200 shrink-0"
                                     onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                                <div class="pg-avatar-initials h-10 w-10 rounded-lg" style="display:none;">
                                    {{ $docente->iniciales }}
                                </div>
                            @else
                                <div class="pg-avatar-initials h-10 w-10 rounded-lg">
                                    {{ $docente?->iniciales ?? '??' }}
                                </div>
                            @endif

                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-sm font-bold text-slate-900 truncate">
                                        {{ $docente?->nombres ?? '—' }} {{ $docente?->apellidos ?? '' }}
                                    </h3>
                                    @if($docente?->cargo)
                                        <span class="badge {{ strtolower($docente->cargo) === 'docente' ? 'badge-orange' : 'badge-purple' }}">
                                            {{ ucfirst($docente->cargo) }}
                                        </span>
                                    @endif
                                </div>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    DNI {{ $docente?->dni ?? '—' }}
                                    <span class="mx-1.5 text-slate-300">·</span>
                                    Enviado {{ \Carbon\Carbon::parse($j->fecha_envio)->format('d/m/Y H:i') }}
                                </p>
                            </div>
                        </div>

                        <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-xs font-semibold {{ $estadoBadge['wrap'] }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $estadoBadge['dot'] }}"></span>
                            {{ $j->estado }}
                        </span>
                    </div>

                    {{-- CONTENIDO --}}
                    <div class="grid md:grid-cols-12 gap-5 px-5 py-4 text-sm">
                        <div class="md:col-span-4 space-y-2">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Registro de asistencia</p>
                            <dl class="space-y-1.5 text-xs text-slate-600">
                                <div class="flex items-center justify-between gap-2">
                                    <dt class="text-slate-500">Fecha</dt>
                                    <dd class="font-semibold text-slate-800">{{ $j->asistencia ? \Carbon\Carbon::parse($j->asistencia->fecha)->format('d/m/Y') : '—' }}</dd>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    <dt class="text-slate-500">Hora escaneo</dt>
                                    <dd class="font-semibold text-slate-800 tabular-nums">{{ $j->asistencia?->hora_escaneo ? \Carbon\Carbon::parse($j->asistencia->hora_escaneo)->format('H:i:s') : 'Sin marcación' }}</dd>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    <dt class="text-slate-500">Estado original</dt>
                                    <dd><span class="badge {{ $asistBadge }}">{{ ucfirst(strtolower($asistEst ?: 'N/A')) }}</span></dd>
                                </div>
                            </dl>
                        </div>

                        <div class="md:col-span-8 space-y-2.5 md:border-l md:border-slate-100 md:pl-5">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Motivo declarado</p>
                            <p class="text-sm text-slate-700 leading-relaxed">{{ $j->motivo }}</p>

                            @if($j->ruta_archivo && Str::startsWith($j->ruta_archivo, ['http://', 'https://']))
                                <a href="{{ $j->ruta_archivo }}" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-700 underline underline-offset-4 hover:text-orange-600">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                                    </svg>
                                    Ver documento adjunto
                                </a>
                            @elseif($j->ruta_archivo)
                                <p class="inline-flex items-center gap-1.5 text-xs text-slate-400">
                                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                                    </svg>
                                    Adjunto: {{ basename($j->ruta_archivo) }} (vista previa deshabilitada en modo demo)
                                </p>
                            @endif

                            @if($j->revision && !empty($j->revision->observacion))
                                <div class="mt-2 rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-xs text-slate-700">
                                    <span class="font-semibold text-slate-900">Resolución de Dirección:</span>
                                    <p class="mt-0.5 leading-relaxed text-slate-600">{{ $j->revision->observacion }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- BLOQUE DE REVISIÓN COMPACTO (solo para solicitudes Pendientes) --}}
                    @if($estadoLower === 'pendiente')
                        <div class="border-t border-slate-100 bg-slate-50/70 px-5 py-3.5">
                            <form method="POST" action="{{ route('director.justificaciones.resolver', $j->id_justificacion) }}"
                                  class="flex flex-col sm:flex-row sm:items-end gap-3">
                                @csrf
                                <div class="flex-1 min-w-0">
                                    <label for="obs-{{ $j->id_justificacion }}" class="sr-only">Observación de Dirección</label>
                                    <textarea id="obs-{{ $j->id_justificacion }}"
                                              name="observacion"
                                              required
                                              rows="1"
                                              placeholder="Escribe una observación de Dirección para resolver esta solicitud..."
                                              class="w-full resize-none rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-800 placeholder:text-slate-400 focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-900/5 transition"></textarea>
                                </div>
                                <div class="flex items-center justify-end gap-2 shrink-0">
                                    <button type="submit" name="accion" value="rechazar"
                                            class="h-9 rounded-lg bg-transparent px-3.5 text-xs font-semibold text-slate-600 hover:bg-slate-200/70 hover:text-slate-900 transition cursor-pointer">
                                        Rechazar
                                    </button>
                                    <button type="submit" name="accion" value="aprobar"
                                            class="h-9 rounded-lg bg-slate-900 px-4 text-xs font-semibold text-white shadow-2xs hover:bg-slate-800 transition cursor-pointer">
                                        Aprobar
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endif

                </article>
            @empty
                <div class="rounded-xl border border-slate-200 bg-white px-6 py-12 text-center">
                    <p class="text-sm font-semibold text-slate-700">No hay justificaciones para este filtro</p>
                    <p class="mt-1 text-xs text-slate-500">Prueba cambiando de pestaña o limpiando la fecha seleccionada.</p>
                </div>
            @endforelse
        </div>

        {{-- PAGINACIÓN (5 por página) --}}
        @if($justificaciones->total() > 0)
            <div class="mt-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 rounded-xl border border-slate-200 bg-white px-5 py-3.5 shadow-2xs">
                <p class="text-xs font-medium text-slate-500 tabular-nums">
                    Mostrando <strong class="font-semibold text-slate-900">{{ $justificaciones->firstItem() }}–{{ $justificaciones->lastItem() }}</strong> de <strong class="font-semibold text-slate-900">{{ $justificaciones->total() }}</strong> solicitudes
                </p>
                <div>
                    {{ $justificaciones->appends(request()->query())->links('pagination::tailwind') }}
                </div>
            </div>
        @endif

        {{-- TABLA OCULTA para exportación DataTables (todos los registros filtrados) --}}
        <table id="tabla-justificaciones-export" class="hidden">
            <thead>
                <tr>
                    <th>Personal</th>
                    <th>DNI</th>
                    <th>Fecha Asist.</th>
                    <th>Estado Asist.</th>
                    <th>Motivo</th>
                    <th>Estado Just.</th>
                    <th>Fecha Envío</th>
                </tr>
            </thead>
            <tbody>
                @foreach($justificacionesExport ?? $justificaciones as $j)
                    <tr>
                        <td>{{ $j->asistencia->docente->nombres ?? '' }} {{ $j->asistencia->docente->apellidos ?? '' }}</td>
                        <td>{{ $j->asistencia->docente->dni ?? '' }}</td>
                        <td>{{ $j->asistencia ? \Carbon\Carbon::parse($j->asistencia->fecha)->format('d/m/Y') : '' }}</td>
                        <td>{{ $j->asistencia->estado_asist ?? '' }}</td>
                        <td>{{ $j->motivo }}</td>
                        <td>{{ $j->estado }}</td>
                        <td>{{ $j->fecha_envio ? \Carbon\Carbon::parse($j->fecha_envio)->format('d/m/Y') : '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>

    @push('scripts')
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
        <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
        <script>
            $(document).ready(function () {
                var tabla = $('#tabla-justificaciones-export').DataTable({
                    dom: 'B', paging: false, searching: false, info: false,
                    buttons: [{ extend: 'excelHtml5', title: 'Justificaciones — ' + new Date().toLocaleDateString('es-PE') }]
                });
                document.getElementById('btn-export-excel-just').addEventListener('click', function () {
                    tabla.button(0).trigger();
                });
            });
        </script>
        <style>
            .dt-buttons {
                display: none !important;
            }
        </style>
    @endpush
@endsection
