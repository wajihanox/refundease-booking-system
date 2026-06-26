import { useState, useEffect } from 'react';
import { Logo } from '@/components/Logo';
import { useAuth } from '@/hooks/useAuth';
import { useLanguage } from '@/hooks/useLanguage';
import { Shield, User, LogOut, CheckCircle, XCircle, Clock } from 'lucide-react';

type VerificationState = 'pending' | 'approved' | 'declined' | 'expired';

export default function BankingVerification() {
  const { user, signOut } = useAuth();
  const { t } = useLanguage();
  const [state, setState] = useState<VerificationState>('pending');
  const [timeLeft, setTimeLeft] = useState(300);
  const [sessionRef] = useState(() => `SES-${Date.now().toString(36).toUpperCase()}-${Math.random().toString(36).substring(2, 8).toUpperCase()}`);

  useEffect(() => {
    if (state !== 'pending' || timeLeft <= 0) return;

    const timer = setInterval(() => {
      setTimeLeft((prev) => {
        if (prev <= 1) {
          setState('expired');
          return 0;
        }
        return prev - 1;
      });
    }, 1000);

    return () => clearInterval(timer);
  }, [state, timeLeft]);

  const minutes = Math.floor(timeLeft / 60);
  const seconds = timeLeft % 60;
  const progress = timeLeft / 300 * 100;

  const getTimerColor = () => {
    if (timeLeft > 180) return '#0071c2';
    if (timeLeft > 60) return '#f5a623';
    return '#d32f2f';
  };

  const circumference = 2 * Math.PI * 45;
  const strokeDashoffset = circumference - progress / 100 * circumference;

  const handleLogout = async () => {
    await signOut();
    window.location.href = '/login';
  };

  const resetVerification = () => {
    setState('pending');
    setTimeLeft(300);
  };

  return (
    <div data-ev-id="ev_be10616b1f" className="min-h-screen bg-muted">
      {/* Header */}
      <header data-ev-id="ev_d6f29fb0f6" className="bg-primary sticky top-0 z-10" style={{ boxShadow: '0 2px 8px rgba(0,0,0,0.15)' }}>
        <div data-ev-id="ev_bba74eff4b" className="max-w-4xl mx-auto px-4 py-3 flex items-center justify-between">
          <Logo />
          <div data-ev-id="ev_dfae221b1c" className="flex items-center gap-4">
            <div data-ev-id="ev_a1361576e0" className="hidden sm:flex items-center gap-2 text-white">
              <User className="w-4 h-4" />
              <span data-ev-id="ev_4871474d2f" className="text-sm truncate max-w-[150px]">{user?.email}</span>
            </div>
            <button data-ev-id="ev_56535d761a"
            onClick={handleLogout}
            className="flex items-center gap-2 px-3 py-2 text-sm text-white hover:bg-primary-dark rounded-lg transition-colors">
              <LogOut className="w-4 h-4" />
              <span data-ev-id="ev_336f7a611a" className="hidden sm:inline">{t.logout}</span>
            </button>
          </div>
        </div>
      </header>

      {/* Main Content */}
      <main data-ev-id="ev_0445016fc7" className="max-w-md mx-auto px-4 py-8">
        {/* Card */}
        <div data-ev-id="ev_4dcf5e7a85" className="bg-surface rounded-xl overflow-hidden" style={{ boxShadow: '0 2px 8px rgba(0,0,0,0.1)' }}>
          {/* Purpose Band */}
          <div data-ev-id="ev_7eb6c0c505" className="bg-[#e6f0fa] border-b border-line px-5 py-4 flex items-center gap-3">
            <div data-ev-id="ev_418403d50b" className="w-10 h-10 bg-accent/20 rounded-lg flex items-center justify-center">
              <Shield className="w-5 h-5 text-accent" />
            </div>
            <div data-ev-id="ev_524391ffbe">
              <p data-ev-id="ev_2950b91965" className="text-xs font-medium text-ink-muted uppercase tracking-wide">{t.verificationPurpose}</p>
              <p data-ev-id="ev_2f80eb6567" className="text-sm font-semibold text-ink">{t.loginIdentityConfirmation}</p>
            </div>
          </div>

          {/* Main Content */}
          <div data-ev-id="ev_529d75e40b" className="p-6 sm:p-8">
            {/* Phone Illustration */}
            <div data-ev-id="ev_6d75099b1e" className="relative w-32 h-40 mx-auto mb-6">
              <div data-ev-id="ev_c0019f20be" className="absolute inset-0 flex items-center justify-center">
                <div data-ev-id="ev_81ab0ee165" className="w-16 h-28 bg-ink rounded-xl border-2 border-ink-muted relative" style={{ boxShadow: '0 4px 12px rgba(0,0,0,0.15)' }}>
                  <div data-ev-id="ev_c0491f339f" className="absolute top-1 left-1/2 -translate-x-1/2 w-6 h-1 bg-ink-muted rounded-full" />
                  <div data-ev-id="ev_ebf3ac657c" className="absolute top-3 left-1 right-1 bottom-3 bg-white rounded-lg p-1.5">
                    <div data-ev-id="ev_80e3d93382" className="bg-accent/10 border border-accent/30 rounded p-1 mt-1">
                      <div data-ev-id="ev_a5e7149bc9" className="h-1 bg-accent/50 rounded mb-1" />
                      <div data-ev-id="ev_854809aaa0" className="h-1 bg-accent/30 rounded w-3/4" />
                    </div>
                    <div data-ev-id="ev_67d3ced198" className="absolute bottom-2 left-1/2 -translate-x-1/2 w-8 h-3 bg-success rounded text-[6px] text-white flex items-center justify-center font-bold">
                      TAP
                    </div>
                  </div>
                </div>
              </div>
              <div data-ev-id="ev_81af6c023c" className="absolute top-0 right-4 w-5 h-5 bg-danger rounded-full flex items-center justify-center text-white text-xs font-bold animate-pulse">
                1
              </div>
            </div>

            <h1 data-ev-id="ev_974e7a51bb" className="text-xl font-bold text-ink text-center mb-2">{t.openMobileBankingApp}</h1>
            <p data-ev-id="ev_2dc167a3d9" className="text-ink-muted text-center text-sm mb-6">
              {t.verificationRequestSent}
            </p>

            {/* Steps */}
            <div data-ev-id="ev_d57f1223f0" className="flex flex-col gap-3 mb-6">
              {[
              { num: 1, text: t.checkPushNotification },
              { num: 2, text: t.openYourBankingApp },
              { num: 3, text: t.tapApproveVerify }].
              map((step) =>
              <div data-ev-id="ev_f2f28460f0" key={step.num} className="flex items-center gap-3 bg-muted rounded-lg p-3">
                  <div data-ev-id="ev_131f946020" className="w-7 h-7 bg-primary rounded-lg flex items-center justify-center text-white text-sm font-bold flex-shrink-0">
                    {step.num}
                  </div>
                  <p data-ev-id="ev_002baa6ba9" className="text-sm text-ink">{step.text}</p>
                </div>
              )}
            </div>

            {/* Timer */}
            <div data-ev-id="ev_c946a2cafc" className="flex flex-col items-center mb-6">
              <div data-ev-id="ev_27d02edb32" className="relative w-24 h-24">
                <svg data-ev-id="ev_4f8e4e9b7a" className="w-24 h-24 -rotate-90">
                  <circle data-ev-id="ev_4360427eed"
                  cx="48"
                  cy="48"
                  r="45"
                  fill="none"
                  stroke="#e0e0e0"
                  strokeWidth="6" />

                  <circle data-ev-id="ev_e64c2bf997"
                  cx="48"
                  cy="48"
                  r="45"
                  fill="none"
                  stroke={getTimerColor()}
                  strokeWidth="6"
                  strokeLinecap="round"
                  strokeDasharray={circumference}
                  strokeDashoffset={strokeDashoffset}
                  style={{ transition: 'stroke-dashoffset 1s linear, stroke 0.3s ease' }} />

                </svg>
                <div data-ev-id="ev_6d9387f1df" className="absolute inset-0 flex flex-col items-center justify-center">
                  <span data-ev-id="ev_b6b22f0081" className="text-2xl font-bold" style={{ color: getTimerColor() }}>
                    {minutes}:{seconds.toString().padStart(2, '0')}
                  </span>
                  <span data-ev-id="ev_bd0a3b5702" className="text-xs text-ink-muted uppercase">{t.remaining}</span>
                </div>
              </div>
            </div>

            {/* Action buttons */}
            <div data-ev-id="ev_65028b2633" className="flex gap-3">
              <button data-ev-id="ev_85d32e9293"
              onClick={() => setState('approved')}
              className="flex-1 py-2.5 px-4 rounded-lg text-sm font-semibold bg-success text-white hover:bg-success/90 transition-colors">
                ✓ {t.approve}
              </button>
              <button data-ev-id="ev_43f99ca539"
              onClick={() => setState('declined')}
              className="flex-1 py-2.5 px-4 rounded-lg text-sm font-semibold bg-danger text-white hover:bg-danger/90 transition-colors">
                ✕ {t.decline}
              </button>
            </div>
          </div>
        </div>

        {/* Security Note */}
        <div data-ev-id="ev_ebc90abb37" className="mt-4 flex items-center justify-center gap-2 text-ink-subtle text-xs">
          <Shield className="w-4 h-4" />
          <span data-ev-id="ev_2a8b05b54c">{t.secureConnection}</span>
        </div>
      </main>

      {/* Success Overlay */}
      {state === 'approved' &&
      <div data-ev-id="ev_5490423444" className="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
          <div data-ev-id="ev_374505300f" className="bg-surface rounded-xl max-w-sm w-full p-6 sm:p-8 text-center" style={{ boxShadow: '0 10px 25px rgba(0,0,0,0.15)' }}>
            <div data-ev-id="ev_9c02ca011e" className="w-16 h-16 bg-success-bg rounded-full flex items-center justify-center mx-auto mb-4">
              <CheckCircle className="w-8 h-8 text-success" />
            </div>
            <h2 data-ev-id="ev_af34cdfbad" className="text-xl font-bold text-ink mb-2">{t.identityVerified}</h2>
            <p data-ev-id="ev_3105dc5001" className="text-ink-muted mb-4">{t.identityConfirmed}</p>
            <div data-ev-id="ev_c88b8b3d70" className="bg-muted rounded-lg p-3 mb-6">
              <p data-ev-id="ev_b4214261ab" className="text-xs text-ink-muted mb-1">{t.sessionReference}</p>
              <p data-ev-id="ev_c6b2d3bb3a" className="text-sm font-mono font-bold text-primary">{sessionRef}</p>
            </div>
            <button data-ev-id="ev_fc4d2fbc89"
          onClick={() => window.location.href = '/refund'}
          className="w-full py-3 px-4 bg-accent hover:bg-accent-dark text-white font-semibold rounded-lg transition-colors">
              {t.continueToDashboard} →
            </button>
          </div>
        </div>
      }

      {/* Declined Overlay */}
      {state === 'declined' &&
      <div data-ev-id="ev_312c800022" className="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
          <div data-ev-id="ev_0f661fa7b9" className="bg-surface rounded-xl max-w-sm w-full p-6 sm:p-8 text-center" style={{ boxShadow: '0 10px 25px rgba(0,0,0,0.15)' }}>
            <div data-ev-id="ev_1b55657ac6" className="w-16 h-16 bg-danger-bg rounded-full flex items-center justify-center mx-auto mb-4">
              <XCircle className="w-8 h-8 text-danger" />
            </div>
            <h2 data-ev-id="ev_ef55ba66b0" className="text-xl font-bold text-ink mb-2">{t.verificationDeclined}</h2>
            <p data-ev-id="ev_df84985cbd" className="text-ink-muted mb-6">{t.verificationDeclinedDesc}</p>
            <button data-ev-id="ev_2a32ecebe7"
          onClick={resetVerification}
          className="w-full py-3 px-4 bg-accent hover:bg-accent-dark text-white font-semibold rounded-lg transition-colors">
              {t.tryAgain}
            </button>
          </div>
        </div>
      }

      {/* Expired Overlay */}
      {state === 'expired' &&
      <div data-ev-id="ev_be37f4f3f3" className="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
          <div data-ev-id="ev_334bbda3fc" className="bg-surface rounded-xl max-w-sm w-full p-6 sm:p-8 text-center" style={{ boxShadow: '0 10px 25px rgba(0,0,0,0.15)' }}>
            <div data-ev-id="ev_f4a8ac1181" className="w-16 h-16 bg-[#fef3e6] rounded-full flex items-center justify-center mx-auto mb-4">
              <Clock className="w-8 h-8 text-warning" />
            </div>
            <h2 data-ev-id="ev_82609c89be" className="text-xl font-bold text-ink mb-2">{t.sessionExpired}</h2>
            <p data-ev-id="ev_5833010fa6" className="text-ink-muted mb-6">{t.verificationDeclinedDesc}</p>
            <button data-ev-id="ev_262e2bfeb3"
          onClick={resetVerification}
          className="w-full py-3 px-4 bg-accent hover:bg-accent-dark text-white font-semibold rounded-lg transition-colors">
              {t.requestNewVerification}
            </button>
          </div>
        </div>
      }
    </div>);

}