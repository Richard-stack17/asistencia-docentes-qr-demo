<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Sistema de Asistencia')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">

    {{-- VITE --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --sidebar-bg: #0f172a;
            --accent-orange: #f97316;
            --text-muted: #94a3b8;
        }

        body,
        body * {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background-color: #f8fafc;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* SIDEBAR ULTRA-COMPACT & ELEGANT */
        .sidebar {
            width: 240px;
            background-color: var(--sidebar-bg);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            display: flex;
            flex-direction: column;
            padding: 1rem 0 1rem 0;
            z-index: 100;
            color: #ffffff;
            box-shadow: 10px 0 30px rgba(0, 0, 0, 0.1);
            transition: width 0.3s ease;
        }

        .sidebar-brand {
            padding: 0 1.5rem;
            margin-bottom: 0.75rem;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .logo-box {
            width: 65px;
            /* Increased from 50px as requested */
            height: 65px;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            background: transparent;
            transition: all 0.3s ease;
        }

        .logo-box img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            mix-blend-mode: lighten;
            filter: contrast(1.1);
        }

        .sidebar-brand h2 {
            font-size: 0.9rem;
            font-weight: 800;
            margin: 0;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #f8fafc;
            text-align: center;
        }

        .sidebar-brand p {
            font-size: 0.7rem;
            font-weight: 700;
            color: var(--accent-orange);
            margin-top: 0.1rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            text-align: center;
        }

        /* NAV LIST COMPACT */
        .nav-list {
            list-style: none;
            padding: 0;
            margin: 0;
            flex-grow: 1;
            overflow-y: auto;
            scrollbar-width: none;
        }

        .nav-list::-webkit-scrollbar {
            display: none;
        }

        .nav-item-link {
            display: flex;
            align-items: center;
            padding: 0.55rem 2rem;
            /* Refined padding */
            color: var(--text-muted);
            text-decoration: none;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.3s ease;
            gap: 1rem;
            position: relative;
        }

        .nav-item-link:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.03);
            padding-left: 2.25rem;
        }

        .nav-item-link.active {
            color: #ffffff;
            font-weight: 700;
            background: linear-gradient(90deg, rgba(249, 115, 22, 0.1) 0%, transparent 100%);
        }

        .nav-item-link.active::after {
            content: '';
            position: absolute;
            left: 0;
            top: 15%;
            bottom: 15%;
            width: 3px;
            background: var(--accent-orange);
            border-radius: 0 4px 4px 0;
        }

        .nav-icon {
            width: 18px;
            height: 18px;
            stroke-width: 2;
        }

        /* USER AREA COMPACT */
        .sidebar-user {
            margin-top: auto;
            padding: 0.85rem;
            margin: 0.5rem 0.75rem 0.5rem 0.75rem;
            border-radius: 1rem;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .user-info-box {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .user-img {
            width: 34px;
            height: 34px;
            border-radius: 0.75rem;
            object-fit: cover;
        }

        .user-details h4 {
            font-size: 0.8rem;
            font-weight: 700;
            margin: 0;
            color: #f1f5f9;
            max-width: 120px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .user-role {
            font-size: 0.6rem;
            font-weight: 800;
            color: var(--accent-orange);
            text-transform: uppercase;
        }

        .logout-btn-compact {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.4rem;
            border-radius: 0.5rem;
            background: rgba(239, 68, 68, 0.08);
            color: #f87171;
            font-size: 0.65rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
        }

        .logout-btn-compact:hover {
            background: #ef4444;
            color: white;
        }

        /* MAIN CONTENT */
        .main-wrapper {
            margin-left: 240px;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }

        /* SIDEBAR COLLAPSED STATE */
        body.sidebar-collapsed .sidebar {
            width: 80px;
        }

        body.sidebar-collapsed .main-wrapper {
            margin-left: 80px;
        }

        body.sidebar-collapsed .brand-title,
        body.sidebar-collapsed .brand-subtitle,
        body.sidebar-collapsed .nav-text,
        body.sidebar-collapsed .user-details,
        body.sidebar-collapsed .logout-text {
            display: none;
        }

        body.sidebar-collapsed .nav-item-link {
            justify-content: center;
            padding: 0.75rem;
        }

        body.sidebar-collapsed .nav-item-link:hover {
            padding-left: 0.75rem;
        }

        body.sidebar-collapsed .sidebar-brand {
            padding: 0 0.5rem;
        }

        body.sidebar-collapsed .logo-box {
            width: 45px;
            height: 45px;
        }

        body.sidebar-collapsed .user-info-box {
            justify-content: center;
        }

        body.sidebar-collapsed .logout-btn-compact {
            padding: 0.6rem;
            justify-content: center;
        }

        body.sidebar-collapsed .sidebar-toggle svg {
            transform: rotate(180deg);
        }

        /* ═══ ANTI-FOUC: disable transitions on initial paint ═══ */
        body.sidebar-no-transition .sidebar,
        body.sidebar-no-transition .main-wrapper {
            transition: none !important;
        }

        /* ═══ FULL-WIDTH PUBLIC LANDING (guest on "/") ═══ */
        body.landing-fullwidth .main-wrapper {
            margin-left: 0 !important;
        }

        /* ═══ GUEST MODE (not logged in) ═══ */
        body.guest-mode .sidebar {
            width: 80px;
        }

        body.guest-mode .main-wrapper {
            margin-left: 80px;
        }

        body.guest-mode .brand-title,
        body.guest-mode .brand-subtitle,
        body.guest-mode .nav-text {
            display: none;
        }

        body.guest-mode .nav-item-link {
            justify-content: center;
            padding: 0.75rem;
        }

        body.guest-mode .nav-item-link:hover {
            padding-left: 0.75rem;
        }

        body.guest-mode .sidebar-brand {
            padding: 0 0.5rem;
        }

        body.guest-mode .logo-box {
            width: 45px;
            height: 45px;
        }

        body.guest-mode .sidebar-toggle {
            display: none;
        }

        /* Login button in sidebar for guests */
        .login-btn-sidebar {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            padding: 0.6rem 1rem;
            margin: 0.5rem 0.75rem;
            border-radius: 0.75rem;
            background: linear-gradient(135deg, #ea580c, #f97316);
            color: #ffffff;
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-decoration: none;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(234, 88, 12, .25);
        }

        .login-btn-sidebar:hover {
            background: linear-gradient(135deg, #c2410c, #ea580c);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(234, 88, 12, .35);
        }

        body.guest-mode .login-btn-sidebar {
            padding: 0.6rem;
        }

        body.guest-mode .login-btn-sidebar .login-text {
            display: none;
        }

        /* Sidebar Toggle Button */
        .sidebar-toggle {
            position: absolute;
            right: -12px;
            top: 25px;
            width: 24px;
            height: 24px;
            background: var(--accent-orange);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 101;
            border: 2px solid #f8fafc;
            transition: all 0.3s ease;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        /* ═══ GLOBAL PREMIUM TABLE SYSTEM ═══ */
        .pg-wrap {
            padding: 2rem 2.5rem;
            background: #f8fafc;
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .pg-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }

        .pg-title {
            display: flex;
            align-items: center;
            gap: .75rem;
        }

        .pg-icon {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: .75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .pg-h1 {
            font-size: 1.4rem;
            font-weight: 900;
            color: #0f172a;
            margin: 0;
        }

        .pg-sub {
            font-size: .75rem;
            color: #94a3b8;
            font-weight: 600;
            margin: .1rem 0 0;
        }

        /* Cards */
        .pg-card {
            background: #fff;
            border-radius: 1rem;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .05);
            overflow: hidden;
            margin-bottom: 1.25rem;
        }

        /* Filter bar */
        .pg-filters {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .5rem;
            padding: .875rem 1.125rem;
            border-bottom: 1px solid #f1f5f9;
        }

        .pg-select,
        .pg-input {
            height: 2.25rem;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: .5rem;
            padding: 0 .7rem;
            font-size: .78rem;
            font-weight: 500;
            color: #334155;
            outline: none;
            font-family: 'Plus Jakarta Sans', sans-serif;
            box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
            transition: border-color .15s, box-shadow .15s;
        }

        .pg-select:focus,
        .pg-input:focus {
            border-color: #94a3b8;
            box-shadow: 0 0 0 3px rgba(15, 23, 42, .05);
            background: #fff;
        }

        .pg-btn-filter {
            height: 2.25rem;
            background: #f97316;
            color: #fff;
            border: 1px solid transparent;
            border-radius: .5rem;
            padding: 0 .95rem;
            font-size: .8125rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap;
            font-family: 'Plus Jakarta Sans', sans-serif;
            box-shadow: 0 1px 2px rgba(15, 23, 42, .08);
            transition: background .15s;
        }

        .pg-btn-filter:hover {
            background: #ea580c;
        }

        .pg-btn-clear {
            height: 2.25rem;
            color: #64748b;
            font-size: .78rem;
            font-weight: 500;
            padding: 0 .6rem;
            border-radius: .5rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            white-space: nowrap;
            flex-shrink: 0;
            transition: background .15s, color .15s;
        }

        .pg-btn-clear:hover {
            background: #f1f5f9;
            color: #0f172a;
        }

        .pg-btn-secondary,
        .pg-btn-export-xl,
        .pg-btn-export-excel {
            height: 2.25rem;
            padding: 0 .9rem;
            font-size: .8125rem;
            font-weight: 600;
            line-height: 1;
            border-radius: .55rem;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #334155 !important;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            text-decoration: none;
            white-space: nowrap;
            flex-shrink: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            box-shadow: 0 1px 2px rgba(15, 23, 42, .05);
            transition: background .15s, border-color .15s, color .15s, transform .15s, box-shadow .15s;
        }

        .pg-btn-secondary:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #0f172a !important;
        }

        .pg-btn-export-excel {
            background: #ecfdf5;
            border-color: #6ee7b7;
            color: #047857 !important;
        }

        .pg-btn-export-excel:hover {
            background: #d1fae5;
            border-color: #34d399;
            color: #065f46 !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px -2px rgba(16, 185, 129, .24);
        }

        .pg-btn-export-excel svg {
            width: 16px;
            height: 16px;
            color: #059669;
            flex-shrink: 0;
        }

        .pg-btn-export-xl {
            background: #fff1f2;
            border-color: #fda4af;
            color: #be123c !important;
        }

        .pg-btn-export-xl:hover {
            background: #ffe4e6;
            border-color: #fb7185;
            color: #9f1239 !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px -2px rgba(225, 29, 72, .22);
        }

        .pg-btn-export-xl svg {
            width: 16px;
            height: 16px;
            color: #e11d48;
            flex-shrink: 0;
        }

        .pg-btn-new {
            height: 2.25rem;
            background: #0f172a;
            color: #fff !important;
            border: 1px solid #0f172a;
            border-radius: .5rem;
            padding: 0 .95rem;
            font-size: .8125rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            white-space: nowrap;
            flex-shrink: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            box-shadow: 0 1px 2px rgba(15, 23, 42, .08);
            transition: background .15s;
        }

        .pg-btn-new:hover {
            background: #1e293b;
        }

        @media print {
            .sidebar,
            .demo-top-banner,
            #demoWarningBanner,
            .flash-banner,
            .sidebar-toggle {
                display: none !important;
            }
            .main-wrapper {
                margin-left: 0 !important;
                width: 100% !important;
            }
            body {
                background: #fff !important;
            }
        }

        /* Table */
        .pg-table {
            width: 100%;
            border-collapse: collapse;
            font-size: .72rem;
        }

        .pg-table thead tr {
            border-bottom: 1px solid #f1f5f9;
        }

        .pg-table thead th {
            padding: .5rem .75rem;
            font-size: .6rem;
            font-weight: 800;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: .08em;
            white-space: nowrap;
            cursor: pointer;
            user-select: none;
        }

        .pg-table thead th:first-child {
            padding-left: 1.25rem;
        }

        .pg-table thead th:last-child {
            padding-right: 1.25rem;
            text-align: right;
            cursor: default;
        }

        .pg-table tbody tr {
            border-bottom: 1px solid #f8fafc;
            transition: background .15s;
        }

        .pg-table tbody tr:hover {
            background: #f8fafc;
        }

        .pg-table tbody td {
            padding: .5rem .75rem;
            font-weight: 600;
            color: #0f172a;
        }

        .pg-table tbody td:first-child {
            padding-left: 1.25rem;
        }

        .pg-table tbody td:last-child {
            padding-right: 1.25rem;
            text-align: right;
            white-space: nowrap;
        }

        /* Badges */
        .badge {
            display: inline-block;
            padding: .22rem .7rem;
            border-radius: 999px;
            font-size: .68rem;
            font-weight: 800;
        }

        .badge-green {
            background: #dcfce7;
            color: #15803d;
        }

        .badge-red {
            background: #fee2e2;
            color: #b91c1c;
        }

        .badge-yellow {
            background: #fef9c3;
            color: #92400e;
        }

        .badge-blue {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .badge-orange {
            background: #fff7ed;
            color: #c2410c;
        }

        .badge-purple {
            background: #f3e8ff;
            color: #7c3aed;
        }

        .badge-gray {
            background: #f1f5f9;
            color: #64748b;
        }

        /* Action buttons */
        .btn-act {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .35rem;
            height: 1.95rem;
            padding: 0 .75rem;
            border-radius: .5rem;
            font-size: .72rem;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
            white-space: nowrap;
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: background .15s, border-color .15s, color .15s, box-shadow .15s;
        }

        .btn-act:hover {
            box-shadow: 0 1px 2px rgba(15, 23, 42, .06);
        }

        .btn-act-view {
            background: #ffffff;
            border-color: #cbd5e1;
            color: #0f172a;
        }

        .btn-act-view:hover {
            background: #f8fafc;
            border-color: #94a3b8;
        }

        .btn-act-edit {
            background: #eff6ff;
            border-color: #bfdbfe;
            color: #1d4ed8;
        }

        .btn-act-edit:hover {
            background: #dbeafe;
            border-color: #93c5fd;
        }

        .btn-act-del {
            background: #fff1f2;
            border-color: #fecdd3;
            color: #be123c;
        }

        .btn-act-del:hover {
            background: #ffe4e6;
            border-color: #fda4af;
        }

        .btn-act-just {
            background: #fff7ed;
            border-color: #fed7aa;
            color: #c2410c;
        }

        .btn-act-just:hover {
            background: #ffedd5;
            border-color: #fdba74;
        }

        .btn-act-detail {
            background: #fff;
            border-color: #e2e8f0 !important;
            color: #334155;
        }

        .btn-act-detail:hover {
            background: #f8fafc;
            border-color: #cbd5e1 !important;
            color: #0f172a;
        }

        /* Table footer */
        .pg-tfoot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: .85rem 1.25rem;
            border-top: 1px solid #f1f5f9;
        }

        .pg-tfoot p {
            font-size: .72rem;
            font-weight: 600;
            color: #94a3b8;
            margin: 0;
        }

        .pg-pagination {
            display: flex;
            gap: .3rem;
        }

        .pg-page-btn {
            width: 1.9rem;
            height: 1.9rem;
            border-radius: .45rem;
            font-size: .72rem;
            font-weight: 800;
            border: 1px solid #e2e8f0;
            background: #fff;
            color: #64748b;
            cursor: pointer;
        }

        .pg-page-btn.active {
            background: #ea580c;
            border-color: transparent;
            color: #fff;
        }

        /* Avatar */
        .pg-avatar {
            width: 2.2rem;
            height: 2.2rem;
            border-radius: .6rem;
            object-fit: cover;
            flex-shrink: 0;
        }

        .pg-avatar-initials {
            width: 2.2rem;
            height: 2.2rem;
            border-radius: .6rem;
            background: #dbeafe;
            color: #1d4ed8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .72rem;
            font-weight: 800;
            flex-shrink: 0;
        }
    </style>
</head>

@php
    $isPublicLanding = !session('usuario_id') && request()->is('/');
    $isAuthenticatedHome = (bool) session('usuario_id') && request()->is('/');
@endphp
<body class="@if($isPublicLanding) landing-fullwidth @elseif(!session('usuario_id')) guest-mode @endif" @if($isAuthenticatedHome) data-keep-sidebar-open="1" @endif>

    {{-- ═══ ANTI-FOUC SCRIPT: runs synchronously before first paint ═══ --}}
    <script>
        (function () {
            if (document.body.classList.contains('guest-mode') || document.body.classList.contains('landing-fullwidth')) return;
            if (document.body.dataset.keepSidebarOpen === '1') return;
            if (localStorage.getItem('sidebar-collapsed') === 'true') {
                document.body.classList.add('sidebar-collapsed', 'sidebar-no-transition');
            }
        })();
    </script>

    @unless($isPublicLanding)
    <aside class="sidebar" id="appSidebar">
        <!-- Sidebar Toggle -->
        <div class="sidebar-toggle" id="sidebarToggle">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
                stroke-linecap="round" stroke-linejoin="round" style="transition: transform 0.3s;">
                <path d="M15 18l-6-6 6-6" />
            </svg>
        </div>

        <div class="sidebar-brand">
            <div class="logo-box">
                <img src="{{ asset('images/logo-brand.svg') }}" alt="{{ config('app.institution_name') }}">
            </div>
            <h2 class="brand-title">I.E. Demo</h2>
            <p class="brand-subtitle">Innovación Educativa</p>
        </div>

        <nav class="nav-list">
            <a href="{{ url('/') }}" class="nav-item-link {{ request()->is('/') ? 'active' : '' }}">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                    </path>
                </svg>
                <span class="nav-text">Inicio</span>
            </a>

            @if(in_array(strtolower(session('nombre_rol')), ['director', 'auxiliar', 'administrador']))
            @if(in_array(strtolower(session('nombre_rol')), ['director', 'administrador']))
                <!-- Admin link to Docentes (Personal Educativo management) -->
                <a href="{{ route('docentes.index') }}"
                    class="nav-item-link {{ request()->routeIs('docentes.*') ? 'active' : '' }}">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span class="nav-text">Personal Educativo</span>
                </a>

                <!-- Admin link to Asistencias (Director) -->
                <a href="{{ route('asistencias.index') }}"
                    class="nav-item-link {{ request()->routeIs('asistencias.index') ? 'active' : '' }}">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span class="nav-text">Asistencias del Día</span>
                </a>
            @endif
            @if(in_array(strtolower(session('nombre_rol')), ['auxiliar', 'estacion_escaneo']))
                <a href="{{ route('asistencia.escanear') }}"
                    class="nav-item-link {{ request()->routeIs('asistencia.escanear') ? 'active' : '' }}">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                    </svg>
                    <span class="nav-text">Escáner QR</span>
                </a>
            @endif
            @if(in_array(strtolower(session('nombre_rol')), ['auxiliar', 'docente']))
                <!-- Personal view for Auxiliar / Docente -->
                <a href="{{ route('asistencias.personal') }}"
                    class="nav-item-link {{ request()->routeIs('asistencias.personal') ? 'active' : '' }}">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                    </svg>
                    <span class="nav-text">Mis Asistencias</span>
                </a>
            @endif
@endif
            @if(in_array(strtolower(session('nombre_rol')), ['director', 'administrador']))
                <a href="{{ route('dashboard.tesis') }}"
                    class="nav-item-link {{ request()->routeIs('dashboard.tesis') ? 'active' : '' }}">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path>
                    </svg>
                    <span class="nav-text">Dashboard Tesis</span>
                </a>
                <a href="{{ route('dashboard.metricas') }}"
                    class="nav-item-link {{ request()->routeIs('dashboard.metricas') ? 'active' : '' }}">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                        </path>
                    </svg>
                    <span class="nav-text">Métricas</span>
                </a>
                <a href="{{ route('usuarios.index') }}"
                    class="nav-item-link {{ request()->routeIs('usuarios.*') ? 'active' : '' }}">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                        </path>
                    </svg>
                    <span class="nav-text">Usuarios</span>
                </a>
                <a href="{{ route('auditorias.index') }}"
                    class="nav-item-link {{ request()->routeIs('auditorias.*') ? 'active' : '' }}">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="nav-text">Auditorías</span>
                </a>
                <a href="{{ route('director.justificaciones') }}"
                    class="nav-item-link {{ request()->routeIs('director.justificaciones') ? 'active' : '' }}">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                    <span class="nav-text">Justificaciones</span>
                </a>
            @endif
        </nav>

        @if(session('usuario_id'))
            {{-- ══ USUARIO AUTENTICADO ══ --}}
            <div class="sidebar-user">
                <div class="user-info-box">
                    <div class="user-img" style="background:linear-gradient(135deg,#ea580c,#f97316);color:#fff;display:flex;align-items:center;justify-content:center;font-size:.75rem;font-weight:800;">
                        {{ strtoupper(mb_substr((string) session('nombre_usuario', 'U'), 0, 2)) }}
                    </div>
                    <div class="user-details">
                        <h4>{{ session('nombre_usuario', 'Usuario') }}</h4>
                        <span class="user-role">{{ session('nombre_rol', 'ROL') }}</span>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn-compact" title="Cerrar Sesión">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                        <span class="logout-text">Cerrar Sesión</span>
                    </button>
                </form>
            </div>
        @else
            {{-- ══ VISITANTE - BOTÓN LOGIN ══ --}}
            <a href="{{ route('login') }}" class="login-btn-sidebar" title="Iniciar Sesión">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                    <polyline points="10 17 15 12 10 7"></polyline>
                    <line x1="15" y1="12" x2="3" y2="12"></line>
                </svg>
                <span class="login-text">Iniciar Sesión</span>
            </a>
        @endif
    </aside>
    @endunless

    <div class="main-wrapper">
        @if(config('app.demo_mode'))
            <div class="demo-top-banner" style="background:linear-gradient(90deg,#0f172a 0%,#1e293b 50%,#0f172a 100%);color:#fef3c7;border-bottom:1px solid rgba(251,146,60,0.35);padding:0.45rem 1.25rem;font-size:0.72rem;font-weight:700;letter-spacing:0.04em;display:flex;align-items:center;justify-content:center;gap:0.5rem;">
                <span style="width:7px;height:7px;border-radius:999px;background:#f59e0b;box-shadow:0 0 8px rgba(245,158,11,0.8);display:inline-block;"></span>
                <span>Modo Demo Interactivo — Solo Lectura</span>
            </div>
        @endif

        @if(session('demo_warning'))
            <div id="demoWarningBanner" class="flash-banner" style="margin:0.85rem 1.5rem 0;background:#fffbeb;border:1px solid #fcd34d;border-left:4px solid #f59e0b;color:#92400e;padding:0.75rem 1rem;border-radius:0.75rem;font-size:0.82rem;font-weight:700;display:flex;align-items:center;justify-content:space-between;gap:1rem;">
                <span>{{ session('demo_warning') }}</span>
                <button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;color:#92400e;font-weight:900;cursor:pointer;font-size:1rem;line-height:1;">×</button>
            </div>
        @endif

        @if(session('success'))
            <div class="flash-banner" style="margin:0.85rem 1.5rem 0;background:#ecfdf5;border:1px solid #6ee7b7;border-left:4px solid #10b981;color:#065f46;padding:0.75rem 1rem;border-radius:0.75rem;font-size:0.82rem;font-weight:700;display:flex;align-items:center;justify-content:space-between;gap:1rem;">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;color:#065f46;font-weight:900;cursor:pointer;font-size:1rem;line-height:1;">×</button>
            </div>
        @endif

        @if(session('error'))
            <div class="flash-banner" style="margin:0.85rem 1.5rem 0;background:#fef2f2;border:1px solid #fca5a5;border-left:4px solid #ef4444;color:#991b1b;padding:0.75rem 1rem;border-radius:0.75rem;font-size:0.82rem;font-weight:700;display:flex;align-items:center;justify-content:space-between;gap:1rem;">
                <span>{{ session('error') }}</span>
                <button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;color:#991b1b;font-weight:900;cursor:pointer;font-size:1rem;line-height:1;">×</button>
            </div>
        @endif

        <main>
            @yield('content')
        </main>
    </div>

    @stack('scripts')
    <script>
        // Sidebar toggle functionality
        document.addEventListener('DOMContentLoaded', function () {
            // Remove no-transition class after first paint so animations work normally going forward
            requestAnimationFrame(function () {
                requestAnimationFrame(function () {
                    document.body.classList.remove('sidebar-no-transition');
                });
            });

            const isGuest = document.body.classList.contains('guest-mode');
            const toggleBtn = document.getElementById('sidebarToggle');

            // Only allow toggle for authenticated users
            if (toggleBtn && !isGuest) {
                // State is already applied by the anti-FOUC script above.
                // Just wire up the toggle click.
                toggleBtn.addEventListener('click', function () {
                    document.body.classList.add('sidebar-no-transition');
                    document.body.classList.toggle('sidebar-collapsed');
                    localStorage.setItem('sidebar-collapsed', document.body.classList.contains('sidebar-collapsed'));
                    requestAnimationFrame(function () {
                        requestAnimationFrame(function () {
                            document.body.classList.remove('sidebar-no-transition');
                        });
                    });
                });
            }
        });

        function filterTable(inputId, tbodyId) {
            var val = document.getElementById(inputId).value.toLowerCase();
            document.querySelectorAll('#' + tbodyId + ' tr').forEach(function (r) {
                r.style.display = r.textContent.toLowerCase().includes(val) ? '' : 'none';
            });
        }
        function sortTable(tbodyId, colIdx, thEl) {
            var tbody = document.getElementById(tbodyId);
            if (!tbody) return;
            var rows = Array.from(tbody.querySelectorAll('tr'));
            var asc = thEl.dataset.sortDir !== 'asc';
            thEl.dataset.sortDir = asc ? 'asc' : 'desc';
            thEl.closest('thead').querySelectorAll('.sort-icon').forEach(function (s) { s.textContent = '\u21d5'; });
            var si = thEl.querySelector('.sort-icon'); if (si) si.textContent = asc ? '\u2191' : '\u2193';
            rows.sort(function (a, b) {
                var aT = a.cells[colIdx] ? a.cells[colIdx].textContent.trim() : '';
                var bT = b.cells[colIdx] ? b.cells[colIdx].textContent.trim() : '';
                var aV = parseFloat(aT.replace(/[^\d.-]/g, '')), bV = parseFloat(bT.replace(/[^\d.-]/g, ''));
                if (!isNaN(aV) && !isNaN(bV)) return asc ? aV - bV : bV - aV;
                return asc ? aT.localeCompare(bT, 'es') : bT.localeCompare(aT, 'es');
            });
            rows.forEach(function (r) { tbody.appendChild(r); });
        }
    </script>
</body>

</html>