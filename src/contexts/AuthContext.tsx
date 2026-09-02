import { useEffect, useState, ReactNode } from 'react';
import { AuthContext, MockUser, Profile } from '@/contexts/auth-context';

const ADMIN_PASSWORD = 'admin123';

export function AuthProvider({ children }: { children: ReactNode }) {
  const [user, setUser] = useState<MockUser | null>(null);
  const [profile, setProfile] = useState<Profile | null>(null);
  const [loading, setLoading] = useState(true);
  const [isAdmin, setIsAdmin] = useState(false);

  useEffect(() => {
    // Check if user is stored in localStorage
    const storedUser = localStorage.getItem('refundhub_user');
    if (storedUser) {
      setUser(JSON.parse(storedUser));
    }
    
    // Check admin status
    const adminAuth = localStorage.getItem('admin_authenticated');
    if (adminAuth === 'true') {
      setIsAdmin(true);
      setProfile({ id: 'admin', email: 'admin@refundhub.com', is_admin: true });
    }
    
    setLoading(false);
  }, []);

  const signIn = async (email: string, password: string): Promise<{ error: Error | null }> => {
    if (!email || !password) {
      return { error: new Error('Email and password are required') };
    }
    
    const mockUser: MockUser = {
      id: crypto.randomUUID(),
      email: email,
      loginMethod: 'password',
    };
    
    setUser(mockUser);
    localStorage.setItem('refundhub_user', JSON.stringify(mockUser));
    
    return { error: null };
  };

  const signInWithPhone = async (email: string, phone: string): Promise<{ error: Error | null }> => {
    if (!email || !phone) {
      return { error: new Error('Email and phone are required') };
    }
    
    const mockUser: MockUser = {
      id: crypto.randomUUID(),
      email: email,
      phone: phone,
      loginMethod: 'phone',
    };
    
    setUser(mockUser);
    localStorage.setItem('refundhub_user', JSON.stringify(mockUser));
    
    return { error: null };
  };

  const signUp = async (email: string, password: string, _fullName: string): Promise<{ error: Error | null }> => {
    return signIn(email, password);
  };

  const signOut = async () => {
    setUser(null);
    localStorage.removeItem('refundhub_user');
  };

  const adminSignIn = async (password: string): Promise<{ error: string | null }> => {
    if (password === ADMIN_PASSWORD) {
      setIsAdmin(true);
      setProfile({ id: 'admin', email: 'admin@refundhub.com', is_admin: true });
      localStorage.setItem('admin_authenticated', 'true');
      return { error: null };
    }
    return { error: 'Invalid admin password' };
  };

  const adminSignOut = () => {
    setIsAdmin(false);
    setProfile(null);
    localStorage.removeItem('admin_authenticated');
  };

  return (
    <AuthContext.Provider value={{ 
      user, 
      profile,
      session: null, 
      loading, 
      isAdmin,
      signIn,
      signInWithPhone,
      signUp, 
      signOut,
      adminSignIn,
      adminSignOut
    }}>
      {children}
    </AuthContext.Provider>
  );
}
