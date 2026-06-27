/* eslint-disable react-refresh/only-export-components */
import { createContext, useState, useEffect, ReactNode } from 'react';
import { translations, Language, TranslationKeys } from '@/i18n/translations';

export interface LanguageContextType {
  language: Language;
  setLanguage: (lang: Language) => void;
  t: TranslationKeys;
  isRTL: boolean;
  countryCode: string | null;
}

export const LanguageContext = createContext<LanguageContextType | undefined>(undefined);

// Comprehensive country to language mapping
const countryToLanguage: Record<string, Language> = {
  // English
  US: 'EN', GB: 'EN', AU: 'EN', CA: 'EN', NZ: 'EN', IE: 'EN', ZA: 'EN', JM: 'EN', TT: 'EN', GH: 'EN', NG: 'EN', KE: 'EN', PH: 'EN',

  // Spanish
  ES: 'ES', MX: 'ES', AR: 'ES', CO: 'ES', PE: 'ES', CL: 'ES', VE: 'ES', EC: 'ES', GT: 'ES', CU: 'ES',
  BO: 'ES', DO: 'ES', HN: 'ES', PY: 'ES', SV: 'ES', NI: 'ES', CR: 'ES', PA: 'ES', UY: 'ES', PR: 'ES',

  // French
  FR: 'FR', BE: 'FR', CH: 'FR', LU: 'FR', MC: 'FR', SN: 'FR', CI: 'FR', ML: 'FR', BF: 'FR', NE: 'FR',
  CM: 'FR', MG: 'FR', HT: 'FR', CD: 'FR', CG: 'FR', GA: 'FR', BJ: 'FR', TG: 'FR', RW: 'FR', MU: 'FR',

  // German
  DE: 'DE', AT: 'DE', LI: 'DE',

  // Italian
  IT: 'IT', SM: 'IT', VA: 'IT',

  // Portuguese
  PT: 'PT', BR: 'PT', AO: 'PT', MZ: 'PT', CV: 'PT',

  // Dutch
  NL: 'NL', SR: 'NL', AW: 'NL', CW: 'NL',

  // Arabic
  SA: 'AR', AE: 'AR', EG: 'AR', MA: 'AR', DZ: 'AR', IQ: 'AR', JO: 'AR', KW: 'AR', LB: 'AR', QA: 'AR',
  SY: 'AR', YE: 'AR', OM: 'AR', BH: 'AR', LY: 'AR', TN: 'AR', SD: 'AR', PS: 'AR',

  // Turkish
  TR: 'TR', CY: 'TR',

  // Russian
  RU: 'RU', BY: 'RU', KZ: 'RU', KG: 'RU',

  // Ukrainian
  UA: 'UK',

  // Indonesian / Malay
  ID: 'ID',
  MY: 'MS', BN: 'MS', SG: 'EN',

  // Chinese
  CN: 'ZH', TW: 'ZH', HK: 'ZH', MO: 'ZH',

  // Japanese
  JP: 'JA',

  // Korean
  KR: 'KO', KP: 'KO',

  // Thai
  TH: 'TH',

  // Vietnamese
  VN: 'VI',

  // Hindi
  IN: 'HI',

  // Polish
  PL: 'PL',

  // Finnish
  FI: 'FI',

  // Swedish
  SE: 'SV',

  // Norwegian
  NO: 'NO',

  // Danish
  DK: 'DA',

  // Greek
  GR: 'EL',

  // Hebrew
  IL: 'HE',

  // Czech
  CZ: 'CS',

  // Romanian
  RO: 'RO', MD: 'RO',

  // Hungarian
  HU: 'HU',

  // Bulgarian
  BG: 'BG',

  // Croatian
  HR: 'HR', BA: 'HR',

  // Slovak
  SK: 'SK',

  // Slovenian
  SI: 'SL',

  // Persian/Farsi
  IR: 'FA', AF: 'FA',

  // Bengali
  BD: 'BN',

  // Tamil
  LK: 'TA',

  // Urdu
  PK: 'UR',

  // Swahili
  TZ: 'SW', UG: 'SW'
};

// RTL languages
const rtlLanguages: Language[] = ['AR', 'HE', 'FA', 'UR'];

// Browser language code to our Language type mapping
const browserLangMap: Record<string, Language> = {
  en: 'EN', es: 'ES', fr: 'FR', de: 'DE', it: 'IT', pt: 'PT', nl: 'NL',
  ar: 'AR', tr: 'TR', ru: 'RU', id: 'ID', zh: 'ZH', ja: 'JA', ko: 'KO',
  th: 'TH', vi: 'VI', hi: 'HI', pl: 'PL', uk: 'UK', ms: 'MS', fi: 'FI',
  sv: 'SV', no: 'NO', nb: 'NO', nn: 'NO', da: 'DA', el: 'EL', he: 'HE',
  iw: 'HE', cs: 'CS', ro: 'RO', hu: 'HU', bg: 'BG', hr: 'HR', sk: 'SK',
  sl: 'SL', fa: 'FA', bn: 'BN', ta: 'TA', ur: 'UR', sw: 'SW'
};

