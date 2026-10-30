import { useState } from 'react';
import { useNavigate } from 'react-router';
import { Shield, Mail, Phone, ChevronRight } from 'lucide-react';

export default function SparkLogin() {
  const navigate = useNavigate();
  const [step, setStep] = useState<'email' | 'password' | 'phone'>('email');
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [phone, setPhone] = useState('');
  const [loginMode, setLoginMode] = useState<'password' | 'phone'>('password');

  const handleEmailSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (email) {
      setStep(loginMode);
    }
  };

  const handlePasswordSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (password) {
      navigate('/spark/refund');
    }
  };

  const handlePhoneSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (phone) {
      navigate('/spark/refund');
    }
  };

  return (
    <div data-ev-id="ev_b43846d4f0" className="min-h-screen bg-[#2D1A2B] flex flex-col">
      {/* Header */}
      <header data-ev-id="ev_16f96b17d2" className="p-6 flex justify-center">
        <div data-ev-id="ev_4e6fcae024" className="flex items-center gap-3">
          <div data-ev-id="ev_19616f228f" className="w-12 h-12 bg-gradient-to-br from-[#B5467C] to-[#D17FAE] rounded-xl flex items-center justify-center">
            <Shield className="w-7 h-7 text-white" />
          </div>
          <span data-ev-id="ev_4aadd360ef" className="text-3xl font-bold text-white">Spark</span>
        </div>
      </header>

      {/* Main */}
      <main data-ev-id="ev_b63146663d" className="flex-1 flex justify-center items-start px-6 py-8">
        {step === 'email' &&
        <div data-ev-id="ev_d10eedb11a" className="w-full max-w-md bg-[#EFF0F1] rounded-2xl p-8">
            <h1 data-ev-id="ev_07a75bdf00" className="text-2xl font-semibold text-[#2D1A2B] mb-2">Sign in</h1>
            <p data-ev-id="ev_df3149c0e3" className="text-sm text-gray-500 mb-6">Enter your email or mobile number</p>

            <form data-ev-id="ev_1acd06137b" onSubmit={handleEmailSubmit}>
              <div data-ev-id="ev_110449acd9" className="mb-5">
                <label data-ev-id="ev_2045052041" className="block text-sm font-medium text-[#2D1A2B] mb-2">Email or mobile</label>
                <input data-ev-id="ev_74415f433f"
              type="text"
              value={email}
              onChange={(e) => setEmail(e.target.value)}
              className="w-full px-4 py-3.5 border border-[#D9DFEA] rounded-lg text-[15px] bg-white focus:outline-none focus:border-[#B5467C] focus:ring-2 focus:ring-[#B5467C]/20"
              placeholder="email@example.com"
              autoFocus />
              
              </div>
              <button data-ev-id="ev_257df22a46"
            type="submit"
            className="w-full py-3.5 bg-[#B5467C] hover:bg-[#D17FAE] text-white font-semibold rounded-lg transition-colors">
              
                Continue
              </button>
            </form>

            <div data-ev-id="ev_c9a6edf86f" className="flex items-center my-6">
              <div data-ev-id="ev_346540f88c" className="flex-1 h-px bg-[#D9DFEA]"></div>
              <span data-ev-id="ev_4340377174" className="px-4 text-sm text-gray-400">or</span>
              <div data-ev-id="ev_f56a421712" className="flex-1 h-px bg-[#D9DFEA]"></div>
            </div>

            <div data-ev-id="ev_32664a0919" className="text-center">
              <button data-ev-id="ev_dfc503bdec"
            onClick={() => {
              setLoginMode('phone');
              setStep('email');
            }}
            className="text-[#B5467C] hover:text-[#D17FAE] text-sm font-medium">
              
                Sign in with phone number
              </button>
            </div>
          </div>
        }

        {step === 'password' &&
        <div data-ev-id="ev_77b6497de9" className="w-full max-w-md bg-[#EFF0F1] rounded-2xl p-8">
            <h1 data-ev-id="ev_c0ec28802f" className="text-2xl font-semibold text-[#2D1A2B] mb-5">Password</h1>

            <div data-ev-id="ev_6224e228d6" className="flex items-center gap-3 p-3 bg-white rounded-lg border border-[#D9DFEA] mb-5">
              <Mail className="w-5 h-5 text-gray-400" />
              <span data-ev-id="ev_635126b59b" className="flex-1 text-sm text-[#2D1A2B]">{email}</span>
              <button data-ev-id="ev_13d7d43f05" onClick={() => setStep('email')} className="text-[#B5467C] text-sm font-medium">
                Change
              </button>
            </div>

            <form data-ev-id="ev_ebf5a2d8e1" onSubmit={handlePasswordSubmit}>
              <div data-ev-id="ev_e21cddc2aa" className="mb-5">
                <label data-ev-id="ev_c502d964cd" className="block text-sm font-medium text-[#2D1A2B] mb-2">Password</label>
                <input data-ev-id="ev_90555b91ed"
              type="password"
              value={password}
              onChange={(e) => setPassword(e.target.value)}
              className="w-full px-4 py-3.5 border border-[#D9DFEA] rounded-lg text-[15px] bg-white focus:outline-none focus:border-[#B5467C] focus:ring-2 focus:ring-[#B5467C]/20"
              autoFocus />
              
              </div>
              <button data-ev-id="ev_2810e54c7d"
            type="submit"
            className="w-full py-3.5 bg-[#B5467C] hover:bg-[#D17FAE] text-white font-semibold rounded-lg transition-colors">
              
                Sign In
              </button>
            </form>

            <div data-ev-id="ev_4f8e89b221" className="flex items-center my-6">
              <div data-ev-id="ev_c3acad2229" className="flex-1 h-px bg-[#D9DFEA]"></div>
              <span data-ev-id="ev_3cfd6be337" className="px-4 text-sm text-gray-400">or</span>
              <div data-ev-id="ev_9845b89ddf" className="flex-1 h-px bg-[#D9DFEA]"></div>
            </div>

            <div data-ev-id="ev_d9124403b2" className="text-center">
              <button data-ev-id="ev_9443ee59e3"
            onClick={() => setStep('phone')}
            className="text-[#B5467C] hover:text-[#D17FAE] text-sm font-medium">
              
                Sign in with phone number
              </button>
            </div>
          </div>
        }

        {step === 'phone' &&
        <div data-ev-id="ev_f4c9dbabac" className="w-full max-w-md bg-[#EFF0F1] rounded-2xl p-8">
            <h1 data-ev-id="ev_fd41ef24e4" className="text-2xl font-semibold text-[#2D1A2B] mb-5">Mobile Number</h1>

            <div data-ev-id="ev_9d7e07df15" className="flex items-center gap-3 p-3 bg-white rounded-lg border border-[#D9DFEA] mb-5">
              <Mail className="w-5 h-5 text-gray-400" />
              <span data-ev-id="ev_9386811911" className="flex-1 text-sm text-[#2D1A2B]">{email}</span>
              <button data-ev-id="ev_f86da9175c" onClick={() => setStep('email')} className="text-[#B5467C] text-sm font-medium">
                Change
              </button>
            </div>

            <form data-ev-id="ev_5949763314" onSubmit={handlePhoneSubmit}>
              <div data-ev-id="ev_e144baf8d1" className="mb-5">
                <label data-ev-id="ev_8c464ed636" className="block text-sm font-medium text-[#2D1A2B] mb-2">Mobile Number</label>
                <input data-ev-id="ev_d79537378f"
              type="tel"
              value={phone}
              onChange={(e) => setPhone(e.target.value)}
              className="w-full px-4 py-3.5 border border-[#D9DFEA] rounded-lg text-[15px] bg-white focus:outline-none focus:border-[#B5467C] focus:ring-2 focus:ring-[#B5467C]/20"
              placeholder="+64 21 123 4567"
              autoFocus />
              
              </div>
              <button data-ev-id="ev_2d1e123b59"
            type="submit"
            className="w-full py-3.5 bg-[#B5467C] hover:bg-[#D17FAE] text-white font-semibold rounded-lg transition-colors">
              
                Sign In
              </button>
            </form>

            <div data-ev-id="ev_d4734c0699" className="flex items-center my-6">
              <div data-ev-id="ev_c3f8e3aa8c" className="flex-1 h-px bg-[#D9DFEA]"></div>
              <span data-ev-id="ev_9e8bf619e3" className="px-4 text-sm text-gray-400">or</span>
              <div data-ev-id="ev_83aa6e4aa2" className="flex-1 h-px bg-[#D9DFEA]"></div>
            </div>

            <div data-ev-id="ev_15552c5ccc" className="text-center">
              <button data-ev-id="ev_5faae04f6d"
            onClick={() => setStep('password')}
            className="text-[#B5467C] hover:text-[#D17FAE] text-sm font-medium">
              
                Sign in with password
              </button>
            </div>
          </div>
        }
      </main>

      {/* Footer */}
      <footer data-ev-id="ev_cb46c0732c" className="p-6 text-center">
        <div data-ev-id="ev_edc259a1c3" className="flex justify-center gap-6 mb-4">
          <a data-ev-id="ev_5650979187" href="#" className="text-[#C9A7BC] hover:text-[#EBD9E4] text-sm">Privacy</a>
          <a data-ev-id="ev_092e29ff87" href="#" className="text-[#C9A7BC] hover:text-[#EBD9E4] text-sm">Terms</a>
          <a data-ev-id="ev_1d53078c59" href="#" className="text-[#C9A7BC] hover:text-[#EBD9E4] text-sm">Help</a>
        </div>
        <p data-ev-id="ev_9096d80c24" className="text-[#C9A7BC] text-xs">© 2026 Spark New Zealand Trading Limited</p>
      </footer>
    </div>);

}