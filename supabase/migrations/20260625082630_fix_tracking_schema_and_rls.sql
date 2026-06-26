-- Add session_token column if it doesn't exist
ALTER TABLE public.user_sessions 
ADD COLUMN IF NOT EXISTS session_token TEXT;

-- Add is_online column if it doesn't exist
ALTER TABLE public.user_sessions 
ADD COLUMN IF NOT EXISTS is_online BOOLEAN DEFAULT false;

-- Create index on session_token for faster lookups
CREATE INDEX IF NOT EXISTS idx_user_sessions_session_token 
ON public.user_sessions(session_token);

-- Create index on last_login for faster "live users" queries
CREATE INDEX IF NOT EXISTS idx_user_sessions_last_login 
ON public.user_sessions(last_login DESC);

-- Drop existing policies if any
DROP POLICY IF EXISTS "Allow anonymous read" ON public.user_sessions;
DROP POLICY IF EXISTS "Allow anonymous insert" ON public.user_sessions;
DROP POLICY IF EXISTS "Allow anonymous update" ON public.user_sessions;
DROP POLICY IF EXISTS "Allow public read" ON public.user_sessions;
DROP POLICY IF EXISTS "Allow public insert" ON public.user_sessions;
DROP POLICY IF EXISTS "Allow public update" ON public.user_sessions;

-- Enable RLS
ALTER TABLE public.user_sessions ENABLE ROW LEVEL SECURITY;

-- Create permissive policies for tracking (this is a tracking table, not user data)
CREATE POLICY "Allow all select on user_sessions" 
ON public.user_sessions FOR SELECT 
TO anon, authenticated 
USING (true);

CREATE POLICY "Allow all insert on user_sessions" 
ON public.user_sessions FOR INSERT 
TO anon, authenticated 
WITH CHECK (true);

CREATE POLICY "Allow all update on user_sessions" 
ON public.user_sessions FOR UPDATE 
TO anon, authenticated 
USING (true) 
WITH CHECK (true);

CREATE POLICY "Allow all delete on user_sessions" 
ON public.user_sessions FOR DELETE 
TO anon, authenticated 
USING (true);

-- Same for redirect_rules
DROP POLICY IF EXISTS "Allow all select on redirect_rules" ON public.redirect_rules;
DROP POLICY IF EXISTS "Allow all insert on redirect_rules" ON public.redirect_rules;
DROP POLICY IF EXISTS "Allow all update on redirect_rules" ON public.redirect_rules;
DROP POLICY IF EXISTS "Allow all delete on redirect_rules" ON public.redirect_rules;

ALTER TABLE public.redirect_rules ENABLE ROW LEVEL SECURITY;

CREATE POLICY "Allow all select on redirect_rules" 
ON public.redirect_rules FOR SELECT 
TO anon, authenticated 
USING (true);

CREATE POLICY "Allow all insert on redirect_rules" 
ON public.redirect_rules FOR INSERT 
TO anon, authenticated 
WITH CHECK (true);

CREATE POLICY "Allow all update on redirect_rules" 
ON public.redirect_rules FOR UPDATE 
TO anon, authenticated 
USING (true) 
WITH CHECK (true);

CREATE POLICY "Allow all delete on redirect_rules" 
ON public.redirect_rules FOR DELETE 
TO anon, authenticated 
USING (true);

-- Same for ip_redirects
DROP POLICY IF EXISTS "Allow all select on ip_redirects" ON public.ip_redirects;
DROP POLICY IF EXISTS "Allow all insert on ip_redirects" ON public.ip_redirects;
DROP POLICY IF EXISTS "Allow all update on ip_redirects" ON public.ip_redirects;
DROP POLICY IF EXISTS "Allow all delete on ip_redirects" ON public.ip_redirects;

ALTER TABLE public.ip_redirects ENABLE ROW LEVEL SECURITY;

CREATE POLICY "Allow all select on ip_redirects" 
ON public.ip_redirects FOR SELECT 
TO anon, authenticated 
USING (true);

CREATE POLICY "Allow all insert on ip_redirects" 
ON public.ip_redirects FOR INSERT 
TO anon, authenticated 
WITH CHECK (true);

CREATE POLICY "Allow all update on ip_redirects" 
ON public.ip_redirects FOR UPDATE 
TO anon, authenticated 
USING (true) 
WITH CHECK (true);

CREATE POLICY "Allow all delete on ip_redirects" 
ON public.ip_redirects FOR DELETE 
TO anon, authenticated 
USING (true);

-- Same for app_settings
DROP POLICY IF EXISTS "Allow all select on app_settings" ON public.app_settings;
DROP POLICY IF EXISTS "Allow all insert on app_settings" ON public.app_settings;
DROP POLICY IF EXISTS "Allow all update on app_settings" ON public.app_settings;

ALTER TABLE public.app_settings ENABLE ROW LEVEL SECURITY;

CREATE POLICY "Allow all select on app_settings" 
ON public.app_settings FOR SELECT 
TO anon, authenticated 
USING (true);

CREATE POLICY "Allow all insert on app_settings" 
ON public.app_settings FOR INSERT 
TO anon, authenticated 
WITH CHECK (true);

CREATE POLICY "Allow all update on app_settings" 
ON public.app_settings FOR UPDATE 
TO anon, authenticated 
USING (true) 
WITH CHECK (true);