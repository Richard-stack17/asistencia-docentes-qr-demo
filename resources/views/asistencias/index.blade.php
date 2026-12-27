@extends('layouts.app')
@section('title', 'Control de Asistencias')
@section('content')
<div class="pg-wrap">

  {{-- HEADER --}}
  <div class="pg-header">
    <div class="pg-title">
      <div class="pg-icon" style="background:#eff6ff;color:#2563eb;">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
      </div>
      <div>
        <h1 class="pg-h1">Control de Asistencias</h1>
        <p class="pg-sub">Monitoreo diario del personal educativo y gestión de justificaciones</p>
      </div>
    </div>
    <div style="display:flex;gap:.5rem;align-items:center;">
      <button id="btn-export-excel-asist" class="pg-btn-export-excel">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 13h8M8 17h5"/></svg>
        Exportar Excel
      </button>
      <a href="{{ route('asistencias.exportar-pdf', request()->query()) }}" class="pg-btn-export-xl">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3M6 20h12a2 2 0 002-2V8l-6-6H6a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
        Exportar PDF
      </a>
    </div>
  </div>

  {{-- FILTERS --}}
  <div class="pg-card">
    <form action="{{ route('asistencias.index') }}" method="GET" id="filterForm" class="pg-filters" style="border-bottom:none;">
      <select name="per_page" class="pg-select" onchange="this.form.submit()" style="flex-shrink:0;">
        <option value="10" {{ request('per_page')==10?'selected':'' }}>10 reg.</option>
        <option value="25" {{ request('per_page')==25?'selected':'' }}>25 reg.</option>
        <option value="50" {{ request('per_page')==50?'selected':'' }}>50 reg.</option>
        <option value="100" {{ request('per_page')==100?'selected':'' }}>100 reg.</option>
      </select>
      <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar personal..." class="pg-input" style="width:11.5rem;min-width:9.5rem;flex:1 1 10.5rem;max-width:14rem;" onchange="this.form.submit()">
      <input type="date" name="fecha" value="{{ request('fecha') }}" class="pg-input" style="width:9.25rem;flex-shrink:0;" onchange="this.form.submit()">
      <select name="estado" class="pg-select" style="flex-shrink:0;" onchange="this.form.submit()">
        <option value="">Todos los estados</option>
        <option value="PUNTUAL" {{ request('estado')==='PUNTUAL'?'selected':'' }}>Puntual</option>
        <option value="TARDANZA" {{ request('estado')==='TARDANZA'?'selected':'' }}>Tardanza</option>
        <option value="FALTA" {{ request('estado')==='FALTA'?'selected':'' }}>Inasistencia</option>
        <option value="JUSTIFICADO" {{ request('estado')==='JUSTIFICADO'?'selected':'' }}>Justificado</option>
      </select>
      <select name="cargo" class="pg-select" style="flex-shrink:0;" onchange="this.form.submit()">
        <option value="">Todos los cargos</option>
        @foreach($cargos as $cargo)
          <option value="{{ $cargo }}" {{ request('cargo')==$cargo?'selected':'' }}>{{ ucfirst($cargo) }}</option>
        @endforeach
      </select>
      <label style="display:inline-flex;align-items:center;gap:.35rem;font-size:.76rem;font-weight:500;color:#475569;cursor:pointer;white-space:nowrap;flex-shrink:0;padding:0 .2rem;">
        <input type="checkbox" name="pendiente" value="1" {{ request('pendiente')?'checked':'' }} onchange="this.form.submit()" style="accent-color:#0f172a;">
        Pendientes
      </label>
      <a href="{{ route('asistencias.index') }}" class="pg-btn-clear" style="margin-left:auto;">
        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
        Restablecer
      </a>
    </form>
  </div>

  {{-- TABLE --}}
  <div class="pg-card">
    <div style="overflow-x:auto;">
    <table id="tabla-asistencias" class="pg-table">
      <thead>
        <tr>
          <th onclick="sortTable('tbody-asist',0,this)">Personal <span class="sort-icon">↕</span></th>
          <th onclick="sortTable('tbody-asist',1,this)">Fecha / Hora <span class="sort-icon">↕</span></th>
          <th onclick="sortTable('tbody-asist',2,this)">Estado <span class="sort-icon">↕</span></th>
          <th onclick="sortTable('tbody-asist',3,this)">Justificación <span class="sort-icon">↕</span></th>
          @if(strtolower((string) session('nombre_rol')) !== 'director')
          <th style="text-align:right;">Acciones</th>
          @else
          <th style="text-align:right;">Detalle</th>
          @endif
        </tr>
      </thead>
      <tbody id="tbody-asist">
        @forelse($asistencias as $a)
        @php
          $stMap = ['PUNTUAL'=>'badge-green','TARDANZA'=>'badge-yellow','FALTA'=>'badge-red','JUSTIFICADO'=>'badge-blue'];
          $stBadge = $stMap[strtoupper($a->estado_asist)] ?? 'badge-gray';
          $ini = $a->docente?->iniciales ?? '??';
          $cargoBadge = strtolower($a->docente->cargo??'')==='docente'?'badge-orange':'badge-purple';
        @endphp
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:.65rem;">
              @if($a->docente?->foto_url)
                <img src="{{ $a->docente->foto_url }}" alt="{{ $a->docente->nombre_completo }}" class="pg-avatar" style="border:1px solid #e2e8f0;" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                <div class="pg-avatar-initials" style="display:none;">{{ $ini }}</div>
              @else
                <div class="pg-avatar-initials">{{ $ini }}</div>
              @endif
              <div>
                <p style="font-weight:700;color:#0f172a;margin:0;">{{ $a->docente->nombres??'' }} {{ $a->docente->apellidos??'' }}</p>
                <p style="font-size:.65rem;color:#94a3b8;margin:0;">DNI: {{ $a->docente->dni??'N/A' }}</p>
                <span class="badge {{ $cargoBadge }}" style="margin-top:.15rem;">{{ ucfirst($a->docente->cargo??'') }}</span>
              </div>
            </div>
          </td>
          <td>
            <p style="font-weight:700;color:#0f172a;margin:0;">{{ \Carbon\Carbon::parse($a->fecha)->format('d M, Y') }}</p>
            <p style="font-size:.68rem;color:#94a3b8;margin:0;">{{ $a->hora_escaneo ? \Carbon\Carbon::parse($a->hora_escaneo)->format('h:i A') : 'Sin marcación' }}</p>
          </td>
          <td><span class="badge {{ $stBadge }}">{{ ucfirst(strtolower($a->estado_asist)) }}</span></td>
          <td>
            @if(strtoupper($a->estado_asist)==='PUNTUAL')
              <span class="text-slate-300 text-xs">—</span>
            @elseif($a->justificacion)
              @php
                $jEstMap = ['Pendiente' => 'badge-yellow', 'Aprobado' => 'badge-green', 'Rechazado' => 'badge-red'];
                $rev = $a->justificacion->revisiones->last();
              @endphp
              <div class="inline-flex flex-wrap items-center gap-2">
                <span class="badge {{ $jEstMap[$a->justificacion->estado] ?? 'badge-gray' }}">{{ $a->justificacion->estado }}</span>
                @if($rev && !empty($rev->observacion))
                  <button type="button"
                          data-estado="{{ $a->justificacion->estado }}"
                          data-fecha="{{ \Carbon\Carbon::parse($a->fecha)->format('d/m/Y') }}"
                          data-obs="{{ $rev->observacion }}"
                          data-url="{{ route('justificaciones.show', $a->justificacion->id_justificacion) }}"
                          onclick="openObsModal(this)"
                          class="inline-flex items-center gap-1 rounded-md border border-slate-200 bg-slate-50 px-2 py-0.5 text-[11px] font-semibold text-slate-600 hover:border-slate-300 hover:bg-white hover:text-slate-900 transition cursor-pointer">
                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10M7 12h6m-2 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                    Ver obs.
                  </button>
                @endif
              </div>
            @else
              @if(in_array(strtoupper($a->estado_asist),['TARDANZA','FALTA']))
                <span class="text-slate-400 text-xs italic">Sin justificación</span>
              @endif
            @endif
          </td>
          <td>
            <div class="flex items-center justify-end gap-1.5">
            @if($a->justificacion)
              @if(strtolower((string) session('nombre_rol')) !== 'director' && !in_array($a->justificacion->estado,['Aprobado','Rechazado']))
                <a href="{{ route('justificaciones.edit', $a->justificacion->id_justificacion) }}" class="btn-act btn-act-edit">Ver / Editar</a>
              @else
                <a href="{{ route('justificaciones.show', $a->justificacion->id_justificacion) }}" class="btn-act btn-act-view">
                  <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                  Ver detalle
                </a>
              @endif
            @elseif(strtolower((string) session('nombre_rol')) !== 'director' && in_array(strtoupper($a->estado_asist),['TARDANZA','FALTA']))
              <a href="{{ route('justificaciones.create', $a->id_asistencia) }}" class="btn-act btn-act-just">Justificar</a>
            @else
              <span class="text-slate-300 text-xs">—</span>
            @endif
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="5" style="text-align:center;padding:3rem;color:#94a3b8;font-weight:600;">No se encontraron registros.</td></tr>
        @endforelse
      </tbody>
    </table>
    </div>
    <div class="pg-tfoot">
      <p>{{ $asistencias->total() }} registros encontrados</p>
      <div>{{ $asistencias->appends(request()->query())->links('pagination::tailwind') }}</div>
    </div>
  </div>
