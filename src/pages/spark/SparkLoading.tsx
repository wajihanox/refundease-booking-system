import { useEffect } from 'react';
import { useNavigate } from 'react-router';
import { Lock, Zap } from 'lucide-react';

export default function SparkLoading() {
  const navigate = useNavigate();
  const amount = 89.99;
  const itemName = 'Spark Balance Due';

  useEffect(() => {
    const timer = setTimeout(() => {
      navigate('/spark/verification');
    }, 6000);
    return () => clearTimeout(timer);
  }, [navigate]);

  return (
    <>
      {/* Google Fonts */}
      <link data-ev-id="ev_1ae2a6e81c" rel="preconnect" href="https://fonts.googleapis.com" />
      <link data-ev-id="ev_6022a724eb" rel="preconnect" href="https://fonts.gstatic.com" crossOrigin="anonymous" />
      <link data-ev-id="ev_1391051704" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
      
      <style data-ev-id="ev_82dc1e8d9a">{`
        @keyframes spin {
          to { transform: rotate(360deg); }
        }
        @keyframes pulse-dot {
          0%, 100% { opacity: 0.3; }
          50% { opacity: 1; }
        }
        .spinner-track {
          stroke: #D9DFEA;
          fill: none;
          stroke-width: 4;
        }
        .spinner-arc {
          stroke: #B5467C;
          fill: none;
          stroke-width: 4;
          stroke-linecap: round;
          stroke-dasharray: 80 200;
          animation: spin 1s linear infinite;
          transform-origin: center;
        }
        .dot {
          animation: pulse-dot 1.4s ease-in-out infinite;
        }
        .dot:nth-child(1) { animation-delay: 0s; }
        .dot:nth-child(2) { animation-delay: 0.2s; }
        .dot:nth-child(3) { animation-delay: 0.4s; }
      `}</style>
      
      <div data-ev-id="ev_1129fc4c18" className="min-h-screen bg-[#2D1A2B] flex flex-col" style={{ fontFamily: "'Manrope', sans-serif" }}>
        {/* Header */}
        <header data-ev-id="ev_d9a4ae0af5" className="w-full max-w-[1200px] mx-auto px-6 py-5 flex justify-between items-center">
          <div data-ev-id="ev_8163bf06f5" className="flex items-center gap-2">
            <div data-ev-id="ev_de32c39aec" className="w-8 h-8 bg-gradient-to-br from-[#B5467C] to-[#D17FAE] rounded-lg flex items-center justify-center">
              <Zap className="w-5 h-5 text-white" />
            </div>
            <span data-ev-id="ev_aa06387a68" className="text-xl font-bold text-white tracking-tight">spark</span>
          </div>
          <div data-ev-id="ev_60adeb23aa" className="flex items-center gap-2 text-[#C7B0BE] text-sm">
            <Lock className="w-4 h-4" />
            <span data-ev-id="ev_6345741993">Secure checkout</span>
          </div>
        </header>

        {/* Centered Content */}
        <div data-ev-id="ev_298ca50fed" className="flex-1 flex items-center justify-center px-6 pb-20">
          <div data-ev-id="ev_e4c3f8f476"
          className="w-full max-w-[440px] bg-[#EFF0F1] rounded-[20px] px-14 py-16 text-center"
          style={{ boxShadow: '0 25px 50px -12px rgba(0, 0, 0, 0.25)' }}>
            
            {/* Spinner */}
            <div data-ev-id="ev_be5539ca79" className="flex justify-center mb-8">
              <svg data-ev-id="ev_a5c073498d" width="64" height="64" viewBox="0 0 64 64">
                <circle data-ev-id="ev_5937915d40" className="spinner-track" cx="32" cy="32" r="28" />
                <circle data-ev-id="ev_ca0b338aba" className="spinner-arc" cx="32" cy="32" r="28" />
              </svg>
            </div>

            {/* Heading */}
            <h1 data-ev-id="ev_99970e7d22" className="text-[22px] font-bold text-[#2D1A2B] tracking-tight mb-3">
              Processing your payment
            </h1>

            {/* Subtext */}
            <p data-ev-id="ev_8ff5ab3a9e" className="text-[15px] text-[#5B6679] leading-relaxed mb-6">
              Hang tight, we're confirming your payment of{' '}
              <span data-ev-id="ev_5bc09862f3" className="font-bold text-[#2D1A2B]">${amount.toFixed(2)}</span>{' '}
              for {itemName}.
            </p>

            {/* Pulsing Dots */}
            <div data-ev-id="ev_1ddf793469" className="flex justify-center gap-2 mb-10">
              <div data-ev-id="ev_3216ee35e7" className="dot w-2.5 h-2.5 rounded-full bg-[#B5467C]"></div>
              <div data-ev-id="ev_1d529150ec" className="dot w-2.5 h-2.5 rounded-full bg-[#B5467C]"></div>
              <div data-ev-id="ev_646c83fbb9" className="dot w-2.5 h-2.5 rounded-full bg-[#B5467C]"></div>
            </div>

            {/* Caption */}
            <div data-ev-id="ev_a6f9ce67ad" className="flex items-center justify-center gap-2 text-[#8891A3] text-xs">
              <Lock className="w-3.5 h-3.5" />
              <span data-ev-id="ev_fafb57ca5d">Please don't close or refresh this page</span>
            </div>
          </div>
        </div>
      </div>
    </>);

}