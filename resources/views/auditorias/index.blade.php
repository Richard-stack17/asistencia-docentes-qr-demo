@extends('layouts.app')
@section('title', 'Auditorías del Sistema')
@section('content')
<div class="pg-wrap">

  {{-- HEADER --}}
  <div class="pg-header">
    <div class="pg-title">
      <div class="pg-icon" style="background:#fff7ed;color:#ea580c;">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z"/></svg>
      </div>
      <div>
        <h1 class="pg-h1">Auditorías del Sistema</h1>
        <p class="pg-sub">Historial y seguimiento de actividades del sistema</p>
      </div>
    </div>
    <div style="display:flex;gap:.5rem;align-items:center;">
      <button id="btn-export-excel-audit" class="pg-btn-export-excel">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 13h8M8 17h5"/></svg>
        Exportar Excel
      </button>
      <a href="{{ route('auditorias.exportar-pdf', request()->query()) }}" class="pg-btn-export-xl">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3M6 20h12a2 2 0 002-2V8l-6-6H6a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
        Exportar PDF
      </a>
    </div>
  </div>

  {{-- FILTERS --}}
  <div class="pg-card">
    <form method="GET" class="pg-filters">
      <select name="per_page" class="pg-select" onchange="this.form.submit()">
        <option value="10" {{ request('per_page')==10?'selected':'' }}>10 registros</option>
        <option value="25" {{ request('per_page')==25?'selected':'' }}>25 registros</option>
        <option value="50" {{ request('per_page')==50?'selected':'' }}>50 registros</option>
        <option value="100" {{ request('per_page')==100?'selected':'' }}>100 registros</option>
      </select>
      <input type="text" name="tabla" value="{{ request('tabla') }}" placeholder="Tabla afectada" class="pg-input" style="width:11rem;">
      <select name="accion" class="pg-select" onchange="this.form.submit()">
        <option value="">Todas las acciones</option>
        <option value="CREAR"      {{ request('accion')==='CREAR'?'selected':'' }}>CREAR</option>
        <option value="ACTUALIZAR" {{ request('accion')==='ACTUALIZAR'?'selected':'' }}>ACTUALIZAR</option>
        <option value="EDITAR"     {{ request('accion')==='EDITAR'?'selected':'' }}>EDITAR</option>
        <option value="ELIMINAR"   {{ request('accion')==='ELIMINAR'?'selected':'' }}>ELIMINAR</option>
      </select>
      <input type="date" name="fecha" value="{{ request('fecha') }}" class="pg-input">
      <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por usuario" class="pg-input" style="width:12rem;">
      <button type="submit" class="pg-btn-filter">Filtrar</button>
      @if(request()->filled('tabla') || request()->filled('accion') || request()->filled('fecha') || request()->filled('search'))
        <a href="{{ route('auditorias.index') }}" class="pg-btn-clear">
          <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M23 4v6h-6"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>Limpiar
        </a>
      @endif
    </form>
  </div>

  {{-- TABLE --}}
  <div class="pg-card">
    <div style="overflow-x:auto;">
    <table id="tabla-auditorias" class="pg-table">
      <thead>
        <tr>
          <th onclick="sortTable('tbody-aud',0,this)">Fecha <span class="sort-icon">↕</span></th>
          <th onclick="sortTable('tbody-aud',1,this)">Usuario <span class="sort-icon">↕</span></th>
          <th onclick="sortTable('tbody-aud',2,this)">Tabla <span class="sort-icon">↕</span></th>
          <th onclick="sortTable('tbody-aud',3,this)">Acción <span class="sort-icon">↕</span></th>
          <th onclick="sortTable('tbody-aud',4,this)">Registro <span class="sort-icon">↕</span></th>
          <th onclick="sortTable('tbody-aud',5,this)">Dispositivo <span class="sort-icon">↕</span></th>
          <th>Ver</th>
        </tr>
      </thead>
      <tbody id="tbody-aud">
        @forelse($auditorias as $a)
        @php
          $acMap = ['CREAR'=>'badge-green','ACTUALIZAR'=>'badge-yellow','EDITAR'=>'badge-blue','ELIMINAR'=>'badge-red'];
          $acBadge = $acMap[$a->accion] ?? 'badge-gray';
        @endphp
        <tr>
          <td style="white-space:nowrap;color:#64748b;">{{ \Carbon\Carbon::parse($a->created_at)->format('d/m/Y H:i') }}</td>
          <td style="font-weight:700;">{{ $a->usuario->nombre ?? 'Sistema' }}</td>
          <td style="color:#334155;font-size:.72rem;font-weight:700;text-transform:uppercase;">{{ $a->tabla_afectada }}</td>
          <td><span class="badge {{ $acBadge }}">{{ $a->accion }}</span></td>
          <td style="color:#64748b;text-align:center;">#{{ $a->registro_id }}</td>
          <td style="color:#94a3b8;font-size:.68rem;max-width:12rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ \Illuminate\Support\Str::limit($a->user_agent, 40) }}</td>
          <td>
            <a href="{{ route('auditorias.show', $a->id) }}" class="btn-act btn-act-detail">Detalle</a>
          </td>
        </tr>
        @empty
        <tr><td colspan="7" style="text-align:center;padding:3rem;color:#94a3b8;font-weight:600;">No hay auditorías registradas.</td></tr>
        @endforelse
      </tbody>
    </table>
    </div>
    <div class="pg-tfoot">
      <p>{{ $auditorias->total() }} registros encontrados</p>
      <div>{{ $auditorias->appends(request()->query())->links('pagination::tailwind') }}</div>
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script>
$(document).ready(function(){
    var t=$('#tabla-auditorias').DataTable({
        dom:'Brtp',
        buttons:[{extend:'excelHtml5',className:'hidden',title:'Auditorías — '+new Date().toLocaleDateString('es-PE'),exportOptions:{columns:[0,1,2,3,4,5]}}],
        paging:false, searching:false, info:false, ordering:false
    });
    document.getElementById('btn-export-excel-audit').addEventListener('click',function(){ t.button(0).trigger(); });
});
</script>
<style>
.dt-buttons, .dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter, .dataTables_wrapper .dataTables_info {display:none!important;}
</style>
@endpush
@endsection
