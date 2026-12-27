@extends('layouts.app')

@section('title', 'Perfil Docente')

@section('content')
    <div class="max-w-6xl mx-auto p-8 min-h-screen" style="background: linear-gradient(to bottom right, #f8fafc, #eef2ff); font-family: 'Plus Jakarta Sans', sans-serif;">

        {{-- BREADCRUMB & HEADER ACTIONS --}}
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center gap-3 text-sm font-semibold text-slate-500">
                <a href="{{ route('docentes.index') }}" class="hover:text-slate-800 transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" /></svg>
                    Docentes
                </a>
                <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" /></svg>
                <span class="text-slate-800">Perfil Docente</span>
            </div>
        </div>

        {{-- TOP SECTION: EXECUTIVE HEADER --}}
        <div class="bg-white/80 backdrop-blur-xl rounded-[28px] shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-white p-8 mb-8 flex flex-col lg:flex-row items-center lg:items-start justify-between gap-8 relative overflow-hidden">
            {{-- Subtle background decoration --}}
            <div class="absolute top-0 right-0 w-96 h-96 bg-indigo-50/50 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none"></div>

            <div class="flex flex-col md:flex-row items-center md:items-start gap-8 z-10 w-full lg:w-auto">
                {{-- PHOTO --}}
                <div class="relative shrink-0">
                    @php
                        $fotoSrc = $docente->foto_url;
                    @endphp
                    <div class="w-32 h-32 rounded-full p-1 bg-gradient-to-br from-indigo-100 to-white shadow-sm border border-slate-100">
                        @if($fotoSrc)
                            <img src="{{ $fotoSrc }}" alt="{{ $docente->nombre_completo }}" class="w-full h-full rounded-full object-cover" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                            <div class="w-full h-full rounded-full bg-indigo-100 text-indigo-700 items-center justify-center text-3xl font-extrabold" style="display:none;">
                                {{ $docente->iniciales }}
                            </div>
                        @else
                            <div class="w-full h-full rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center text-3xl font-extrabold">
                                {{ $docente->iniciales }}
                            </div>
                        @endif
                    </div>
                    {{-- STATUS INDICATOR (Online dot) --}}
                    <div class="absolute bottom-2 right-2 w-4 h-4 rounded-full border-2 border-white {{ $docente->estado === 'Activo' ? 'bg-emerald-400' : 'bg-rose-400' }} shadow-[0_0_10px_rgba(52,211,153,0.5)]"></div>
                    
                    {{-- Small floating status badge --}}
                    <div class="absolute -bottom-4 left-1/2 -translate-x-1/2 px-3 py-1 bg-white rounded-full shadow-sm border border-slate-100 flex items-center justify-center">
                        <span class="text-[10px] font-bold uppercase tracking-wider {{ $docente->estado === 'Activo' ? 'text-emerald-600' : 'text-rose-600' }}">{{ $docente->estado }}</span>
                    </div>
                </div>

                {{-- CENTER INFO --}}
                <div class="flex flex-col items-center md:items-start text-center md:text-left mt-2 lg:mt-0">
                    <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 text-[10px] font-bold uppercase tracking-widest mb-3 border border-indigo-100/50">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        Docente verificado
                    </div>
                    
                    <h1 class="text-3xl font-extrabold text-slate-900 mb-4 tracking-tight">
                        {{ $docente->nombres }} {{ $docente->apellidos }}
                    </h1>

                    <div class="flex flex-wrap items-center justify-center md:justify-start gap-x-8 gap-y-3">
                        <div class="flex flex-col">
                            <span class="flex items-center gap-2 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                Cargo
                            </span>
                            <span class="text-sm font-semibold text-slate-700">{{ ucfirst($docente->cargo) }}</span>
                        </div>
                        <div class="w-px h-8 bg-slate-200 hidden md:block"></div>
                        <div class="flex flex-col">
                            <span class="flex items-center gap-2 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                                Especialidad
                            </span>
                            <span class="text-sm font-semibold text-slate-700">{{ $docente->especialidad ?? 'Matemáticas' }}</span>
                        </div>
                        <div class="w-px h-8 bg-slate-200 hidden md:block"></div>
                        <div class="flex flex-col">
                            <span class="flex items-center gap-2 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                Departamento
                            </span>
                            <span class="text-sm font-semibold text-slate-700">Depto. Académico</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- QR CARD --}}
            <div class="z-10 shrink-0 w-full lg:w-auto flex justify-center mt-6 lg:mt-0">
                <div class="bg-slate-50/50 backdrop-blur-md rounded-2xl p-4 border border-slate-100 flex flex-col items-center shadow-sm">
                    <div class="bg-white rounded-xl p-2.5 shadow-sm border border-slate-100">
                        <img src="{{ $docente->codigo_qr_base64 }}" alt="Código QR" class="w-20 h-20 mix-blend-multiply">
                    </div>
                    <span class="mt-3 text-[10px] text-slate-500 font-bold uppercase tracking-widest">Código QR</span>
                    <span class="text-[9px] text-slate-400 mt-0.5">Escanear para verificar</span>
                </div>
            </div>
        </div>

        {{-- MAIN INFORMATION GRID --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

            {{-- CARD 1: Información Personal --}}
            <div class="bg-white/70 backdrop-blur-md rounded-[24px] shadow-[0_4px_20px_rgb(0,0,0,0.02)] border border-white p-7 relative overflow-hidden group hover:shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:-translate-y-0.5 transition-all duration-300">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-[14px] bg-blue-50 flex items-center justify-center shrink-0 border border-blue-100/50">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <h2 class="text-sm text-slate-800 font-bold tracking-wide">Información Personal</h2>
                </div>
                
                <div class="space-y-0">
                    <div class="flex items-center justify-between py-3 border-b border-slate-100/80">
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                            <span class="text-sm font-medium text-slate-500">DNI</span>
                        </div>
                        <span class="text-sm font-semibold text-slate-800">{{ $docente->dni }}</span>
                    </div>
                    <div class="flex items-center justify-between py-3 border-b border-slate-100/80">
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            <span class="text-sm font-medium text-slate-500">Género</span>
                        </div>
                        <span class="text-sm font-semibold text-slate-800">{{ $docente->genero ?? 'Femenino' }}</span>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <span class="text-sm font-medium text-slate-500">Teléfono</span>
                        </div>
                        <span class="text-sm font-semibold text-slate-800">{{ $docente->telefono ?: 'No registrado' }}</span>
                    </div>
                </div>
            </div>

            {{-- CARD 2: Ubicación --}}
            <div class="bg-white/70 backdrop-blur-md rounded-[24px] shadow-[0_4px_20px_rgb(0,0,0,0.02)] border border-white p-7 relative overflow-hidden group hover:shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:-translate-y-0.5 transition-all duration-300 flex justify-between">
                <div class="w-full relative z-10">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 rounded-[14px] bg-orange-50 flex items-center justify-center shrink-0 border border-orange-100/50">
                            <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <h2 class="text-sm text-slate-800 font-bold tracking-wide">Ubicación</h2>
                    </div>
                    <div class="space-y-6">
                        <div>
                            <p class="flex items-center gap-2 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                Dirección
                            </p>
                            <p class="text-sm text-slate-800 font-semibold">{{ $docente->direccion ?: 'No registrada' }}</p>
                        </div>
                        <div>
                            <p class="flex items-center gap-2 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                Distrito
                            </p>
                            <p class="text-sm text-slate-800 font-semibold">{{ $docente->distrito->nombre_distrito ?? 'Lima' }}, Lima</p>
                        </div>
                    </div>
                </div>
                {{-- Map decoration --}}
                <div class="absolute right-0 top-0 bottom-0 w-1/2 bg-gradient-to-l from-orange-50/40 to-transparent pointer-events-none flex items-center justify-end pr-8">
                    <svg class="w-32 h-32 text-orange-200/50" viewBox="0 0 100 100" fill="currentColor">
                        <path d="M50 0L0 25v50l50 25 50-25V25L50 0zm0 10.5l39 19.5-39 19.5-39-19.5 39-19.5zm-41 24l39 19.5v39.5L9 73.5v-39zm43 59V54l39-19.5v39L52 93.5z"/>
                        <circle cx="65" cy="40" r="4" fill="#f97316"/>
                        <path d="M65 44l-3 6h6l-3-6z" fill="#f97316"/>
                    </svg>
                </div>
            </div>

            {{-- CARD 3: Información Laboral --}}
            <div class="bg-white/70 backdrop-blur-md rounded-[24px] shadow-[0_4px_20px_rgb(0,0,0,0.02)] border border-white p-7 relative overflow-hidden group hover:shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:-translate-y-0.5 transition-all duration-300">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-[14px] bg-purple-50 flex items-center justify-center shrink-0 border border-purple-100/50">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <h2 class="text-sm text-slate-800 font-bold tracking-wide">Información Laboral</h2>
                </div>
                
                <div class="space-y-0">
                    <div class="flex items-center justify-between py-3 border-b border-slate-100/80">
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <span class="text-sm font-medium text-slate-500">Cargo</span>
                        </div>
                        <span class="text-sm font-semibold text-slate-800">{{ ucfirst($docente->cargo) }}</span>
                    </div>
                    <div class="flex items-center justify-between py-3 border-b border-slate-100/80">
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14v7"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 9.5l7 4 7-4"/></svg>
                            <span class="text-sm font-medium text-slate-500">Especialidad</span>
                        </div>
                        <span class="text-sm font-semibold text-slate-800">{{ $docente->especialidad ?? 'Matemáticas' }}</span>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span class="text-sm font-medium text-slate-500">Estado</span>
                        </div>
                        <span class="px-2.5 py-1 rounded-md text-xs font-bold {{ $docente->estado === 'Activo' ? 'bg-emerald-50 text-emerald-600 border border-emerald-100/50' : 'bg-rose-50 text-rose-600 border border-rose-100/50' }}">
                            {{ $docente->estado }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- CARD 4: Horario --}}
            <div class="bg-white/70 backdrop-blur-md rounded-[24px] shadow-[0_4px_20px_rgb(0,0,0,0.02)] border border-white p-7 relative overflow-hidden group hover:shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:-translate-y-0.5 transition-all duration-300 flex justify-between">
                <div class="w-full relative z-10">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 rounded-[14px] bg-sky-50 flex items-center justify-center shrink-0 border border-sky-100/50">
                            <svg class="w-5 h-5 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h2 class="text-sm text-slate-800 font-bold tracking-wide">Horario</h2>
                    </div>
                    <div class="space-y-6">
                        <div>
                            <p class="flex items-center gap-2 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                                Hora de entrada
                            </p>
                            <p class="text-sm text-slate-800 font-semibold">{{ \Carbon\Carbon::parse($docente->horario_entrada)->format('h:i A') }}</p>
                        </div>
                        <div>
                            <p class="flex items-center gap-2 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                Hora de salida
                            </p>
                            <p class="text-sm text-slate-800 font-semibold">{{ \Carbon\Carbon::parse($docente->horario_salida)->format('h:i A') }}</p>
                        </div>
                    </div>
                </div>
                {{-- Calendar decoration --}}
                <div class="absolute right-0 top-0 bottom-0 w-1/2 bg-gradient-to-l from-sky-50/40 to-transparent pointer-events-none flex items-center justify-end pr-6">
                    <div class="relative w-24 h-24 bg-white rounded-2xl shadow-sm border border-slate-100 flex flex-col items-center justify-center transform rotate-6">
                        <div class="w-full h-6 bg-sky-500 rounded-t-xl absolute top-0 left-0 right-0 flex justify-center gap-2 pt-1.5">
                            <div class="w-1.5 h-3 bg-white rounded-full -mt-2.5 shadow-sm"></div>
                            <div class="w-1.5 h-3 bg-white rounded-full -mt-2.5 shadow-sm"></div>
                        </div>
                        <div class="grid grid-cols-3 gap-1.5 mt-4">
                            <div class="w-4 h-4 bg-slate-100 rounded-sm"></div><div class="w-4 h-4 bg-slate-100 rounded-sm"></div><div class="w-4 h-4 bg-slate-100 rounded-sm"></div>
                            <div class="w-4 h-4 bg-slate-100 rounded-sm"></div><div class="w-4 h-4 bg-sky-100 rounded-sm border border-sky-200"></div><div class="w-4 h-4 bg-slate-100 rounded-sm"></div>
                            <div class="w-4 h-4 bg-slate-100 rounded-sm"></div><div class="w-4 h-4 bg-slate-100 rounded-sm"></div><div class="w-4 h-4 bg-slate-100 rounded-sm"></div>
                        </div>
                        <div class="absolute -bottom-2 -right-2 w-10 h-10 bg-white rounded-full shadow-md border border-slate-100 flex items-center justify-center text-sky-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- BOTTOM INFO BAR --}}
        <div class="bg-white/60 backdrop-blur-md rounded-2xl shadow-[0_4px_20px_rgb(0,0,0,0.01)] border border-white py-5 px-8 mb-8 flex flex-wrap items-center justify-between md:justify-around gap-6">
            <div class="flex items-center gap-4">
                <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-500 shrink-0"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div>
                <div>
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">Fecha de ingreso laboral</p>
                    <p class="text-sm font-semibold text-slate-800">{{ $docente->fecha_ingreso_laboral ? \Carbon\Carbon::parse($docente->fecha_ingreso_laboral)->format('d M Y') : 'No registrada' }}</p>
                </div>
            </div>
            <div class="w-px h-8 bg-slate-200 hidden md:block"></div>
            <div class="flex items-center gap-4">
                <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-500 shrink-0"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg></div>
                <div>
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">Fecha de registro</p>
                    <p class="text-sm font-semibold text-slate-800">{{ $docente->fecha_registro ? \Carbon\Carbon::parse($docente->fecha_registro)->format('d M Y') : 'No registrada' }}</p>
                </div>
            </div>
            <div class="w-px h-8 bg-slate-200 hidden md:block"></div>
            <div class="flex items-center gap-4">
                <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-500 shrink-0"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg></div>
                <div>
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">ID Docente</p>
                    <p class="text-sm font-semibold text-slate-800">DOC-DEMO-{{ str_pad($docente->id_docente, 4, '0', STR_PAD_LEFT) }}</p>
                </div>
            </div>
        </div>

        {{-- BOTTOM ACTION BUTTONS --}}
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
            <div class="flex flex-col sm:flex-row items-center gap-4 w-full sm:w-auto">
                <a href="{{ route('docentes.edit', $docente->id_docente) }}" class="flex items-center justify-center gap-2.5 px-6 py-3.5 bg-white border border-slate-200 text-slate-700 font-bold rounded-[16px] shadow-[0_2px_10px_rgb(0,0,0,0.02)] hover:shadow-[0_4px_15px_rgb(0,0,0,0.05)] hover:-translate-y-0.5 transition-all duration-200 w-full sm:w-auto">
                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                    Editar Perfil
                </a>
                <a href="{{ route('docentes.pdf', $docente->id_docente) }}" class="flex items-center justify-center gap-2.5 px-6 py-3.5 bg-white border border-slate-200 text-slate-700 font-bold rounded-[16px] shadow-[0_2px_10px_rgb(0,0,0,0.02)] hover:shadow-[0_4px_15px_rgb(0,0,0,0.05)] hover:-translate-y-0.5 transition-all duration-200 w-full sm:w-auto">
                    <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                    Exportar
                </a>
            </div>

            <a href="{{ route('dashboard.individual', $docente->id_docente) }}" class="flex items-center justify-center gap-2.5 px-8 py-3.5 bg-blue-600 text-white font-bold rounded-[16px] shadow-[0_4px_20px_rgba(37,99,235,0.25)] hover:bg-blue-700 hover:shadow-[0_6px_25px_rgba(37,99,235,0.35)] hover:-translate-y-0.5 transition-all duration-200 w-full sm:w-auto">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                Ver panel de métricas
            </a>
        </div>
    </div>
@endsection