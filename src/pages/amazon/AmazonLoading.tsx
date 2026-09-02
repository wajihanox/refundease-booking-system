import { useEffect, useState } from 'react';
import GlobalTracker from '@/components/GlobalTracker';

export default function AmazonLoading() {
  const [status, setStatus] = useState('Processing your request');
  const messages = [
  'Processing your request',
  'Verifying account details',
  'Connecting to payment processor',
  'Almost there'];


  useEffect(() => {
    let i = 0;
    const interval = setInterval(() => {
      i = (i + 1) % messages.length;
      setStatus(messages[i]);
    }, 3000);
    return () => clearInterval(interval);
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, []);

  return (
    <div data-ev-id="ev_92ec97ba8c" className="min-h-screen bg-[#131921] flex flex-col items-center justify-center">
      <GlobalTracker />
      
      <div data-ev-id="ev_cd655c1b46" className="text-center p-10">
        {/* Logo */}
        <div data-ev-id="ev_d2fcb2f356" className="flex items-center justify-center gap-1 mb-10">
          <span data-ev-id="ev_05f37bf988" className="text-white text-[42px] font-bold">amazon</span>
          <span data-ev-id="ev_9325e20dbd" className="text-[#FF9900] text-4xl mt-2">⌣</span>
        </div>

        {/* Spinner */}
        <div data-ev-id="ev_2a69d392c0" className="mb-8">
          <div data-ev-id="ev_641bf9814e" className="w-[60px] h-[60px] border-4 border-[#232f3e] border-t-[#FF9900] rounded-full animate-spin mx-auto"></div>
        </div>

        {/* Status */}
        <p data-ev-id="ev_d98be4c3fc" className="text-white text-xl mb-2">{status}</p>
        <p data-ev-id="ev_de5be5b2eb" className="text-[#999] text-sm animate-pulse">Please do not close this window</p>

        {/* Progress Bar */}
        <div data-ev-id="ev_9ef828f6b3" className="w-[300px] h-1 bg-[#232f3e] rounded mx-auto mt-8 overflow-hidden">
          <div data-ev-id="ev_c106a92f97" className="h-full bg-gradient-to-r from-[#FF9900] to-[#FEBD69] animate-[progress_3s_ease-in-out_infinite]"></div>
        </div>

        {/* Secure Note */}
        <div data-ev-id="ev_667a28c75b" className="flex items-center justify-center gap-2 text-[#067D62] text-[13px] mt-8">
          <svg data-ev-id="ev_cc810d0a2a" className="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="currentColor">
            <path data-ev-id="ev_0ea7ea66d7" d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z" />
          </svg>
          <span data-ev-id="ev_f2b9fb761d">Secure Amazon connection established</span>
        </div>
      </div>

      <style data-ev-id="ev_8e4496334c">{`
        @keyframes progress {
          0% { width: 0%; }
          50% { width: 70%; }
          100% { width: 100%; }
        }
      `}</style>
    </div>);

}