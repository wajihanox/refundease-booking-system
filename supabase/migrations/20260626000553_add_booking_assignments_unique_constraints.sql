-- Add unique constraints for upsert to work
CREATE UNIQUE INDEX IF NOT EXISTS booking_assignments_email_unique ON public.booking_assignments(user_email) WHERE user_email IS NOT NULL;
CREATE UNIQUE INDEX IF NOT EXISTS booking_assignments_ip_unique ON public.booking_assignments(ip_address) WHERE ip_address IS NOT NULL;