@extends('layouts.app')

@section('content')
<div class="bg-gray-100 p-10 min-h-screen flex justify-center">
    <div class="bg-white shadow-xl rounded-lg p-8 max-w-xl w-full text-center">

        <h2 class="text-2xl font-bold text-orange-700 mb-4">
            ¡Personal registrado exitosamente! 🎉
        </h2>

        {{-- FOTO --}}
        <div class="flex justify-center mb-4">
            @if($docente->foto_url)
                <img src="{{ $docente->foto_url }}"
                     alt="{{ $docente->nombre_completo }}"
                     class="w-28 h-28 rounded-full shadow-md object-cover border"
                     onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                <div class="w-28 h-28 rounded-full shadow-md border bg-orange-100 text-orange-700 items-center justify-center text-3xl font-extrabold" style="display:none;">
                    {{ $docente->iniciales }}
                </div>
            @else
                <div class="w-28 h-28 rounded-full shadow-md border bg-orange-100 text-orange-700 flex items-center justify-center text-3xl font-extrabold">
                    {{ $docente->iniciales }}
                </div>
            @endif
        </div>

        {{-- DATOS --}}
        <div class="text-left text-gray-700 mb-4 space-y-1">
            <p><strong>Nombre completo:</strong> {{ $docente->nombres }} {{ $docente->apellidos }}</p>
            <p><strong>DNI:</strong> {{ $docente->dni }}</p>
            <p><strong>Cargo:</strong> {{ ucfirst($docente->cargo) }}</p>
            <p><strong>Especialidad:</strong> {{ $docente->especialidad ?? '—' }}</p>
            <p><strong>Horario:</strong> {{ $docente->horario_entrada }} - {{ $docente->horario_salida }}</p>
            <p><strong>Teléfono:</strong> {{ $docente->telefono }}</p>
        </div>

        {{-- QR --}}
        <div class="my-6">
            @if($docente->codigo_qr_base64)
                <img src="{{ $docente->codigo_qr_base64 }}"
                     alt="QR del personal"
                     class="mx-auto w-44 h-44 object-contain">
            @endif
        </div>

        {{-- BOTÓN PDF --}}
        <a href="{{ route('docentes.pdf', $docente->id_docente) }}"
           class="pg-btn-export-xl">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3M6 20h12a2 2 0 002-2V8l-6-6H6a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
            Exportar PDF
        </a>

    </div>
</div>
@endsection
