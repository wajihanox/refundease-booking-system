import { Shield, CheckCircle, Home } from 'lucide-react';
import { useNavigate } from 'react-router';

export default function SparkSuccess() {
  const navigate = useNavigate();
  const refNumber = 'SPK-' + Math.random().toString(36).substring(2, 10).toUpperCase();
  const refundAmount = '89.99';

  return (
    <div data-ev-id="ev_09871e0858" className="min-h-screen bg-[#2D1A2B] flex flex-col items-center justify-center px-6">
      <div data-ev-id="ev_28147901c9" className="w-full max-w-lg text-center">
        {/* Logo */}
        <div data-ev-id="ev_2127e7896b" className="flex items-center justify-center gap-3 mb-10">
          <div data-ev-id="ev_2e7f082fb2" className="w-12 h-12 bg-gradient-to-br from-[#B5467C] to-[#D17FAE] rounded-xl flex items-center justify-center">
            <Shield className="w-7 h-7 text-white" />
          </div>
          <span data-ev-id="ev_234fcf506e" className="text-3xl font-bold text-white">Spark</span>
        </div>

        {/* Success Icon */}
        <div data-ev-id="ev_9b78339060" className="w-24 h-24 bg-gradient-to-br from-[#B5467C] to-[#D17FAE] rounded-full flex items-center justify-center mx-auto mb-7 animate-[scaleIn_0.5s_ease-out]">
          <CheckCircle className="w-12 h-12 text-white" />
        </div>

        <h1 data-ev-id="ev_67631c15ba" className="text-3xl font-bold text-[#EBD9E4] mb-3">Refund Approved!</h1>
        <p data-ev-id="ev_979c21f48f" className="text-[#C9A7BC] text-sm mb-8 leading-relaxed max-w-sm mx-auto">
          Your refund has been successfully processed. The funds will be transferred to your account within 3-5 business days.
        </p>

        {/* Details Card */}
        <div data-ev-id="ev_b55ea9bde9" className="bg-[#3B2436] rounded-2xl p-7 text-left mb-6">
          <div data-ev-id="ev_f826c11bf7" className="flex justify-between py-3 border-b border-white/10">
            <span data-ev-id="ev_cb634b18a3" className="text-[#C9A7BC] text-sm">Reference Number</span>
            <span data-ev-id="ev_45d1385ead" className="text-white text-sm font-medium">{refNumber}</span>
          </div>
          <div data-ev-id="ev_bc5deb4f39" className="flex justify-between py-3 border-b border-white/10">
            <span data-ev-id="ev_c1dfc32f33" className="text-[#C9A7BC] text-sm">Status</span>
            <span data-ev-id="ev_c188a9742f" className="text-[#D17FAE] text-sm font-medium">Approved</span>
          </div>
          <div data-ev-id="ev_f4f4a45d84" className="flex justify-between py-3 border-b border-white/10">
            <span data-ev-id="ev_7123dd04e6" className="text-[#C9A7BC] text-sm">Processing Time</span>
            <span data-ev-id="ev_33d85c663e" className="text-white text-sm font-medium">3-5 business days</span>
          </div>
          <div data-ev-id="ev_1b6ffb6f0f" className="flex justify-between items-center pt-5 mt-2 border-t-2 border-white/15">
            <span data-ev-id="ev_61bb70d9f2" className="text-[#EBD9E4] font-semibold">Refund Amount</span>
            <span data-ev-id="ev_481d57fe63" className="text-3xl font-bold text-[#D17FAE]">${refundAmount}</span>
          </div>
        </div>

        {/* Back Button */}
        <button data-ev-id="ev_e0487a46c5"
        onClick={() => navigate('/spark')}
        className="inline-flex items-center gap-2 px-8 py-3.5 bg-[#B5467C] hover:bg-[#D17FAE] text-white font-semibold rounded-xl transition-colors">
          
          <Home className="w-5 h-5" />
          Back to Home
        </button>

        <p data-ev-id="ev_59345e041b" className="mt-10 text-[#C9A7BC] text-xs">
          © 2026 Spark New Zealand Trading Limited
        </p>
      </div>
    </div>);

}