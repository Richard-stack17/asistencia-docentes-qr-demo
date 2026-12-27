{{-- Partial: dashboard/metricas_table.blade.php --}}
<div class="met-card" style="overflow:hidden;">
  <div style="display:flex;align-items:center;justify-content:space-between;padding:1rem 1.25rem;border-bottom:1px solid #f1f5f9;">
    <span style="font-size:.72rem;font-weight:700;color:#94a3b8;">{{ $docentesConMetricas->count() }} registros</span>
    <div style="position:relative;">
      <input type="text" id="search-{{ $tab }}" oninput="filterTable('search-{{ $tab }}','tbody-{{ $tab }}')" placeholder="Buscar personal..."
        style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:.65rem;padding:.38rem 2rem .38rem .85rem;font-size:.72rem;font-weight:600;color:#334155;outline:none;width:13rem;">
      <svg style="position:absolute;right:.6rem;top:50%;transform:translateY(-50%);color:#cbd5e1;" width="12" height="12" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
    </div>
  </div>
  <div style="overflow-x:auto;">
  <table style="width:100%;border-collapse:collapse;font-size:.75rem;">
    <thead>
      <tr style="border-bottom:1px solid #f1f5f9;">
        <th onclick="sortTable('tbody-{{ $tab }}',0,this)" style="text-align:left;padding:.4rem .5rem .4rem .6rem;font-size:.58rem;font-weight:800;color:#94a3b8;text-transform:uppercase;letter-spacing:.05em;cursor:pointer;white-space:nowrap;user-select:none;">ITEM <span class="sort-icon">↕</span></th>
        <th onclick="sortTable('tbody-{{ $tab }}',1,this)" style="text-align:left;padding:.4rem .5rem;font-size:.58rem;font-weight:800;color:#94a3b8;text-transform:uppercase;letter-spacing:.05em;cursor:pointer;white-space:nowrap;user-select:none;">PERSONAL EDUCATIVO <span class="sort-icon">↕</span></th>
        <th onclick="sortTable('tbody-{{ $tab }}',2,this)" style="text-align:left;padding:.4rem .5rem;font-size:.58rem;font-weight:800;color:#94a3b8;text-transform:uppercase;letter-spacing:.05em;cursor:pointer;white-space:nowrap;user-select:none;">CARGO <span class="sort-icon">↕</span></th>
        <th onclick="sortTable('tbody-{{ $tab }}',3,this)" style="text-align:center;padding:.4rem .5rem;font-size:.58rem;font-weight:800;color:#94a3b8;text-transform:uppercase;letter-spacing:.05em;cursor:pointer;white-space:nowrap;user-select:none;">{{ strtoupper($col_label) }} <span class="sort-icon">↕</span></th>
        <th onclick="sortTable('tbody-{{ $tab }}',4,this)" style="text-align:center;padding:.4rem .5rem;font-size:.58rem;font-weight:800;color:#94a3b8;text-transform:uppercase;letter-spacing:.05em;cursor:pointer;white-space:nowrap;user-select:none;">{{ strtoupper($col_total_label) }} <span class="sort-icon">↕</span></th>
        <th onclick="sortTable('tbody-{{ $tab }}',5,this)" style="text-align:center;padding:.4rem .5rem;font-size:.58rem;font-weight:800;color:{{ $col_metric_color }};text-transform:uppercase;letter-spacing:.05em;cursor:pointer;user-select:none;">
          <div style="display:flex; flex-direction:column; align-items:center; line-height: 1.3; gap: 2px;">
            <span>{!! strtoupper($col_metric_label) !!} <span class="sort-icon">↕</span></span>
            @if(isset($col_formula))
              <span style="font-size: 0.48rem; font-weight: 700; opacity: 0.75; text-transform: none; letter-spacing: normal;">{{ $col_formula }}</span>
            @endif
          </div>
        </th>
        <th style="text-align:right;padding:.4rem .6rem .4rem .5rem;font-size:.58rem;font-weight:800;color:#94a3b8;text-transform:uppercase;letter-spacing:.05em;white-space:nowrap;">ACCIONES</th>
      </tr>
    </thead>
    <tbody id="tbody-{{ $tab }}">
      @forelse($docentesConMetricas as $d)
      @php
        $countVal = $d->{$col_count_key} ?? 0;
        $totalVal = $d->count_total ?? 0;
        $pct = $d->{$col_pct_key} ?? 0;
        if($color_good === 'low'){
          if($pct == 0){ $bg='#dcfce7';$tc='#15803d'; }
          elseif($pct < 10){ $bg='#fef9c3';$tc='#92400e'; }
          else{ $bg='#fee2e2';$tc='#b91c1c'; }
        } else {
          if($pct >= 90){ $bg='#dcfce7';$tc='#15803d'; }
          elseif($pct >= 70){ $bg='#fef9c3';$tc='#92400e'; }
          else{ $bg='#fee2e2';$tc='#b91c1c'; }
        }
        $fotoSrc = $d->foto_url;
        $cargoBg = strtolower($d->cargo??'')==='docente' ? '#fff7ed':'#eff6ff';
        $cargoTc = strtolower($d->cargo??'')==='docente' ? '#c2410c':'#1d4ed8';
      @endphp
      <tr style="border-bottom:1px solid #f8fafc;transition:background .15s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background=''">
        <td style="padding:.4rem .5rem .4rem .6rem;font-weight:800;color:#0f172a;white-space:nowrap;">PE {{ str_pad($d->id_docente, 2, '0', STR_PAD_LEFT) }}</td>
        <td style="padding:.4rem .5rem;">
          <div style="display:flex;align-items:center;gap:.4rem;">
            @if($fotoSrc)
              <img src="{{ $fotoSrc }}" alt="{{ $d->nombre_completo }}" style="width:2rem;height:2rem;border-radius:.5rem;object-fit:cover;flex-shrink:0;" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
              <div style="width:2rem;height:2rem;border-radius:.5rem;background:#e2e8f0;color:#0f172a;display:none;align-items:center;justify-content:center;font-size:.65rem;font-weight:800;flex-shrink:0;">{{ $d->iniciales }}</div>
            @else
              <div style="width:2rem;height:2rem;border-radius:.5rem;background:#e2e8f0;color:#0f172a;display:flex;align-items:center;justify-content:center;font-size:.65rem;font-weight:800;flex-shrink:0;">{{ $d->iniciales }}</div>
            @endif
            <div>
              <p style="font-weight:700;color:#0f172a;margin:0;white-space:nowrap;font-size:.7rem;">{{ $d->nombres }} {{ $d->apellidos }}</p>
              <p style="font-size:.6rem;font-weight:600;color:#94a3b8;margin:0;">DNI: {{ $d->dni }}</p>
            </div>
          </div>
        </td>
        <td style="padding:.4rem .5rem;">
          <span style="background:{{ $cargoBg }};color:{{ $cargoTc }};padding:.15rem .4rem;border-radius:.3rem;font-size:.6rem;font-weight:800;text-transform:uppercase;white-space:nowrap;">{{ $d->cargo }}</span>
        </td>
        <td style="padding:.4rem .5rem;text-align:center;font-weight:700;color:#334155;font-size:.7rem;">{{ $countVal }}</td>
        <td style="padding:.4rem .5rem;text-align:center;font-weight:600;color:#94a3b8;font-size:.7rem;">{{ $totalVal }}</td>
        <td style="padding:.4rem .5rem;">
          <div style="display:flex;flex-direction:column;align-items:center;gap:.15rem;">
            <span style="font-size:.58rem;font-weight:700;color:#cbd5e1;">({{ $countVal }}/{{ $totalVal }})×100</span>
            <span style="background:{{ $bg }};color:{{ $tc }};padding:.18rem .5rem;border-radius:999px;font-size:.65rem;font-weight:800;">{{ number_format($pct,1) }}%</span>
          </div>
        </td>
        <td style="padding:.4rem .6rem .4rem .5rem;text-align:right;">
          <a href="{{ route('dashboard.individual', $d->id_docente) }}" style="display:inline-flex;align-items:center;gap:.2rem;background:#fff;border:1px solid #e2e8f0;padding:.25rem .5rem;border-radius:.4rem;font-size:.62rem;font-weight:800;color:#475569;text-decoration:none;white-space:nowrap;">
            Ver detalles <svg width="9" height="9" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
          </a>
        </td>
      </tr>
      @empty
      <tr><td colspan="7" style="text-align:center;padding:2.5rem;color:#94a3b8;font-weight:600;font-size:.8rem;">Sin registros para el período seleccionado.</td></tr>
      @endforelse
    </tbody>
  </table>
  </div>
  <div style="display:flex;align-items:center;justify-content:space-between;padding:.85rem 1.25rem;border-top:1px solid #f1f5f9;">
    <p style="font-size:.72rem;font-weight:600;color:#94a3b8;margin:0;">Total: {{ $docentesConMetricas->count() }} registros</p>
  </div>
</div>
