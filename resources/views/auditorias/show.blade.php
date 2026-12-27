@extends('layouts.app')

@section('title', 'Detalle de Auditoría')

@section('content')
<div class="pg-wrap">
    <div class="mx-auto max-w-5xl space-y-6">

        <nav class="flex items-center gap-2 text-xs font-medium text-slate-500">
            <a href="{{ route('auditorias.index') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 font-semibold text-slate-700 shadow-2xs transition hover:bg-slate-50">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
                Volver a Auditorías
            </a>
            <span class="text-slate-300">/</span>
            <span class="font-semibold text-slate-700">Evento #{{ $auditoria->id }}</span>
        </nav>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
            <div class="h-1.5 w-full bg-gradient-to-r from-slate-900 via-orange-500 to-slate-900"></div>

            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 p-6">
                <div class="flex items-center gap-3.5">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 border border-orange-200/70 text-orange-600 shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2a4 4 0 014-4h4m-2 6h.01M12 3a9 9 0 100 18 9 9 0 000-18z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-slate-900 tracking-tight">Detalle de Auditoría</h1>
                        <p class="text-xs text-slate-500">Trazabilidad técnica de eventos y cambios en la base de datos</p>
                    </div>
                </div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-orange-50 border border-orange-200 px-3 py-1 text-xs font-bold text-orange-700">
                    <span class="h-1.5 w-1.5 rounded-full bg-orange-500"></span>
                    {{ strtoupper($auditoria->accion) }}
                </span>
            </div>

            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 text-sm">
                    <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-4">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Usuario</p>
                        <p class="mt-1 font-bold text-slate-900">{{ $auditoria->usuario->nombre ?? 'Sistema' }}</p>
                    </div>
                    <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-4">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Fecha y Hora</p>
                        <p class="mt-1 font-bold text-slate-900 tabular-nums">{{ $auditoria->created_at ? \Carbon\Carbon::parse($auditoria->created_at)->format('d/m/Y H:i:s') : '—' }}</p>
                    </div>
                    <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-4">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Tabla Afectada</p>
                        <p class="mt-1 font-mono text-xs font-bold text-slate-800">{{ $auditoria->tabla_afectada }}</p>
                    </div>
                    <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-4">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">ID del Registro</p>
                        <p class="mt-1 font-mono text-xs font-bold text-slate-800">#{{ $auditoria->registro_id }}</p>
                    </div>
                    <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-4">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Dirección IP</p>
                        <p class="mt-1 font-mono text-xs font-bold text-slate-800">{{ $auditoria->ip_address ?? '—' }}</p>
                    </div>
                    <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-4">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Dispositivo</p>
                        <p class="mt-1 truncate text-xs font-medium text-slate-700" title="{{ $auditoria->user_agent }}">{{ $auditoria->user_agent ? \Illuminate\Support\Str::limit($auditoria->user_agent, 36) : '—' }}</p>
                    </div>
                </div>

                <div>
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Cambios realizados (JSON)</h2>
                    @if($auditoria->cambios)
                        <div class="rounded-xl overflow-hidden border border-slate-800 bg-slate-950 shadow-inner">
                            <div class="flex items-center justify-between px-4 py-2.5 bg-slate-900 border-b border-slate-800">
                                <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-slate-400">payload.json</span>
                                <button type="button" id="btn-copy-json"
                                        onclick="copyAuditJson()"
                                        class="inline-flex items-center gap-1.5 rounded-md border border-slate-700 bg-slate-800 px-2.5 py-1 text-[11px] font-semibold text-slate-200 hover:bg-slate-700 transition cursor-pointer">
                                    Copiar JSON
                                </button>
                            </div>
                            <pre id="audit-json-pre" class="p-4 text-xs leading-relaxed font-mono text-slate-100 overflow-x-auto m-0">{{ json_encode($auditoria->cambios, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                        </div>
                        <script>
                            function copyAuditJson() {
                                var pre = document.getElementById('audit-json-pre');
                                var btn = document.getElementById('btn-copy-json');
                                if (!pre || !navigator.clipboard) return;
                                navigator.clipboard.writeText(pre.textContent).then(function () {
                                    btn.textContent = 'Copiado';
                                    setTimeout(function () { btn.textContent = 'Copiar JSON'; }, 1600);
                                });
                            }
                        </script>
                    @else
                        <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50 p-4 text-xs text-slate-500 italic">
                            No se registraron cambios detallados en este evento.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
