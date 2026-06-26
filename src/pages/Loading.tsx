import { useEffect, useState } from 'react';
import { useLanguage } from '@/hooks/useLanguage';
import { Logo } from '@/components/Logo';
import { Loader2 } from 'lucide-react';

export default function Loading() {
  const { t } = useLanguage();
  const [dots, setDots] = useState('');
  const [message, setMessage] = useState('');

  // Animate dots
  useEffect(() => {
    const interval = setInterval(() => {
      setDots((prev) => prev.length >= 3 ? '' : prev + '.');
    }, 500);
    return () => clearInterval(interval);
  }, []);

  // Cycle through messages
  useEffect(() => {
    const messages = [
      t.processing,
      t.pleaseWait,
      t.loading
    ];
    setMessage(messages[0]);
    let index = 0;
    const interval = setInterval(() => {
      index = (index + 1) % messages.length;
      setMessage(messages[index]);
    }, 3000);
    return () => clearInterval(interval);
  }, [t]);

  return (
    <div data-ev-id="ev_f3d1aad7fd" className="min-h-screen bg-muted flex flex-col">
      {/* Blue Header */}
      <div data-ev-id="ev_d7c63305ad" className="bg-primary py-6 px-4">
        <div data-ev-id="ev_b79566c3e6" className="max-w-md mx-auto">
          <Logo />
        </div>
      </div>

      {/* Main Content */}
      <div data-ev-id="ev_ddd3f6f6cf" className="flex-1 flex items-center justify-center px-4 py-8">
        <div data-ev-id="ev_062b2b3b0d" className="w-full max-w-md">
          {/* Card */}
          <div data-ev-id="ev_e4c67020b7"
          className="bg-surface rounded-lg p-8 text-center"
          style={{ boxShadow: '0 2px 8px rgba(0,0,0,0.1)' }}>

            {/* Spinner */}
            <div data-ev-id="ev_31fde928ad" className="flex justify-center mb-6">
              <div data-ev-id="ev_41372e6e26" className="relative">
                <div data-ev-id="ev_9969f470a5" className="w-20 h-20 rounded-full border-4 border-muted" />
                <div data-ev-id="ev_6d5c334233" className="absolute inset-0 w-20 h-20 rounded-full border-4 border-primary border-t-transparent animate-spin" />
                <div data-ev-id="ev_af6ce364da" className="absolute inset-0 flex items-center justify-center">
                  <Loader2 className="w-8 h-8 text-primary animate-spin" />
                </div>
              </div>
            </div>

            {/* Message */}
            <h1 data-ev-id="ev_a74c156f55" className="text-xl font-bold text-ink mb-2">
              {message}{dots}
            </h1>
            <p data-ev-id="ev_75da8dff1e" className="text-ink-muted text-sm">
              {t.doNotClosePage}
            </p>

            {/* Progress Bar */}
            <div data-ev-id="ev_06ce88008a" className="mt-6">
              <div data-ev-id="ev_42e921d9f5" className="h-2 bg-muted rounded-full overflow-hidden">
                <div data-ev-id="ev_a1f2779268"
                className="h-full bg-primary rounded-full animate-pulse"
                style={{
                  width: '60%',
                  animation: 'loading-progress 2s ease-in-out infinite'
                }} />

              </div>
            </div>

            {/* Security Notice */}
            <div data-ev-id="ev_bef20fbd01" className="mt-6 pt-6 border-t border-line">
              <p data-ev-id="ev_73c345537b" className="text-xs text-ink-subtle flex items-center justify-center gap-2">
                <span data-ev-id="ev_9ec961c75d" className="w-4 h-4 bg-green-500 rounded-full flex items-center justify-center">
                  <svg data-ev-id="ev_07b386e0fd" className="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path data-ev-id="ev_1d2a3c4134" strokeLinecap="round" strokeLinejoin="round" strokeWidth={3} d="M5 13l4 4L19 7" />
                  </svg>
                </span>
                {t.secureConnectionEstablished}
              </p>
            </div>
          </div>
        </div>
      </div>

      <style data-ev-id="ev_ee3e8083af">{`
        @keyframes loading-progress {
          0% { width: 20%; margin-left: 0; }
          50% { width: 60%; margin-left: 20%; }
          100% { width: 20%; margin-left: 80%; }
        }
      `}</style>
    </div>);

}