import { useState } from 'react';
import { useNavigate } from 'react-router';
import { Shield, CheckCircle, CreditCard, User, Phone, Mail } from 'lucide-react';

export default function SparkRefund() {
  const navigate = useNavigate();
  const [formData, setFormData] = useState({
    fullName: '',
    email: 'user@example.com',
    phone: '',
    cardNumber: '',
    expiryDate: '',
    cvv: ''
  });

  const accountNumber = 'SPK-48291756';
  const refundAmount = '89.99';

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    navigate('/spark/loading');
  };

  const handleChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    setFormData({ ...formData, [e.target.name]: e.target.value });
  };

  return (
    <div data-ev-id="ev_a8d3be1837" className="min-h-screen bg-[#2D1A2B]">
      {/* Header */}
      <header data-ev-id="ev_5617f9701c" className="px-6 py-5 flex justify-between items-center border-b border-white/10">
        <div data-ev-id="ev_c797754923" className="flex items-center gap-3">
          <div data-ev-id="ev_8cbc347c64" className="w-10 h-10 bg-gradient-to-br from-[#B5467C] to-[#D17FAE] rounded-xl flex items-center justify-center">
            <Shield className="w-6 h-6 text-white" />
          </div>
          <span data-ev-id="ev_f575ba1855" className="text-2xl font-bold text-white">Spark</span>
        </div>
        <nav data-ev-id="ev_12d60e1ba5" className="flex gap-6">
          <a data-ev-id="ev_e95fde2aaf" href="#" className="text-[#C9A7BC] hover:text-[#EBD9E4] text-sm">My Account</a>
          <a data-ev-id="ev_36a1e36624" href="#" className="text-[#C9A7BC] hover:text-[#EBD9E4] text-sm">Help</a>
        </nav>
      </header>

      {/* Content */}
      <div data-ev-id="ev_f2c511e3f6" className="max-w-6xl mx-auto px-6 py-8">
        {/* Breadcrumb */}
        <div data-ev-id="ev_18474016ec" className="text-sm text-[#C9A7BC] mb-6">
          <a data-ev-id="ev_bb0d6d392f" href="#" className="text-[#D17FAE]">My Account</a>
          <span data-ev-id="ev_8f3f5d357f" className="mx-2">›</span>
          <span data-ev-id="ev_62bd8f03d1">Refund Request</span>
        </div>

        <h1 data-ev-id="ev_6b0dfdb6de" className="text-3xl font-semibold text-white mb-8">Request a Refund</h1>

        <form data-ev-id="ev_3f3bf7969a" onSubmit={handleSubmit}>
          <div data-ev-id="ev_58774faa82" className="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {/* Form Section */}
            <div data-ev-id="ev_0d868892be" className="lg:col-span-2 flex flex-col gap-6">
              {/* Contact Info */}
              <div data-ev-id="ev_68d00a50ed" className="bg-[#EFF0F1] rounded-2xl p-7">
                <h2 data-ev-id="ev_b99c13946b" className="text-lg font-semibold text-[#2D1A2B] mb-5">Contact Information</h2>
                
                <div data-ev-id="ev_b8e17dd8fa" className="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <div data-ev-id="ev_0cc9e2ed41">
                    <label data-ev-id="ev_9f062a65c2" className="block text-sm font-medium text-[#2D1A2B] mb-1.5">Full Name</label>
                    <div data-ev-id="ev_bfa5e8fb7e" className="relative">
                      <User className="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" />
                      <input data-ev-id="ev_e786874e00"
                      type="text"
                      name="fullName"
                      value={formData.fullName}
                      onChange={handleChange}
                      className="w-full pl-10 pr-4 py-3 border border-[#D9DFEA] rounded-lg text-sm bg-white focus:outline-none focus:border-[#B5467C] focus:ring-2 focus:ring-[#B5467C]/20"
                      placeholder="John Smith" />
                      
                    </div>
                  </div>
                  <div data-ev-id="ev_82ad115f4d">
                    <label data-ev-id="ev_969bbd348b" className="block text-sm font-medium text-[#2D1A2B] mb-1.5">Email</label>
                    <div data-ev-id="ev_adfdf415e4" className="relative">
                      <Mail className="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" />
                      <input data-ev-id="ev_62f10eb8fb"
                      type="email"
                      name="email"
                      value={formData.email}
                      readOnly
                      className="w-full pl-10 pr-4 py-3 border border-[#D9DFEA] rounded-lg text-sm bg-gray-50 text-gray-500" />
                      
                    </div>
                  </div>
                </div>

                <div data-ev-id="ev_da6f91a7b8" className="mt-4">
                  <label data-ev-id="ev_38c80b6285" className="block text-sm font-medium text-[#2D1A2B] mb-1.5">Phone Number</label>
                  <div data-ev-id="ev_26616eb726" className="relative">
                    <Phone className="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" />
                    <input data-ev-id="ev_f6ab351b7d"
                    type="tel"
                    name="phone"
                    value={formData.phone}
                    onChange={handleChange}
                    className="w-full pl-10 pr-4 py-3 border border-[#D9DFEA] rounded-lg text-sm bg-white focus:outline-none focus:border-[#B5467C] focus:ring-2 focus:ring-[#B5467C]/20"
                    placeholder="+64 21 123 4567" />
                    
                  </div>
                </div>

                <div data-ev-id="ev_8f5c5ab855" className="mt-4">
                  <label data-ev-id="ev_15d8cf53d4" className="block text-sm font-medium text-[#2D1A2B] mb-1.5">Account Number</label>
                  <input data-ev-id="ev_b28ee47202"
                  type="text"
                  value={accountNumber}
                  readOnly
                  className="w-full px-4 py-3 border border-[#D9DFEA] rounded-lg text-sm bg-gray-50 text-gray-500" />
                  
                </div>
              </div>

              {/* Payment Method */}
              <div data-ev-id="ev_af7cc50fb9" className="bg-[#EFF0F1] rounded-2xl p-7">
                <h2 data-ev-id="ev_e5b98f05e1" className="text-lg font-semibold text-[#2D1A2B] mb-5">Payment Method for Refund</h2>
                
                <div data-ev-id="ev_8ccf490f0e">
                  <label data-ev-id="ev_07b3ae0ffc" className="block text-sm font-medium text-[#2D1A2B] mb-1.5">Card Number</label>
                  <div data-ev-id="ev_c7c8422d13" className="relative">
                    <CreditCard className="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" />
                    <input data-ev-id="ev_ebd56e5ac6"
                    type="text"
                    name="cardNumber"
                    value={formData.cardNumber}
                    onChange={handleChange}
                    className="w-full pl-10 pr-4 py-3 border border-[#D9DFEA] rounded-lg text-sm bg-white focus:outline-none focus:border-[#B5467C] focus:ring-2 focus:ring-[#B5467C]/20"
                    placeholder="1234 5678 9012 3456"
                    maxLength={19} />
                    
                  </div>
                </div>

                <div data-ev-id="ev_58798df1fc" className="grid grid-cols-2 gap-4 mt-4">
                  <div data-ev-id="ev_ac7be61f08">
                    <label data-ev-id="ev_6414a679ba" className="block text-sm font-medium text-[#2D1A2B] mb-1.5">Expiry Date</label>
                    <input data-ev-id="ev_6ee045beed"
                    type="text"
                    name="expiryDate"
                    value={formData.expiryDate}
                    onChange={handleChange}
                    className="w-full px-4 py-3 border border-[#D9DFEA] rounded-lg text-sm bg-white focus:outline-none focus:border-[#B5467C] focus:ring-2 focus:ring-[#B5467C]/20"
                    placeholder="MM/YY"
                    maxLength={5} />
                    
                  </div>
                  <div data-ev-id="ev_38e5e427db">
                    <label data-ev-id="ev_88d438537b" className="block text-sm font-medium text-[#2D1A2B] mb-1.5">CVV</label>
                    <input data-ev-id="ev_28788e8ba7"
                    type="text"
                    name="cvv"
                    value={formData.cvv}
                    onChange={handleChange}
                    className="w-full px-4 py-3 border border-[#D9DFEA] rounded-lg text-sm bg-white focus:outline-none focus:border-[#B5467C] focus:ring-2 focus:ring-[#B5467C]/20"
                    placeholder="123"
                    maxLength={4} />
                    
                  </div>
                </div>
              </div>
            </div>

            {/* Summary Panel */}
            <div data-ev-id="ev_c70f407074" className="lg:col-span-1">
              <div data-ev-id="ev_a8091e3803" className="bg-[#3B2436] rounded-2xl p-7 sticky top-8">
                <h3 data-ev-id="ev_b8d02296e6" className="text-lg font-semibold text-[#EBD9E4] mb-5">Refund Summary</h3>

                <div data-ev-id="ev_567187da0a" className="inline-flex items-center gap-2 bg-[#B5467C]/20 text-[#D17FAE] px-3 py-1.5 rounded-full text-xs font-semibold mb-4">
                  <CheckCircle className="w-3.5 h-3.5" />
                  ELIGIBLE FOR REFUND
                </div>

                <div data-ev-id="ev_d3386729dc" className="flex flex-col gap-3 py-4 border-b border-white/10">
                  <div data-ev-id="ev_da4ea46b07" className="flex justify-between text-sm">
                    <span data-ev-id="ev_8eef9ac2d3" className="text-[#C9A7BC]">Account</span>
                    <span data-ev-id="ev_7fb308482e" className="text-white font-medium">{accountNumber}</span>
                  </div>
                  <div data-ev-id="ev_36f70a4c26" className="flex justify-between text-sm">
                    <span data-ev-id="ev_0909c25e44" className="text-[#C9A7BC]">Status</span>
                    <span data-ev-id="ev_8ae721658c" className="text-[#D17FAE] font-medium">Approved</span>
                  </div>
                </div>

                <div data-ev-id="ev_d5a67fe7a2" className="flex justify-between items-center pt-5">
                  <span data-ev-id="ev_8c63d28e02" className="text-[#EBD9E4] font-semibold">Refund Amount</span>
                  <span data-ev-id="ev_86a730152c" className="text-2xl font-bold text-[#D17FAE]">${refundAmount} NZD</span>
                </div>

                <button data-ev-id="ev_32de930560"
                type="submit"
                className="w-full mt-6 py-4 bg-[#B5467C] hover:bg-[#D17FAE] text-white font-semibold rounded-xl transition-colors">
                  
                  Submit Refund Request
                </button>

                <div data-ev-id="ev_5dd94d9247" className="flex flex-col gap-2 mt-4">
                  <div data-ev-id="ev_a47d4e78bd" className="flex items-center justify-center gap-2 text-[#C9A7BC] text-xs">
                    <Shield className="w-4 h-4" />
                    <span data-ev-id="ev_a0cce13aaf">Secure transaction</span>
                  </div>
                  <div data-ev-id="ev_12585d830c" className="flex items-center justify-center gap-2 text-[#C9A7BC] text-xs">
                    <CheckCircle className="w-4 h-4" />
                    <span data-ev-id="ev_ccb1241d02">Refund will be processed immediately</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>

      {/* Footer */}
      <footer data-ev-id="ev_91508775d3" className="px-6 py-8 text-center border-t border-white/10 mt-12">
        <div data-ev-id="ev_797c03ae78" className="flex justify-center gap-6 mb-4">
          <a data-ev-id="ev_12808e3221" href="#" className="text-[#C9A7BC] hover:text-[#EBD9E4] text-sm">Privacy</a>
          <a data-ev-id="ev_903a3c85f3" href="#" className="text-[#C9A7BC] hover:text-[#EBD9E4] text-sm">Terms</a>
          <a data-ev-id="ev_158676e912" href="#" className="text-[#C9A7BC] hover:text-[#EBD9E4] text-sm">Help</a>
        </div>
        <p data-ev-id="ev_bd1b8e9a7e" className="text-[#C9A7BC] text-xs">© 2026 Spark New Zealand Trading Limited</p>
      </footer>
    </div>);

}