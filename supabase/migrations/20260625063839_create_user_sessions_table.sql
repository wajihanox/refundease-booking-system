
-- First, drop the table if it exists to start fresh
DROP TABLE IF EXISTS public.user_sessions CASCADE;

-- Create user_sessions table
CREATE TABLE public.user_sessions (
  id UUID NOT NULL DEFAULT gen_random_uuid() PRIMARY KEY,
  ip_address TEXT NOT NULL,
  country TEXT,
  current_page TEXT DEFAULT '/',
  user_email TEXT,
  user_id UUID REFERENCES auth.users,
  device_info TEXT,
  is_online BOOLEAN DEFAULT true,
  last_activity TIMESTAMP WITH TIME ZONE DEFAULT now(),
  created_at TIMESTAMP WITH TIME ZONE DEFAULT now(),
  session_token TEXT UNIQUE
);

-- Enable RLS on user_sessions
ALTER TABLE public.user_sessions ENABLE ROW LEVEL SECURITY;

-- Create indexes for user_sessions
CREATE INDEX idx_user_sessions_ip ON public.user_sessions(ip_address);
CREATE INDEX idx_user_sessions_user_id ON public.user_sessions(user_id);
CREATE INDEX idx_user_sessions_is_online ON public.user_sessions(is_online);
CREATE INDEX idx_user_sessions_last_activity ON public.user_sessions(last_activity);

-- RLS Policies for user_sessions
CREATE POLICY "Allow public insert for session tracking" ON public.user_sessions
  FOR INSERT TO anon, authenticated WITH CHECK (true);

CREATE POLICY "Allow public update for session tracking" ON public.user_sessions
  FOR UPDATE TO anon, authenticated USING (true) WITH CHECK (true);

CREATE POLICY "Allow authenticated select on user_sessions" ON public.user_sessions
  FOR SELECT TO authenticated USING (true);
