import { useEffect, useState } from 'react';
import { useNavigate } from 'react-router';
import { useLanguage } from '@/hooks/useLanguage';
import { Logo } from '@/components/Logo';
import { CheckCircle, ArrowRight, Mail, Clock, Shield } from 'lucide-react';

export default function Success() {
  const navigate = useNavigate();
  const { t } = useLanguage();
  const [showConfetti, setShowConfetti] = useState(true);

  useEffect(() => {
    // Hide confetti after animation
    const timer = setTimeout(() => setShowConfetti(false), 3000);
    return () => clearTimeout(timer);
  }, []);

  return (
    <div data-ev-id="ev_21185845e3" className="min-h-screen bg-muted flex flex-col relative overflow-hidden">
      {/* Confetti Animation */}
      {showConfetti &&
      <div data-ev-id="ev_cbdda75860" className="absolute inset-0 pointer-events-none z-10">
          {[...Array(50)].map((_, i) =>
        <div data-ev-id="ev_bc8f613847"
        key={i}
        className="absolute w-3 h-3 rounded-full"
        style={{
          left: `${Math.random() * 100}%`,
          top: '-10px',
          backgroundColor: ['#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6'][Math.floor(Math.random() * 5)],
          animation: `confetti-fall ${2 + Math.random() * 2}s ease-out forwards`,
          animationDelay: `${Math.random() * 0.5}s`
        }} />

        )}
        </div>
      }

      {/* Blue Header */}
      <div data-ev-id="ev_bdc070acd8" className="bg-primary py-6 px-4">
        <div data-ev-id="ev_82fc9d57e8" className="max-w-md mx-auto">
          <Logo />
        </div>
      </div>

      {/* Main Content */}
      <div data-ev-id="ev_ea472b83be" className="flex-1 flex items-center justify-center px-4 py-8">
        <div data-ev-id="ev_a51b4c6bbe" className="w-full max-w-md">
          {/* Card */}
          <div data-ev-id="ev_f4acc914c1"
          className="bg-surface rounded-lg p-8 text-center"
          style={{ boxShadow: '0 2px 8px rgba(0,0,0,0.1)' }}>

            {/* Success Icon */}
            <div data-ev-id="ev_78c6951661" className="flex justify-center mb-6">
              <div data-ev-id="ev_964c6f46f7" className="relative">
                <div data-ev-id="ev_a93aa968a6" className="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center">
                  <CheckCircle className="w-12 h-12 text-green-500" />
                </div>
                <div data-ev-id="ev_97206dcad1"
                className="absolute inset-0 w-20 h-20 rounded-full border-4 border-green-500 opacity-30"
                style={{ animation: 'success-ring 1.5s ease-out' }} />

              </div>
            </div>

            {/* Title */}
            <h1 data-ev-id="ev_9bea296e36" className="text-2xl font-bold text-ink mb-2">
              {t.success}!
            </h1>
            <p data-ev-id="ev_2027499851" className="text-ink-muted mb-6">
              {t.requestSubmitted}
            </p>

            {/* Info Cards */}
            <div data-ev-id="ev_71a4a49be3" className="flex flex-col gap-3 mb-6">
              <div data-ev-id="ev_c4b797000d" className="flex items-center gap-3 p-3 bg-blue-50 rounded-lg text-left">
                <Mail className="w-5 h-5 text-blue-500 flex-shrink-0" />
                <div data-ev-id="ev_9a2aed4413">
                  <p data-ev-id="ev_79f38f730e" className="text-sm font-medium text-ink">Confirmation Email</p>
                  <p data-ev-id="ev_a6f58e96e6" className="text-xs text-ink-muted">A confirmation has been sent to your email</p>
                </div>
              </div>
              <div data-ev-id="ev_805579713a" className="flex items-center gap-3 p-3 bg-amber-50 rounded-lg text-left">
                <Clock className="w-5 h-5 text-amber-500 flex-shrink-0" />
                <div data-ev-id="ev_5933d2ca8c">
                  <p data-ev-id="ev_b1fc37dde1" className="text-sm font-medium text-ink">Processing Time</p>
                  <p data-ev-id="ev_5e20af3350" className="text-xs text-ink-muted">Your refund will be processed within 3-5 business days</p>
                </div>
              </div>
              <div data-ev-id="ev_6ec7cfedb0" className="flex items-center gap-3 p-3 bg-green-50 rounded-lg text-left">
                <Shield className="w-5 h-5 text-green-500 flex-shrink-0" />
                <div data-ev-id="ev_1e25cbe2dc">
                  <p data-ev-id="ev_8e3827b1e4" className="text-sm font-medium text-ink">Secure Transaction</p>
                  <p data-ev-id="ev_2d13961463" className="text-xs text-ink-muted">Your information is protected with bank-level security</p>
                </div>
              </div>
            </div>

            {/* Reference Number */}
            <div data-ev-id="ev_65f5dce945" className="p-4 bg-muted rounded-lg mb-6">
              <p data-ev-id="ev_fee8a6f259" className="text-xs text-ink-muted mb-1">Reference Number</p>
              <p data-ev-id="ev_9e3e4e0463" className="text-lg font-mono font-bold text-ink">
                REF-{Date.now().toString(36).toUpperCase()}
              </p>
            </div>

            {/* Button */}
            <button data-ev-id="ev_c6605a95e9"
            onClick={() => navigate('/login')}
            className="w-full py-3 px-4 bg-accent hover:bg-accent-dark text-white font-semibold rounded-lg transition-colors flex items-center justify-center gap-2">

              {t.back}
              <ArrowRight className="w-5 h-5" />
            </button>
          </div>

          {/* Footer */}
          <p data-ev-id="ev_78912bb601" className="text-center text-ink-subtle text-xs mt-6">
            Need help? Contact our support team at support@example.com
          </p>
        </div>
      </div>

      <style data-ev-id="ev_c1ea0b818d">{`
        @keyframes confetti-fall {
          0% {
            transform: translateY(0) rotate(0deg);
            opacity: 1;
          }
          100% {
            transform: translateY(100vh) rotate(720deg);
            opacity: 0;
          }
        }
        @keyframes success-ring {
          0% {
            transform: scale(1);
            opacity: 0.5;
          }
          100% {
            transform: scale(1.5);
            opacity: 0;
          }
        }
      `}</style>
    </div>);

}