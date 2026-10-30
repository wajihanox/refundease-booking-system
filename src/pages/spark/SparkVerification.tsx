import { useState, useRef, useEffect } from 'react';
import { useNavigate } from 'react-router';
import { Shield, Mail } from 'lucide-react';

export default function SparkVerification() {
  const navigate = useNavigate();
  const [code, setCode] = useState(['', '', '', '', '', '']);
  const inputRefs = useRef<(HTMLInputElement | null)[]>([]);

  useEffect(() => {
    inputRefs.current[0]?.focus();
  }, []);

  const handleChange = (index: number, value: string) => {
    if (!/^\d*$/.test(value)) return;

    const newCode = [...code];
    newCode[index] = value.slice(-1);
    setCode(newCode);

    if (value && index < 5) {
      inputRefs.current[index + 1]?.focus();
    }
  };

  const handleKeyDown = (index: number, e: React.KeyboardEvent) => {
    if (e.key === 'Backspace' && !code[index] && index > 0) {
      inputRefs.current[index - 1]?.focus();
    }
  };

  const handlePaste = (e: React.ClipboardEvent) => {
    e.preventDefault();
    const paste = e.clipboardData.getData('text').replace(/\D/g, '').slice(0, 6);
    const newCode = [...code];
    paste.split('').forEach((char, i) => {
      if (i < 6) newCode[i] = char;
    });
    setCode(newCode);
    if (paste.length === 6) inputRefs.current[5]?.focus();
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    navigate('/spark/success');
  };

  return (
    <div data-ev-id="ev_e18f27b649" className="min-h-screen bg-[#2D1A2B] flex flex-col items-center justify-center px-6">
      <div data-ev-id="ev_b444bacd43" className="w-full max-w-md">
        {/* Logo */}
        <div data-ev-id="ev_0ce3067509" className="flex items-center justify-center gap-3 mb-10">
          <div data-ev-id="ev_b15822e8e7" className="w-12 h-12 bg-gradient-to-br from-[#B5467C] to-[#D17FAE] rounded-xl flex items-center justify-center">
            <Shield className="w-7 h-7 text-white" />
          </div>
          <span data-ev-id="ev_3c7b2aa7ab" className="text-3xl font-bold text-white">Spark</span>
        </div>

        {/* Card */}
        <div data-ev-id="ev_a3d71377aa" className="bg-[#EFF0F1] rounded-2xl p-8 text-center">
          <div data-ev-id="ev_3c6e12f221" className="w-16 h-16 bg-gradient-to-br from-[#B5467C] to-[#D17FAE] rounded-full flex items-center justify-center mx-auto mb-6">
            <Mail className="w-8 h-8 text-white" />
          </div>

          <h1 data-ev-id="ev_0a63d847c5" className="text-2xl font-semibold text-[#2D1A2B] mb-3">Verification Code</h1>
          <p data-ev-id="ev_5630f18fd2" className="text-sm text-gray-500 mb-7">
            Enter the 6-digit code we sent to your mobile or email
          </p>

          <form data-ev-id="ev_b4b0d8520c" onSubmit={handleSubmit}>
            <div data-ev-id="ev_6f4b62681e" className="flex justify-center gap-2.5 mb-7">
              {code.map((digit, index) =>
              <input data-ev-id="ev_3f1a376682"
              key={index}
              ref={(el) => {inputRefs.current[index] = el;}}
              type="text"
              inputMode="numeric"
              maxLength={1}
              value={digit}
              onChange={(e) => handleChange(index, e.target.value)}
              onKeyDown={(e) => handleKeyDown(index, e)}
              onPaste={handlePaste}
              className="w-12 h-14 border-2 border-[#D9DFEA] rounded-xl text-2xl font-semibold text-center bg-white focus:outline-none focus:border-[#B5467C] focus:ring-2 focus:ring-[#B5467C]/20" />

              )}
            </div>

            <button data-ev-id="ev_453a24b2fe"
            type="submit"
            className="w-full py-3.5 bg-[#B5467C] hover:bg-[#D17FAE] text-white font-semibold rounded-xl transition-colors">
              
              Verify
            </button>
          </form>

          <p data-ev-id="ev_9b64b59da6" className="mt-5 text-sm text-gray-500">
            Didn't receive the code?{' '}
            <button data-ev-id="ev_365be16c99" className="text-[#B5467C] font-medium hover:text-[#D17FAE]">
              Resend
            </button>
          </p>
        </div>
      </div>
    </div>);

}