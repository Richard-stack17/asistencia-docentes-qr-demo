@extends('layouts.app')

@section('title', 'Escáner QR de Asistencia')

@section('content')

<div class="min-h-screen bg-gray-100 flex flex-col items-center justify-center p-6">

    {{-- CARD PRINCIPAL --}}
    <div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-lg text-center">

        <h2 class="text-3xl font-extrabold text-orange-600 mb-2">
            Estación de Marcado
        </h2>

        <p class="text-gray-600 mb-6 font-medium">
            Presenta tu código QR a la cámara para registrar tu asistencia.
        </p>

        @if(session('demo_warning'))
            <div class="mb-4 bg-amber-50 border-l-4 border-amber-500 text-amber-800 p-4 rounded-lg text-sm font-semibold text-left">
                {{ session('demo_warning') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg text-center text-sm font-semibold">
                {{ session('error') }}
            </div>
        @endif

        {{-- CONTENEDOR DE LA CÁMARA --}}
        <div class="bg-slate-900 rounded-xl overflow-hidden shadow-md mx-auto mb-4 w-full max-w-[400px] min-h-[220px] flex items-center justify-center">
            <div id="reader" style="width: 100%;"></div>
        </div>
        <p id="cameraStatus" class="text-xs text-slate-500 mb-4 hidden"></p>

        {{-- CONTROLES DE CÁMARA --}}
        <div id="cameraControls" class="mb-6" style="display: none;">
            <button type="button" id="switchCameraBtn" class="bg-orange-100 hover:bg-orange-200 text-orange-700 font-semibold py-2 px-4 rounded-lg shadow-sm transition-all flex items-center justify-center mx-auto gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                </svg>
                Voltear Cámara
            </button>
        </div>

        {{-- FORM oculto para el escáner --}}
        <form id="formQR" method="POST" action="{{ route('asistencia.registrar') }}">
            @csrf
            <input type="hidden" name="codigo_qr" id="codigo_qr">
        </form>

        {{-- SIMULADOR DE ESCANEO PARA MODO DEMO (sin requerir cámara física) --}}
        @if(config('app.demo_mode'))
            <div class="mt-6 pt-6 border-t border-slate-200 text-left">
                <p class="text-xs font-extrabold uppercase tracking-wider text-slate-500 mb-3">
                    Simulador de prueba (Modo Demo)
                </p>

                @if(!empty($docenteDemo) && $docenteDemo->codigo_qr_base64)
                    <div class="flex items-center gap-4 bg-slate-50 p-3 rounded-xl border border-slate-200 mb-3">
                        <img src="{{ $docenteDemo->codigo_qr_base64 }}" alt="QR Demo" class="w-16 h-16 rounded-lg bg-white p-1 border">
                        <div class="text-xs text-slate-600">
                            <p class="font-bold text-slate-800">{{ $docenteDemo->nombre_completo }}</p>
                            <p class="font-mono text-[11px] text-slate-500">{{ $docenteDemo->codigo_qr }}</p>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('asistencia.registrar') }}" class="flex flex-col sm:flex-row gap-2">
                    @csrf
                    <input type="text"
                        name="codigo_qr"
                        value="{{ $docenteDemo->codigo_qr ?? 'DEMO-QR-0001-TEST' }}"
                        placeholder="Código QR de prueba"
                        required
                        class="flex-1 border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-orange-500 focus:outline-none">
                    <button type="submit"
                        class="bg-orange-600 hover:bg-orange-700 text-white font-bold text-sm px-4 py-2 rounded-lg transition cursor-pointer">
                        Validar QR Demo
                    </button>
                </form>
            </div>
        @endif

    </div>
</div>

{{-- LIBRERÍA QR --}}
<script src="https://unpkg.com/html5-qrcode"></script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const cameraStatus = document.getElementById('cameraStatus');

        function showCameraMessage(text) {
            if (!cameraStatus) return;
            cameraStatus.textContent = text;
            cameraStatus.classList.remove('hidden');
        }

        if (typeof Html5Qrcode === 'undefined') {
            showCameraMessage('Lector de cámara no disponible en este navegador.');
            return;
        }

        let yaEscaneado = false;
        let html5QrCode = new Html5Qrcode("reader");
        let camerasList = [];
        let currentCameraIndex = 0;

        function onScanSuccess(decodedText) {
            if (yaEscaneado) return;
            yaEscaneado = true;

            try {
                const beep = new Audio("https://actions.google.com/sounds/v1/alarms/beep_short.ogg");
                beep.play().catch(() => {});
            } catch (e) {}

            document.getElementById('codigo_qr').value = decodedText.trim();

            html5QrCode.stop().then(() => {
                document.getElementById('formQR').submit();
            }).catch(() => {
                document.getElementById('formQR').submit();
            });
        }

        function startCamera(cameraId) {
            html5QrCode.start(
                cameraId,
                { fps: 10, qrbox: { width: 230, height: 230 } },
                onScanSuccess
            ).catch(() => {
                showCameraMessage('No se pudo iniciar la cámara. Puedes usar el simulador de prueba.');
            });
        }

        Html5Qrcode.getCameras().then(cameras => {
            if (cameras.length > 0) {
                camerasList = cameras;
                if (camerasList.length > 1) {
                    document.getElementById('cameraControls').style.display = 'block';
                }
                startCamera(camerasList[currentCameraIndex].id);
            } else {
                showCameraMessage('No se detectó una cámara disponible. Usa el simulador QR inferior.');
            }
        }).catch(() => {
            showCameraMessage('Permiso de cámara no disponible. Usa el simulador QR inferior.');
        });

        document.getElementById('switchCameraBtn')?.addEventListener('click', function () {
            if (camerasList.length > 1) {
                currentCameraIndex = (currentCameraIndex + 1) % camerasList.length;
                html5QrCode.stop().then(() => {
                    startCamera(camerasList[currentCameraIndex].id);
                }).catch(() => {});
            }
        });
    });
</script>

@endsection
