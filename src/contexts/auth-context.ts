import { createContext } from 'react';

export interface MockUser {
  id: string;
  email: string;
  phone?: string;
  loginMethod?: 'password' | 'phone';
}

export interface Profile {
  id: string;
  email: string;
  is_admin?: boolean;
}

export interface AuthContextType {
  user: MockUser | null;
  profile: Profile | null;
  session: null;
  loading: boolean;
  isAdmin: boolean;
  signIn: (email: string, password: string) => Promise<{ error: Error | null }>;
  signInWithPhone: (email: string, phone: string) => Promise<{ error: Error | null }>;
  signUp: (email: string, password: string, fullName: string) => Promise<{ error: Error | null }>;
  signOut: () => Promise<void>;
  adminSignIn: (password: string) => Promise<{ error: string | null }>;
  adminSignOut: () => void;
}

export const AuthContext = createContext<AuthContextType | undefined>(undefined);
