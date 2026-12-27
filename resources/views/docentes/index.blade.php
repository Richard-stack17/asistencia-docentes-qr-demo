@extends('layouts.app')
@section('title', 'Personal Educativo')
@section('content')
<div class="pg-wrap">

  {{-- HEADER --}}
  <div class="pg-header">
    <div class="pg-title">
      <div class="pg-icon" style="background:#fff7ed;color:#ea580c;">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      </div>
      <div>
        <h1 class="pg-h1">Personal Educativo</h1>
        <p class="pg-sub">Gestión y seguimiento del personal registrado</p>
      </div>
    </div>
    <div style="display:flex;gap:.5rem;align-items:center;">
      <button id="btn-export-excel" class="pg-btn-export-excel">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 13h8M8 17h5"/></svg>
        Exportar Excel
      </button>
      <a href="{{ route('docentes.exportar-pdf', request()->query()) }}" class="pg-btn-export-xl">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3M6 20h12a2 2 0 002-2V8l-6-6H6a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
        Exportar PDF
      </a>
      <a href="{{ route('docentes.create') }}" class="pg-btn-new">+ Registrar</a>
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
      <select name="estado" class="pg-select" onchange="this.form.submit()">
        <option value="">Todos los Estados</option>
        <option value="Activo" {{ request('estado')==='Activo'?'selected':'' }}>Activo</option>
        <option value="Inactivo" {{ request('estado')==='Inactivo'?'selected':'' }}>Inactivo</option>
      </select>
      <select name="cargo" class="pg-select" onchange="this.form.submit()">
        <option value="">Todos los Cargos</option>
        @foreach($cargos as $c)
          <option value="{{ $c }}" {{ request('cargo')===$c?'selected':'' }}>{{ ucfirst($c) }}</option>
        @endforeach
      </select>
      <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por nombre, DNI o especialidad..." class="pg-input" style="width:18rem;">
      <button type="submit" class="pg-btn-filter">Filtrar</button>
      @if(request()->hasAny(['estado','cargo','search']))
        <a href="{{ route('docentes.index') }}" class="pg-btn-clear">
          <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M23 4v6h-6"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>Limpiar
        </a>
      @endif
    </form>
  </div>

  {{-- TABLE --}}
  <div class="pg-card">
    <div style="overflow-x:auto;">
    <table id="tabla-docentes" class="pg-table">
      <thead>
        <tr>
          <th onclick="sortTable('tbody-doc',0,this)">Foto <span class="sort-icon">↕</span></th>
          <th onclick="sortTable('tbody-doc',1,this)">DNI <span class="sort-icon">↕</span></th>
          <th onclick="sortTable('tbody-doc',2,this)">Nombre Completo <span class="sort-icon">↕</span></th>
          <th onclick="sortTable('tbody-doc',3,this)">Cargo <span class="sort-icon">↕</span></th>
          <th onclick="sortTable('tbody-doc',4,this)">Especialidad <span class="sort-icon">↕</span></th>
          <th onclick="sortTable('tbody-doc',5,this)">Horario <span class="sort-icon">↕</span></th>
          <th onclick="sortTable('tbody-doc',6,this)">Estado <span class="sort-icon">↕</span></th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody id="tbody-doc">
        @forelse($docentes as $d)
        <tr style="{{ $d->estado==='Inactivo'?'background:#fff5f5':'' }}">
          <td>
            @if($d->foto_url)
              <img src="{{ $d->foto_url }}" class="pg-avatar" alt="{{ $d->nombre_completo }}" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
              <div class="pg-avatar-initials" style="display:none;">{{ $d->iniciales }}</div>
            @else
              <div class="pg-avatar-initials">{{ $d->iniciales }}</div>
            @endif
          </td>
          <td style="font-weight:700;color:#334155;">{{ $d->dni }}</td>
          <td><p style="font-weight:700;margin:0;color:#0f172a;">{{ $d->nombres }} {{ $d->apellidos }}</p></td>
          <td>
            <span class="badge {{ strtolower($d->cargo)==='docente'?'badge-orange':'badge-purple' }}">{{ ucfirst($d->cargo) }}</span>
          </td>
          <td style="color:#64748b;">{{ $d->especialidad ?? '—' }}</td>
          <td style="color:#64748b;white-space:nowrap;">{{ $d->horario_entrada }} - {{ $d->horario_salida }}</td>
          <td>
            <span class="badge {{ $d->estado==='Activo'?'badge-green':'badge-red' }}">{{ $d->estado }}</span>
          </td>
          <td>
            <div style="display:flex;justify-content:flex-end;gap:.4rem;flex-wrap:wrap;">
              <a href="{{ route('docentes.show', $d->id_docente) }}" class="btn-act btn-act-view">Ver</a>
              <a href="{{ route('docentes.edit', $d->id_docente) }}" class="btn-act btn-act-edit">Editar</a>
              @if($d->estado==='Activo')
                <button type="button" onclick="openDesactivarModal({{ $d->id_docente }})" class="btn-act btn-act-del">Desactivar</button>
                <form id="form-desactivar-{{ $d->id_docente }}" action="{{ route('docentes.destroy', $d->id_docente) }}" method="POST" class="hidden">@csrf @method('DELETE')</form>
              @endif
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="8" style="text-align:center;padding:3rem;color:#94a3b8;font-weight:600;">No hay personal educativo registrado.</td></tr>
        @endforelse
      </tbody>
    </table>
    </div>
    <div class="pg-tfoot">
      <p>{{ $docentes->total() }} registros encontrados</p>
      <div>{{ $docentes->appends(request()->query())->links('pagination::tailwind') }}</div>
    </div>
  </div>
</div>

{{-- MODAL DESACTIVAR --}}
<div id="modalDesactivar" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6">
        <h3 class="text-xl text-center font-bold text-gray-800 mb-4">⚠️ Confirmar desactivación</h3>
        <p class="text-gray-600 mb-6">¿Estás seguro de marcar a este personal como <span class="font-semibold text-red-600">INACTIVO</span>?<br><span class="text-sm text-gray-500">(El registro no se eliminará)</span></p>
        <div class="flex justify-end gap-3">
            <button onclick="closeDesactivarModal()" class="px-5 py-2 rounded-lg bg-gray-200 text-gray-700">Cancelar</button>
            <button id="btnConfirmarDesactivar" class="px-5 py-2 rounded-lg bg-red-600 text-white font-semibold">Sí, desactivar</button>
        </div>
    </div>
</div>
<script>
let formId = null;
function openDesactivarModal(id) { formId=id; document.getElementById('modalDesactivar').classList.replace('hidden','flex'); }
function closeDesactivarModal() { document.getElementById('modalDesactivar').classList.replace('flex','hidden'); }
document.getElementById('btnConfirmarDesactivar').addEventListener('click', function(){ if(formId) document.getElementById('form-desactivar-'+formId).submit(); });
</script>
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
    var t=$('#tabla-docentes').DataTable({
        dom:'Brtp',
        language:{url:'https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'},
        buttons:[{extend:'excelHtml5',className:'hidden',title:'Personal Educativo',exportOptions:{columns:[1,2,3,4,5,6]}}],
        paging:false, searching:false, info:false, ordering:false
    });
    document.getElementById('btn-export-excel').addEventListener('click',function(){ t.button(0).trigger(); });
});
</script>
<style>
.dt-buttons, .dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter, .dataTables_wrapper .dataTables_info {display:none!important;}
</style>
@endpush
@endsection