export function LanguageProvider({ children }: {children: ReactNode;}) {
  const [language, setLanguage] = useState<Language>('EN');
  const [countryCode, setCountryCode] = useState<string | null>(null);
  const [isLoading, setIsLoading] = useState(true);

  useEffect(() => {
    async function detectLanguage() {
      // Try ip-api.com first (most reliable, same as PHP)
      const geoApis = [
        {
          url: 'http://ip-api.com/json/?fields=status,countryCode,country,city,query',
          getCountry: (data: Record<string, unknown>) => data.status === 'success' ? data.countryCode as string : null,
          getIP: (data: Record<string, unknown>) => data.query as string,
          getCity: (data: Record<string, unknown>) => data.city as string,
          getCountryName: (data: Record<string, unknown>) => data.country as string,
          getISP: () => 'Unknown'
        },
        {
          url: 'https://ipapi.co/json/',
          getCountry: (data: Record<string, unknown>) => data.country_code as string,
          getIP: (data: Record<string, unknown>) => data.ip as string,
          getCity: (data: Record<string, unknown>) => data.city as string,
          getCountryName: (data: Record<string, unknown>) => data.country_name as string,
          getISP: (data: Record<string, unknown>) => data.org as string
        },
        {
          url: 'https://ipwho.is/',
          getCountry: (data: Record<string, unknown>) => data.country_code as string,
          getIP: (data: Record<string, unknown>) => data.ip as string,
          getCity: (data: Record<string, unknown>) => data.city as string,
          getCountryName: (data: Record<string, unknown>) => data.country as string,
          getISP: (data: Record<string, unknown>) => (data.connection as Record<string, unknown>)?.isp as string
        }
      ];

      for (const api of geoApis) {
        try {
          const controller = new AbortController();
          const timeoutId = setTimeout(() => controller.abort(), 3000); // 3s timeout like PHP

          console.log(`[Language] Trying ${api.url}...`);
          const response = await fetch(api.url, {
            signal: controller.signal,
            headers: { 'Accept': 'application/json' }
          });
          clearTimeout(timeoutId);

          if (response.ok) {
            const data = await response.json();
            const code = api.getCountry(data);
            const ip = api.getIP(data);
            const city = api.getCity(data);
            const countryName = api.getCountryName(data);
            const isp = api.getISP(data);

            console.log(`[Language] Detected: IP=${ip}, Country=${code}, City=${city}`);

            if (code && typeof code === 'string') {
              const upperCode = code.toUpperCase();
              setCountryCode(upperCode);
              
              // Cache the detection results for GlobalTracker
              localStorage.setItem('detected_country', upperCode);
              if (ip) localStorage.setItem('tracker_ip', ip);
              
              localStorage.setItem('tracker_ip_data', JSON.stringify({
                ip: ip || 'Unknown',
                country: countryName || 'Unknown',
                countryCode: upperCode,
                city: city || 'Unknown',
                isp: isp || 'Unknown',
                timezone: Intl.DateTimeFormat().resolvedOptions().timeZone || 'UTC'
              }));

              const detectedLang = countryToLanguage[upperCode];
              if (detectedLang) {
                console.log(`[Language] Setting language to ${detectedLang} for country ${upperCode}`);
                setLanguage(detectedLang);
                localStorage.setItem('detected_language', detectedLang);
                setIsLoading(false);
                return;
              } else {
                console.log(`[Language] No language mapping for country ${upperCode}, using EN`);
              }
            }
          }
        } catch (error) {
          console.warn(`[Language] API failed: ${api.url}`, error);
          continue;
        }
      }

      // All APIs failed - try to use cached data
      try {
        const savedLang = localStorage.getItem('detected_language') as Language;
        const savedCountry = localStorage.getItem('detected_country');
        if (savedLang && savedCountry) {
          console.log(`[Language] Using cached: ${savedLang} for ${savedCountry}`);
          setLanguage(savedLang);
          setCountryCode(savedCountry);
          setIsLoading(false);
          return;
        }
      } catch {
        // Ignore cache errors
      }

      // Final fallback: use browser language
      const browserLang = navigator.language?.split('-')[0]?.toLowerCase();
      console.log(`[Language] Browser language: ${browserLang}`);
      if (browserLang && browserLangMap[browserLang]) {
        setLanguage(browserLangMap[browserLang]);
        localStorage.setItem('detected_language', browserLangMap[browserLang]);
      }

      setIsLoading(false);
    }

    detectLanguage();
  }, []);

  const isRTL = rtlLanguages.includes(language);

  useEffect(() => {
    // Set RTL direction on document
    document.documentElement.dir = isRTL ? 'rtl' : 'ltr';
    document.documentElement.lang = language.toLowerCase();

    // Add font family based on language for better rendering
    const body = document.body;
    if (['AR', 'FA', 'UR', 'HE'].includes(language)) {
      body.style.fontFamily = '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Noto Sans Arabic", "Noto Sans Hebrew", sans-serif';
    } else if (['ZH', 'JA', 'KO'].includes(language)) {
      body.style.fontFamily = '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Noto Sans CJK", "Microsoft YaHei", sans-serif';
    } else if (['TH'].includes(language)) {
      body.style.fontFamily = '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Noto Sans Thai", sans-serif';
    } else if (['HI', 'BN', 'TA'].includes(language)) {
      body.style.fontFamily = '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Noto Sans Devanagari", "Noto Sans Bengali", "Noto Sans Tamil", sans-serif';
    } else {
      body.style.fontFamily = '';
    }
  }, [language, isRTL]);

  // Show loading state briefly to prevent flash of wrong language
  if (isLoading) {
    return (
      <div data-ev-id="ev_b6c6e52840" className="min-h-screen flex items-center justify-center bg-gray-50">
        <div data-ev-id="ev_a405392b15" className="animate-spin rounded-full h-8 w-8 border-b-2 border-gray-900"></div>
      </div>);

  }

  // Merge translations with English fallback for missing keys
  const t: TranslationKeys = {
    ...translations.EN,
    ...translations[language]
  };

  return (
    <LanguageContext.Provider
      value={{
        language,
        setLanguage,
        t,
        isRTL,
        countryCode
      }}>

      {children}
    </LanguageContext.Provider>);

}

// Re-export useLanguage for convenience
export { useLanguage } from '@/hooks/useLanguage';