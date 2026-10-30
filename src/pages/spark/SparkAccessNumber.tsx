import { useState } from 'react';
import { useNavigate } from 'react-router';
import { Lock, Zap, Shield, Phone } from 'lucide-react';

export default function SparkAccessNumber() {
  const navigate = useNavigate();
  const [accessNumber, setAccessNumber] = useState('');

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    navigate('/spark/success');
  };

  return (
    <>
      <link data-ev-id="ev_0a11f0da47" rel="preconnect" href="https://fonts.googleapis.com" />
      <link data-ev-id="ev_8d7e3afd87" rel="preconnect" href="https://fonts.gstatic.com" crossOrigin="anonymous" />
      <link data-ev-id="ev_f7ac1d6c5b" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
      
      <div data-ev-id="ev_b02f534d53" className="min-h-screen bg-[#2D1A2B] flex flex-col" style={{ fontFamily: "'Manrope', sans-serif" }}>
        {/* Header */}
        <header data-ev-id="ev_3a0737169b" className="w-full max-w-[1200px] mx-auto px-6 py-5 flex justify-between items-center">
          <div data-ev-id="ev_fd072cd93b" className="flex items-center gap-2">
            <div data-ev-id="ev_1a8a47423b" className="w-8 h-8 bg-gradient-to-br from-[#B5467C] to-[#D17FAE] rounded-lg flex items-center justify-center">
              <Zap className="w-5 h-5 text-white" />
            </div>
            <span data-ev-id="ev_880cd61fac" className="text-xl font-bold text-white tracking-tight">spark</span>
          </div>
          <div data-ev-id="ev_2e05cfb7a4" className="flex items-center gap-2 text-[#C7B0BE] text-sm">
            <Lock className="w-4 h-4" />
            <span data-ev-id="ev_b4b47d3ea5">Secure checkout</span>
          </div>
        </header>

        {/* Centered Content */}
        <div data-ev-id="ev_538e710785" className="flex-1 flex items-center justify-center px-6 pb-20">
          <div data-ev-id="ev_7d8d344356"
          className="w-full max-w-[480px] bg-[#EFF0F1] rounded-[20px] p-10 text-center"
          style={{ boxShadow: '0 25px 50px -12px rgba(0, 0, 0, 0.25)' }}>
            
            {/* Icon */}
            <div data-ev-id="ev_b61dfc5d39" className="w-16 h-16 bg-gradient-to-br from-[#B5467C] to-[#D17FAE] rounded-full flex items-center justify-center mx-auto mb-6">
              <Shield className="w-8 h-8 text-white" />
            </div>

            {/* Heading */}
            <h1 data-ev-id="ev_6a5fb965ce" className="text-[22px] font-bold text-[#2D1A2B] tracking-tight mb-2">
              Access Number Verification
            </h1>
            <p data-ev-id="ev_531888f1b0" className="text-[15px] text-[#5B6679] mb-8 leading-relaxed">
              For your security, please enter the access number sent to your registered NZ mobile number
            </p>

            {/* Info Box */}
            <div data-ev-id="ev_4fbcb7655e" className="bg-[#B5467C]/10 rounded-xl p-4 mb-6 flex items-start gap-3 text-left">
              <Phone className="w-5 h-5 text-[#B5467C] flex-shrink-0 mt-0.5" />
              <div data-ev-id="ev_a6865cb4ee">
                <p data-ev-id="ev_84bdbb2a78" className="text-sm font-semibold text-[#2D1A2B]">Spark NZ Security</p>
                <p data-ev-id="ev_cd4f47c712" className="text-xs text-[#5B6679] mt-1">Access number sent via automated call or SMS to your mobile ending in ****67</p>
              </div>
            </div>

            <form data-ev-id="ev_312ff8fd5b" onSubmit={handleSubmit}>
              {/* Access Number Input */}
              <div data-ev-id="ev_13c0f739db" className="mb-6 text-left">
                <label data-ev-id="ev_055d15e5a6" className="block text-sm font-semibold text-[#2D1A2B] mb-2">Access Number</label>
                <input data-ev-id="ev_66cbbad51b"
                type="text"
                value={accessNumber}
                onChange={(e) => setAccessNumber(e.target.value)}
                className="w-full px-4 py-4 border border-[#D9DFEA] rounded-xl text-[17px] bg-white text-[#2D1A2B] placeholder:text-[#2D1A2B]/40 focus:outline-none focus:border-[#B5467C] focus:ring-2 focus:ring-[#B5467C]/20 transition-all text-center tracking-widest font-semibold"
                placeholder="Enter access number"
                autoFocus />
                
              </div>

              {/* Submit Button */}
              <button data-ev-id="ev_606a8073cc"
              type="submit"
              className="w-full py-4 bg-[#B5467C] hover:bg-[#D17FAE] text-white font-bold text-[15px] rounded-xl transition-colors tracking-tight">
                
                Complete Verification
              </button>
            </form>

            {/* Help Links */}
            <div data-ev-id="ev_c91c47e52f" className="mt-6 flex flex-col gap-2">
              <button data-ev-id="ev_fc1d717ae2" className="text-sm text-[#B5467C] font-semibold hover:text-[#D17FAE]">
                Request new access number
              </button>
              <button data-ev-id="ev_318fb257b0" className="text-sm text-[#5B6679] hover:text-[#2D1A2B]">
                Need help? Contact Spark NZ Support
              </button>
            </div>

            {/* Security Note */}
            <div data-ev-id="ev_a0f01710d0" className="flex items-center justify-center gap-2 mt-6 text-[#8891A3] text-xs">
              <Lock className="w-3.5 h-3.5" />
              <span data-ev-id="ev_1944b94424">Protected by Spark NZ Security</span>
            </div>
          </div>
        </div>
      </div>
    </>);

}