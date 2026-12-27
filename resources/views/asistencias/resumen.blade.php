@extends('layouts.app')

@section('title', 'Resumen de Asistencia - Personal Educativo')

@section('content')
<div class="max-w-6xl mx-auto mt-10 bg-white p-8 rounded-xl shadow-md">

    {{-- ENCABEZADO --}}
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">
            📊 Resumen de Asistencia - Personal Educativo
        </h2>

        <p class="text-gray-600 mt-1">
            Personal:
            <span class="font-semibold">
                {{ $docente->apellidos }}, {{ $docente->nombres }}
            </span>
            <span class="ml-2 px-2 py-0.5 rounded-full text-xs font-semibold
                {{ $docente->cargo === 'docente' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700' }}">
                {{ ucfirst($docente->cargo) }}
            </span>
        </p>
        <p class="text-gray-500 text-sm mt-1">
            Horario asignado: {{ $docente->horario_entrada }} - {{ $docente->horario_salida }}
            · Especialidad: {{ $docente->especialidad ?? '—' }}
        </p>
    </div>

    {{-- INDICADORES DE INVESTIGACIÓN --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">

        {{-- ASISTENCIA --}}
        <div class="bg-green-50 border border-green-200 rounded-lg p-5 text-center">
            <p class="text-sm text-green-700 font-semibold">% Asistencia</p>
            <p class="text-3xl font-bold text-green-800">
                {{ $porcAsistencia }}%
            </p>
            <p class="text-xs text-green-600 mt-1">(asistidos / días laborables) × 100</p>
        </div>

        {{-- PUNTUALIDAD --}}
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-5 text-center">
            <p class="text-sm text-blue-700 font-semibold">% Puntualidad</p>
            <p class="text-3xl font-bold text-blue-800">
                {{ $porcPuntualidad }}%
            </p>
            <p class="text-xs text-blue-600 mt-1">(puntuales / días laborables) × 100</p>
        </div>

        {{-- TARDANZA --}}
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-5 text-center">
            <p class="text-sm text-yellow-700 font-semibold">% Tardanza</p>
            <p class="text-3xl font-bold text-yellow-800">
                {{ $porcTardanza }}%
            </p>
            <p class="text-xs text-yellow-600 mt-1">(tardanzas / días laborables) × 100</p>
        </div>

        {{-- AUSENTISMO --}}
        <div class="bg-red-50 border border-red-200 rounded-lg p-5 text-center">
            <p class="text-sm text-red-700 font-semibold">Índice Ausentismo</p>
            <p class="text-3xl font-bold text-red-800">
                {{ $porcAusentismo }}%
            </p>
            <p class="text-xs text-red-600 mt-1">(faltas / días laborables) × 100</p>
        </div>
    </div>

    {{-- DETALLE NUMÉRICO --}}
    <div class="overflow-x-auto">
        <table class="w-full border border-gray-200 rounded-lg">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="p-3 text-center">Días Laborables</th>
                    <th class="p-3 text-center">Puntual</th>
                    <th class="p-3 text-center">Tardanza</th>
                    <th class="p-3 text-center">Faltas</th>
                    <th class="p-3 text-center">Justificados</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-t text-center">
                    <td class="p-3 font-semibold">{{ $diasLaborables }}</td>
                    <td class="p-3">{{ $puntual }}</td>
                    <td class="p-3">{{ $tardanza }}</td>
                    <td class="p-3">{{ $falta }}</td>
                    <td class="p-3">{{ $justificado }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- BOTÓN --}}
    <div class="flex justify-end mt-6">
        <a href="{{ route('docentes.show', $docente->id_docente) }}"
           class="px-5 py-2 bg-gray-200 rounded hover:bg-gray-300">
            Volver
        </a>
    </div>

</div>
@endsection
