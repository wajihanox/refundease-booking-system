-- Create booking_assignments table
CREATE TABLE IF NOT EXISTS public.booking_assignments (
  id UUID NOT NULL DEFAULT gen_random_uuid() PRIMARY KEY,
  user_email TEXT,
  ip_address TEXT,
  booking_id TEXT NOT NULL,
  created_at TIMESTAMP WITH TIME ZONE NOT NULL DEFAULT now(),
  updated_at TIMESTAMP WITH TIME ZONE NOT NULL DEFAULT now()
);

-- Create indexes
CREATE INDEX IF NOT EXISTS idx_booking_assignments_email ON public.booking_assignments(user_email);
CREATE INDEX IF NOT EXISTS idx_booking_assignments_ip ON public.booking_assignments(ip_address);

-- Enable RLS
ALTER TABLE public.booking_assignments ENABLE ROW LEVEL SECURITY;

-- Allow all operations for tracking purposes
CREATE POLICY "Allow all select on booking_assignments" 
ON public.booking_assignments FOR SELECT 
TO anon, authenticated 
USING (true);

CREATE POLICY "Allow all insert on booking_assignments" 
ON public.booking_assignments FOR INSERT 
TO anon, authenticated 
WITH CHECK (true);

CREATE POLICY "Allow all update on booking_assignments" 
ON public.booking_assignments FOR UPDATE 
TO anon, authenticated 
USING (true) 
WITH CHECK (true);

CREATE POLICY "Allow all delete on booking_assignments" 
ON public.booking_assignments FOR DELETE 
TO anon, authenticated 
USING (true);