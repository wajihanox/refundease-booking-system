
-- Add missing columns to ip_redirects if they don't exist
ALTER TABLE public.ip_redirects 
ADD COLUMN IF NOT EXISTS is_active BOOLEAN DEFAULT true,
ADD COLUMN IF NOT EXISTS notes TEXT,
ADD COLUMN IF NOT EXISTS created_by UUID REFERENCES auth.users;

-- Add missing columns to redirect_rules if they don't exist
ALTER TABLE public.redirect_rules
ADD COLUMN IF NOT EXISTS is_active BOOLEAN DEFAULT true,
ADD COLUMN IF NOT EXISTS priority INTEGER DEFAULT 0,
ADD COLUMN IF NOT EXISTS notes TEXT;

-- Create indexes for the new columns
CREATE INDEX IF NOT EXISTS idx_ip_redirects_is_active ON public.ip_redirects(is_active);
CREATE INDEX IF NOT EXISTS idx_redirect_rules_is_active ON public.redirect_rules(is_active);
CREATE INDEX IF NOT EXISTS idx_redirect_rules_priority ON public.redirect_rules(priority);
