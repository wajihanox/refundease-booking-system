
-- Drop existing tables and recreate with new schema
DROP TABLE IF EXISTS public.user_sessions CASCADE;
DROP TABLE IF EXISTS public.redirect_rules CASCADE;
DROP TABLE IF EXISTS public.ip_redirects CASCADE;
DROP TABLE IF EXISTS public.app_settings CASCADE;
