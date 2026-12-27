@extends('layouts.app')
@section('title', 'Usuarios del Sistema')
@section('content')
<div class="pg-wrap">
  <div class="pg-header">
    <div class="pg-title">
      <div class="pg-icon" style="background:#f3e8ff;color:#7c3aed;">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
      </div>
      <div>
        <h1 class="pg-h1">Usuarios del Sistema</h1>
        <p class="pg-sub">Gestión de accesos y roles del sistema</p>
      </div>
    </div>
    <a href="{{ route('usuarios.create') }}" class="pg-btn-new">+ Crear Usuario</a>
  </div>

  <div class="pg-card">
    <form method="GET" class="pg-filters">
      <select name="per_page" class="pg-select" onchange="this.form.submit()">
        <option value="10" {{ request('per_page')==10?'selected':'' }}>10 registros</option>
        <option value="25" {{ request('per_page')==25?'selected':'' }}>25 registros</option>
        <option value="50" {{ request('per_page')==50?'selected':'' }}>50 registros</option>
        <option value="100" {{ request('per_page')==100?'selected':'' }}>100 registros</option>
      </select>
      <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar usuario..." class="pg-input" style="width:14rem;" onchange="this.form.submit()">
    </form>
    <div style="overflow-x:auto;">
    <table class="pg-table">
      <thead>
        <tr>
          <th onclick="sortTable('tbody-usr',0,this)">Nombre <span class="sort-icon">↕</span></th>
          <th onclick="sortTable('tbody-usr',1,this)">Correo <span class="sort-icon">↕</span></th>
          <th onclick="sortTable('tbody-usr',2,this)">Rol <span class="sort-icon">↕</span></th>
          <th onclick="sortTable('tbody-usr',3,this)">Estado <span class="sort-icon">↕</span></th>
          <th onclick="sortTable('tbody-usr',4,this)">Último acceso <span class="sort-icon">↕</span></th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody id="tbody-usr">
        @forelse($usuarios as $u)
        <tr>
          <td style="font-weight:700;">{{ $u->nombre }}</td>
          <td style="color:#64748b;">{{ $u->correo }}</td>
          <td><span class="badge badge-purple">{{ $u->rol->nombre_rol ?? '-' }}</span></td>
          <td><span class="badge {{ $u->activo ? 'badge-green':'badge-red' }}">{{ $u->activo ? 'Activo':'Inactivo' }}</span></td>
          <td style="color:#64748b;font-size:.72rem;">{{ $u->ult_acceso ? $u->ult_acceso->format('d/m/Y H:i') : '—' }}</td>
          <td>
            <div style="display:flex;justify-content:flex-end;gap:.4rem;">
              <a href="{{ route('usuarios.show', $u->id_usuario) }}" class="btn-act btn-act-view">Ver</a>
              <a href="{{ route('usuarios.edit', $u->id_usuario) }}" class="btn-act btn-act-edit">Editar</a>
              <button onclick="abrirModalEliminar('{{ route('usuarios.destroy', $u->id_usuario) }}')" class="btn-act btn-act-del">Eliminar</button>
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="6" style="text-align:center;padding:3rem;color:#94a3b8;font-weight:600;">No hay usuarios registrados.</td></tr>
        @endforelse
      </tbody>
    </table>
    </div>
    <div class="pg-tfoot">
      <p>{{ $usuarios->total() }} registros encontrados</p>
      <div>{{ $usuarios->appends(request()->query())->links('pagination::tailwind') }}</div>
    </div>
  </div>
</div>

<div id="modalEliminar" class="fixed inset-0 z-50 hidden">
  <div class="flex items-center justify-center min-h-screen px-4">
    <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" onclick="cerrarModalEliminar()"></div>
    <div class="relative z-10 bg-white rounded-2xl shadow-xl max-w-md w-full p-6">
      <h3 class="text-lg font-bold text-gray-900 mb-2">Eliminar Usuario</h3>
      <p class="text-sm text-gray-500 mb-5">¿Estás seguro? El registro desaparecerá permanentemente.</p>
      <div class="flex justify-end gap-3">
        <button onclick="cerrarModalEliminar()" class="px-4 py-2 rounded-lg bg-gray-100 text-gray-700 font-semibold text-sm">Cancelar</button>
        <form id="formEliminarSubmit" method="POST" action="">
          @csrf @method('DELETE')
          <button type="submit" class="px-4 py-2 rounded-lg bg-red-600 text-white font-semibold text-sm">Sí, eliminar</button>
        </form>
      </div>
    </div>
  </div>
</div>
<script>
function abrirModalEliminar(url){ document.getElementById('formEliminarSubmit').action=url; document.getElementById('modalEliminar').classList.remove('hidden'); }
function cerrarModalEliminar(){ document.getElementById('modalEliminar').classList.add('hidden'); }
document.addEventListener('keydown',function(e){ if(e.key==='Escape') cerrarModalEliminar(); });
</script>
@endsection