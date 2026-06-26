import { ReactNode } from 'react';
import { AuthProvider } from '@/contexts/AuthContext';
import { LanguageProvider } from '@/contexts/LanguageContext';

/**
 * ⚠️ App-wide providers. Add new providers here — they'll be available in all routes.
 *
 * - Providers wrap the *entire* app (including <BrowserRouter> in main.tsx).
 * - Any hook that reads from a provider (e.g. `useAuth()`) only works inside a component
 *   that is a **child** of that provider.
 * - Place more specific providers inside more general ones.
 */
export function AppProviders({ children }: { children: ReactNode }) {
  return (
    <LanguageProvider>
      <AuthProvider>
        {children}
      </AuthProvider>
    </LanguageProvider>
  );
}
