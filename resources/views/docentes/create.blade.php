@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 py-12 px-4 sm:px-6 lg:px-8 font-sans">

    {{-- Contenedor Principal --}}
    <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-xl overflow-hidden">

        {{-- Encabezado con Gradiente --}}
        <div class="bg-gradient-to-r from-orange-600 to-orange-500 p-8 text-white text-center relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-full bg-white opacity-5 transform -skew-x-12 origin-top-right"></div>
            <h1 class="text-3xl font-extrabold tracking-tight relative z-10">
                Registro de Personal Educativo
            </h1>
            <p class="mt-2 text-orange-100 text-sm relative z-10">
                Complete el formulario para registrar un nuevo docente o auxiliar en el sistema.
            </p>
        </div>

        <div class="p-8 sm:p-12">
             {{-- Alertas de Error --}}
            @if ($errors->any())
            <div class="mb-8 rounded-lg bg-red-50 p-4 text-sm text-red-500 border-l-4 border-red-500 shadow-sm">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">Se encontraron errores en el formulario:</h3>
                        <ul class="mt-2 list-disc list-inside text-red-700">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            @endif

            {{-- FORMULARIO --}}
            <form action="{{ route('docentes.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="space-y-10">
                @csrf

                {{-- SECCIÓN 1: DATOS PERSONALES --}}
                <div>
                    <div class="flex items-center space-x-2 mb-6 pb-2 border-b border-orange-100">
                         <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                          </svg>
                        <h2 class="text-xl font-bold text-gray-800">
                            Datos Personales
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">

                        <div class="col-span-1">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">DNI *</label>
                            <input name="dni" maxlength="8" type="text"
                                value="{{ old('dni') }}"
                                class="form-input w-full rounded-lg border-gray-300 shadow-sm h-12 px-4 focus:border-orange-500 focus:ring focus:ring-orange-200 focus:ring-opacity-50 transition duration-200 bg-white text-gray-700 placeholder-gray-400"
                                placeholder="Ingrese 8 dígitos">
                        </div>

                         <div class="col-span-1 md:col-start-1">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Nombres *</label>
                            <input name="nombres" type="text"
                                value="{{ old('nombres') }}"
                                class="form-input w-full rounded-lg border-gray-300 shadow-sm h-12 px-4 focus:border-orange-500 focus:ring focus:ring-orange-200 focus:ring-opacity-50 transition duration-200 bg-white text-gray-700"
                                placeholder="Juan Carlos">
                        </div>

                        <div class="col-span-1">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Apellidos *</label>
                            <input name="apellidos" type="text"
                                value="{{ old('apellidos') }}"
                                class="form-input w-full rounded-lg border-gray-300 shadow-sm h-12 px-4 focus:border-orange-500 focus:ring focus:ring-orange-200 focus:ring-opacity-50 transition duration-200 bg-white text-gray-700"
                                placeholder="García López">
                        </div>

                        <div class="col-span-1">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Género *</label>
                            <select name="genero" class="form-select w-full rounded-lg border-gray-300 shadow-sm h-12 px-4 focus:border-orange-500 focus:ring focus:ring-orange-200 focus:ring-opacity-50 transition duration-200 bg-white text-gray-700">
                                <option value="">Seleccionar género...</option>
                                <option value="Masculino" {{ old('genero') == 'Masculino' ? 'selected' : '' }}>Masculino</option>
                                <option value="Femenino" {{ old('genero') == 'Femenino' ? 'selected' : '' }}>Femenino</option>
                            </select>
                        </div>

                        <div class="col-span-1">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Teléfono de Contacto *</label>
                            <input name="telefono" maxlength="9" type="tel"
                                value="{{ old('telefono') }}"
                                class="form-input w-full rounded-lg border-gray-300 shadow-sm h-12 px-4 focus:border-orange-500 focus:ring focus:ring-orange-200 focus:ring-opacity-50 transition duration-200 bg-white text-gray-700"
                                placeholder="Ej: 999888777">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Distrito de Residencia *</label>
                            <select name="id_distrito"
                                class="form-select w-full rounded-lg border-gray-300 shadow-sm h-12 px-4 focus:border-orange-500 focus:ring focus:ring-orange-200 focus:ring-opacity-50 transition duration-200 bg-white text-gray-700">
                                <option value="">Seleccionar distrito...</option>
                                @foreach($distritos as $d)
                                <option value="{{ $d->id_distrito }}"
                                    {{ old('id_distrito') == $d->id_distrito ? 'selected' : '' }}>
                                    {{ $d->nombre_distrito }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Dirección Exacta *</label>
                            <textarea name="direccion" rows="3"
                                class="form-textarea w-full rounded-lg border-gray-300 shadow-sm p-4 focus:border-orange-500 focus:ring focus:ring-orange-200 focus:ring-opacity-50 transition duration-200 bg-white text-gray-700 resize-none" placeholder="Av. Principal #123...">{{ old('direccion') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- SECCIÓN 2: FOTOGRAFÍA --}}
                <div>
                    <div class="flex items-center space-x-2 mb-6 pb-2 border-b border-orange-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <h2 class="text-xl font-bold text-gray-800">
                            Fotografía del Personal
                        </h2>
                    </div>

                    <div class="w-full">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Subir Imagen <span class="text-gray-500 font-normal">(Formatos: JPG, PNG - Máx. 2MB)</span></label>

                        <div class="mt-2 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl hover:border-orange-400 hover:bg-orange-50 transition-all group cursor-pointer relative" id="dropzone-container">
                            <div class="space-y-2 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400 group-hover:text-orange-500 transition-colors" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="text-sm text-gray-600">
                                    <label for="foto" class="relative cursor-pointer bg-white rounded-md font-medium text-orange-600 hover:text-orange-500 focus-within:outline-none">
                                        <span>Selecciona un archivo</span>
                                        <input id="foto" name="foto" type="file" class="sr-only">
                                    </label>
                                    <span class="pl-1">o arrástralo aquí</span>
                                </div>
                                <p class="text-xs text-gray-500" id="file-name">Ningún archivo seleccionado aún</p>
                                <p id="file-error" class="text-xs text-red-600 font-medium hidden mt-2"></p>
                            </div>
                        </div>

                        <div id="preview-container" class="hidden mt-6 text-center bg-gray-50 p-4 rounded-lg border border-gray-200">
                            <p class="text-sm text-gray-600 mb-3 font-medium">Vista previa:</p>
                            <img id="preview-image" src="" class="mx-auto h-40 w-40 object-cover rounded-full border-4 border-white shadow-md">
                        </div>
                    </div>
                </div>

                {{-- SECCIÓN 3: DATOS LABORALES --}}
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
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Cargo *</label>
                            <select name="cargo"
                                class="w-full rounded-lg border border-gray-300 shadow-sm h-12 px-4
                                       bg-white text-gray-700
                                       focus:outline-none focus:border-orange-500
                                       focus:ring-2 focus:ring-orange-200 transition">
                                <option value="">Seleccionar cargo...</option>
                                <option value="docente" {{ old('cargo') == 'docente' ? 'selected' : '' }}>Docente</option>
                                <option value="auxiliar" {{ old('cargo') == 'auxiliar' ? 'selected' : '' }}>Auxiliar</option>
                            </select>
                        </div>

                        {{-- ESPECIALIDAD --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Especialidad / Área</label>
                            <input name="especialidad" type="text"
                                value="{{ old('especialidad') }}"
                                class="w-full rounded-lg border border-gray-300 shadow-sm h-12 px-4
                                       bg-white text-gray-700
                                       focus:outline-none focus:border-orange-500
                                       focus:ring-2 focus:ring-orange-200 transition"
                                placeholder="Ej: Matemáticas, Comunicación, Laboratorio...">
                        </div>

                        {{-- HORARIO ENTRADA --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Horario de Entrada *</label>
                            <input name="horario_entrada" type="time"
                                value="{{ old('horario_entrada', '07:30') }}"
                                class="w-full rounded-lg border border-gray-300 shadow-sm h-12 px-4
                                       bg-white text-gray-700
                                       focus:outline-none focus:border-orange-500
                                       focus:ring-2 focus:ring-orange-200 transition">
                        </div>

                        {{-- HORARIO SALIDA --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Horario de Salida *</label>
                            <input name="horario_salida" type="time"
                                value="{{ old('horario_salida', '15:30') }}"
                                class="w-full rounded-lg border border-gray-300 shadow-sm h-12 px-4
                                       bg-white text-gray-700
                                       focus:outline-none focus:border-orange-500
                                       focus:ring-2 focus:ring-orange-200 transition">
                        </div>

                        {{-- FECHA INGRESO LABORAL --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Fecha de Ingreso Laboral</label>
                            <input name="fecha_ingreso_laboral" type="date"
                                value="{{ old('fecha_ingreso_laboral') }}"
                                class="w-full rounded-lg border border-gray-300 shadow-sm h-12 px-4
                                       bg-white text-gray-700
                                       focus:outline-none focus:border-orange-500
                                       focus:ring-2 focus:ring-orange-200 transition">
                        </div>
                    </div>
                </div>

                {{-- BOTÓN GUARDAR FINAL --}}
                <div class="pt-8 border-t border-gray-200">
                    <button type="submit"
                        class="w-full sm:w-auto float-right inline-flex justify-center items-center px-8 py-4 border border-transparent text-lg font-bold rounded-xl shadow-md text-white bg-gradient-to-r from-orange-600 to-orange-500 hover:from-orange-700 hover:to-orange-600 focus:outline-none focus:ring-4 focus:ring-orange-300 transform hover:-translate-y-1 transition-all duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                        </svg>
                        Registrar Personal Educativo
                    </button>
                     <div class="clear-both"></div>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('foto');
    const fileNameTxt = document.getElementById('file-name');
    const fileError = document.getElementById('file-error');
    const previewImage = document.getElementById('preview-image');
    const previewContainer = document.getElementById('preview-container');
    const dropzoneContainer = document.getElementById('dropzone-container');

    dropzoneContainer.addEventListener('click', () => input.click());

    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropzoneContainer.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults (e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
        dropzoneContainer.addEventListener(eventName, highlight, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropzoneContainer.addEventListener(eventName, unhighlight, false);
    });

    function highlight(e) {
        dropzoneContainer.classList.add('border-orange-500', 'bg-orange-100');
    }

    function unhighlight(e) {
        dropzoneContainer.classList.remove('border-orange-500', 'bg-orange-100');
    }

    dropzoneContainer.addEventListener('drop', handleDrop, false);

    function handleDrop(e) {
        let dt = e.dataTransfer;
        let files = dt.files;
        input.files = files;
        handleFiles(files);
    }

    input.addEventListener('change', function() {
        handleFiles(this.files);
    });

    function handleFiles(files) {
        const file = files[0];
        if (!file) {
            resetPreview();
            fileNameTxt.textContent = 'Ningún archivo seleccionado aún';
            return;
        }

        const allowedExtensions = ['image/jpeg', 'image/png', 'image/jpg'];
        if (!allowedExtensions.includes(file.type)) {
            fileNameTxt.textContent = file.name;
            fileError.textContent = '❌ Formato no válido. Solo JPG o PNG.';
            fileError.classList.remove('hidden');
            resetPreview();
            input.value = "";
            return;
        }

        fileNameTxt.textContent = `Archivo seleccionado: ${file.name}`;
        fileNameTxt.classList.add('text-orange-600', 'font-medium');
        fileError.classList.add('hidden');

        const reader = new FileReader();
        reader.onload = e => {
            previewImage.src = e.target.result;
            previewContainer.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }

    function resetPreview() {
        previewContainer.classList.add('hidden');
        previewImage.src = "";
        fileNameTxt.classList.remove('text-orange-600', 'font-medium');
    }
});
</script>
@endpush
