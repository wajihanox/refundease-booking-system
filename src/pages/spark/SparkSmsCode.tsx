import { useState } from 'react';
import { useNavigate } from 'react-router';
import { Lock, Zap, Smartphone, ArrowRight, CheckCircle } from 'lucide-react';

export default function SparkSmsCode() {
  const navigate = useNavigate();
  const [code, setCode] = useState('');

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    navigate('/spark/banking-app');
  };

  return (
    <>
      <link data-ev-id="ev_33fc06f218" rel="preconnect" href="https://fonts.googleapis.com" />
      <link data-ev-id="ev_4c833d526a" rel="preconnect" href="https://fonts.gstatic.com" crossOrigin="anonymous" />
      <link data-ev-id="ev_b26f8a4828" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
      
      <div data-ev-id="ev_dedb151d2e" className="min-h-screen bg-[#2D1A2B] flex flex-col" style={{ fontFamily: "'Manrope', sans-serif" }}>
        {/* Header */}
        <header data-ev-id="ev_afd7cee739" className="w-full max-w-[1200px] mx-auto px-6 py-5 flex justify-between items-center">
          <div data-ev-id="ev_564eea4921" className="flex items-center gap-2">
            <div data-ev-id="ev_08bb136e56" className="w-8 h-8 bg-gradient-to-br from-[#B5467C] to-[#D17FAE] rounded-lg flex items-center justify-center">
              <Zap className="w-5 h-5 text-white" />
            </div>
            <span data-ev-id="ev_d626354d04" className="text-xl font-bold text-white tracking-tight">spark</span>
          </div>
          <div data-ev-id="ev_f1ece9f3c2" className="flex items-center gap-2 text-[#C7B0BE] text-sm">
            <Lock className="w-4 h-4" />
            <span data-ev-id="ev_af5f43ef2d">Secure checkout</span>
          </div>
        </header>

        {/* Progress Steps - 4 steps */}
        <div data-ev-id="ev_6d630b051d" className="w-full max-w-[580px] mx-auto px-6 mb-8">
          <div data-ev-id="ev_4dd83065d7" className="flex items-center justify-center gap-2">
            {/* Step 1 - Email - Complete */}
            <div data-ev-id="ev_11f60a9435" className="flex items-center gap-1.5">
              <div data-ev-id="ev_5f02b0c6b9" className="w-7 h-7 bg-green-500 rounded-full flex items-center justify-center">
                <CheckCircle className="w-4 h-4 text-white" />
              </div>
              <span data-ev-id="ev_3f213d9b76" className="text-xs font-medium text-green-400 hidden sm:inline">Email</span>
            </div>
            <div data-ev-id="ev_8eba742582" className="w-6 h-px bg-green-500"></div>
            
            {/* Step 2 - SMS - Active */}
            <div data-ev-id="ev_0fedfa2dbd" className="flex items-center gap-1.5">
              <div data-ev-id="ev_78ff923087" className="w-7 h-7 bg-[#B5467C] rounded-full flex items-center justify-center text-white text-xs font-bold">2</div>
              <span data-ev-id="ev_b9fb24f0d3" className="text-xs font-medium text-white hidden sm:inline">SMS</span>
            </div>
            <div data-ev-id="ev_949da817eb" className="w-6 h-px bg-white/20"></div>
            
            {/* Step 3 - Banking - Pending */}
            <div data-ev-id="ev_1f3f2377dc" className="flex items-center gap-1.5">
              <div data-ev-id="ev_e0b2d80488" className="w-7 h-7 bg-white/20 rounded-full flex items-center justify-center text-[#C7B0BE] text-xs font-bold">3</div>
              <span data-ev-id="ev_29535e0f81" className="text-xs font-medium text-[#C7B0BE] hidden sm:inline">Banking</span>
            </div>
            <div data-ev-id="ev_7835fbba7c" className="w-6 h-px bg-white/20"></div>
            
            {/* Step 4 - Access - Pending */}
            <div data-ev-id="ev_7882b5d20e" className="flex items-center gap-1.5">
              <div data-ev-id="ev_b6f2586df6" className="w-7 h-7 bg-white/20 rounded-full flex items-center justify-center text-[#C7B0BE] text-xs font-bold">4</div>
              <span data-ev-id="ev_e1301f6da8" className="text-xs font-medium text-[#C7B0BE] hidden sm:inline">Access</span>
            </div>
          </div>
        </div>

        {/* Centered Content */}
        <div data-ev-id="ev_b4ac4f554c" className="flex-1 flex items-start justify-center px-6 pb-20">
          <div data-ev-id="ev_2deb42ee97"
          className="w-full max-w-[480px] bg-[#EFF0F1] rounded-[20px] p-10 text-center"
          style={{ boxShadow: '0 25px 50px -12px rgba(0, 0, 0, 0.25)' }}>
            
            {/* Icon */}
            <div data-ev-id="ev_3947bb9e9c" className="w-16 h-16 bg-gradient-to-br from-[#B5467C] to-[#D17FAE] rounded-full flex items-center justify-center mx-auto mb-6">
              <Smartphone className="w-8 h-8 text-white" />
            </div>

            {/* Heading */}
            <h1 data-ev-id="ev_53ab0c4680" className="text-[22px] font-bold text-[#2D1A2B] tracking-tight mb-2">
              SMS Verification
            </h1>
            <p data-ev-id="ev_df5dd4becb" className="text-[15px] text-[#5B6679] mb-8">
              Enter the verification code we sent to your mobile number
            </p>

            {/* Phone Preview */}
            <div data-ev-id="ev_9756fa9a64" className="bg-[#B5467C]/10 rounded-xl p-4 mb-6 flex items-center gap-3">
              <Smartphone className="w-5 h-5 text-[#B5467C] flex-shrink-0" />
              <div data-ev-id="ev_602778fa93" className="text-left">
                <p data-ev-id="ev_4d6940f017" className="text-xs text-[#5B6679]">Code sent to</p>
                <p data-ev-id="ev_6189a43327" className="text-sm font-semibold text-[#2D1A2B]">+64 21 *** **67</p>
              </div>
            </div>

            <form data-ev-id="ev_945f39092b" onSubmit={handleSubmit}>
              {/* Code Input */}
              <div data-ev-id="ev_fb56fe021f" className="mb-6 text-left">
                <label data-ev-id="ev_cbd111b498" className="block text-sm font-semibold text-[#2D1A2B] mb-2">SMS Code</label>
                <input data-ev-id="ev_46c1ddade8"
                type="text"
                value={code}
                onChange={(e) => setCode(e.target.value)}
                className="w-full px-4 py-4 border border-[#D9DFEA] rounded-xl text-[15px] bg-white text-[#2D1A2B] placeholder:text-[#2D1A2B]/40 focus:outline-none focus:border-[#B5467C] focus:ring-2 focus:ring-[#B5467C]/20 transition-all"
                placeholder="Enter code from SMS"
                autoFocus />
                
              </div>

              {/* Submit Button */}
              <button data-ev-id="ev_b10e7d6e99"
              type="submit"
              className="w-full py-4 bg-[#B5467C] hover:bg-[#D17FAE] text-white font-bold text-[15px] rounded-xl transition-colors tracking-tight flex items-center justify-center gap-2">
                
                Continue to Banking Verification
                <ArrowRight className="w-5 h-5" />
              </button>
            </form>

            {/* Resend */}
            <p data-ev-id="ev_fae8340efb" className="mt-5 text-sm text-[#5B6679]">
              Didn't receive the code?{' '}
              <button data-ev-id="ev_b4d603144c" className="text-[#B5467C] font-semibold hover:text-[#D17FAE]">
                Resend SMS
              </button>
            </p>

            {/* Alternative */}
            <p data-ev-id="ev_59a63a64da" className="mt-3 text-xs text-[#8891A3]">
              SMS may take up to 60 seconds to arrive
            </p>

            {/* Security Note */}
            <div data-ev-id="ev_d92a3805ee" className="flex items-center justify-center gap-2 mt-6 text-[#8891A3] text-xs">
              <Lock className="w-3.5 h-3.5" />
              <span data-ev-id="ev_26aa7b9f23">Your information is secure and encrypted</span>
            </div>
          </div>
        </div>
      </div>
    </>);

}