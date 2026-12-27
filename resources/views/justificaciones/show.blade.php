@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white p-8 rounded-lg shadow-md border border-gray-100 mt-8">

    <div class="mb-6 border-b pb-4">
        <h2 class="text-2xl font-bold text-gray-800">Ver Justificación</h2>
        <p class="text-sm text-gray-500">Solo lectura, no se puede modificar.</p>
    </div>

    <div class="mb-4">
        <label class="block mb-1 text-sm font-bold text-gray-700">Motivo</label>
        <p class="text-gray-800">{{ $justificacion->motivo }}</p>
    </div>

    <div class="mb-4">
        <label class="block mb-1 text-sm font-bold text-gray-700">Respuesta de Dirección</label>
        <p class="text-gray-800 bg-gray-100 p-3 rounded-md border border-gray-200">{{ $justificacion->revisiones->last()->observacion ?? 'Sin observación de la dirección.' }}</p>
    </div>

    <div class="mb-4">
        <label class="block mb-1 text-sm font-bold text-gray-700">Archivo adjunto</label>
        @if($justificacion->ruta_archivo && Str::startsWith($justificacion->ruta_archivo, ['http://', 'https://']))
            <a href="{{ $justificacion->ruta_archivo }}" target="_blank"
               class="text-blue-600 hover:text-blue-800 underline text-sm">
               Ver documento
            </a>
        @elseif($justificacion->ruta_archivo)
            <span class="text-slate-500 text-sm italic">Documento registrado: {{ basename($justificacion->ruta_archivo) }} (almacenamiento omitido en modo demo)</span>
        @else
            <span class="text-gray-400 text-sm italic">No hay archivo adjunto</span>
        @endif
    </div>

    <div class="mt-6">
        <a href="{{ route('asistencias.personal') }}" class="inline-flex items-center text-sm font-semibold text-slate-500 hover:text-orange-500 transition-colors cursor-pointer">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Volver al historial
        </a>
    </div>

</div>
@endsection
