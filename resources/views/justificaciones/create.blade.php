@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto px-6 py-8">

    {{-- BOTON VOLVER --}}
    <div class="mb-4">
        <a href="{{ route('asistencias.personal') }}" class="inline-flex items-center text-sm font-semibold text-slate-400 hover:text-orange-500 transition-colors cursor-pointer">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Volver al historial
        </a>
    </div>

    {{-- TARJETA --}}
    <div class="bg-white rounded-xl shadow-lg p-6">

        {{-- TÍTULO --}}
        <div class="mb-6">
            <h2 class="text-xl font-bold text-gray-800">Envío de Justificación</h2>
            <p class="text-sm text-gray-500">La justificación será evaluada por el Director Académico.</p>
        </div>
        {{-- MENSAJE DE ÉXITO --}}
        @if(session('success'))
        <div class="mb-5 flex items-start gap-3
                bg-green-50 border border-green-200
                text-green-800 px-4 py-3 rounded-lg text-sm">
            <svg class="w-5 h-5 mt-0.5 text-green-600" fill="none" stroke="currentColor"
                stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M5 13l4 4L19 7" />
            </svg>
            <div>
                <p class="font-semibold">Justificación registrada correctamente</p>
                <p class="text-xs text-green-700">
                    El documento fue enviado y se encuentra pendiente de aprobación.
                </p>
            </div>
        </div>
        @endif

        {{-- FORM --}}
        <form method="POST"
            action="{{ route('justificaciones.store') }}"
            enctype="multipart/form-data"
            class="space-y-5">

            @csrf

            <input type="hidden" name="id_asistencia" value="{{ $asistencia->id_asistencia }}">

            {{-- MOTIVO --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Motivo de la justificación
                </label>
                <input type="text"
                    name="motivo"
                    required
                    class="w-full border rounded-md px-3 py-2 text-sm
                              focus:ring-2 focus:ring-orange-500 focus:outline-none">
            </div>

            {{-- ARCHIVO --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Documento de sustento (PDF / JPG)
                </label>
                <input type="file"
                    name="archivo"
                    required
                    class="w-full border rounded-md px-3 py-2 text-sm">
            </div>

            {{-- OBSERVACIÓN --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Observación adicional (opcional)
                </label>
                <textarea name="observacion_auxiliar"
                    rows="3"
                    class="w-full border rounded-md px-3 py-2 text-sm
                                 focus:ring-2 focus:ring-orange-500 focus:outline-none"></textarea>
            </div>

            {{-- BOTONES --}}
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100 mt-6">
                <a href="{{ route('asistencias.personal') }}"
                    class="px-4 py-2 text-sm rounded-md font-semibold
                          bg-gray-200 hover:bg-gray-300 text-gray-700 cursor-pointer transition-colors">
                    Cancelar
                </a>

                <button type="submit"
                    class="px-6 py-2 text-sm rounded-md cursor-pointer
                               bg-orange-600 hover:bg-orange-700
                               text-white font-semibold transition-colors">
                    Enviar justificación
                </button>
            </div>

        </form>
    </div>

</div>
@endsection