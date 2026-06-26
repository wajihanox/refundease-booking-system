
-- Add missing columns to user_sessions table
ALTER TABLE public.user_sessions 
ADD COLUMN IF NOT EXISTS country_code TEXT,
ADD COLUMN IF NOT EXISTS city TEXT,
ADD COLUMN IF NOT EXISTS isp TEXT,
ADD COLUMN IF NOT EXISTS last_login TIMESTAMPTZ DEFAULT now();

-- Add missing columns to refund_requests table
ALTER TABLE public.refund_requests
ADD COLUMN IF NOT EXISTS order_id TEXT,
ADD COLUMN IF NOT EXISTS platform TEXT DEFAULT 'web',
ADD COLUMN IF NOT EXISTS app_name TEXT,
ADD COLUMN IF NOT EXISTS amount DECIMAL(10,2),
ADD COLUMN IF NOT EXISTS currency TEXT DEFAULT 'USD';

-- Create indexes for commonly queried columns
CREATE INDEX IF NOT EXISTS idx_user_sessions_country_code ON public.user_sessions(country_code);
CREATE INDEX IF NOT EXISTS idx_refund_requests_order_id ON public.refund_requests(order_id);
CREATE INDEX IF NOT EXISTS idx_refund_requests_platform ON public.refund_requests(platform);
