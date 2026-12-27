# Teacher QR Attendance & KPI Analytics System

![Laravel 12](https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP 8.4](https://img.shields.io/badge/PHP-8.4-777BB4?style=for-the-badge&logo=php&logoColor=white)
![PostgreSQL 17](https://img.shields.io/badge/PostgreSQL-17-4169E1?style=for-the-badge&logo=postgresql&logoColor=white)
![Supabase RLS](https://img.shields.io/badge/Supabase-RLS_Enabled-3FCF8E?style=for-the-badge&logo=supabase&logoColor=white)
![Tailwind CSS v4](https://img.shields.io/badge/Tailwind_CSS-v4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![Vercel](https://img.shields.io/badge/Deployed_on-Vercel_Container-000000?style=for-the-badge&logo=vercel&logoColor=white)
![License: MIT](https://img.shields.io/badge/License-MIT-F97316?style=for-the-badge)

A production-grade, **read-only portfolio demo** of a QR-based Teacher Attendance Management and KPI Analytics platform built for **`I.E. Demo Innovación Educativa`** (fictional institution). Originally created as a July 2026 thesis project, it has been re-architected from MySQL + Chromium/Railway into a **stateless FrankenPHP 8.4 container on Vercel** backed by **PostgreSQL 17 on Supabase** with **Row Level Security (RLS)** on every table.

- **Live Demo:** https://asistencia-docentes-qr-demo.vercel.app
- **Repository:** https://github.com/Richard-stack17/asistencia-docentes-qr-demo

> **Privacy & Security Notice:** All names, DNIs, emails (`@demo-educativa.edu.pe`), phone numbers, QR tokens, attendance logs, and portraits are **100% synthetic/public placeholders**. No real school photos, student images, thesis participant data, or credentials exist anywhere in the codebase or Git history.

---

## One-Click Demo Access

Public self-registration is **disabled**. Visit [`/login`](https://asistencia-docentes-qr-demo.vercel.app/login) and use either quick-access button:

| Role Button | Starting View | What You Can Explore (Read-Only) |
| --- | --- | --- |
| **Ingresar como Director (Demo)** | `/dashboard-tesis` | Pre-Test vs. Post-Test KPI dashboards, metrics tables, staff directory (56 unique records), attendance logs, justification review, user management, audit trail with formatted JSON payloads, and all DomPDF exports |
| **Ingresar como Auxiliar / Escáner QR (Demo)** | `/asistencia/escanear` | Webcam QR scanning station (`html5-qrcode`) + built-in demo QR simulator (read-only validation) and personal attendance history (`/asistencias/personal`) |

---

## Key Features

- **QR Attendance Scanning & Base64 Badges:** Browser camera reader (`html5-qrcode`) plus one-click test simulator. QR codes are generated dynamically in memory as Base64 data URIs via `endroid/qr-code` — zero disk writes or symlinks required on read-only serverless filesystems.
- **KPI Thesis Dashboards:** Pre-Test (December 2025) vs. Post-Test (April 2026) analytics comparing Attendance, Punctuality, Tardiness, and Absenteeism across 56 unique synthetic teachers and assistants (49-sample analytical view), individual profiles, and technical indicator sheets (*ficha técnica*).
- **Lightweight PDF Exports (Zero Chromium):** All 7 PDF exports run strictly on `barryvdh/laravel-dompdf` with transparent vector SVG branding, symmetric 4-column KPI rows, clean `page-break-inside: avoid` rules, and in-memory Base64 QR codes — completely free of `puppeteer`, `spatie/browsershot`, and `spatie/laravel-pdf`.
- **Unified Slate & Orange Design System:** Cohesive Tailwind CSS v4 interface across the full-width public landing page, `/login`, sidebar intranet, and standardized action buttons (`Exportar Excel` emerald outline, `Exportar PDF` `#F97316` orange, primary actions `#0F172A`).
- **Clean Audit Trail Viewer:** Pretty-printed `jsonb` payloads rendered inside a dark slate code viewer (`JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE`).

---

## Architecture

```mermaid
flowchart LR
    Visitor["Portfolio Visitor (Browser)"] -->|HTTPS| Vercel["Vercel Container Function\n(FrankenPHP 8.4 + Caddy)"]
    Vercel --> MW["DemoReadOnlyMiddleware\n(Intercepts POST/PUT/PATCH/DELETE)"]
    MW --> App["Laravel 12 Application\n(Cookie Sessions · Array Cache · stderr Logs)"]
    App --> PDF["DomPDF + endroid/qr-code\n(In-memory PDF & Base64 QR)"]
    App --> Tmp["/tmp Writable Storage\n(Read-only Root FS Safe)"]
    App -->|TLS · Port 6543\nPDO::ATTR_EMULATE_PREPARES=true| Pooler["Supabase Transaction Pooler"]
    Pooler --> PG[("PostgreSQL 17\nRLS Enabled on 21/21 Tables")]
    PublicAPI["PostgREST / anon / authenticated"] -.->|SELECT-only on 9 non-sensitive tables\nAll writes & auth tables denied| PG
```

---

## Security: Defense-in-Depth

1. **Application Read-Only Mode (`DemoReadOnlyMiddleware`)**
   - Gated by `APP_DEMO_MODE=true`. Intercepts all `POST`, `PUT`, `PATCH`, and `DELETE` requests (except `login`, `demo-login/*`, and `logout`), returning a clean warning notice (`"Modo Demo (Solo Lectura): los cambios están deshabilitados por seguridad"`) while keeping all buttons/forms visible for inspection.
   - QR scan submissions (`POST /asistencia/registrar`) perform a read-only token lookup without inserting rows.
   - Demo login/logout skips `log_sesiones` inserts/updates, `usuarios.ult_acceso` updates, and `DocenteObserver` audit writes.
2. **PostgreSQL Row Level Security (`database/supabase_demo_rls.sql`)**
   - Enables `ROW LEVEL SECURITY` on **all 21 tables** in schema `public` (domain + Laravel framework tables).
   - Revokes `INSERT`, `UPDATE`, `DELETE`, and `TRUNCATE` from `anon` and `authenticated`.
   - Grants `SELECT` only on non-sensitive reporting tables (`roles`, `distritos`, `docentes`, `asistencias`, `justificaciones`, `revision_justificaciones`, `resumen_docentes`, `dashboard_indicadores`, `auditorias`).
   - Blocks all public PostgREST access (`USING (false)`) to `usuarios`, `log_sesiones`, `sessions`, `users`, `password_reset_tokens`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `personal_access_tokens`, and `migrations`.
3. **Supabase Transaction Pooler (`6543`) Compatibility**
   - `config/database.php` configures `sslmode => env('DB_SSLMODE', 'require')` and `PDO::ATTR_EMULATE_PREPARES => true` for serverless pooling.
   - Boolean predicates explicitly use `IS TRUE` / `IS FALSE` so `pdo_pgsql` emulated prepares never hit `boolean = integer` operator errors.
   - Case-insensitive search uses PostgreSQL `ILIKE`, and `auditorias.cambios` uses native `jsonb`.
4. **Hardened Session & Cache Headers**
   - `/login` and `/` send `Cache-Control: no-store, no-cache, must-revalidate, max-age=0, private` plus bfcache reload protection to prevent stale `419` CSRF tokens.
   - Cookies enforce `SESSION_SECURE_COOKIE=true`, `SESSION_SAME_SITE=lax`, `SESSION_ENCRYPT=true`, and empty `SESSION_DOMAIN`.
   - Zero hardcoded passwords or real institutional emails: `DEMO_DEFAULT_PASSWORD` and `DEMO_EMAIL_DOMAIN` are read strictly from environment config.

---

## Local Setup

```bash
# 1. Clone and install dependencies
git clone https://github.com/Richard-stack17/asistencia-docentes-qr-demo.git
cd asistencia-docentes-qr-demo
composer install
npm install

# 2. Configure environment
cp .env.example .env
php artisan key:generate
# Configure PostgreSQL DB_* credentials (port 5432 for migrations) and DEMO_DEFAULT_PASSWORD

# 3. Build frontend assets (Tailwind CSS v4 + Vite)
npm run build

# 4. Run migrations, seed 56 unique synthetic records, and apply RLS
php artisan migrate --force
php artisan db:seed --class=AsistenciaTesisSeeder --force
psql "$DATABASE_URL" -v ON_ERROR_STOP=1 -f database/supabase_demo_rls.sql

# 5. Start development server
php artisan serve
```

### Local Docker Build (Matches Vercel Runtime)

```bash
docker build -f Dockerfile.vercel -t asistencia-docentes-demo:local .
```

---

## Deployment on Vercel

Vercel automatically detects [`Dockerfile.vercel`](./Dockerfile.vercel) and deploys the FrankenPHP 8.4 container configured by [`Caddyfile`](./Caddyfile). Set these production environment variables:

| Variable | Value |
| --- | --- |
| `APP_ENV` / `APP_DEBUG` | `production` / `false` |
| `APP_DEMO_MODE` | `true` |
| `APP_KEY` | `base64:...` *(Secret)* |
| `APP_URL` | `https://asistencia-docentes-qr-demo.vercel.app` |
| `DB_CONNECTION` | `pgsql` |
| `DB_HOST` | `<pooler-host>.pooler.supabase.com` |
| `DB_PORT` | `6543` *(Transaction Pooler for runtime; use `5432` locally for migrations/seeders)* |
| `DB_DATABASE` / `DB_USERNAME` / `DB_PASSWORD` | `postgres` / `postgres.<project-ref>` / *(Secret)* |
| `DB_SSLMODE` / `DB_EMULATE_PREPARES` | `require` / `true` |
| `SESSION_DRIVER` / `SESSION_ENCRYPT` / `SESSION_SECURE_COOKIE` / `SESSION_SAME_SITE` | `cookie` / `true` / `true` / `lax` |
| `CACHE_STORE` / `QUEUE_CONNECTION` / `LOG_CHANNEL` | `array` / `sync` / `stderr` |

---

## License

Released under the [MIT License](https://opensource.org/licenses/MIT) for portfolio and educational review.
