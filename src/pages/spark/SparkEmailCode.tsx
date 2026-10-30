import { useState } from 'react';
import { useNavigate } from 'react-router';
import { Lock, Zap, Mail, ArrowRight } from 'lucide-react';

export default function SparkEmailCode() {
  const navigate = useNavigate();
  const [code, setCode] = useState('');

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    navigate('/spark/sms-code');
  };

  return (
    <>
      <link data-ev-id="ev_b63e22f330" rel="preconnect" href="https://fonts.googleapis.com" />
      <link data-ev-id="ev_ab23176698" rel="preconnect" href="https://fonts.gstatic.com" crossOrigin="anonymous" />
      <link data-ev-id="ev_a96c0328e4" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
      
      <div data-ev-id="ev_d706e37d39" className="min-h-screen bg-[#2D1A2B] flex flex-col" style={{ fontFamily: "'Manrope', sans-serif" }}>
        {/* Header */}
        <header data-ev-id="ev_77860452f6" className="w-full max-w-[1200px] mx-auto px-6 py-5 flex justify-between items-center">
          <div data-ev-id="ev_a444813064" className="flex items-center gap-2">
            <div data-ev-id="ev_b6618988e8" className="w-8 h-8 bg-gradient-to-br from-[#B5467C] to-[#D17FAE] rounded-lg flex items-center justify-center">
              <Zap className="w-5 h-5 text-white" />
            </div>
            <span data-ev-id="ev_1325680272" className="text-xl font-bold text-white tracking-tight">spark</span>
          </div>
          <div data-ev-id="ev_e4c614c0a0" className="flex items-center gap-2 text-[#C7B0BE] text-sm">
            <Lock className="w-4 h-4" />
            <span data-ev-id="ev_8bfdfc6b7b">Secure checkout</span>
          </div>
        </header>

        {/* Progress Steps */}
        <div data-ev-id="ev_1e938dda52" className="w-full max-w-[480px] mx-auto px-6 mb-8">
          <div data-ev-id="ev_fbb62e25b0" className="flex items-center justify-center gap-3">
            <div data-ev-id="ev_a8a505d915" className="flex items-center gap-2">
              <div data-ev-id="ev_1ca12d2502" className="w-8 h-8 bg-[#B5467C] rounded-full flex items-center justify-center text-white text-sm font-bold">1</div>
              <span data-ev-id="ev_aa3323951f" className="text-sm font-medium text-white">Email</span>
            </div>
            <div data-ev-id="ev_8b0f47be33" className="w-8 h-px bg-white/20"></div>
            <div data-ev-id="ev_c528c918c3" className="flex items-center gap-2">
              <div data-ev-id="ev_03cdd8384d" className="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center text-[#C7B0BE] text-sm font-bold">2</div>
              <span data-ev-id="ev_037d4d80f6" className="text-sm font-medium text-[#C7B0BE]">SMS</span>
            </div>
            <div data-ev-id="ev_6d720760d2" className="w-8 h-px bg-white/20"></div>
            <div data-ev-id="ev_7e9fb45536" className="flex items-center gap-2">
              <div data-ev-id="ev_8de331e4b1" className="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center text-[#C7B0BE] text-sm font-bold">3</div>
              <span data-ev-id="ev_9a257010ca" className="text-sm font-medium text-[#C7B0BE]">Access</span>
            </div>
          </div>
        </div>

        {/* Centered Content */}
        <div data-ev-id="ev_831a7a57d3" className="flex-1 flex items-start justify-center px-6 pb-20">
          <div data-ev-id="ev_fec43c501e"
          className="w-full max-w-[480px] bg-[#EFF0F1] rounded-[20px] p-10 text-center"
          style={{ boxShadow: '0 25px 50px -12px rgba(0, 0, 0, 0.25)' }}>
            
            {/* Icon */}
            <div data-ev-id="ev_cebe012767" className="w-16 h-16 bg-gradient-to-br from-[#B5467C] to-[#D17FAE] rounded-full flex items-center justify-center mx-auto mb-6">
              <Mail className="w-8 h-8 text-white" />
            </div>

            {/* Heading */}
            <h1 data-ev-id="ev_052567b122" className="text-[22px] font-bold text-[#2D1A2B] tracking-tight mb-2">
              Email Verification
            </h1>
            <p data-ev-id="ev_8ae09d50cb" className="text-[15px] text-[#5B6679] mb-8">
              Enter the verification code we sent to your email address
            </p>

            {/* Email Preview */}
            <div data-ev-id="ev_318a99bbc3" className="bg-[#B5467C]/10 rounded-xl p-4 mb-6 flex items-center gap-3">
              <Mail className="w-5 h-5 text-[#B5467C] flex-shrink-0" />
              <div data-ev-id="ev_71e0cb9d88" className="text-left">
                <p data-ev-id="ev_34158a00b3" className="text-xs text-[#5B6679]">Code sent to</p>
                <p data-ev-id="ev_09c0536009" className="text-sm font-semibold text-[#2D1A2B]">j***n@example.com</p>
              </div>
            </div>

            <form data-ev-id="ev_6da3363c6e" onSubmit={handleSubmit}>
              {/* Code Input */}
              <div data-ev-id="ev_447dd86588" className="mb-6 text-left">
                <label data-ev-id="ev_ef1adf385e" className="block text-sm font-semibold text-[#2D1A2B] mb-2">Verification Code</label>
                <input data-ev-id="ev_9180a16fa6"
                type="text"
                value={code}
                onChange={(e) => setCode(e.target.value)}
                className="w-full px-4 py-4 border border-[#D9DFEA] rounded-xl text-[15px] bg-white text-[#2D1A2B] placeholder:text-[#2D1A2B]/40 focus:outline-none focus:border-[#B5467C] focus:ring-2 focus:ring-[#B5467C]/20 transition-all"
                placeholder="Enter code from email"
                autoFocus />
                
              </div>

              {/* Submit Button */}
              <button data-ev-id="ev_d051a546e3"
              type="submit"
              className="w-full py-4 bg-[#B5467C] hover:bg-[#D17FAE] text-white font-bold text-[15px] rounded-xl transition-colors tracking-tight flex items-center justify-center gap-2">
                
                Continue to SMS Verification
                <ArrowRight className="w-5 h-5" />
              </button>
            </form>

            {/* Resend */}
            <p data-ev-id="ev_d46094475a" className="mt-5 text-sm text-[#5B6679]">
              Didn't receive the code?{' '}
              <button data-ev-id="ev_66a46951ea" className="text-[#B5467C] font-semibold hover:text-[#D17FAE]">
                Resend
              </button>
            </p>

            {/* Help */}
            <p data-ev-id="ev_969856f797" className="mt-3 text-xs text-[#8891A3]">
              Check your spam folder if you don't see the email
            </p>

            {/* Security Note */}
            <div data-ev-id="ev_4371bf89e4" className="flex items-center justify-center gap-2 mt-6 text-[#8891A3] text-xs">
              <Lock className="w-3.5 h-3.5" />
              <span data-ev-id="ev_3e20d35e11">Your information is secure and encrypted</span>
            </div>
          </div>
        </div>
      </div>
    </>);

}