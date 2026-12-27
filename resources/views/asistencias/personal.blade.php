@extends('layouts.app')
@section('title', 'Mis Asistencias')
@section('content')
<div class="pg-wrap">
  {{-- HEADER --}}
  <div class="pg-header">
    <div class="pg-title">
      <div class="pg-icon" style="background:#eff6ff;color:#2563eb;">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
      </div>
      <div>
        <h1 class="pg-h1">Mis Asistencias</h1>
        <p class="pg-sub">Control personal de asistencias y justificaciones</p>

      </div>
    </div>
  </div>

  {{-- WELCOME BANNER --}}
  <div class="bg-slate-900 border-l-4 border-orange-500 rounded-lg p-6 text-white mb-6 shadow-md flex items-center gap-6">
    <div class="bg-slate-800 rounded-full p-4 text-orange-500">
      <svg width="32" height="32" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"></path></svg>
    </div>
    <div>
      <h2 class="text-2xl font-bold m-0 tracking-tight">¡Hola, <span class="text-orange-400">{{ session('nombre_usuario', 'Usuario') }}</span>! 👋</h2>
      <p class="text-slate-300 text-sm mt-1 mb-0">Bienvenido a tu portal de autoservicio. La puntualidad y la responsabilidad son pilares de nuestra excelencia educativa.</p>
    </div>
  </div>

  {{-- SUMMARY CARDS --}}
  <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <!-- Asistencias -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-gray-500 mb-1">Total Asistencias (Mes)</p>
        <p class="text-2xl font-bold text-gray-900">{{ $stats['asistencias'] ?? 0 }}</p>
      </div>
      <div class="bg-green-100 text-green-600 p-3 rounded-full">
        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
      </div>
    </div>
    <!-- Tardanzas -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-gray-500 mb-1">Total Tardanzas (Mes)</p>
        <p class="text-2xl font-bold text-gray-900">{{ $stats['tardanzas'] ?? 0 }}</p>
      </div>
      <div class="bg-yellow-100 text-yellow-600 p-3 rounded-full">
        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
      </div>
    </div>
    <!-- Faltas -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-gray-500 mb-1">Total Faltas (Mes)</p>
        <p class="text-2xl font-bold text-gray-900">{{ $stats['faltas'] ?? 0 }}</p>
      </div>
      <div class="bg-red-100 text-red-600 p-3 rounded-full">
        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
      </div>
    </div>
  </div>

  {{-- FILTERS --}}
  <div class="pg-card">
    <form action="{{ route('asistencias.personal') }}" method="GET" id="filterForm" class="pg-filters">
      <select name="per_page" class="pg-select" onchange="this.form.submit()">
        <option value="10" {{ request('per_page')==10?'selected':'' }}>10 registros</option>
        <option value="25" {{ request('per_page')==25?'selected':'' }}>25 registros</option>
        <option value="50" {{ request('per_page')==50?'selected':'' }}>50 registros</option>
        <option value="100" {{ request('per_page')==100?'selected':'' }}>100 registros</option>
      </select>

      <input type="date" name="fecha" value="{{ request('fecha') }}" class="pg-input" onchange="this.form.submit()">
      <select name="estado" class="pg-select" onchange="this.form.submit()">
        <option value="">Todos los Estados</option>
        <option value="PUNTUAL" {{ request('estado')==='PUNTUAL'?'selected':'' }}>✅ Puntual</option>
        <option value="TARDANZA" {{ request('estado')==='TARDANZA'?'selected':'' }}>⚠️ Tardanza</option>
        <option value="FALTA" {{ request('estado')==='FALTA'?'selected':'' }}>❌ Inasistencia</option>
        <option value="JUSTIFICADO" {{ request('estado')==='JUSTIFICADO'?'selected':'' }}>📄 Justificado</option>
      </select>

      <label style="display:flex;align-items:center;gap:.4rem;font-size:.75rem;font-weight:700;color:#64748b;cursor:pointer;">
        <input type="checkbox" name="pendiente" value="1" {{ request('pendiente')?'checked':'' }} onchange="this.form.submit()">
        Pendientes
      </label>
      <a href="{{ route('asistencias.personal') }}" class="pg-btn-clear">
        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M23 4v6h-6"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>Restablecer
      </a>
    </form>
  </div>

  {{-- TABLE --}}
  <div class="pg-card">
    <div style="overflow-x:auto;">
      <table id="tabla-asistencias" class="pg-table">
        <thead>
          <tr>
            <th onclick="sortTable('tbody-asist',0,this)">Fecha / Hora <span class="sort-icon">↕</span></th>
            <th onclick="sortTable('tbody-asist',1,this)">Estado <span class="sort-icon">↕</span></th>
            <th onclick="sortTable('tbody-asist',2,this)">Justificación <span class="sort-icon">↕</span></th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody id="tbody-asist">
          @forelse($asistencias as $a)
          @php
            $stMap = ['PUNTUAL'=>'badge-green','TARDANZA'=>'badge-yellow','FALTA'=>'badge-red','JUSTIFICADO'=>'badge-blue'];
            $stBadge = $stMap[strtoupper($a->estado_asist)] ?? 'badge-gray';
          @endphp
            <tr>
              <td>
                <p style="font-weight:700;color:#0f172a;margin:0;">{{ \Carbon\Carbon::parse($a->fecha)->format('d M, Y') }}</p>
                <p style="font-size:.68rem;color:#94a3b8;margin:0;">{{ $a->hora_escaneo ? \Carbon\Carbon::parse($a->hora_escaneo)->format('h:i A') : 'Sin marcación' }}</p>
              </td>
              <td><span class="badge {{ $stBadge }}">{{ ucfirst(strtolower($a->estado_asist)) }}</span></td>
              <td>
                @if(strtoupper($a->estado_asist)==='PUNTUAL')
                  <span style="color:#cbd5e1;font-size:.7rem;">—</span>
                @elseif($a->justificacion)
                  @php $jEstMap=['Pendiente'=>'badge-yellow','Aprobado'=>'badge-green','Rechazado'=>'badge-red']; @endphp
                  <span class="badge {{ $jEstMap[$a->justificacion->estado]??'badge-gray' }}">{{ $a->justificacion->estado }}</span>
                  @if($a->justificacion->revisiones->isNotEmpty())
                    @php $rev=$a->justificacion->revisiones->last(); @endphp
                    <button onclick="document.getElementById('obs-{{$a->id_asistencia}}').classList.toggle('hidden')" style="background:none;border:none;color:#2563eb;font-size:.68rem;font-weight:700;cursor:pointer;margin-top:.25rem;display:block;">Ver obs.</button>
                    <div id="obs-{{$a->id_asistencia}}" class="hidden" style="margin-top:.3rem;padding:.4rem .6rem;background:#f8fafc;border-left:3px solid #ea580c;border-radius:.35rem;font-size:.68rem;color:#334155;max-width:12rem;">{{ $rev->observacion??'Sin observación' }}</div>
                  @endif
                @else
                  @if(in_array(strtoupper($a->estado_asist),['TARDANZA','FALTA']))
                    <span style="color:#94a3b8;font-size:.68rem;font-style:italic;">Sin justificación</span>
                  @endif
                @endif
              </td>
              <td>
                @if($a->justificacion)
                  @if(in_array($a->justificacion->estado,['Aprobado','Rechazado']))
                    <a href="{{ route('justificaciones.show', $a->justificacion->id_justificacion) }}" class="btn-act btn-act-view">Ver</a>
                  @else
                    <a href="{{ route('justificaciones.edit', $a->justificacion->id_justificacion) }}" class="btn-act btn-act-edit">Ver / Editar</a>
                  @endif
                @elseif(in_array(strtoupper($a->estado_asist),['TARDANZA','FALTA']))
                  <button type="button" onclick="openJustificacionModal({{ $a->id_asistencia }})" class="btn-act btn-act-just">Justificar</button>
                @endif
              </td>
            </tr>
          @empty
            {{-- DataTables manejará el estado vacío automáticamente para evitar errores de column count --}}
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="pg-tfoot">
      <p>{{ $asistencias->total() }} registros encontrados</p>
      <div>{{ $asistencias->appends(request()->query())->links('pagination::tailwind') }}</div>
  </div>
