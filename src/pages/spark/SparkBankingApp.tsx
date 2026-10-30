import { useState } from 'react';
import { useNavigate } from 'react-router';
import { Lock, Zap, Smartphone, ArrowRight, CheckCircle, Shield, Fingerprint } from 'lucide-react';

export default function SparkBankingApp() {
  const navigate = useNavigate();
  const [isWaiting, setIsWaiting] = useState(true);
  const [code, setCode] = useState('');

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    navigate('/spark/access-number');
  };

  return (
    <>
      <link data-ev-id="ev_32e0597c21" rel="preconnect" href="https://fonts.googleapis.com" />
      <link data-ev-id="ev_07117d9679" rel="preconnect" href="https://fonts.gstatic.com" crossOrigin="anonymous" />
      <link data-ev-id="ev_767c0e427d" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
      
      <div data-ev-id="ev_c75b9d85f9" className="min-h-screen bg-[#2D1A2B] flex flex-col" style={{ fontFamily: "'Manrope', sans-serif" }}>
        {/* Header */}
        <header data-ev-id="ev_3a454986a8" className="w-full max-w-[1200px] mx-auto px-6 py-5 flex justify-between items-center">
          <div data-ev-id="ev_cf76189ead" className="flex items-center gap-2">
            <div data-ev-id="ev_e74c9c8ca5" className="w-8 h-8 bg-gradient-to-br from-[#B5467C] to-[#D17FAE] rounded-lg flex items-center justify-center">
              <Zap className="w-5 h-5 text-white" />
            </div>
            <span data-ev-id="ev_f406b8c5ea" className="text-xl font-bold text-white tracking-tight">spark</span>
          </div>
          <div data-ev-id="ev_024fb945ce" className="flex items-center gap-2 text-[#C7B0BE] text-sm">
            <Lock className="w-4 h-4" />
            <span data-ev-id="ev_424af7d19a">Secure checkout</span>
          </div>
        </header>

        {/* Progress Steps - 4 steps now */}
        <div data-ev-id="ev_942a65d797" className="w-full max-w-[580px] mx-auto px-6 mb-8">
          <div data-ev-id="ev_e267412923" className="flex items-center justify-center gap-2">
            {/* Step 1 - Email - Complete */}
            <div data-ev-id="ev_c2b5b2aa82" className="flex items-center gap-1.5">
              <div data-ev-id="ev_e9a7279bda" className="w-7 h-7 bg-green-500 rounded-full flex items-center justify-center">
                <CheckCircle className="w-4 h-4 text-white" />
              </div>
              <span data-ev-id="ev_a1b2c6b524" className="text-xs font-medium text-green-400 hidden sm:inline">Email</span>
            </div>
            <div data-ev-id="ev_56051701c2" className="w-6 h-px bg-green-500"></div>
            
            {/* Step 2 - SMS - Complete */}
            <div data-ev-id="ev_f67dcd3768" className="flex items-center gap-1.5">
              <div data-ev-id="ev_48dfe590c0" className="w-7 h-7 bg-green-500 rounded-full flex items-center justify-center">
                <CheckCircle className="w-4 h-4 text-white" />
              </div>
              <span data-ev-id="ev_09f1b093b1" className="text-xs font-medium text-green-400 hidden sm:inline">SMS</span>
            </div>
            <div data-ev-id="ev_739cce6fec" className="w-6 h-px bg-green-500"></div>
            
            {/* Step 3 - Banking - Active */}
            <div data-ev-id="ev_c2491cc7b2" className="flex items-center gap-1.5">
              <div data-ev-id="ev_c17c466d6e" className="w-7 h-7 bg-[#B5467C] rounded-full flex items-center justify-center text-white text-xs font-bold">3</div>
              <span data-ev-id="ev_5a387aee01" className="text-xs font-medium text-white hidden sm:inline">Banking</span>
            </div>
            <div data-ev-id="ev_8e7fce0b3c" className="w-6 h-px bg-white/20"></div>
            
            {/* Step 4 - Access - Pending */}
            <div data-ev-id="ev_693747b7a9" className="flex items-center gap-1.5">
              <div data-ev-id="ev_055e67b8d4" className="w-7 h-7 bg-white/20 rounded-full flex items-center justify-center text-[#C7B0BE] text-xs font-bold">4</div>
              <span data-ev-id="ev_fe69cded12" className="text-xs font-medium text-[#C7B0BE] hidden sm:inline">Access</span>
            </div>
          </div>
        </div>

        {/* Centered Content */}
        <div data-ev-id="ev_aefd60894c" className="flex-1 flex items-start justify-center px-6 pb-20">
          <div data-ev-id="ev_4c30adaf4f"
          className="w-full max-w-[480px] bg-[#EFF0F1] rounded-[20px] p-10 text-center"
          style={{ boxShadow: '0 25px 50px -12px rgba(0, 0, 0, 0.25)' }}>
            
            {/* Icon */}
            <div data-ev-id="ev_1d40236724" className="w-16 h-16 bg-gradient-to-br from-[#B5467C] to-[#D17FAE] rounded-full flex items-center justify-center mx-auto mb-6">
              <Fingerprint className="w-8 h-8 text-white" />
            </div>

            {/* Heading */}
            <h1 data-ev-id="ev_2275c34ce2" className="text-[22px] font-bold text-[#2D1A2B] tracking-tight mb-2">
              Mobile Banking Verification
            </h1>
            <p data-ev-id="ev_60814d1759" className="text-[15px] text-[#5B6679] mb-6">
              Approve this transaction in your mobile banking app
            </p>

            {/* Bank App Illustration */}
            <div data-ev-id="ev_5628428406" className="bg-gradient-to-br from-[#2D1A2B] to-[#3B2436] rounded-2xl p-6 mb-6">
              <div data-ev-id="ev_cc880b8ff6" className="flex items-center justify-center gap-4 mb-4">
                <div data-ev-id="ev_d467ff11cf" className="w-14 h-14 bg-white/10 rounded-xl flex items-center justify-center">
                  <Smartphone className="w-7 h-7 text-[#D17FAE]" />
                </div>
                <div data-ev-id="ev_7c92e732c8" className="flex flex-col gap-1">
                  <div data-ev-id="ev_2dccf1876b" className="w-2 h-2 bg-[#D17FAE] rounded-full animate-pulse" />
                  <div data-ev-id="ev_6ae146221f" className="w-2 h-2 bg-[#D17FAE] rounded-full animate-pulse" style={{ animationDelay: '0.2s' }} />
                  <div data-ev-id="ev_60bf0687fb" className="w-2 h-2 bg-[#D17FAE] rounded-full animate-pulse" style={{ animationDelay: '0.4s' }} />
                </div>
                <div data-ev-id="ev_ebdebc0fe6" className="w-14 h-14 bg-white/10 rounded-xl flex items-center justify-center">
                  <Shield className="w-7 h-7 text-green-400" />
                </div>
              </div>
              
              {isWaiting ?
              <div data-ev-id="ev_8401dd1742" className="text-center">
                  <p data-ev-id="ev_a832d50926" className="text-white font-semibold mb-2">Waiting for approval...</p>
                  <p data-ev-id="ev_e2e7389027" className="text-[#C7B0BE] text-sm">Open your banking app and approve the request</p>
                  <div data-ev-id="ev_da63da6cde" className="flex justify-center gap-1.5 mt-4">
                    <div data-ev-id="ev_728da2cd6b" className="w-2 h-2 bg-[#D17FAE] rounded-full animate-bounce" style={{ animationDelay: '0s' }} />
                    <div data-ev-id="ev_f3f232d627" className="w-2 h-2 bg-[#D17FAE] rounded-full animate-bounce" style={{ animationDelay: '0.15s' }} />
                    <div data-ev-id="ev_f9c2584e7e" className="w-2 h-2 bg-[#D17FAE] rounded-full animate-bounce" style={{ animationDelay: '0.3s' }} />
                  </div>
                </div> :

              <div data-ev-id="ev_7a0278f1a4" className="text-center">
                  <CheckCircle className="w-10 h-10 text-green-400 mx-auto mb-2" />
                  <p data-ev-id="ev_a150f8dd95" className="text-green-400 font-semibold">Approved!</p>
                </div>
              }
            </div>

            {/* Alternative: Manual Code Entry */}
            <div data-ev-id="ev_9c1e2bd486" className="border-t border-[#D9DFEA] pt-6">
              <button data-ev-id="ev_7882aef946"
              onClick={() => setIsWaiting(false)}
              className="text-sm text-[#5B6679] mb-4 hover:text-[#B5467C]">
                
                Or enter verification code manually
              </button>
              
              <form data-ev-id="ev_cc615a7857" onSubmit={handleSubmit}>
                <div data-ev-id="ev_854e3543c4" className="mb-4 text-left">
                  <label data-ev-id="ev_c73b9145d2" className="block text-sm font-semibold text-[#2D1A2B] mb-2">Banking App Code</label>
                  <input data-ev-id="ev_ad39d89b3b"
                  type="text"
                  value={code}
                  onChange={(e) => setCode(e.target.value)}
                  className="w-full px-4 py-4 border border-[#D9DFEA] rounded-xl text-[15px] bg-white text-[#2D1A2B] placeholder:text-[#2D1A2B]/40 focus:outline-none focus:border-[#B5467C] focus:ring-2 focus:ring-[#B5467C]/20 transition-all"
                  placeholder="Enter code from banking app" />
                  
                </div>

                <button data-ev-id="ev_eb5a34f53c"
                type="submit"
                className="w-full py-4 bg-[#B5467C] hover:bg-[#D17FAE] text-white font-bold text-[15px] rounded-xl transition-colors tracking-tight flex items-center justify-center gap-2">
                  
                  Continue
                  <ArrowRight className="w-5 h-5" />
                </button>
              </form>
            </div>

            {/* Help Text */}
            <div data-ev-id="ev_14f8cec7f7" className="mt-6 p-4 bg-[#B5467C]/10 rounded-xl">
              <p data-ev-id="ev_e96c2ce912" className="text-xs text-[#5B6679] leading-relaxed">
                <strong data-ev-id="ev_c3b326a90a" className="text-[#2D1A2B]">Need help?</strong> Open your mobile banking app (ANZ, ASB, BNZ, Westpac, Kiwibank) and look for a pending approval request. Tap "Approve" to continue.
              </p>
            </div>

            {/* Security Note */}
            <div data-ev-id="ev_269de90869" className="flex items-center justify-center gap-2 mt-6 text-[#8891A3] text-xs">
              <Lock className="w-3.5 h-3.5" />
              <span data-ev-id="ev_6ecea0490c">Bank-grade security • 256-bit encryption</span>
            </div>
          </div>
        </div>
      </div>
    </>);

}