import { CheckCircle } from 'lucide-react';
import { useLanguage } from '@/hooks/useLanguage';

export default function AmazonSuccess() {
  const { t, isRTL } = useLanguage();
  const orderId = '402-8374652-9173845';
  const amount = '149.99';
  const currency = 'USD';

  return (
    <div data-ev-id="ev_c7bffc48df" className="min-h-screen bg-white flex flex-col" dir={isRTL ? 'rtl' : 'ltr'}>
      {/* Header */}
      <div data-ev-id="ev_00701c9f39" className="border-b border-[#e7e7e7] py-3 px-4">
        <div data-ev-id="ev_e6c1a3841a" className="max-w-[1000px] mx-auto flex items-center">
          <div data-ev-id="ev_bada29f5d4" className="flex items-center gap-2">
            <div data-ev-id="ev_8f67be96df" className="flex items-center">
              <span data-ev-id="ev_698e30148d" className="text-[#0F1111] text-[24px] font-bold">amazon</span>
              <svg data-ev-id="ev_7eab67d5cf" className={`w-[40px] h-[14px] mt-[10px] ${isRTL ? 'mr-[2px] scale-x-[-1]' : 'ml-[2px]'}`} viewBox="0 0 50 18" fill="#FF9900">
                <path data-ev-id="ev_9f10e995f1" d="M25 14c-7 0-13-3-18-8 0 0 7 10 18 10s18-10 18-10c-5 5-11 8-18 8z" />
              </svg>
            </div>
            <span data-ev-id="ev_ed74d5c7d2" className={`text-[#565959] text-[14px] ${isRTL ? 'border-r pr-2 mr-1' : 'border-l pl-2 ml-1'} border-[#DDD]`}>{t.refundCenter}</span>
          </div>
        </div>
      </div>

      {/* Content */}
      <div data-ev-id="ev_860869d89f" className="flex-1 max-w-[600px] mx-auto w-full px-4 py-8">
        <div data-ev-id="ev_227049fb55" className="border border-[#D5D9D9] rounded-lg overflow-hidden">
          {/* Success Header */}
          <div data-ev-id="ev_3b4cc3f693" className="bg-[#F0F2F2] p-6 text-center border-b border-[#D5D9D9]">
            <div data-ev-id="ev_4fcdbd3c4d" className="w-16 h-16 bg-[#067D62] rounded-full flex items-center justify-center mx-auto mb-4">
              <CheckCircle className="w-8 h-8 text-white" />
            </div>
            <h1 data-ev-id="ev_94df199d29" className="text-[22px] font-bold text-[#067D62] mb-1">{t.refundApproved}</h1>
            <p data-ev-id="ev_04e17cb0f6" className="text-[#565959] text-[13px]">{t.refundBeingProcessed}</p>
          </div>

          {/* Details */}
          <div data-ev-id="ev_e2ef43e0bb" className="p-6">
            <div data-ev-id="ev_8874a6dbd7" className="bg-[#F7F8F8] rounded-lg p-4 mb-5">
              <div data-ev-id="ev_63e81cc48f" className="flex justify-between py-2 border-b border-[#e7e7e7] text-[13px]">
                <span data-ev-id="ev_92e02e987e" className="text-[#565959]">{t.orderId}:</span>
                <span data-ev-id="ev_63f69496f3" className="font-mono text-[#0F1111]" dir="ltr">{orderId}</span>
              </div>
              <div data-ev-id="ev_596ceb343a" className="flex justify-between py-2 border-b border-[#e7e7e7] text-[13px]">
                <span data-ev-id="ev_ed21c42c5b" className="text-[#565959]">{t.refundAmount}:</span>
                <span data-ev-id="ev_717d2e52fb" className="font-bold text-[#067D62]" dir="ltr">{currency} {amount}</span>
              </div>
              <div data-ev-id="ev_04ef0221d4" className="flex justify-between py-2 border-b border-[#e7e7e7] text-[13px]">
                <span data-ev-id="ev_8ee74d2b4b" className="text-[#565959]">{t.status}:</span>
                <span data-ev-id="ev_b3937384ed" className="text-[#067D62] font-medium">✓ {t.approved}</span>
              </div>
              <div data-ev-id="ev_2e662cea49" className="flex justify-between py-2 text-[13px]">
                <span data-ev-id="ev_119e17c6a0" className="text-[#565959]">{t.estimatedTime.split(':')[0]}:</span>
                <span data-ev-id="ev_baf50882a5" className="text-[#0F1111]">{t.estimatedTime.split(':')[1] || '3-5 business days'}</span>
              </div>
            </div>

            <p data-ev-id="ev_b4af749ae4" className="text-[13px] text-[#565959] mb-5 text-center">
              {t.confirmationEmailSent}
            </p>

            <a data-ev-id="ev_50bc7a3130"
              href="/amazon"
              className="block w-full text-center py-[10px] bg-[#FFD814] hover:bg-[#F7CA00] border border-[#FCD200] rounded-[8px] text-[13px] text-[#0F1111] font-medium no-underline">
              {t.returnToHome}
            </a>
          </div>
        </div>

        {/* Info Box */}
        <div data-ev-id="ev_e904c6f850" className="bg-[#FEF8F2] border border-[#FCD200] rounded-lg p-4 mt-5">
          <p data-ev-id="ev_c7c943c946" className="text-[13px] text-[#0F1111]">
            <strong data-ev-id="ev_e9e4805465">{t.whatsNext}</strong> {t.refundProcessingInfo}
          </p>
        </div>
      </div>

      {/* Footer */}
      <div data-ev-id="ev_bdfcab9a8c" className="border-t border-[#e7e7e7] mt-auto">
        <div data-ev-id="ev_9ff2be3fa9" className="text-center py-6">
          <div data-ev-id="ev_99b88355e7" className="flex justify-center gap-6 text-[11px] mb-2">
            <a data-ev-id="ev_be2cfa023b" href="#" className="text-[#0066c0] hover:underline">{t.conditionsOfUse}</a>
            <a data-ev-id="ev_b03e363731" href="#" className="text-[#0066c0] hover:underline">{t.privacyNotice}</a>
            <a data-ev-id="ev_2fed438eda" href="#" className="text-[#0066c0] hover:underline">{t.help}</a>
          </div>
          <p data-ev-id="ev_c955cf8db2" className="text-[11px] text-[#555]">© 1996-2026, Amazon.com, Inc.</p>
        </div>
      </div>
    </div>
  );
}
