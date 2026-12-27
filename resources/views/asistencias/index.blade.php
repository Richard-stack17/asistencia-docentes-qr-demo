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
    <div style="display:flex;gap:.6rem;">
      <button id="btn-export-excel-asist" class="pg-btn-export-excel">
        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        Exportar Excel
      </button>
      <a href="{{ route('asistencias.exportar-pdf', request()->query()) }}" class="pg-btn-export-xl">
        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        Exportar PDF
      </a>
    </div>
  </div>

  {{-- FILTERS --}}
  <div class="pg-card">
    <form action="{{ route('asistencias.index') }}" method="GET" id="filterForm" class="pg-filters">
      <select name="per_page" class="pg-select" onchange="this.form.submit()">
        <option value="10" {{ request('per_page')==10?'selected':'' }}>10 registros</option>
        <option value="25" {{ request('per_page')==25?'selected':'' }}>25 registros</option>
        <option value="50" {{ request('per_page')==50?'selected':'' }}>50 registros</option>
        <option value="100" {{ request('per_page')==100?'selected':'' }}>100 registros</option>
      </select>
      <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar personal..." class="pg-input" style="width:14rem;" onchange="this.form.submit()">
      <input type="date" name="fecha" value="{{ request('fecha') }}" class="pg-input" onchange="this.form.submit()">
      <select name="estado" class="pg-select" onchange="this.form.submit()">
        <option value="">Todos los Estados</option>
        <option value="PUNTUAL" {{ request('estado')==='PUNTUAL'?'selected':'' }}>✅ Puntual</option>
        <option value="TARDANZA" {{ request('estado')==='TARDANZA'?'selected':'' }}>⚠️ Tardanza</option>
        <option value="FALTA" {{ request('estado')==='FALTA'?'selected':'' }}>❌ Inasistencia</option>
        <option value="JUSTIFICADO" {{ request('estado')==='JUSTIFICADO'?'selected':'' }}>📄 Justificado</option>
      </select>
      <select name="cargo" class="pg-select" onchange="this.form.submit()">
        <option value="">Todos los Cargos</option>
        @foreach($cargos as $cargo)
          <option value="{{ $cargo }}" {{ request('cargo')==$cargo?'selected':'' }}>{{ ucfirst($cargo) }}</option>
        @endforeach
      </select>
      <label style="display:flex;align-items:center;gap:.4rem;font-size:.75rem;font-weight:700;color:#64748b;cursor:pointer;">
        <input type="checkbox" name="pendiente" value="1" {{ request('pendiente')?'checked':'' }} onchange="this.form.submit()">
        Pendientes
      </label>
      <a href="{{ route('asistencias.index') }}" class="pg-btn-clear">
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
          <th onclick="sortTable('tbody-asist',0,this)">Personal <span class="sort-icon">↕</span></th>
          <th onclick="sortTable('tbody-asist',1,this)">Fecha / Hora <span class="sort-icon">↕</span></th>
          <th onclick="sortTable('tbody-asist',2,this)">Estado <span class="sort-icon">↕</span></th>
          <th onclick="sortTable('tbody-asist',3,this)">Justificación <span class="sort-icon">↕</span></th>
          @if(strtolower((string) session('nombre_rol')) !== 'director')
          <th>Acciones</th>
          @else
          <th></th>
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
              <div class="pg-avatar-initials">{{ $ini }}</div>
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
            @if(strtolower((string) session('nombre_rol')) !== 'director')
              @if($a->justificacion)
                @if(in_array($a->justificacion->estado,['Aprobado','Rechazado']))
                  <a href="{{ route('justificaciones.show', $a->justificacion->id_justificacion) }}" class="btn-act btn-act-view">Ver</a>
                @else
                  <a href="{{ route('justificaciones.edit', $a->justificacion->id_justificacion) }}" class="btn-act btn-act-edit">Ver / Editar</a>
                @endif
              @elseif(in_array(strtoupper($a->estado_asist),['TARDANZA','FALTA']))
                <a href="{{ route('justificaciones.create', $a->id_asistencia) }}" class="btn-act btn-act-just">Justificar</a>
              @endif
            @endif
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

@push('scripts')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script>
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