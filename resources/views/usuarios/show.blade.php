@extends('layouts.app')

@section('title', 'Detalle de Usuario — ' . $usuario->nombre)

@section('content')
@php
    $iniciales = strtoupper(mb_substr((string) ($usuario->nombre ?? 'U'), 0, 2));
    $rolNombre = $usuario->rol->nombre_rol ?? 'Sin rol';
@endphp
<div class="pg-wrap">
    <div class="mx-auto max-w-4xl space-y-6">

        {{-- BREADCRUMB --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <nav class="flex items-center gap-2 text-xs font-medium text-slate-500">
                <a href="{{ route('usuarios.index') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 font-semibold text-slate-700 shadow-2xs transition hover:bg-slate-50">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Volver a Usuarios
                </a>
                <span class="text-slate-300">/</span>
                <span class="font-semibold text-slate-700">Cuenta #{{ str_pad($usuario->id_usuario, 3, '0', STR_PAD_LEFT) }}</span>
            </nav>

            <span class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-semibold {{ $usuario->activo ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-rose-50 text-rose-700 border-rose-200' }}">
                <span class="h-1.5 w-1.5 rounded-full {{ $usuario->activo ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                {{ $usuario->activo ? 'Cuenta activa' : 'Cuenta inactiva' }}
            </span>
        </div>

        {{-- TARJETA PRINCIPAL --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
            <div class="h-1.5 w-full bg-gradient-to-r from-indigo-500 via-violet-500 to-orange-500"></div>

            {{-- Header con avatar --}}
            <div class="flex flex-col gap-5 border-b border-slate-100 p-6 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-4 min-w-0">
                    <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-slate-900 text-lg font-bold text-white shadow-2xs shrink-0">
                        {{ $iniciales }}
                    </div>
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="truncate text-xl font-bold tracking-tight text-slate-900">{{ $usuario->nombre }}</h1>
                            <span class="badge badge-purple">{{ ucfirst($rolNombre) }}</span>
                        </div>
                        <p class="mt-1 truncate text-sm text-slate-500">{{ $usuario->correo }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('usuarios.edit', $usuario->id_usuario) }}" class="pg-btn-new">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Editar usuario
                    </a>
                </div>
            </div>

            {{-- Grid de metadatos --}}
            <div class="grid grid-cols-1 gap-4 p-6 sm:grid-cols-2">
                <div class="flex items-start gap-3 rounded-xl border border-slate-200/80 bg-slate-50/70 p-4">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600 border border-blue-100 shrink-0">
                        <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Correo institucional</p>
                        <p class="mt-0.5 truncate text-sm font-semibold text-slate-900">{{ $usuario->correo }}</p>
                    </div>
                </div>

                <div class="flex items-start gap-3 rounded-xl border border-slate-200/80 bg-slate-50/70 p-4">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-purple-50 text-purple-600 border border-purple-100 shrink-0">
                        <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Rol y permisos</p>
                        <p class="mt-0.5 text-sm font-semibold text-slate-900">{{ ucfirst($rolNombre) }}</p>
                    </div>
                </div>

                <div class="flex items-start gap-3 rounded-xl border border-slate-200/80 bg-slate-50/70 p-4">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 border border-emerald-100 shrink-0">
                        <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Último acceso</p>
                        <p class="mt-0.5 text-sm font-semibold text-slate-900 tabular-nums">
                            {{ $usuario->ult_acceso ? $usuario->ult_acceso->format('d/m/Y · H:i') : 'Sin registros recientes' }}
                        </p>
                    </div>
                </div>

                <div class="flex items-start gap-3 rounded-xl border border-slate-200/80 bg-slate-50/70 p-4">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-orange-50 text-orange-600 border border-orange-100 shrink-0">
                        <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Fecha de registro</p>
                        <p class="mt-0.5 text-sm font-semibold text-slate-900 tabular-nums">
                            {{ $usuario->fecha_registro ? $usuario->fecha_registro->format('d/m/Y · H:i') : '—' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
