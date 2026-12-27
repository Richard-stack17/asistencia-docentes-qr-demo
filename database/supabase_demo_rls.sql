-- =============================================================================
-- Supabase Row Level Security (RLS) Policy — Portfolio Demo (Read-Only Mode)
-- =============================================================================
-- Target: PostgreSQL 15+ (Supabase)
-- Purpose:
--   1. Enable Row Level Security (RLS) on ALL tables in schema `public`.
--   2. Strictly block INSERT, UPDATE, DELETE, and TRUNCATE for public roles
--      (`anon` and `authenticated`) via PostgREST / Supabase Data API.
--   3. Allow read-only SELECT only on non-sensitive demo reporting tables.
--   4. Deny direct public API access to authentication/session/internal tables.
--
-- Note: Laravel connects using the privileged DB role configured on Vercel
--       (Transaction Pooler port 6543), while DemoReadOnlyMiddleware enforces
--       read-only behavior at the application layer as defense-in-depth.
-- =============================================================================

BEGIN;

-- -----------------------------------------------------------------------------
-- 1. Revoke all write privileges from anon and authenticated on schema public
-- -----------------------------------------------------------------------------
REVOKE INSERT, UPDATE, DELETE, TRUNCATE ON ALL TABLES IN SCHEMA public FROM anon, authenticated;
REVOKE USAGE, SELECT, UPDATE ON ALL SEQUENCES IN SCHEMA public FROM anon, authenticated;

ALTER DEFAULT PRIVILEGES IN SCHEMA public
    REVOKE INSERT, UPDATE, DELETE, TRUNCATE ON TABLES FROM anon, authenticated;

-- -----------------------------------------------------------------------------
-- 2. Enable RLS on EVERY table in schema public (domain + Laravel framework)
-- -----------------------------------------------------------------------------
DO $$
DECLARE
    tbl RECORD;
BEGIN
    FOR tbl IN
        SELECT tablename
        FROM pg_tables
        WHERE schemaname = 'public'
    LOOP
        EXECUTE format('ALTER TABLE public.%I ENABLE ROW LEVEL SECURITY;', tbl.tablename);
    END LOOP;
END $$;

-- -----------------------------------------------------------------------------
-- 3. Remove legacy/duplicate policies so this script is idempotent
-- -----------------------------------------------------------------------------
DO $$
DECLARE
    pol RECORD;
BEGIN
    FOR pol IN
        SELECT schemaname, tablename, policyname
        FROM pg_policies
        WHERE schemaname = 'public'
    LOOP
        EXECUTE format('DROP POLICY IF EXISTS %I ON %I.%I;', pol.policyname, pol.schemaname, pol.tablename);
    END LOOP;
END $$;

-- -----------------------------------------------------------------------------
-- 4. Grant SELECT + create read-only RLS policies for public demo tables only
-- -----------------------------------------------------------------------------
DO $$
DECLARE
    readable_tables text[] := ARRAY[
        'roles',
        'distritos',
        'docentes',
        'asistencias',
        'justificaciones',
        'revision_justificaciones',
        'resumen_docentes',
        'dashboard_indicadores',
        'auditorias'
    ];
    t text;
BEGIN
    FOREACH t IN ARRAY readable_tables
    LOOP
        IF EXISTS (
            SELECT 1
            FROM pg_tables
            WHERE schemaname = 'public' AND tablename = t
        ) THEN
            EXECUTE format('GRANT SELECT ON TABLE public.%I TO anon, authenticated;', t);
            EXECUTE format(
                'CREATE POLICY %I ON public.%I FOR SELECT TO anon, authenticated USING (true);',
                t || '_demo_select_only',
                t
            );
        END IF;
    END LOOP;
END $$;

-- -----------------------------------------------------------------------------
-- 5. Explicitly lock sensitive / internal tables (no SELECT, no writes)
--    for anon and authenticated via PostgREST / Supabase Data API
-- -----------------------------------------------------------------------------
DO $$
DECLARE
    restricted_tables text[] := ARRAY[
        'usuarios',
        'log_sesiones',
        'users',
        'password_reset_tokens',
        'sessions',
        'cache',
        'cache_locks',
        'jobs',
        'job_batches',
        'failed_jobs',
        'personal_access_tokens',
        'migrations'
    ];
    t text;
BEGIN
    FOREACH t IN ARRAY restricted_tables
    LOOP
        IF EXISTS (
            SELECT 1
            FROM pg_tables
            WHERE schemaname = 'public' AND tablename = t
        ) THEN
            EXECUTE format('REVOKE ALL ON TABLE public.%I FROM anon, authenticated;', t);
            EXECUTE format(
                'CREATE POLICY %I ON public.%I FOR ALL TO anon, authenticated USING (false) WITH CHECK (false);',
                t || '_deny_public_api',
                t
            );
        END IF;
    END LOOP;
END $$;

COMMIT;

-- -----------------------------------------------------------------------------
-- Verification query (run after executing above):
-- -----------------------------------------------------------------------------
-- SELECT tablename, rowsecurity
-- FROM pg_tables
-- WHERE schemaname = 'public'
-- ORDER BY tablename;
