@extends('layouts.app')
@section('title', 'Métricas por Personal Educativo')
@section('content')
<style>
.met-wrap{padding:2rem 2.5rem;background:#f8fafc;min-height:100vh;font-family:'Plus Jakarta Sans',sans-serif;}
.met-wrap.ficha-mode{min-height:0 !important;padding-bottom:.5rem;}
.met-card{background:#fff;border-radius:1.25rem;border:1px solid #f1f5f9;box-shadow:0 1px 4px rgba(0,0,0,.04);}
.tab-bar{display:flex;gap:.5rem;background:#f8fafc;border-radius:1rem;padding:.3rem;width:max-content;margin-bottom:2rem;}
.tab-bar.ficha-mode{margin-bottom:.5rem !important;}
.tab-btn{display:flex;align-items:center;gap:.5rem;padding:.65rem 1.5rem;border-radius:.75rem;font-size:.85rem;font-weight:700;color:#64748b;background:transparent;border:none;cursor:pointer;transition:all .2s;position:relative;}
.tab-btn.active{background:#fff;box-shadow:0 2px 8px rgba(0,0,0,.06);}
.tab-btn.active::after{content:'';position:absolute;bottom:2px;left:20%;right:20%;height:3px;border-radius:3px;}
.tab-btn[data-tab="ausentismo"].active{color:#ea580c;} .tab-btn[data-tab="ausentismo"].active::after{background:#ea580c;}
.tab-btn[data-tab="asistencia"].active{color:#16a34a;} .tab-btn[data-tab="asistencia"].active::after{background:#16a34a;}
.tab-btn[data-tab="tardanza"].active{color:#d97706;} .tab-btn[data-tab="tardanza"].active::after{background:#d97706;}
.tab-btn[data-tab="puntualidad"].active{color:#2563eb;} .tab-btn[data-tab="puntualidad"].active::after{background:#2563eb;}
.tab-content{display:none;} .tab-content.show{display:block;animation:fadeUp .3s ease;}
@keyframes fadeUp{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:translateY(0)}}
.banner{border-radius:1.5rem;padding:2rem 2.5rem;margin-bottom:1.5rem;position:relative;overflow:hidden;display:flex;align-items:center;justify-content:space-between;}
.banner-icon{width:4.5rem;height:4.5rem;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.badge-pct{display:inline-block;padding:.3rem 1rem;border-radius:999px;font-size:.72rem;font-weight:800;}
.tbl-head th{font-size:.65rem;font-weight:800;color:#94a3b8;text-transform:uppercase;letter-spacing:.1em;padding:.9rem 1rem;border-bottom:1px solid #f1f5f9;white-space:nowrap;}
.tbl-body tr{border-bottom:1px solid #f8fafc;transition:background .15s;}
.tbl-body tr:hover{background:#f8fafc;}
.tbl-body td{padding:.9rem 1rem;font-size:.82rem;font-weight:600;color:#1e293b;}
.cargo-badge{padding:.25rem .7rem;border-radius:.5rem;font-size:.68rem;font-weight:800;text-transform:uppercase;}
.btn-detail{display:inline-flex;align-items:center;gap:.3rem;background:#fff;border:1px solid #e2e8f0;padding:.4rem 1rem;border-radius:.65rem;font-size:.7rem;font-weight:800;color:#475569;text-decoration:none;transition:background .15s;}
.btn-detail:hover{background:#f8fafc;}
.filter-select{background:#fff;border:1px solid #e2e8f0;border-radius:.75rem;padding:.55rem 1rem;font-size:.75rem;font-weight:700;color:#334155;outline:none;box-shadow:0 1px 3px rgba(0,0,0,.04);}
.export-btn-xl{padding:.55rem 1.2rem;border-radius:.75rem;font-size:.75rem;font-weight:800;display:inline-flex;align-items:center;gap:.4rem;border:none;cursor:pointer;}
</style>

<div class="met-wrap">

{{-- HEADER --}}
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:.5rem;">
  <div style="display:flex;align-items:center;gap:.75rem;">
    <div style="width:2.5rem;height:2.5rem;background:#fff7ed;border-radius:.75rem;display:flex;align-items:center;justify-content:center;color:#ea580c;">
      <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
    </div>
    <div>
      <h1 style="font-size:1.5rem;font-weight:900;color:#0f172a;margin:0;">Métricas por Personal Educativo</h1>
      <p style="font-size:.78rem;color:#94a3b8;font-weight:600;margin:0;">Muestra aleatoria: {{ $tamañoMuestra }} de {{ $totalDocentes }} trabajadores</p>
    </div>
  </div>
  <div style="display:flex;gap:.5rem;align-items:center;">
    <a href="{{ route('dashboard.metricas.export-excel', request()->all()) }}" class="pg-btn-export-excel">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 13h8M8 17h5"/></svg>
      Exportar Excel
    </a>
    <a href="{{ route('dashboard.metricas.export-pdf', request()->all()) }}" class="pg-btn-export-xl">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3M6 20h12a2 2 0 002-2V8l-6-6H6a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
      Exportar PDF
    </a>
    <button type="button" onclick="verFichaTecnica()" class="pg-btn-new">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
      Ver Ficha Técnica
    </button>
  </div>
</div>

{{-- FILTERS --}}
<form method="GET" action="{{ route('dashboard.metricas') }}" style="display:flex;align-items:center;justify-content:flex-end;gap:.6rem;margin-bottom:1.5rem;" id="filter-form">
  <select name="cargo" class="filter-select" onchange="document.getElementById('filter-form').submit()">
    <option value="">Todos los Cargos</option>
    @foreach($cargos as $c)
      <option value="{{ $c }}" {{ request('cargo')==$c?'selected':'' }}>{{ ucfirst($c) }}</option>
    @endforeach
  </select>
  <input type="date" name="fecha" value="{{ request('fecha') }}" class="filter-select" style="width:11rem;">
  <select name="periodo" class="filter-select" style="min-width:15rem;" onchange="
    var parts=this.value.split('-');
    document.getElementById('h-mes').value=parts[0];
    document.getElementById('h-year').value=parts[1];
    document.getElementById('filter-form').submit();">
    @foreach($opciones as $op)
      @php $val=$op['mes'].'-'.$op['year']; @endphp
      <option value="{{ $val }}" {{ ($mes==$op['mes']&&$year==$op['year'])?'selected':'' }}>{{ $op['label'] }}</option>
    @endforeach
  </select>
  <input type="hidden" name="mes" id="h-mes" value="{{ $mes }}">
  <input type="hidden" name="year" id="h-year" value="{{ $year }}">
  <a href="{{ route('dashboard.metricas') }}" style="font-size:.75rem;font-weight:700;color:#ea580c;display:flex;align-items:center;gap:.3rem;text-decoration:none;">
    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M23 4v6h-6"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>Limpiar
  </a>
</form>

{{-- TABS --}}
<div class="tab-bar">
  <button class="tab-btn active" data-tab="ausentismo" onclick="switchTab('ausentismo')">
    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M16 16s-1.5-2-4-2-4 2-4 2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg>
    Ausentismo
  </button>
  <button class="tab-btn" data-tab="asistencia" onclick="switchTab('asistencia')">
    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
    Asistencia
  </button>
  <button class="tab-btn" data-tab="tardanza" onclick="switchTab('tardanza')">
    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
    Tardanza
  </button>
  <button class="tab-btn" data-tab="puntualidad" onclick="switchTab('puntualidad')">
    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>
    Puntualidad
  </button>
</div>

<div id="metricas-content-area">

{{-- ══ AUSENTISMO ══ --}}
<div class="tab-content show" id="tab-ausentismo">
  <div class="banner met-card" style="background:linear-gradient(135deg,#fff7ed 0%,#fff 60%);margin-bottom:1.25rem;">
    <div style="display:flex;align-items:center;gap:1.5rem;">
      <div class="banner-icon" style="background:#fed7aa;color:#ea580c;">
        <svg width="32" height="32" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      </div>
      <div>
        <h3 style="font-size:1.35rem;font-weight:900;color:#0f172a;margin:0;">Índice de Ausentismo</h3>
        <p style="font-size:.8rem;color:#94a3b8;font-weight:600;margin:.25rem 0 0;">Fórmula: (N° de días ausentes / N° total de días laborables del mes) × 100</p>
      </div>
    </div>
    <div style="text-align:right;">
      <p style="font-size:3rem;font-weight:900;color:#ea580c;margin:0;line-height:1;">{{ number_format($kpis['ausentismo'],1) }}%</p>
      <p style="font-size:.72rem;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.08em;margin:.3rem 0 0;">Promedio general</p>
    </div>
  </div>
  @include('dashboard.metricas_table', ['col_label'=>'N° DE DÍAS AUSENTES','col_total_label'=>'N° TOTAL DE DÍAS LABORABLES','col_metric_label'=>'ÍNDICE DE AUSENTISMO<br>POR PERSONAL EDUCATIVO','col_formula'=>'(Días Ausentes / Días Laborables) × 100','col_metric_color'=>'#ea580c','col_count_key'=>'count_falta','col_pct_key'=>'pct_ausentismo','color_good'=>'low','tab'=>'ausentismo'])
</div>

{{-- ══ ASISTENCIA ══ --}}
<div class="tab-content" id="tab-asistencia">
  <div class="banner met-card" style="background:linear-gradient(135deg,#f0fdf4 0%,#fff 60%);margin-bottom:1.25rem;">
    <div style="display:flex;align-items:center;gap:1.5rem;">
      <div class="banner-icon" style="background:#bbf7d0;color:#16a34a;">
        <svg width="32" height="32" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
      </div>
      <div>
        <h3 style="font-size:1.35rem;font-weight:900;color:#0f172a;margin:0;">Índice de Asistencia</h3>
        <p style="font-size:.8rem;color:#94a3b8;font-weight:600;margin:.25rem 0 0;">Fórmula: (N° de días asistidos / N° total de días laborables del mes) × 100</p>
      </div>
    </div>
    <div style="text-align:right;">
      <p style="font-size:3rem;font-weight:900;color:#16a34a;margin:0;line-height:1;">{{ number_format($kpis['asistencia'],1) }}%</p>
      <p style="font-size:.72rem;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.08em;margin:.3rem 0 0;">Promedio general</p>
    </div>
  </div>
  @include('dashboard.metricas_table', ['col_label'=>'N° DE DÍAS ASISTIDOS','col_total_label'=>'N° TOTAL DE DÍAS LABORABLES','col_metric_label'=>'ÍNDICE DE ASISTENCIA<br>POR PERSONAL EDUCATIVO','col_formula'=>'(Días Asistidos / Días Laborables) × 100','col_metric_color'=>'#16a34a','col_count_key'=>'count_asistencia','col_pct_key'=>'pct_asistencia','color_good'=>'high','tab'=>'asistencia'])
</div>

{{-- ══ TARDANZA ══ --}}
<div class="tab-content" id="tab-tardanza">
  <div class="banner met-card" style="background:linear-gradient(135deg,#fffbeb 0%,#fff 60%);margin-bottom:1.25rem;">
    <div style="display:flex;align-items:center;gap:1.5rem;">
      <div class="banner-icon" style="background:#fde68a;color:#d97706;">
        <svg width="32" height="32" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
      </div>
      <div>
        <h3 style="font-size:1.35rem;font-weight:900;color:#0f172a;margin:0;">Índice de Tardanza</h3>
        <p style="font-size:.8rem;color:#94a3b8;font-weight:600;margin:.25rem 0 0;">Fórmula: (N° de tardanzas / N° total de días laborables del mes) × 100</p>
      </div>
    </div>
    <div style="text-align:right;">
      <p style="font-size:3rem;font-weight:900;color:#d97706;margin:0;line-height:1;">{{ number_format($kpis['tardanza'],1) }}%</p>
      <p style="font-size:.72rem;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.08em;margin:.3rem 0 0;">Promedio general</p>
    </div>
  </div>
  @include('dashboard.metricas_table', ['col_label'=>'N° DE TARDANZAS','col_total_label'=>'N° TOTAL DE DÍAS LABORABLES','col_metric_label'=>'ÍNDICE DE TARDANZA<br>POR PERSONAL EDUCATIVO','col_formula'=>'(Tardanzas / Días Laborables) × 100','col_metric_color'=>'#d97706','col_count_key'=>'count_tardanza','col_pct_key'=>'pct_tardanza','color_good'=>'low','tab'=>'tardanza'])
</div>

{{-- ══ PUNTUALIDAD ══ --}}
<div class="tab-content" id="tab-puntualidad">
  <div class="banner met-card" style="background:linear-gradient(135deg,#eff6ff 0%,#fff 60%);margin-bottom:1.25rem;">
    <div style="display:flex;align-items:center;gap:1.5rem;">
      <div class="banner-icon" style="background:#bfdbfe;color:#2563eb;">
        <svg width="32" height="32" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>
      </div>
      <div>
        <h3 style="font-size:1.35rem;font-weight:900;color:#0f172a;margin:0;">Índice de Puntualidad</h3>
        <p style="font-size:.8rem;color:#94a3b8;font-weight:600;margin:.25rem 0 0;">Fórmula: (N° días puntuales / N° total de días laborables del mes) × 100</p>
      </div>
    </div>
    <div style="text-align:right;">
      <p style="font-size:3rem;font-weight:900;color:#2563eb;margin:0;line-height:1;">{{ number_format($kpis['puntualidad'],1) }}%</p>
      <p style="font-size:.72rem;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.08em;margin:.3rem 0 0;">Promedio general</p>
    </div>
  </div>
  @include('dashboard.metricas_table', ['col_label'=>'N° DE DÍAS PUNTUALES','col_total_label'=>'N° TOTAL DE DÍAS LABORABLES','col_metric_label'=>'ÍNDICE DE PUNTUALIDAD<br>POR PERSONAL EDUCATIVO','col_formula'=>'(Días Puntuales / Días Laborables) × 100','col_metric_color'=>'#2563eb','col_count_key'=>'count_puntual','col_pct_key'=>'pct_puntualidad','color_good'=>'high','tab'=>'puntualidad'])
</div>

</div>

</div>

{{-- FICHA TECNICA IFRAME CONTAINER --}}
<div id="ficha-tecnica-container" style="display:none; width: 100%;">
  <div style="display:flex; justify-content:flex-end; gap:.5rem; margin-bottom:.75rem;">
    <button type="button" onclick="document.getElementById('ficha-tecnica-iframe').contentWindow.print()" class="export-btn-xl" style="background:linear-gradient(135deg,#001E7A,#00145A); border:1px solid #e2e8f0; color:#fff; font-size:.8rem; padding:.5rem 1.2rem; display:inline-flex; align-items:center; gap:.4rem; box-shadow:0 1px 3px rgba(0,0,0,.05); transition:all .2s;">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
      Exportar Ficha (PDF)
    </button>
    <button type="button" onclick="cerrarFichaTecnica()" class="export-btn-xl" style="background:#fff; border:1px solid #e2e8f0; color:#475569; font-size:.8rem; padding:.5rem 1.2rem; display:inline-flex; align-items:center; gap:.4rem; box-shadow:0 1px 3px rgba(0,0,0,.05); transition:all .2s;">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
      Volver a Métricas
    </button>
  </div>
  <iframe id="ficha-tecnica-iframe" src="" style="width:100%; height:1300px; border:none; border-radius:1rem; background:transparent;"></iframe>
</div>

<script>
let currentActiveTab = 'ausentismo';

function switchTab(t){
  currentActiveTab = t;
  document.querySelectorAll('.tab-content').forEach(c=>c.classList.remove('show'));
  var el=document.getElementById('tab-'+t); if(el) el.classList.add('show');
  document.querySelectorAll('.tab-btn').forEach(b=>b.classList.remove('active'));
  var btn=document.querySelector('[data-tab="'+t+'"]'); if(btn) btn.classList.add('active');
  
  if (document.getElementById('ficha-tecnica-container').style.display === 'block') {
    cerrarFichaTecnica();
  }
}

function verFichaTecnica() {
  const form = document.getElementById('filter-form');
  const cargo = form.querySelector('select[name="cargo"]').value;
  const mes = document.getElementById('h-mes').value;
  const year = document.getElementById('h-year').value;
  const docenteIds = "{{ implode(',', $docentesConMetricas->pluck('id_docente')->toArray()) }}";
  
  let url = `{{ route('dashboard.metricas.ficha-tecnica') }}?indicador=${currentActiveTab}&mes=${mes}&year=${year}&docente_ids=${docenteIds}`;
  if (cargo) {
    url += `&cargo=${cargo}`;
  }
  url += '&iframe=1';
  
  document.getElementById('metricas-content-area').style.display = 'none';
  document.getElementById('ficha-tecnica-iframe').src = url;
  document.getElementById('ficha-tecnica-container').style.display = 'block';
  // Eliminar espacio gris: quitar min-height y reducir margin del tab-bar
  document.querySelector('.met-wrap').classList.add('ficha-mode');
  document.querySelector('.tab-bar').classList.add('ficha-mode');
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function cerrarFichaTecnica() {
  document.getElementById('ficha-tecnica-container').style.display = 'none';
  document.getElementById('ficha-tecnica-iframe').src = '';
  document.getElementById('metricas-content-area').style.display = 'block';
  // Restaurar min-height y margin del tab-bar
  document.querySelector('.met-wrap').classList.remove('ficha-mode');
  document.querySelector('.tab-bar').classList.remove('ficha-mode');
}

// Split periodo selector value into hidden mes/year fields
document.addEventListener('DOMContentLoaded',function(){
  var sel=document.querySelector('select[name="periodo"]');
  if(sel){
    sel.addEventListener('change',function(){
      var parts=this.value.split('-');
      document.getElementById('h-mes').value=parts[0];
      document.getElementById('h-year').value=parts[1];
      document.getElementById('filter-form').submit();
    });
  }
});
</script>
@endsection
