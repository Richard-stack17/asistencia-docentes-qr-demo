@extends('layouts.app')

@section('title', 'Detalle de Auditoría')

@section('content')
<div class="max-w-5xl mx-auto p-6">

    <a href="{{ route('auditorias.index') }}"
        class="inline-flex items-center gap-1.5 mb-5 text-sm font-bold text-orange-600 hover:text-orange-700">
        ← Volver a Auditorías
    </a>

    <div class="flex items-center gap-3 mb-6">
        <div class="flex items-center justify-center w-11 h-11 rounded-xl bg-orange-50 border border-orange-200/70 text-orange-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2a4 4 0 014-4h4m-2 6h.01M12 3a9 9 0 100 18 9 9 0 000-18z" />
            </svg>
        </div>
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Detalle de Auditoría</h1>
            <p class="text-sm text-slate-500">Revisión detallada de eventos y cambios registrados</p>
        </div>
    </div>

    <div class="bg-white border border-slate-200 shadow-sm rounded-2xl p-6 space-y-6">

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 text-sm">
            <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3.5">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Usuario</p>
                <p class="mt-1 font-bold text-slate-900">{{ $auditoria->usuario->nombre ?? 'Sistema' }}</p>
            </div>
            <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3.5">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Fecha y Hora</p>
                <p class="mt-1 font-bold text-slate-900">{{ $auditoria->created_at ? \Carbon\Carbon::parse($auditoria->created_at)->format('d/m/Y H:i:s') : '—' }}</p>
            </div>
            <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3.5">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Acción</p>
                <span class="mt-1 inline-block rounded-full bg-orange-50 border border-orange-200 px-2.5 py-0.5 text-xs font-extrabold text-orange-700">{{ strtoupper($auditoria->accion) }}</span>
            </div>
            <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3.5">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Tabla Afectada</p>
                <p class="mt-1 font-mono text-xs font-bold text-slate-800">{{ $auditoria->tabla_afectada }}</p>
            </div>
            <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3.5">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">ID del Registro</p>
                <p class="mt-1 font-mono text-xs font-bold text-slate-800">#{{ $auditoria->registro_id }}</p>
            </div>
            <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3.5">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Dirección IP</p>
                <p class="mt-1 font-mono text-xs font-bold text-slate-800">{{ $auditoria->ip_address ?? '—' }}</p>
            </div>
        </div>

        <div>
            <h2 class="text-sm font-extrabold text-slate-800 mb-2">Cambios realizados (JSON)</h2>
            @if($auditoria->cambios)
                <div class="rounded-xl overflow-hidden border border-slate-800 bg-slate-950 shadow-inner">
                    <div class="flex items-center justify-between px-4 py-2 bg-slate-900 border-b border-slate-800">
                        <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-slate-400">payload.json</span>
                        <span class="text-[11px] font-semibold text-emerald-400">JSON_PRETTY_PRINT</span>
                    </div>
                    <pre class="p-4 text-xs leading-relaxed font-mono text-slate-100 overflow-x-auto m-0">{{ json_encode($auditoria->cambios, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                </div>
            @else
                <p class="text-slate-500 text-sm italic">No se registraron cambios detallados.</p>
            @endif
        </div>

    </div>

</div>
@endsection
