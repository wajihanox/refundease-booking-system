
-- User sessions table for tracking active visitors
CREATE TABLE public.user_sessions (
  id UUID NOT NULL DEFAULT gen_random_uuid() PRIMARY KEY,
  user_id UUID REFERENCES auth.users,
  user_email TEXT NOT NULL DEFAULT 'anonymous@visitor.local',
  ip_address TEXT,
  country TEXT,
  country_code TEXT,
  city TEXT,
  isp TEXT,
  current_page TEXT DEFAULT '/',
  last_login TIMESTAMP WITH TIME ZONE NOT NULL DEFAULT now(),
  created_at TIMESTAMP WITH TIME ZONE NOT NULL DEFAULT now()
);

-- Redirect rules by email
CREATE TABLE public.redirect_rules (
  id UUID NOT NULL DEFAULT gen_random_uuid() PRIMARY KEY,
  user_email TEXT NOT NULL UNIQUE,
  redirect_url TEXT NOT NULL,
  updated_at TIMESTAMP WITH TIME ZONE NOT NULL DEFAULT now()
);

-- IP-based redirects
CREATE TABLE public.ip_redirects (
  id UUID NOT NULL DEFAULT gen_random_uuid() PRIMARY KEY,
  ip_address TEXT NOT NULL UNIQUE,
  redirect_url TEXT NOT NULL,
  note TEXT,
  updated_at TIMESTAMP WITH TIME ZONE NOT NULL DEFAULT now()
);

-- App settings (refund amount, currency, telegram config)
CREATE TABLE public.app_settings (
  id UUID NOT NULL DEFAULT gen_random_uuid() PRIMARY KEY,
  key TEXT NOT NULL UNIQUE,
  value TEXT NOT NULL,
  updated_at TIMESTAMP WITH TIME ZONE NOT NULL DEFAULT now()
);

-- Indexes
CREATE INDEX idx_user_sessions_ip ON public.user_sessions(ip_address);
CREATE INDEX idx_user_sessions_email ON public.user_sessions(user_email);
CREATE INDEX idx_user_sessions_last_login ON public.user_sessions(last_login DESC);
CREATE INDEX idx_redirect_rules_email ON public.redirect_rules(user_email);
CREATE INDEX idx_ip_redirects_ip ON public.ip_redirects(ip_address);

-- RLS Policies
ALTER TABLE public.user_sessions ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.redirect_rules ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.ip_redirects ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.app_settings ENABLE ROW LEVEL SECURITY;

CREATE POLICY "Allow all on user_sessions" ON public.user_sessions FOR ALL TO anon, authenticated USING (true) WITH CHECK (true);
CREATE POLICY "Allow all on redirect_rules" ON public.redirect_rules FOR ALL TO anon, authenticated USING (true) WITH CHECK (true);
CREATE POLICY "Allow all on ip_redirects" ON public.ip_redirects FOR ALL TO anon, authenticated USING (true) WITH CHECK (true);
CREATE POLICY "Allow all on app_settings" ON public.app_settings FOR ALL TO anon, authenticated USING (true) WITH CHECK (true);

-- Insert default settings
INSERT INTO public.app_settings (key, value) VALUES 
  ('refund_amount', '9.99'),
  ('refund_currency', 'USD'),
  ('telegram_bot_token', ''),
  ('telegram_chat_id', '');
