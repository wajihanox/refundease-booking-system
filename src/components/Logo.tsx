export function Logo({ className = '', dark = false }: {className?: string;dark?: boolean;}) {
  const textColor = dark ? '#003580' : '#ffffff';
  const bgColor = dark ? '#003580' : '#ffffff';
  const letterColor = dark ? '#ffffff' : '#003580';

  return (
    <div data-ev-id="ev_7eddc1df9c" className={`flex items-center gap-2 ${className}`}>
      {/* Icon */}
      <div data-ev-id="ev_8be9f2bbac"
      className="w-8 h-8 rounded flex items-center justify-center font-bold text-lg"
      style={{ backgroundColor: bgColor, color: letterColor }}>

        B
      </div>
      {/* Text */}
      <span data-ev-id="ev_8cc948f22a"
      className="text-xl font-bold"
      style={{ color: textColor }}>

        Booking.com
      </span>
    </div>);

}