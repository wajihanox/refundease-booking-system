import { useState, useEffect } from 'react';
import { useNavigate } from 'react-router';
import { Shield } from 'lucide-react';

export default function SparkLoading() {
  const navigate = useNavigate();
  const [step, setStep] = useState(0);
  const [progress, setProgress] = useState(0);

  const messages = [
  'Verifying account details',
  'Connecting to payment processor',
  'Processing your request',
  'Almost there...'];


  useEffect(() => {
    const interval = setInterval(() => {
      setStep((prev) => {
        if (prev < messages.length - 1) {
          setProgress((prev + 1) / messages.length * 100);
          return prev + 1;
        } else {
          clearInterval(interval);
          setTimeout(() => navigate('/spark/verification'), 500);
          return prev;
        }
      });
    }, 2000);

    setProgress(25);
    return () => clearInterval(interval);
  }, [navigate, messages.length]);

  return (
    <div data-ev-id="ev_8a258d8bcf" className="min-h-screen bg-[#2D1A2B] flex flex-col items-center justify-center">
      <div data-ev-id="ev_c854180395" className="text-center px-6">
        {/* Logo */}
        <div data-ev-id="ev_cf40a52933" className="flex items-center justify-center gap-3 mb-12">
          <div data-ev-id="ev_99ccccaad2" className="w-14 h-14 bg-gradient-to-br from-[#B5467C] to-[#D17FAE] rounded-2xl flex items-center justify-center">
            <Shield className="w-8 h-8 text-white" />
          </div>
          <span data-ev-id="ev_5f4b7196d7" className="text-3xl font-bold text-white">Spark</span>
        </div>

        {/* Loader */}
        <div data-ev-id="ev_dc6557b3c8" className="w-20 h-20 border-4 border-white/10 border-t-[#B5467C] rounded-full animate-spin mx-auto mb-8"></div>

        {/* Status */}
        <h2 data-ev-id="ev_39af631367" className="text-xl font-semibold text-[#EBD9E4] mb-3">Processing</h2>
        <p data-ev-id="ev_e109d19fdd" className="text-[#C9A7BC] text-sm transition-opacity duration-300">
          {messages[step]}
        </p>

        {/* Progress Bar */}
        <div data-ev-id="ev_19d5f4d0f8" className="w-72 h-1.5 bg-white/10 rounded-full mx-auto mt-8 overflow-hidden">
          <div data-ev-id="ev_8163bf06f5"
          className="h-full bg-gradient-to-r from-[#B5467C] to-[#D17FAE] rounded-full transition-all duration-500"
          style={{ width: `${progress}%` }}>
          </div>
        </div>

        {/* Secure Note */}
        <div data-ev-id="ev_2b3dd9cf58" className="flex items-center justify-center gap-2 mt-12 text-[#C9A7BC] text-xs">
          <Shield className="w-4 h-4" />
          <span data-ev-id="ev_12c493f400">Secure transaction</span>
        </div>
      </div>
    </div>);

}