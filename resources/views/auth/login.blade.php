<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión | {{ config('app.institution_name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            overflow-x: hidden;
        }

        .demo-ribbon {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 50;
            background: linear-gradient(90deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
            color: #fef3c7;
            border-bottom: 1px solid rgba(251, 146, 60, 0.35);
            padding: 0.45rem 1rem;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .demo-dot {
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background: #f59e0b;
            box-shadow: 0 0 8px rgba(245, 158, 11, 0.8);
            display: inline-block;
        }

        .login-split {
            display: flex;
            min-height: 100vh;
        }

        .has-demo-ribbon .login-split {
            padding-top: 32px;
        }

        .login-branding {
            flex: 1.2;
            background-color: #0f172a;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 3rem 4rem;
            color: white;
            overflow: hidden;
        }

        .login-form-container {
            flex: 1;
            background-color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 2rem 1.5rem;
            position: relative;
        }

        .login-bg-img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.35;
        }

        .login-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.95) 0%, rgba(15, 23, 42, 0.65) 100%);
            z-index: 1;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 2.25rem;
            border-radius: 2rem;
            box-shadow: 0 25px 60px -15px rgba(234, 88, 12, 0.15);
            border: 1px solid #f1f5f9;
            z-index: 10;
        }

        @media (max-width: 1024px) {
            .login-branding {
                display: none;
            }

            .login-form-container {
                flex: 1;
                width: 100%;
                background-color: #f8fafc;
            }
        }

        .btn-primary {
            background: linear-gradient(135deg, #ea580c 0%, #f97316 100%);
            color: white;
            padding: 0.85rem;
            border-radius: 1rem;
            font-weight: 800;
            width: 100%;
            border: none;
            cursor: pointer;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            font-size: 0.95rem;
            box-shadow: 0 10px 20px -5px rgba(234, 88, 12, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 25px -5px rgba(234, 88, 12, 0.5);
            filter: brightness(1.06);
        }

        .btn-demo-director {
            width: 100%;
            background: #0f172a;
            border: 1px solid #0f172a;
            padding: 0.8rem 1rem;
            border-radius: 0.95rem;
            color: #ffffff;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.55rem;
            font-size: 0.85rem;
        }

        .btn-demo-director:hover {
            background: #1e293b;
            transform: translateY(-1px);
        }

        .btn-demo-aux {
            width: 100%;
            background: #fff7ed;
            border: 1.5px solid #fdba74;
            padding: 0.8rem 1rem;
            border-radius: 0.95rem;
            color: #c2410c;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.55rem;
            font-size: 0.85rem;
        }

        .btn-demo-aux:hover {
            background: #ffedd5;
            border-color: #fb923c;
            transform: translateY(-1px);
        }

        .input-group {
            margin-bottom: 1.15rem;
        }

        .input-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 700;
            color: #475569;
            margin-bottom: 0.4rem;
            margin-left: 0.35rem;
        }

        .input-field {
            width: 100%;
            padding: 0.8rem 3rem 0.8rem 3.1rem;
            background-color: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 1rem;
            font-size: 0.92rem;
            transition: all 0.2s;
            box-sizing: border-box;
            color: #1e293b;
            font-weight: 500;
        }

        .input-field:focus {
            outline: none;
            background-color: white;
            border-color: #ea580c;
            box-shadow: 0 0 0 4px rgba(234, 88, 12, 0.1);
        }

        .relative-box {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 1.1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }

        .toggle-password {
            position: absolute;
            right: 1.1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            cursor: pointer;
        }

        .footer-text {
            margin-top: 1.75rem;
            font-size: 0.72rem;
            color: #94a3b8;
            text-align: center;
        }
    </style>
</head>

<body class="@if(config('app.demo_mode')) has-demo-ribbon @endif">

    @if(config('app.demo_mode'))
        <div class="demo-ribbon">
            <span class="demo-dot"></span>
            <span>Modo Demo Interactivo — Solo Lectura</span>
        </div>
    @endif

    <div class="login-split">

        {{-- IZQUIERDA: BRANDING --}}
        <div class="login-branding">
            <img src="{{ asset('assets/login-bg.png') }}" class="login-bg-img" alt="Background">
            <div class="login-overlay"></div>

            <div style="position: relative; z-index: 10;">
                <div
                    style="margin-bottom: 2rem; display: inline-block; padding: 0.75rem; background: rgba(255,255,255,0.06); backdrop-filter: blur(10px); border-radius: 1.5rem; border: 1px solid rgba(255,255,255,0.15); box-shadow: 0 15px 35px rgba(0,0,0,0.2);">
                    <img src="{{ asset('images/logo-brand.svg') }}"
                        style="width: 58px; height: 58px; object-fit: contain;" alt="{{ config('app.institution_name') }}">
                </div>

                <h1
                    style="font-size: 3.1rem; font-weight: 900; margin: 0; line-height: 0.98; text-transform: uppercase; letter-spacing: -1.5px;">
                    ASISTENCIA <br> <span
                        style="background: linear-gradient(to right, #ea580c, #fb923c); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">DOCENTE QR</span>
                </h1>

                <p style="font-size: 1.25rem; font-weight: 400; opacity: 0.9; margin-top: 1rem;">
                    {{ config('app.institution_name') }}
                </p>

                <div
                    style="width: 70px; height: 6px; background: linear-gradient(to right, #ea580c, #fb923c); margin: 1.75rem 0; border-radius: 3px;">
                </div>

                <p style="font-size: 1rem; max-width: 420px; opacity: 0.75; line-height: 1.6;">
                    Plataforma de demostración para portafolio con control de asistencia QR, dashboards de indicadores KPI y arquitectura PostgreSQL con Row Level Security.
                </p>
            </div>

            <div
                style="position: absolute; bottom: 2.25rem; left: 4rem; opacity: 0.5; font-size: 0.75rem; z-index: 10; display: flex; align-items: center; gap: 0.75rem;">
                <span>© {{ date('Y') }} {{ config('app.institution_name') }}</span>
                <div style="width: 3px; height: 3px; background: white; border-radius: 50%;"></div>
                <span>Entorno Demo Solo Lectura</span>
            </div>
        </div>

        {{-- DERECHA: FORMULARIO --}}
        <div class="login-form-container">

            <div class="login-card">
                <div style="text-align: center; margin-bottom: 1.75rem;">
                    <h2 style="font-size: 2rem; font-weight: 900; margin: 0; color: #0f172a; letter-spacing: -0.5px;">
                        Iniciar sesión</h2>
                    <p style="color: #64748b; margin-top: 0.4rem; font-weight: 500; font-size: 0.88rem;">
                        Acceso restringido — Sin registro público
                    </p>
                </div>

                @if(session('demo_warning'))
                    <div style="margin-bottom: 1rem; background: #fffbeb; border: 1px solid #fcd34d; color: #92400e; padding: 0.7rem 0.9rem; border-radius: 0.85rem; font-size: 0.78rem; font-weight: 600;">
                        {{ session('demo_warning') }}
                    </div>
                @endif

                @if(config('app.demo_mode'))
                    <div style="display: flex; flex-direction: column; gap: 0.65rem; margin-bottom: 1.5rem;">
                        <p style="margin: 0; font-size: 0.7rem; font-weight: 800; color: #64748b; text-transform: uppercase; letter-spacing: 0.08em; text-align: center;">
                            Acceso Rápido Demo (1 clic)
                        </p>

                        <form method="POST" action="{{ route('demo.login', 'director') }}">
                            @csrf
                            <button type="submit" class="btn-demo-director">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
                                    <path d="M2 17l10 5 10-5"></path>
                                    <path d="M2 12l10 5 10-5"></path>
                                </svg>
                                Ingresar como Director (Demo)
                            </button>
                        </form>

                        <form method="POST" action="{{ route('demo.login', 'auxiliar') }}">
                            @csrf
                            <button type="submit" class="btn-demo-aux">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <rect x="3" y="3" width="7" height="7"></rect>
                                    <rect x="14" y="3" width="7" height="7"></rect>
                                    <rect x="14" y="14" width="7" height="7"></rect>
                                    <rect x="3" y="14" width="7" height="7"></rect>
                                </svg>
                                Ingresar como Auxiliar / Escáner QR (Demo)
                            </button>
                        </form>
                    </div>

                    <div style="display: flex; align-items: center; margin: 1.25rem 0;">
                        <div style="flex: 1; height: 1px; background: #e2e8f0;"></div>
                        <span style="margin: 0 0.85rem; color: #94a3b8; font-size: 0.65rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em;">o con credenciales</span>
                        <div style="flex: 1; height: 1px; background: #e2e8f0;"></div>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}">
                    @csrf

                    <div class="input-group">
                        <label class="input-label">Usuario institucional</label>
                        <div class="relative-box">
                            <div class="input-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                            </div>
                            <input type="text" name="nombre" value="{{ old('nombre') }}" required
                                placeholder="Ingresa tu usuario" class="input-field">
                        </div>
                        @error('nombre')
                            <p style="color: #ef4444; font-size: 0.72rem; margin-top: 0.4rem; font-weight: 700; padding-left: 0.35rem;">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="input-group">
                        <label class="input-label">Contraseña</label>
                        <div class="relative-box">
                            <div class="input-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                </svg>
                            </div>
                            <input type="password" id="password_input" name="password" required placeholder="••••••••"
                                class="input-field">
                            <div class="toggle-password" onclick="togglePassword()">
                                <svg id="eye_icon" width="18" height="18" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div style="margin-top: 1.5rem;">
                        <button type="submit" class="btn-primary">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8">
                                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                                <polyline points="10 17 15 12 10 7"></polyline>
                                <line x1="15" y1="12" x2="3" y2="12"></line>
                            </svg>
                            Acceder
                        </button>
                    </div>
                </form>
            </div>

            <div class="footer-text">
                © {{ date('Y') }} {{ config('app.institution_name') }}<br>
                <span style="opacity: 0.7;">Datos 100% ficticios — Modo Demo de Solo Lectura.</span>
            </div>
        </div>
    </div>

    <script>
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });

        function togglePassword() {
            const input = document.getElementById('password_input');
            const icon = document.getElementById('eye_icon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>';
            } else {
                input.type = 'password';
                icon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>';
            }
        }
    </script>

</body>

</html>
