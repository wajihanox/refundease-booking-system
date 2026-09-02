import { CheckCircle } from 'lucide-react';

export default function AmazonSuccess() {
  const orderId = '402-8374652-9173845';
  const amount = '149.99';
  const currency = 'USD';

  return (
    <div data-ev-id="ev_c7bffc48df" className="min-h-screen bg-[#eaeded]">
      {/* Header */}
      <div data-ev-id="ev_00701c9f39" className="bg-[#131921] py-3 px-5">
        <div data-ev-id="ev_e6c1a3841a" className="max-w-[1000px] mx-auto flex items-center gap-5">
          <div data-ev-id="ev_bada29f5d4" className="flex items-center gap-1">
            <span data-ev-id="ev_5058e789fd" className="text-white text-[26px] font-bold">amazon</span>
            <span data-ev-id="ev_a9b8289e92" className="text-[#FF9900] text-xl">⌣</span>
          </div>
          <span data-ev-id="ev_f47750f2c2" className="text-[#ccc] text-xs">Refund Center</span>
        </div>
      </div>

      {/* Content */}
      <div data-ev-id="ev_6b9e41b1a7" className="max-w-[600px] mx-auto p-5 mt-8">
        <div data-ev-id="ev_d2e5809856" className="bg-white border border-[#ddd] rounded-lg p-8 text-center">
          {/* Success Icon */}
          <div data-ev-id="ev_200004a4cf" className="w-20 h-20 bg-[#067D62] rounded-full flex items-center justify-center mx-auto mb-5">
            <CheckCircle className="w-10 h-10 text-white" />
          </div>

          <h1 data-ev-id="ev_f722d0529f" className="text-2xl font-bold text-[#067D62] mb-2">Refund Request Approved!</h1>
          <p data-ev-id="ev_5ddbbfb95c" className="text-[#555] mb-6">Your refund is being processed</p>

          {/* Details */}
          <div data-ev-id="ev_927d5b9d35" className="bg-[#f7f7f7] rounded-lg p-5 text-left mb-6">
            <div data-ev-id="ev_6a71a2ee9e" className="flex justify-between py-2 border-b border-[#eee]">
              <span data-ev-id="ev_0ce1a17d6d" className="text-[#555]">Order ID:</span>
              <span data-ev-id="ev_663d6fe803" className="font-mono">{orderId}</span>
            </div>
            <div data-ev-id="ev_edc1101fc7" className="flex justify-between py-2 border-b border-[#eee]">
              <span data-ev-id="ev_067768ff36" className="text-[#555]">Refund Amount:</span>
              <span data-ev-id="ev_5e3f280553" className="font-bold text-[#067D62]">{currency} {amount}</span>
            </div>
            <div data-ev-id="ev_a48bdb5990" className="flex justify-between py-2 border-b border-[#eee]">
              <span data-ev-id="ev_0aa2b88cd9" className="text-[#555]">Status:</span>
              <span data-ev-id="ev_7b96786e09" className="text-[#067D62] font-medium">✓ Approved</span>
            </div>
            <div data-ev-id="ev_7401635993" className="flex justify-between py-2">
              <span data-ev-id="ev_1c9d4640d1" className="text-[#555]">Estimated Time:</span>
              <span data-ev-id="ev_246839e300">3-5 business days</span>
            </div>
          </div>

          <p data-ev-id="ev_732d52ebb8" className="text-sm text-[#555] mb-6">
            A confirmation email has been sent to your registered email address.
          </p>

          <a data-ev-id="ev_1a434b2731"
          href="/amazon"
          className="inline-block py-3 px-8 bg-gradient-to-b from-[#f7dfa5] to-[#f0c14b] border border-[#a88734] rounded text-sm text-[#111] no-underline hover:bg-gradient-to-b hover:from-[#f5d78e] hover:to-[#eeb933]">

            Return to Home
          </a>
        </div>

        {/* Info */}
        <div data-ev-id="ev_9a820038d4" className="bg-[#fffbea] border border-[#f0c14b] rounded-lg p-4 mt-5">
          <p data-ev-id="ev_a004040438" className="text-sm text-[#735005]">
            <strong data-ev-id="ev_88cb5c8d79">What's next?</strong> You'll receive an email when your refund has been processed. 
            The refund will appear on your original payment method within 3-5 business days.
          </p>
        </div>
      </div>
    </div>);

}