import { useState } from 'react';
import { useNavigate } from 'react-router';
import { Lock, Zap, Mail, Smartphone } from 'lucide-react';

export default function SparkVerification() {
  const navigate = useNavigate();
  const [activeTab, setActiveTab] = useState<'email' | 'sms'>('email');
  const [emailCode, setEmailCode] = useState('');
  const [smsCode, setSmsCode] = useState('');

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    navigate('/spark/access-number');
  };

  return (
    <>
      <link data-ev-id="ev_99a6f87c33" rel="preconnect" href="https://fonts.googleapis.com" />
      <link data-ev-id="ev_dad61679fe" rel="preconnect" href="https://fonts.gstatic.com" crossOrigin="anonymous" />
      <link data-ev-id="ev_45af8e5a35" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
      
      <div data-ev-id="ev_9b6b80814b" className="min-h-screen bg-[#2D1A2B] flex flex-col" style={{ fontFamily: "'Manrope', sans-serif" }}>
        {/* Header */}
        <header data-ev-id="ev_0b38d71252" className="w-full max-w-[1200px] mx-auto px-6 py-5 flex justify-between items-center">
          <div data-ev-id="ev_9a5721c4a5" className="flex items-center gap-2">
            <div data-ev-id="ev_a99047d797" className="w-8 h-8 bg-gradient-to-br from-[#B5467C] to-[#D17FAE] rounded-lg flex items-center justify-center">
              <Zap className="w-5 h-5 text-white" />
            </div>
            <span data-ev-id="ev_3dc189a0ca" className="text-xl font-bold text-white tracking-tight">spark</span>
          </div>
          <div data-ev-id="ev_a906c7bb57" className="flex items-center gap-2 text-[#C7B0BE] text-sm">
            <Lock className="w-4 h-4" />
            <span data-ev-id="ev_9cc1819ac3">Secure checkout</span>
          </div>
        </header>

        {/* Centered Content */}
        <div data-ev-id="ev_3f26cd5cba" className="flex-1 flex items-center justify-center px-6 pb-20">
          <div data-ev-id="ev_2fe4d9ad55"
          className="w-full max-w-[480px] bg-[#EFF0F1] rounded-[20px] p-10 text-center"
          style={{ boxShadow: '0 25px 50px -12px rgba(0, 0, 0, 0.25)' }}>
            
            {/* Icon */}
            <div data-ev-id="ev_c2d2660036" className="w-16 h-16 bg-gradient-to-br from-[#B5467C] to-[#D17FAE] rounded-full flex items-center justify-center mx-auto mb-6">
              {activeTab === 'email' ?
              <Mail className="w-8 h-8 text-white" /> :

              <Smartphone className="w-8 h-8 text-white" />
              }
            </div>

            {/* Heading */}
            <h1 data-ev-id="ev_f95a901e6a" className="text-[22px] font-bold text-[#2D1A2B] tracking-tight mb-2">
              Verify your identity
            </h1>
            <p data-ev-id="ev_82e347f4a2" className="text-[15px] text-[#5B6679] mb-8">
              Enter the verification code sent to your {activeTab === 'email' ? 'email' : 'phone'}
            </p>

            {/* Tabs */}
            <div data-ev-id="ev_055f489a21" className="flex bg-[#E2E4E7] rounded-xl p-1 mb-6">
              <button data-ev-id="ev_5ec8dd4694"
              type="button"
              onClick={() => setActiveTab('email')}
              className={`flex-1 flex items-center justify-center gap-2 py-3 rounded-lg text-sm font-semibold transition-all ${
              activeTab === 'email' ?
              'bg-white text-[#2D1A2B] shadow-sm' :
              'text-[#5B6679] hover:text-[#2D1A2B]'}`
              }>
                
                <Mail className="w-4 h-4" />
                Email
              </button>
              <button data-ev-id="ev_36667507ea"
              type="button"
              onClick={() => setActiveTab('sms')}
              className={`flex-1 flex items-center justify-center gap-2 py-3 rounded-lg text-sm font-semibold transition-all ${
              activeTab === 'sms' ?
              'bg-white text-[#2D1A2B] shadow-sm' :
              'text-[#5B6679] hover:text-[#2D1A2B]'}`
              }>
                
                <Smartphone className="w-4 h-4" />
                SMS
              </button>
            </div>

            <form data-ev-id="ev_43bdce1051" onSubmit={handleSubmit}>
              {/* Email Code Input */}
              {activeTab === 'email' &&
              <div data-ev-id="ev_c0a9278cc1" className="mb-6 text-left">
                  <label data-ev-id="ev_c78eae0a7a" className="block text-sm font-semibold text-[#2D1A2B] mb-2">Email verification code</label>
                  <input data-ev-id="ev_69a63586c5"
                type="text"
                value={emailCode}
                onChange={(e) => setEmailCode(e.target.value)}
                className="w-full px-4 py-4 border border-[#D9DFEA] rounded-xl text-[15px] bg-white text-[#2D1A2B] placeholder:text-[#2D1A2B]/40 focus:outline-none focus:border-[#B5467C] focus:ring-2 focus:ring-[#B5467C]/20 transition-all"
                placeholder="Enter code from email"
                autoFocus />
                
                  <p data-ev-id="ev_379463caf8" className="text-xs text-[#8891A3] mt-2">Check your inbox and spam folder</p>
                </div>
              }

              {/* SMS Code Input */}
              {activeTab === 'sms' &&
              <div data-ev-id="ev_0e6046a831" className="mb-6 text-left">
                  <label data-ev-id="ev_c369c3cc99" className="block text-sm font-semibold text-[#2D1A2B] mb-2">SMS verification code</label>
                  <input data-ev-id="ev_6047e0e35a"
                type="text"
                value={smsCode}
                onChange={(e) => setSmsCode(e.target.value)}
                className="w-full px-4 py-4 border border-[#D9DFEA] rounded-xl text-[15px] bg-white text-[#2D1A2B] placeholder:text-[#2D1A2B]/40 focus:outline-none focus:border-[#B5467C] focus:ring-2 focus:ring-[#B5467C]/20 transition-all"
                placeholder="Enter code from SMS"
                autoFocus />
                
                  <p data-ev-id="ev_e3ff1f4124" className="text-xs text-[#8891A3] mt-2">Code sent to your registered mobile</p>
                </div>
              }

              {/* Submit Button */}
              <button data-ev-id="ev_30294ec684"
              type="submit"
              className="w-full py-4 bg-[#B5467C] hover:bg-[#D17FAE] text-white font-bold text-[15px] rounded-xl transition-colors tracking-tight">
                
                Verify & Continue
              </button>
            </form>

            {/* Resend */}
            <p data-ev-id="ev_3eea6d5085" className="mt-5 text-sm text-[#5B6679]">
              Didn't receive the code?{' '}
              <button data-ev-id="ev_42b3c08654" className="text-[#B5467C] font-semibold hover:text-[#D17FAE]">
                Resend
              </button>
            </p>

            {/* Security Note */}
            <div data-ev-id="ev_04f2c552a4" className="flex items-center justify-center gap-2 mt-6 text-[#8891A3] text-xs">
              <Lock className="w-3.5 h-3.5" />
              <span data-ev-id="ev_7d78afd6ac">Your information is secure and encrypted</span>
            </div>
          </div>
        </div>
      </div>
    </>);

}