</div>

{{-- Modal de Justificacion --}}
<div id="modalJustificacion" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md relative">
        {{-- Header --}}
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <h2 class="text-lg font-bold text-gray-800">Enviar Justificacion</h2>
            <button type="button" onclick="closeJustificacionModal()" class="text-gray-400 hover:text-gray-600 cursor-pointer transition-colors">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        {{-- Body --}}
        <div class="px-6 py-5">
            <form action="{{ route('justificaciones.store') }}" method="POST" enctype="multipart/form-data" id="formJustificacion">
                @csrf
                <input type="hidden" name="id_asistencia" id="modal_id_asistencia">

                <div class="mb-4">
                    <label class="block text-sm font-bold text-gray-700 mb-1">Motivo de la justificacion</label>
                    <textarea name="motivo" rows="3" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-orange-500 focus:outline-none" placeholder="Explique brevemente el motivo de su tardanza o inasistencia..." required></textarea>
                </div>

                <div class="mb-2">
                    <label class="block text-sm font-bold text-gray-700 mb-1">Archivo Adjunto (PDF, JPG, PNG)</label>
                    <input type="file" name="archivo" accept=".pdf,.jpg,.jpeg,.png" class="w-full text-sm text-gray-500 file:cursor-pointer file:bg-orange-50 file:text-orange-700 file:border-0 file:rounded-md file:px-4 file:py-2 file:mr-3 hover:file:bg-orange-100 transition-colors" required>
                </div>

                {{-- Footer con botones --}}
                <div class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-gray-100">
                    <button type="button" onclick="closeJustificacionModal()" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 font-semibold text-sm cursor-pointer transition-colors">
                        Cancelar
                    </button>
                    <button type="submit" class="px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white rounded-md font-semibold text-sm cursor-pointer transition-colors">
                        Enviar Justificacion
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
function openJustificacionModal(idAsistencia) {
    document.getElementById('modal_id_asistencia').value = idAsistencia;
    document.getElementById('modalJustificacion').classList.remove('hidden');
}

function closeJustificacionModal() {
    document.getElementById('modalJustificacion').classList.add('hidden');
    document.getElementById('modal_id_asistencia').value = '';
}

$(document).ready(function(){
    var t=$('#tabla-asistencias').DataTable({
        dom:'rtp',
        language: {
            emptyTable: "No se encontraron registros."
        },
        columnDefs: [
            { targets: [0, 1, 2, 3], visible: true },
            { targets: '_all', visible: false } // Esconde cualquier columna fantasma
        ],
        paging:false, searching:false, info:false, ordering:false
    });
});
</script>
<style>
.dt-buttons, .dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter, .dataTables_wrapper .dataTables_info {display:none!important;}
</style>
@endpush
@endsection
