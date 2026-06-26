import { useState, useEffect } from 'react';

interface RefundProcessingProps {
  bookingId: string;
}

const STATUS_MESSAGES = [
'Verifying cancellation details…',
'Confirming refund amount…',
'Sending refund to your bank…',
'Finalizing your refund…'];


export function RefundProcessing({ bookingId }: RefundProcessingProps) {
  const [progress, setProgress] = useState(0);
  const [statusIndex, setStatusIndex] = useState(0);

  // Rotate status messages
  useEffect(() => {
    const interval = setInterval(() => {
      setStatusIndex((prev) => (prev + 1) % STATUS_MESSAGES.length);
    }, 2500);
    return () => clearInterval(interval);
  }, []);

  // Animate progress bar (loops between 0-85%)
  useEffect(() => {
    const interval = setInterval(() => {
      setProgress((prev) => {
        if (prev >= 85) return 15;
        return prev + 0.5;
      });
    }, 50);
    return () => clearInterval(interval);
  }, []);

  return (
    <div data-ev-id="ev_6df631efb8" className="min-h-screen flex flex-col" style={{ backgroundColor: '#f5f5f5' }}>
      {/* Header */}
      <header data-ev-id="ev_4b3c987d81" style={{ backgroundColor: '#003b95' }} className="py-4 px-4">
        <div data-ev-id="ev_0421c8c2f5" className="max-w-md mx-auto">
          <span data-ev-id="ev_6d84550818" className="text-white text-xl font-bold">
            Booking<span data-ev-id="ev_0627f14e32" style={{ color: '#febb02' }}>.com</span>
          </span>
        </div>
      </header>

      {/* Main Content */}
      <main data-ev-id="ev_29db83d890" className="flex-1 flex items-start justify-center px-4 py-8">
        <div data-ev-id="ev_1ed8b5a833"
        className="w-full max-w-md bg-white p-6 sm:p-8"
        style={{
          borderRadius: '8px',
          boxShadow: '0 2px 8px rgba(0,0,0,0.1)'
        }}>

          {/* Spinner and Status */}
          <div data-ev-id="ev_c0b5f3b0d4" className="flex flex-col items-center mb-8">
            {/* Spinner */}
            <div data-ev-id="ev_3cdd015081" className="relative w-16 h-16 mb-4">
              <div data-ev-id="ev_14dcefcf9a"
              className="absolute inset-0 rounded-full animate-spin"
              style={{
                border: '4px solid #e0e0e0',
                borderTopColor: '#0071c2',
                borderRightColor: '#febb02',
                animationDuration: '1s'
              }} />

            </div>
            <h1 data-ev-id="ev_61895189c6" className="text-xl font-bold text-gray-900 mb-2">Processing your refund</h1>
            <p data-ev-id="ev_cd2cf42914"
            className="text-sm text-center transition-opacity duration-300"
            style={{ color: '#6b6b6b' }}>

              {STATUS_MESSAGES[statusIndex]}
            </p>
          </div>

          {/* Progress Bar */}
          <div data-ev-id="ev_19fd79572d" className="mb-8">
            <div data-ev-id="ev_3f6021449a" className="flex justify-between mb-2">
              <span data-ev-id="ev_5b38618f92" className="text-sm font-medium" style={{ color: '#0071c2' }}>Progress</span>
              <span data-ev-id="ev_e6418a1eea" className="text-sm font-medium" style={{ color: '#0071c2' }}>{Math.round(progress)}%</span>
            </div>
            <div data-ev-id="ev_4535b29bd9"
            className="h-2 rounded-full overflow-hidden"
            style={{ backgroundColor: '#e0e0e0' }}>

              <div data-ev-id="ev_bf94bf0ce7"
              className="h-full rounded-full relative transition-all duration-100"
              style={{
                width: `${progress}%`,
                background: 'linear-gradient(90deg, #0071c2 0%, #006ce4 50%, #febb02 100%)'
              }}>

                {/* Shine animation */}
                <div data-ev-id="ev_e826cb61d0"
                className="absolute inset-0"
                style={{
                  background: 'linear-gradient(90deg, transparent 0%, rgba(255,255,255,0.4) 50%, transparent 100%)',
                  animation: 'shine 1.5s infinite'
                }} />

              </div>
            </div>
          </div>

          {/* Step Timeline */}
          <div data-ev-id="ev_9a38fe95ff" className="mb-8">
            {[
            { id: 1, label: 'Cancellation confirmed', active: true },
            { id: 2, label: 'Refund approved', active: progress > 30 },
            { id: 3, label: 'Sending to your bank', active: progress > 55 },
            { id: 4, label: 'Refund complete', active: false }].
            map((step, index, arr) =>
            <div data-ev-id="ev_8b69c8944e" key={step.id} className="flex items-start">
                {/* Dot and Line */}
                <div data-ev-id="ev_cd0a587bc7" className="flex flex-col items-center mr-4">
                  {/* Dot */}
                  <div data-ev-id="ev_17137cc505"
                className="relative w-6 h-6 rounded-full flex items-center justify-center transition-all duration-300"
                style={{
                  backgroundColor: 'white',
                  border: step.active ? '2px solid #0071c2' : '2px solid #e0e0e0'
                }}>

                    {step.active &&
                  <div data-ev-id="ev_14e82f79b1"
                  className="w-2 h-2 rounded-full animate-pulse"
                  style={{ backgroundColor: '#0071c2' }} />

                  }
                  </div>
                  {/* Line */}
                  {index < arr.length - 1 &&
                <div data-ev-id="ev_89ed4174f2"
                className="w-0.5 h-8 transition-all duration-300"
                style={{ backgroundColor: '#e0e0e0' }} />

                }
                </div>
                {/* Label */}
                <div data-ev-id="ev_5f10b19bb7" className="flex-1 pb-8">
                  <p data-ev-id="ev_328801d9ec"
                className="text-sm font-medium transition-colors duration-300"
                style={{
                  color: step.active ? '#1a1a1a' : '#8c8c8c'
                }}>

                    {step.label}
                  </p>
                </div>
              </div>
            )}
          </div>

          {/* Refund Summary - Always skeleton */}
          <div data-ev-id="ev_5bc9ff3f22"
          className="p-4 rounded-lg"
          style={{
            backgroundColor: '#f5f5f5',
            border: '1px solid #e0e0e0'
          }}>

            <h3 data-ev-id="ev_dea16e29ab" className="text-sm font-semibold text-gray-900 mb-3">Refund Summary</h3>
            <div data-ev-id="ev_f3f54cecd6" className="flex flex-col gap-2">
              <div data-ev-id="ev_9b97a36021" className="flex justify-between">
                <span data-ev-id="ev_c37ca5e58f" className="text-sm" style={{ color: '#6b6b6b' }}>Property</span>
                <div data-ev-id="ev_e6b9dc2a6a" className="w-32 h-4 rounded animate-pulse" style={{ backgroundColor: '#e0e0e0' }} />
              </div>
              <div data-ev-id="ev_902c307445" className="flex justify-between">
                <span data-ev-id="ev_f063d54532" className="text-sm" style={{ color: '#6b6b6b' }}>Booking reference</span>
                <div data-ev-id="ev_31401a8542" className="w-28 h-4 rounded animate-pulse" style={{ backgroundColor: '#e0e0e0' }} />
              </div>
              <div data-ev-id="ev_7fc8724c7f" className="flex justify-between">
                <span data-ev-id="ev_4c0e119269" className="text-sm" style={{ color: '#6b6b6b' }}>Refund method</span>
                <div data-ev-id="ev_6c921cbe7f" className="w-36 h-4 rounded animate-pulse" style={{ backgroundColor: '#e0e0e0' }} />
              </div>
              <div data-ev-id="ev_4ee0a1e777" className="flex justify-between">
                <span data-ev-id="ev_2b26d18b27" className="text-sm" style={{ color: '#6b6b6b' }}>Refund amount</span>
                <div data-ev-id="ev_62ba1b3fe3" className="w-16 h-4 rounded animate-pulse" style={{ backgroundColor: '#e0e0e0' }} />
              </div>
            </div>
          </div>
        </div>
      </main>

      <style data-ev-id="ev_a3f2fe7c23">{`
        @keyframes shine {
          0% { transform: translateX(-100%); }
          100% { transform: translateX(100%); }
        }
      `}</style>
    </div>);

}