@if($d->foto_url)
    <img src="{{ $d->foto_url }}" alt="{{ $d->nombre_completo }}" class="w-12 h-12 object-cover rounded-full shadow-sm ring-2 ring-white" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
    <div class="w-12 h-12 items-center justify-center bg-slate-800 rounded-full text-white font-bold text-sm shadow-sm ring-2 ring-white" style="display:none;">
        {{ $d->iniciales }}
    </div>
@else
    <div class="w-12 h-12 flex items-center justify-center bg-slate-800 rounded-full text-white font-bold text-sm shadow-sm ring-2 ring-white">
        {{ $d->iniciales }}
    </div>
@endif
