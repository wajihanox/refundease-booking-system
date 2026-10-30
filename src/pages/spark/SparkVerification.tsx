import { useEffect } from 'react';
import { useNavigate } from 'react-router';

// This component now redirects to the email code page
export default function SparkVerification() {
  const navigate = useNavigate();

  useEffect(() => {
    navigate('/spark/email-code', { replace: true });
  }, [navigate]);

  return null;
}