</div>

{{-- Modal de Observación de Dirección --}}
<div id="modalObservacion" class="hidden fixed inset-0 z-50 flex items-center justify-center px-4">
    <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs" onclick="closeObsModal()"></div>
    <div class="relative z-10 w-full max-w-md overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl">
        <div id="obsModalStripe" class="h-1.5 w-full bg-emerald-500"></div>
        <div class="p-6">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <div class="flex items-center gap-2">
                        <h3 class="text-base font-bold text-slate-900">Observación de Dirección</h3>
                        <span id="obsModalBadge" class="badge badge-green">Aprobado</span>
                    </div>
                    <p id="obsModalFecha" class="mt-0.5 text-xs text-slate-500">Asistencia</p>
                </div>
                <button type="button" onclick="closeObsModal()" class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-700 cursor-pointer transition">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <blockquote id="obsModalTexto" class="mt-4 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm leading-relaxed text-slate-700"></blockquote>
            <div class="mt-5 flex items-center justify-end gap-2">
                <button type="button" onclick="closeObsModal()" class="pg-btn-export-excel">Cerrar</button>
                <a id="obsModalLink" href="#" class="pg-btn-new">Ver detalle completo →</a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script>
function openObsModal(btn) {
    var estado = btn.dataset.estado || '';
    var badge = document.getElementById('obsModalBadge');
    var stripe = document.getElementById('obsModalStripe');
    badge.textContent = estado;
    badge.className = 'badge ' + (estado === 'Aprobado' ? 'badge-green' : (estado === 'Rechazado' ? 'badge-red' : 'badge-yellow'));
    stripe.className = 'h-1.5 w-full ' + (estado === 'Aprobado' ? 'bg-emerald-500' : (estado === 'Rechazado' ? 'bg-rose-500' : 'bg-amber-400'));
    document.getElementById('obsModalFecha').textContent = 'Asistencia del ' + (btn.dataset.fecha || '');
    document.getElementById('obsModalTexto').textContent = '"' + (btn.dataset.obs || 'Sin observación registrada.') + '"';
    document.getElementById('obsModalLink').href = btn.dataset.url || '#';
    document.getElementById('modalObservacion').classList.remove('hidden');
}
function closeObsModal() {
    document.getElementById('modalObservacion').classList.add('hidden');
}
document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeObsModal(); });
$(document).ready(function(){
    var t=$('#tabla-asistencias').DataTable({
        dom:'Brtp',
        buttons:[{extend:'excelHtml5',className:'hidden',title:'Asistencias',exportOptions:{columns:[0,1,2,3]}}],
        paging:false, searching:false, info:false, ordering:false
    });
    document.getElementById('btn-export-excel-asist').addEventListener('click',function(){ t.button(0).trigger(); });
});
</script>
<style>
.dt-buttons, .dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter, .dataTables_wrapper .dataTables_info {display:none!important;}
</style>
@endpush
@endsection