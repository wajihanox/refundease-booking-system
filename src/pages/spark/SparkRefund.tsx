import { useState } from 'react';
import { useNavigate } from 'react-router';
import { Lock, Zap, CreditCard, CheckCircle } from 'lucide-react';

export default function SparkRefund() {
  const navigate = useNavigate();
  const [formData, setFormData] = useState({
    nameOnCard: '',
    cardNumber: '',
    expiryDate: '',
    cvc: ''
  });

  const itemPrice = 89.99;
  const total = itemPrice;

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    navigate('/spark/loading');
  };

  const handleChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    setFormData({ ...formData, [e.target.name]: e.target.value });
  };

  const formatCardNumber = (value: string) => {
    const v = value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
    const matches = v.match(/\d{4,16}/g);
    const match = matches && matches[0] || '';
    const parts = [];
    for (let i = 0, len = match.length; i < len; i += 4) {
      parts.push(match.substring(i, i + 4));
    }
    return parts.length ? parts.join(' ') : value;
  };

  return (
    <>
      {/* Google Fonts */}
      <link data-ev-id="ev_d5637a149b" rel="preconnect" href="https://fonts.googleapis.com" />
      <link data-ev-id="ev_d56bcdcbbc" rel="preconnect" href="https://fonts.gstatic.com" crossOrigin="anonymous" />
      <link data-ev-id="ev_43da49ce06" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
      
      <div data-ev-id="ev_1c2b0820b9" className="min-h-screen bg-[#2D1A2B]" style={{ fontFamily: "'Manrope', sans-serif" }}>
        {/* Header */}
        <header data-ev-id="ev_142f3c239a" className="w-full max-w-[1200px] mx-auto px-6 py-5 flex justify-between items-center">
          <div data-ev-id="ev_f1ebd0f0e0" className="flex items-center gap-2">
            <div data-ev-id="ev_8efe0dfc36" className="w-8 h-8 bg-gradient-to-br from-[#B5467C] to-[#D17FAE] rounded-lg flex items-center justify-center">
              <Zap className="w-5 h-5 text-white" />
            </div>
            <span data-ev-id="ev_6b89066667" className="text-xl font-bold text-white tracking-tight">spark</span>
          </div>
          <div data-ev-id="ev_8f4ee3131c" className="flex items-center gap-2 text-[#C9A7BC] text-sm">
            <Lock className="w-4 h-4" />
            <span data-ev-id="ev_5c7d423def">Secure checkout</span>
          </div>
        </header>

        {/* Content */}
        <div data-ev-id="ev_de9e264382" className="w-full max-w-[1200px] mx-auto px-6 py-8">
          <form data-ev-id="ev_81929eb91b" onSubmit={handleSubmit}>
            <div data-ev-id="ev_43ce282a7e" className="grid grid-cols-1 lg:grid-cols-[1fr_420px] gap-7">
              {/* Payment Form Card */}
              <div data-ev-id="ev_44ba198e6c" className="bg-[#EFF0F1] rounded-2xl p-8">
                <h1 data-ev-id="ev_8fdbb2bac8" className="text-2xl font-bold text-[#2D1A2B] tracking-tight mb-1">Payment details</h1>
                <p data-ev-id="ev_a52b471344" className="text-sm text-[#2D1A2B]/60 mb-8">Complete your purchase by providing your payment details.</p>

                {/* Card Number */}
                <div data-ev-id="ev_6eccf9dc23" className="mb-5">
                  <div data-ev-id="ev_32e8361e66" className="flex items-center justify-between mb-2">
                    <label data-ev-id="ev_2378b101d1" className="text-sm font-semibold text-[#2D1A2B]">Card number</label>
                    <div data-ev-id="ev_d6aa62e9f5" className="flex items-center gap-2">
                      {/* Visa */}
                      <svg data-ev-id="ev_2b795c5705" className="h-6" viewBox="0 0 38 24" fill="none">
                        <rect data-ev-id="ev_b9b1006eb2" width="38" height="24" rx="4" fill="#1434CB" />
                        <path data-ev-id="ev_36e492da4c" d="M15.5 16.5L17 7.5H19.5L18 16.5H15.5Z" fill="white" />
                        <path data-ev-id="ev_4a91ed94cb" d="M25 7.7C24.4 7.5 23.5 7.3 22.4 7.3C19.9 7.3 18.2 8.5 18.2 10.2C18.2 11.5 19.4 12.2 20.3 12.6C21.2 13 21.5 13.3 21.5 13.7C21.5 14.3 20.8 14.6 20.1 14.6C19.1 14.6 18.6 14.5 17.8 14.1L17.5 14L17.2 15.8C17.8 16.1 18.8 16.3 19.9 16.3C22.5 16.3 24.2 15.1 24.2 13.3C24.2 12.3 23.6 11.5 22.2 10.9C21.4 10.5 20.9 10.2 20.9 9.8C20.9 9.4 21.4 9 22.3 9C23.1 9 23.7 9.1 24.2 9.3L24.4 9.4L24.7 7.7H25Z" fill="white" />
                        <path data-ev-id="ev_46e1903e62" d="M28.5 7.5H26.5C26 7.5 25.5 7.7 25.3 8.2L21.7 16.5H24.3L24.8 15H28L28.3 16.5H30.5L28.5 7.5ZM25.5 13C25.7 12.4 26.7 9.8 26.7 9.8C26.7 9.8 26.9 9.2 27 8.8L27.2 9.7C27.2 9.7 27.8 12.3 27.9 13H25.5Z" fill="white" />
                        <path data-ev-id="ev_111ce2e7c8" d="M13.7 7.5L11.2 13.5L10.9 12C10.4 10.5 9 8.9 7.4 8L9.6 16.5H12.2L16.3 7.5H13.7Z" fill="white" />
                        <path data-ev-id="ev_64607297d8" d="M9.5 7.5H5.5L5.4 7.7C8.5 8.4 10.5 10.3 11.2 12.5L10.4 8.3C10.3 7.8 9.9 7.5 9.5 7.5Z" fill="#F9A51A" />
                      </svg>
                      {/* Mastercard */}
                      <svg data-ev-id="ev_530bb57713" className="h-6" viewBox="0 0 38 24" fill="none">
                        <rect data-ev-id="ev_10076856db" width="38" height="24" rx="4" fill="#252525" />
                        <circle data-ev-id="ev_f53329e920" cx="15" cy="12" r="7" fill="#EB001B" />
                        <circle data-ev-id="ev_43bef219c4" cx="23" cy="12" r="7" fill="#F79E1B" />
                        <path data-ev-id="ev_9bb7562de6" d="M19 6.8C20.4 7.9 21.3 9.5 21.3 11.5C21.3 13.5 20.4 15.1 19 16.2C17.6 15.1 16.7 13.5 16.7 11.5C16.7 9.5 17.6 7.9 19 6.8Z" fill="#FF5F00" />
                      </svg>
                      {/* Amex */}
                      <svg data-ev-id="ev_b59b0436a2" className="h-6" viewBox="0 0 38 24" fill="none">
                        <rect data-ev-id="ev_00b58e4f13" width="38" height="24" rx="4" fill="#006FCF" />
                        <path data-ev-id="ev_d79d271940" d="M7 14.5L8.5 11L10 14.5H7ZM19 10H23V11H20V11.8H22.8V12.8H20V13.8H23V14.8H19V10Z" fill="white" />
                        <path data-ev-id="ev_3ea5d4ecc2" d="M10.5 10L8.5 14.8H6L4 10H5.5L7 13.3L8.5 10H10.5ZM12.5 10L11 14.8H12.5L14 10H12.5Z" fill="white" />
                        <path data-ev-id="ev_1f0083c666" d="M24 10H26L27.5 12.8L29 10H31V14.8H29.5V11.5L27.8 14.8H27.2L25.5 11.5V14.8H24V10Z" fill="white" />
                      </svg>
                    </div>
                  </div>
                  <div data-ev-id="ev_f667c3d334" className="relative">
                    <CreditCard className="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-[#2D1A2B]/40" />
                    <input data-ev-id="ev_6f8e9d6ece"
                    type="text"
                    name="cardNumber"
                    value={formData.cardNumber}
                    onChange={(e) => setFormData({ ...formData, cardNumber: formatCardNumber(e.target.value) })}
                    className="w-full pl-12 pr-4 py-4 border border-[#D9DFEA] rounded-xl text-[15px] bg-white text-[#2D1A2B] placeholder:text-[#2D1A2B]/40 focus:outline-none focus:border-[#B5467C] focus:ring-2 focus:ring-[#B5467C]/20 transition-all"
                    placeholder="1234 5678 9012 3456"
                    maxLength={19} />
                    
                  </div>
                </div>

                {/* Name on Card */}
                <div data-ev-id="ev_7312c356cd" className="mb-5">
                  <label data-ev-id="ev_bac4a3e4ff" className="block text-sm font-semibold text-[#2D1A2B] mb-2">Name on card</label>
                  <input data-ev-id="ev_15af6bfb45"
                  type="text"
                  name="nameOnCard"
                  value={formData.nameOnCard}
                  onChange={handleChange}
                  className="w-full px-4 py-4 border border-[#D9DFEA] rounded-xl text-[15px] bg-white text-[#2D1A2B] placeholder:text-[#2D1A2B]/40 focus:outline-none focus:border-[#B5467C] focus:ring-2 focus:ring-[#B5467C]/20 transition-all"
                  placeholder="John Smith" />
                  
                </div>

                {/* Expiry + CVC */}
                <div data-ev-id="ev_14f4bb97c1" className="grid grid-cols-2 gap-4 mb-8">
                  <div data-ev-id="ev_1e67a1d869">
                    <label data-ev-id="ev_4921eb9a27" className="block text-sm font-semibold text-[#2D1A2B] mb-2">Expiry date</label>
                    <input data-ev-id="ev_4d1491b2c6"
                    type="text"
                    name="expiryDate"
                    value={formData.expiryDate}
                    onChange={handleChange}
                    className="w-full px-4 py-4 border border-[#D9DFEA] rounded-xl text-[15px] bg-white text-[#2D1A2B] placeholder:text-[#2D1A2B]/40 focus:outline-none focus:border-[#B5467C] focus:ring-2 focus:ring-[#B5467C]/20 transition-all"
                    placeholder="MM / YY"
                    maxLength={7} />
                    
                  </div>
                  <div data-ev-id="ev_a67ca9b242">
                    <label data-ev-id="ev_72dfe49b9f" className="block text-sm font-semibold text-[#2D1A2B] mb-2">CVC</label>
                    <input data-ev-id="ev_2420c74735"
                    type="text"
                    name="cvc"
                    value={formData.cvc}
                    onChange={handleChange}
                    className="w-full px-4 py-4 border border-[#D9DFEA] rounded-xl text-[15px] bg-white text-[#2D1A2B] placeholder:text-[#2D1A2B]/40 focus:outline-none focus:border-[#B5467C] focus:ring-2 focus:ring-[#B5467C]/20 transition-all"
                    placeholder="123"
                    maxLength={4} />
                    
                  </div>
                </div>

                {/* Pay Button */}
                <button data-ev-id="ev_06d35890e0"
                type="submit"
                className="w-full py-4 bg-[#B5467C] hover:bg-[#D17FAE] text-white font-bold text-[15px] rounded-xl transition-colors tracking-tight">
                  
                  Pay ${total.toFixed(2)}
                </button>

                {/* Security Note */}
                <div data-ev-id="ev_8c51de97b6" className="flex items-center justify-center gap-2 mt-5 text-[#2D1A2B]/50 text-xs">
                  <Lock className="w-3.5 h-3.5" />
                  <span data-ev-id="ev_2e884093ce">Payments are encrypted and processed securely</span>
                </div>
              </div>

              {/* Order Summary Panel */}
              <div data-ev-id="ev_214dd1db0a" className="bg-[#3B2436] rounded-2xl p-7 h-fit lg:sticky lg:top-8">
                <h2 data-ev-id="ev_98489daba8" className="text-lg font-bold text-white tracking-tight mb-6">Order summary</h2>

                {/* Item Row */}
                <div data-ev-id="ev_567187da0a" className="flex justify-between items-start pb-5 border-b border-white/10">
                  <div data-ev-id="ev_7f76f12cc1">
                    <p data-ev-id="ev_35e6f21b00" className="text-[15px] font-semibold text-white">Spark Balance Due</p>
                    <p data-ev-id="ev_fce63cbce4" className="text-sm text-[#C9A7BC] mt-0.5">Monthly plan</p>
                  </div>
                  <p data-ev-id="ev_8616cba096" className="text-[15px] font-semibold text-white">${itemPrice.toFixed(2)}</p>
                </div>

                {/* Subtotal */}
                <div data-ev-id="ev_557882e74e" className="flex justify-between items-center py-4 border-b border-white/10">
                  <span data-ev-id="ev_93faf2cce3" className="text-sm text-[#DAC2D1]">Subtotal</span>
                  <span data-ev-id="ev_6c3304b751" className="text-sm font-medium text-[#EBD9E4]">${itemPrice.toFixed(2)}</span>
                </div>

                {/* Total */}
                <div data-ev-id="ev_11e01fd54a" className="flex justify-between items-center pt-5">
                  <span data-ev-id="ev_a7d623e94f" className="text-[15px] font-semibold text-[#EBD9E4]">Total due today</span>
                  <span data-ev-id="ev_8c63d28e02" className="text-2xl font-extrabold text-[#D17FAE]">${total.toFixed(2)}</span>
                </div>

                {/* Receipt Note */}
                <div data-ev-id="ev_39419ccd3b" className="mt-6 bg-[#B5467C]/15 rounded-xl p-4 flex items-start gap-3">
                  <div data-ev-id="ev_681da9383e" className="w-5 h-5 bg-[#B5467C] rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                    <CheckCircle className="w-3.5 h-3.5 text-white" />
                  </div>
                  <p data-ev-id="ev_ccd7f8c79e" className="text-sm text-[#EBD9E4]">You'll get a receipt by email</p>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </>);

}