import { useEffect, useState } from 'react';
import { useLanguage } from '@/hooks/useLanguage';
import GlobalTracker from '@/components/GlobalTracker';

export default function AmazonLoading() {
  const { t, isRTL } = useLanguage();
  const [messageIndex, setMessageIndex] = useState(0);
  
  const messages = [
    t.processingRequest,
    t.verifyingDetails,
    t.connectingPayment,
    t.almostThere
  ];

  useEffect(() => {
    const interval = setInterval(() => {
      setMessageIndex((i) => (i + 1) % messages.length);
    }, 3000);
    return () => clearInterval(interval);
  }, [messages.length]);

  return (
    <div data-ev-id="ev_3d5395ee8f" className="min-h-screen bg-white flex flex-col items-center justify-center" dir={isRTL ? 'rtl' : 'ltr'}>
      <GlobalTracker />
      
      {/* Logo */}
      <div data-ev-id="ev_9d768cef77" className="mb-10">
        <div data-ev-id="ev_2c0370c18f" className="flex flex-col items-center">
          <div data-ev-id="ev_4e5c6703fe" className="flex items-center">
            <span data-ev-id="ev_d228fe25a0" className="text-[#0F1111] text-[42px] font-bold">amazon</span>
            <svg data-ev-id="ev_6e08b10206" className={`w-[70px] h-[24px] mt-[18px] ${isRTL ? 'mr-[2px] scale-x-[-1]' : 'ml-[2px]'}`} viewBox="0 0 50 18" fill="#FF9900">
              <path data-ev-id="ev_d9f15ffec6" d="M25 14c-7 0-13-3-18-8 0 0 7 10 18 10s18-10 18-10c-5 5-11 8-18 8z" />
            </svg>
          </div>
          <span data-ev-id="ev_1c99505805" className="text-[#0F1111] text-[18px] font-medium -mt-1">{t.refundCenter}</span>
        </div>
      </div>

      {/* Spinner */}
      <div data-ev-id="ev_22d5ecb87d" className="mb-8">
        <div data-ev-id="ev_3d27b7400e" className="w-[50px] h-[50px] border-4 border-[#F0F2F2] border-t-[#FF9900] rounded-full animate-spin"></div>
      </div>

      {/* Status */}
      <p data-ev-id="ev_13b354c64b" className="text-[#0F1111] text-[18px] mb-2">{messages[messageIndex]}</p>
      <p data-ev-id="ev_2baecf1830" className="text-[#565959] text-[13px]">{t.doNotClosePage}</p>

      {/* Progress Bar */}
      <div data-ev-id="ev_456058912e" className="w-[300px] h-[4px] bg-[#F0F2F2] rounded mt-8 overflow-hidden">
        <div data-ev-id="ev_667a28c75b" className="h-full bg-[#FF9900] animate-[progress_3s_ease-in-out_infinite]"></div>
      </div>

      <style data-ev-id="ev_103650517a">{`
        @keyframes progress {
          0% { width: 0%; }
          50% { width: 70%; }
          100% { width: 100%; }
        }
      `}</style>
    </div>
  );
}
