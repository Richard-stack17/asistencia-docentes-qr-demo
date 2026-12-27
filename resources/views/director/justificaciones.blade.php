@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-6 py-8">

        {{-- ENCABEZADO --}}
        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Revisión de Justificaciones</h2>
                <p class="text-sm text-gray-500">Evaluación académica de inasistencias y tardanzas registradas</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <button id="btn-export-excel-just" class="pg-btn-export-excel">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                    Exportar Excel
                </button>
                <a href="{{ route('director.justificaciones.exportar-pdf', request()->query()) }}" class="pg-btn-export-xl">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    Exportar PDF
                </a>
            </div>
        </div>

        {{-- FILTRO --}}
        <div class="mb-6 bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">

                {{-- ESTADO --}}
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">
                        Estado
                    </label>
                    <select name="estado" class="w-full border border-slate-200 bg-slate-50 rounded-xl px-3 py-2 text-sm font-semibold text-slate-700
                    focus:ring-2 focus:ring-orange-500 focus:border-orange-500 focus:outline-none">
                        <option value="">Todos</option>
                        <option value="Pendiente" {{ request('estado') == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="Aprobado" {{ request('estado') == 'Aprobado' ? 'selected' : '' }}>Aprobado</option>
                        <option value="Rechazado" {{ request('estado') == 'Rechazado' ? 'selected' : '' }}>Rechazado</option>
                    </select>
                </div>

                {{-- FECHA --}}
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">
                        Fecha de asistencia
                    </label>
                    <input type="date" name="fecha" value="{{ request('fecha') }}" class="w-full border border-slate-200 bg-slate-50 rounded-xl px-3 py-2 text-sm font-semibold text-slate-700
                    focus:ring-2 focus:ring-orange-500 focus:border-orange-500 focus:outline-none">
                </div>

                {{-- BOTÓN FILTRAR --}}
                <div>
                    <button type="submit" class="w-full bg-orange-500 text-white px-4 py-2 rounded-xl
                    hover:bg-orange-600 font-bold text-sm transition cursor-pointer">
                        Filtrar
                    </button>
                </div>

                {{-- BOTÓN LIMPIAR --}}
                @if(request()->filled('estado') || request()->filled('fecha'))
                    <div>
                        <a href="{{ route('director.justificaciones') }}" class="w-full inline-block text-center bg-slate-100 border border-slate-200 text-slate-700 px-4 py-2
                        rounded-xl hover:bg-slate-200 font-bold text-sm transition">
                            Limpiar
                        </a>
                    </div>
                @endif

            </form>
        </div>


        {{-- LISTADO --}}
        <div class="space-y-6">

            @forelse($justificaciones as $j)
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

                    {{-- HEADER TARJETA --}}
                    <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                        <div>
                            <p class="font-bold text-slate-900">
                                {{ $j->asistencia->docente->nombres ?? '—' }} {{ $j->asistencia->docente->apellidos ?? '' }}
                            </p>
                            <p class="text-xs text-slate-500">
                                DNI: {{ $j->asistencia->docente->dni ?? '—' }} · Fecha de envío:
                                {{ \Carbon\Carbon::parse($j->fecha_envio)->format('d/m/Y H:i') }}
                            </p>
                        </div>

                        {{-- ESTADO --}}
                        @php
                            $estadoClasses = [
                                'Pendiente' => 'bg-yellow-100 text-yellow-700',
                                'Aprobado' => 'bg-green-100 text-green-700',
                                'Rechazado' => 'bg-red-100 text-red-700'
                            ];
                        @endphp

                        <span
                            class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold {{ $estadoClasses[$j->estado] ?? '' }}">
                            {{ $j->estado }}
                        </span>
                    </div>

                    {{-- CONTENIDO --}}
                    <div class="grid md:grid-cols-2 gap-6 px-6 py-5 text-sm">

                        {{-- DATOS DEL ESTUDIANTE --}}
                        <div>
                            <h4 class="font-semibold text-gray-700 mb-2">Datos del personal</h4>
                            <ul class="text-gray-600 space-y-1">
                                <li><strong>Fecha asistencia:</strong>
                                    {{ \Carbon\Carbon::parse($j->asistencia->fecha)->format('d/m/Y') }}</li>
                                <li><strong>Hora escaneo:</strong>
                                    {{ $j->asistencia->hora_escaneo ? \Carbon\Carbon::parse($j->asistencia->hora_escaneo)->format('H:i:s') : '—' }}</li>
                                <li><strong>Estado registrado:</strong> {{ $j->asistencia->estado_asist }}</li>
                            </ul>
                        </div>

                        {{-- MOTIVO --}}
                        <div>
                            <h4 class="font-semibold text-gray-700 mb-2">Motivo de la justificación</h4>
                            <p class="text-gray-600 leading-relaxed">{{ $j->motivo }}</p>

                            @if($j->ruta_archivo && Str::startsWith($j->ruta_archivo, ['http://', 'https://']))
                                <a href="{{ $j->ruta_archivo }}" target="_blank"
                                    class="inline-flex items-center gap-2 mt-3 text-orange-600 hover:underline text-sm">
                                    Ver documento adjunto
                                </a>
                            @elseif($j->ruta_archivo)
                                <p class="mt-3 text-xs text-slate-500 italic">
                                    Adjunto registrado: {{ basename($j->ruta_archivo) }} (vista previa deshabilitada en modo demo)
                                </p>
                            @endif

                            @if($j->revision && !empty($j->revision->observacion))
                                <div class="mt-4 p-3 bg-gray-100 rounded-md text-gray-700 text-sm border-l-4 border-gray-300">
                                    <strong>Comentario del Director:</strong>
                                    <p class="mt-1">{{ $j->revision->observacion }}</p>
                                </div>
                            @else
                                <div class="mt-4 p-3 bg-red-100 rounded-md text-gray-700 text-sm border-l-4 border-red-400">
                                    <p class="mt-1 text-red-700 italic">Sin comentario u observación</p>
                                </div>
                            @endif
                        </div>

                    </div>

                    {{-- ACCIONES --}}
                    @if($j->estado === 'Pendiente')
                        <div class="bg-slate-50 px-6 py-4 border-t border-slate-100">
                            <form method="POST" action="{{ route('director.justificaciones.resolver', $j->id_justificacion) }}"
                                class="space-y-4">
                                @csrf
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">
                                        Observación del Director (obligatoria)
                                    </label>
                                    <textarea name="observacion" required rows="2" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm
                                        focus:ring-2 focus:ring-orange-500 focus:border-orange-500 focus:outline-none"></textarea>
                                </div>

                                <div class="flex justify-end gap-3">
                                    <button name="accion" value="rechazar"
                                        class="px-4 py-2 rounded-xl text-sm bg-white border border-slate-300 hover:bg-slate-100 text-slate-700 font-bold cursor-pointer transition">
                                        Rechazar
                                    </button>

                                    <button name="accion" value="aprobar"
                                        class="px-4 py-2 rounded-xl text-sm bg-slate-900 hover:bg-slate-800 text-white font-bold cursor-pointer transition">
                                        Aprobar
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endif

                </div>
            @empty
                <div class="bg-white rounded-lg shadow p-6 text-center text-gray-500">
                    No hay justificaciones según el filtro seleccionado.
                </div>
            @endforelse

        </div>

        {{-- TABLA OCULTA para exportación DataTables --}}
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
                @foreach($justificaciones as $j)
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