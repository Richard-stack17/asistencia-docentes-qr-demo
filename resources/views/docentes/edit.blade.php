@extends('layouts.app')

@section('title', 'Editar Personal Educativo')

@section('content')
<div class="max-w-5xl mx-auto p-6">

    <div class="bg-white shadow-xl rounded-2xl p-8 space-y-8">

        {{-- TÍTULO --}}
        <h2 class="text-2xl text-center font-bold text-orange-600">
            ✏️ Editar Personal Educativo
        </h2>

        <form method="POST"
            action="{{ route('docentes.update', $docente->id_docente) }}"
            enctype="multipart/form-data"
            class="space-y-8">

            @csrf
            @method('PUT')

            {{-- ================= DATOS PERSONALES ================= --}}
            <div>
                <div class="flex items-center space-x-2 mb-6 pb-2 border-b border-orange-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <h2 class="text-xl font-bold text-gray-800">
                        Datos Personales
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    {{-- NOMBRES --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Nombres</label>
                        <input type="text" name="nombres"
                            value="{{ old('nombres', $docente->nombres) }}"
                            required
                            class="w-full h-11 px-4 rounded-lg border border-gray-300
                                      focus:border-orange-500 focus:ring focus:ring-orange-200">
                    </div>

                    {{-- APELLIDOS --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Apellidos</label>
                        <input type="text" name="apellidos"
                            value="{{ old('apellidos', $docente->apellidos) }}"
                            required
                            class="w-full h-11 px-4 rounded-lg border border-gray-300
                                      focus:border-orange-500 focus:ring focus:ring-orange-200">
                    </div>

                    {{-- TELÉFONO --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Teléfono</label>
                        <input type="text" name="telefono"
                            value="{{ old('telefono', $docente->telefono) }}"
                            class="w-full h-11 px-4 rounded-lg border border-gray-300
                                      focus:border-orange-500 focus:ring focus:ring-orange-200">
                    </div>

                    {{-- DIRECCIÓN --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Dirección</label>
                        <textarea name="direccion" rows="3"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300
                                         focus:border-orange-500 focus:ring focus:ring-orange-200 resize-none">{{ old('direccion', $docente->direccion) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- ================= DATOS LABORALES ================= --}}
            <div>
                <div class="flex items-center space-x-2 mb-6 pb-2 border-b border-orange-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <h2 class="text-xl font-bold text-gray-800">
                        Datos Laborales
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    {{-- CARGO --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Cargo</label>
                        <select name="cargo" required
                            class="w-full h-11 px-4 rounded-lg border border-gray-300
                                       focus:border-orange-500 focus:ring focus:ring-orange-200">
                            <option value="docente" {{ old('cargo', $docente->cargo) === 'docente' ? 'selected' : '' }}>Docente</option>
                            <option value="auxiliar" {{ old('cargo', $docente->cargo) === 'auxiliar' ? 'selected' : '' }}>Auxiliar</option>
                        </select>
                    </div>

                    {{-- ESPECIALIDAD --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Especialidad / Área</label>
                        <input type="text" name="especialidad"
                            value="{{ old('especialidad', $docente->especialidad) }}"
                            class="w-full h-11 px-4 rounded-lg border border-gray-300
                                      focus:border-orange-500 focus:ring focus:ring-orange-200"
                            placeholder="Ej: Matemáticas, Comunicación...">
                    </div>

                    {{-- HORARIO ENTRADA --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Horario de Entrada</label>
                        <input type="time" name="horario_entrada"
                            value="{{ old('horario_entrada', $docente->horario_entrada) }}"
                            required
                            class="w-full h-11 px-4 rounded-lg border border-gray-300
                                      focus:border-orange-500 focus:ring focus:ring-orange-200">
                    </div>

                    {{-- HORARIO SALIDA --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Horario de Salida</label>
                        <input type="time" name="horario_salida"
                            value="{{ old('horario_salida', $docente->horario_salida) }}"
                            required
                            class="w-full h-11 px-4 rounded-lg border border-gray-300
                                      focus:border-orange-500 focus:ring focus:ring-orange-200">
                    </div>

                    {{-- ESTADO --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Estado</label>
                        <select name="estado" required
                            class="w-full h-11 px-4 rounded-lg border border-gray-300
                                       focus:border-orange-500 focus:ring focus:ring-orange-200">
                            <option value="Activo" {{ old('estado', $docente->estado) === 'Activo' ? 'selected' : '' }}>Activo</option>
                            <option value="Inactivo" {{ old('estado', $docente->estado) === 'Inactivo' ? 'selected' : '' }}>Inactivo</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- ================= FOTO ================= --}}
            <div>
                <div class="flex items-center space-x-2 mb-6 pb-2 border-b border-orange-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <h2 class="text-xl font-bold text-gray-800">
                        Fotografía del Personal
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">

                    {{-- FOTO ACTUAL --}}
                    <div class="text-center">
                        <p class="text-sm font-semibold text-gray-600 mb-2">Foto actual</p>
                        @if($docente->foto_url)
                        <img src="{{ $docente->foto_url }}"
                             alt="{{ $docente->nombre_completo }}"
                             class="mx-auto w-32 h-32 object-cover rounded-xl shadow-lg border-2 border-white ring-2 ring-slate-100" id="previewImg"
                             onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                        <div class="mx-auto w-32 h-32 rounded-xl bg-orange-100 text-orange-700 items-center justify-center text-3xl font-extrabold shadow border border-orange-200" style="display:none;">
                            {{ $docente->iniciales }}
                        </div>
                        @else
                        <div class="mx-auto w-32 h-32 rounded-xl bg-orange-100 text-orange-700 flex items-center justify-center text-3xl font-extrabold shadow border border-orange-200">
                            {{ $docente->iniciales }}
                        </div>
                        @endif
                    </div>

                    {{-- FOTO NUEVA + PREVIEW --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Nueva foto
                        </label>

                        <input type="file" name="foto" id="fotoInput"
                            class="block w-full text-sm text-gray-600
                                      file:mr-4 file:py-2 file:px-4
                                      file:rounded-lg file:border-0
                                      file:bg-orange-50 file:text-orange-700
                                      hover:file:bg-orange-100">

                        <div id="previewContainer" class="hidden mt-4 text-center">
                            <p class="text-sm font-semibold text-gray-600 mb-2">Vista previa</p>
                            <img id="previewImage"
                                class="mx-auto w-32 h-32 object-cover rounded-full shadow border">
                        </div>
                    </div>
                </div>
            </div>

            {{-- ================= BOTONES ================= --}}
            <div class="flex justify-between pt-6 border-t">

                <a href="{{ route('docentes.show', $docente->id_docente) }}"
                    class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition">
                    Volver
                </a>

                <button type="submit"
                    class="bg-orange-600 text-white px-6 py-2 rounded-lg hover:bg-orange-700 transition">
                    Guardar Cambios
                </button>
            </div>

        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('fotoInput')?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        const previewContainer = document.getElementById('previewContainer');
        const previewImage = document.getElementById('previewImage');

        if (!file) {
            previewContainer.classList.add('hidden');
            return;
        }

        const reader = new FileReader();
        reader.onload = function(event) {
            previewImage.src = event.target.result;
            previewContainer.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    });
</script>
@endpush
