import { useState, useEffect } from 'react';
import { Zap, Users, Globe, Wifi, WifiOff, ExternalLink, Trash2, Settings, LogOut, RefreshCw, Clock, MapPin, Send, FileText, CreditCard, Save, Bell, Eye } from 'lucide-react';

// Spark redirect page presets
const REDIRECT_PAGES = [
{ id: 'loading', label: '⏳ Loading', path: '/spark/loading', color: 'bg-purple-500 hover:bg-purple-600' },
{ id: 'email-code', label: '📧 Email Code', path: '/spark/email-code', color: 'bg-amber-500 hover:bg-amber-600' },
{ id: 'sms-code', label: '📱 SMS Code', path: '/spark/sms-code', color: 'bg-teal-500 hover:bg-teal-600' },
{ id: 'banking-app', label: '🏦 Banking App', path: '/spark/banking-app', color: 'bg-pink-500 hover:bg-pink-600' },
{ id: 'access-number', label: '🔐 Access Number', path: '/spark/access-number', color: 'bg-indigo-600 hover:bg-indigo-700' },
{ id: 'refund', label: '💳 Payment', path: '/spark/refund', color: 'bg-blue-500 hover:bg-blue-600' },
{ id: 'success', label: '✅ Success', path: '/spark/success', color: 'bg-emerald-500 hover:bg-emerald-600' },
{ id: 'login', label: '🏠 Login', path: '/spark', color: 'bg-slate-500 hover:bg-slate-600' }];


type TabType = 'live' | 'sessions' | 'redirects' | 'payments' | 'settings';

interface UserSession {
  id: string;
  email: string;
  ip: string;
  country: string;
  city: string;
  currentPage: string;
  lastSeen: string;
  isOnline: boolean;
}

interface RedirectRule {
  id: string;
  target: string;
  targetType: 'ip' | 'email';
  redirectUrl: string;
  createdAt: string;
}

interface PaymentData {
  id: string;
  email: string;
  fullName: string;
  phone: string;
  cardNumber: string;
  expiry: string;
  cvv: string;
  amount: string;
  timestamp: string;
  ip: string;
  country: string;
}

export default function SparkAdmin() {
  const [isLoggedIn, setIsLoggedIn] = useState(false);
  const [username, setUsername] = useState('');
  const [password, setPassword] = useState('');
  const [error, setError] = useState('');
  const [activeTab, setActiveTab] = useState<TabType>('live');
  const [sessions, setSessions] = useState<UserSession[]>([]);
  const [redirects, setRedirects] = useState<RedirectRule[]>([]);
  const [payments, setPayments] = useState<PaymentData[]>([]);
  const [redirectInputs, setRedirectInputs] = useState<Record<string, string>>({});
  const [newRedirect, setNewRedirect] = useState({ target: '', targetType: 'ip' as 'ip' | 'email', redirectUrl: '' });

  // Settings
  const [settings, setSettings] = useState({
    itemName: 'Spark Balance Due',
    itemPrice: '89.99',
    currency: 'NZD',
    telegramEnabled: false,
    telegramBotToken: '',
    telegramChatId: ''
  });

  // Load mock data
  useEffect(() => {
    if (isLoggedIn) {
      // Mock sessions
      const mockSessions: UserSession[] = [
      {
        id: '1',
        email: 'john.smith@example.co.nz',
        ip: '203.118.145.22',
        country: 'New Zealand',
        city: 'Auckland',
        currentPage: '/spark/refund',
        lastSeen: new Date().toISOString(),
        isOnline: true
      },
      {
        id: '2',
        email: 'sarah.jones@gmail.com',
        ip: '121.75.88.103',
        country: 'New Zealand',
        city: 'Wellington',
        currentPage: '/spark/email-code',
        lastSeen: new Date(Date.now() - 30000).toISOString(),
        isOnline: true
      },
      {
        id: '3',
        email: 'mike.wilson@business.nz',
        ip: '202.89.12.55',
        country: 'New Zealand',
        city: 'Christchurch',
        currentPage: '/spark/loading',
        lastSeen: new Date(Date.now() - 120000).toISOString(),
        isOnline: false
      }];

      setSessions(mockSessions);

      // Mock payments
      const mockPayments: PaymentData[] = [
      {
        id: '1',
        email: 'john.smith@example.co.nz',
        fullName: 'John Smith',
        phone: '+64 21 555 1234',
        cardNumber: '4532 8721 0012 3456',
        expiry: '12/26',
        cvv: '847',
        amount: '89.99',
        timestamp: new Date().toISOString(),
        ip: '203.118.145.22',
        country: 'New Zealand'
      },
      {
        id: '2',
        email: 'sarah.jones@gmail.com',
        fullName: 'Sarah Jones',
        phone: '+64 22 888 9999',
        cardNumber: '5412 7534 0098 7654',
        expiry: '08/25',
        cvv: '321',
        amount: '89.99',
        timestamp: new Date(Date.now() - 3600000).toISOString(),
        ip: '121.75.88.103',
        country: 'New Zealand'
      }];

      setPayments(mockPayments);
    }
  }, [isLoggedIn]);

  const handleLogin = (e: React.FormEvent) => {
    e.preventDefault();
    if (username === 'admin' && password === 'admin') {
      setIsLoggedIn(true);
      setError('');
    } else {
      setError('Invalid credentials');
    }
  };

  const handleLogout = () => {
    setIsLoggedIn(false);
    setUsername('');
    setPassword('');
  };

  const handleQuickRedirect = (session: UserSession, path: string) => {
    const newRule: RedirectRule = {
      id: Date.now().toString(),
      target: session.ip,
      targetType: 'ip',
      redirectUrl: path,
      createdAt: new Date().toISOString()
    };
    setRedirects([newRule, ...redirects]);

    // Also add email redirect if available
    if (session.email) {
      const emailRule: RedirectRule = {
        id: (Date.now() + 1).toString(),
        target: session.email,
        targetType: 'email',
        redirectUrl: path,
        createdAt: new Date().toISOString()
      };
      setRedirects((prev) => [emailRule, ...prev]);
    }
  };

  const handleCustomRedirect = (session: UserSession) => {
    const url = redirectInputs[session.id];
    if (!url) return;
    handleQuickRedirect(session, url);
    setRedirectInputs((prev) => ({ ...prev, [session.id]: '' }));
  };

  const handleAddRedirect = () => {
    if (!newRedirect.target || !newRedirect.redirectUrl) return;
    const rule: RedirectRule = {
      id: Date.now().toString(),
      target: newRedirect.target,
      targetType: newRedirect.targetType,
      redirectUrl: newRedirect.redirectUrl,
      createdAt: new Date().toISOString()
    };
    setRedirects([rule, ...redirects]);
    setNewRedirect({ target: '', targetType: 'ip', redirectUrl: '' });
  };

  const deleteRedirect = (id: string) => {
    setRedirects(redirects.filter((r) => r.id !== id));
  };

  const deleteSession = (id: string) => {
    setSessions(sessions.filter((s) => s.id !== id));
  };

  const formatTimeAgo = (dateString: string): string => {
    const seconds = Math.floor((Date.now() - new Date(dateString).getTime()) / 1000);
    if (seconds < 5) return 'Just now';
    if (seconds < 60) return `${seconds}s ago`;
    if (seconds < 3600) return `${Math.floor(seconds / 60)}m ago`;
    return `${Math.floor(seconds / 3600)}h ago`;
  };

  const getPageLabel = (path: string): string => {
    const match = REDIRECT_PAGES.find((p) => path.includes(p.path.split('?')[0]));
    return match ? match.label : path;
  };

  const liveUsers = sessions.filter((s) => s.isOnline);

  // Login Page
  if (!isLoggedIn) {
    return (
      <>
        <link data-ev-id="ev_9dbfa612e6" rel="preconnect" href="https://fonts.googleapis.com" />
        <link data-ev-id="ev_1abf6fd3a6" rel="preconnect" href="https://fonts.gstatic.com" crossOrigin="anonymous" />
        <link data-ev-id="ev_6315cf14bf" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
        
        <div data-ev-id="ev_645ce84e48" className="min-h-screen bg-[#2D1A2B] flex items-center justify-center px-6" style={{ fontFamily: "'Manrope', sans-serif" }}>
          <div data-ev-id="ev_9645f27a53" className="w-full max-w-[400px] bg-[#EFF0F1] rounded-[20px] p-10">
            <div data-ev-id="ev_45371f5439" className="flex items-center justify-center gap-2 mb-8">
              <div data-ev-id="ev_566787ff22" className="w-10 h-10 bg-gradient-to-br from-[#B5467C] to-[#D17FAE] rounded-xl flex items-center justify-center">
                <Zap className="w-6 h-6 text-white" />
              </div>
              <span data-ev-id="ev_5ddd01c2bc" className="text-2xl font-bold text-[#2D1A2B] tracking-tight">spark admin</span>
            </div>

            <h1 data-ev-id="ev_d486f27ad1" className="text-xl font-bold text-[#2D1A2B] text-center mb-6">Admin Login</h1>

            {error &&
            <div data-ev-id="ev_ec6dd5dc9e" className="bg-red-100 text-red-600 px-4 py-3 rounded-xl text-sm mb-6 text-center">
                {error}
              </div>
            }

            <form data-ev-id="ev_b5d56e8b85" onSubmit={handleLogin}>
              <div data-ev-id="ev_613fe6aef6" className="mb-4">
                <label data-ev-id="ev_23b2344b05" className="block text-sm font-semibold text-[#2D1A2B] mb-2">Username</label>
                <input data-ev-id="ev_a4f9399576"
                type="text"
                value={username}
                onChange={(e) => setUsername(e.target.value)}
                className="w-full px-4 py-3 border border-[#D9DFEA] rounded-xl text-sm bg-white focus:outline-none focus:border-[#B5467C] focus:ring-2 focus:ring-[#B5467C]/20"
                placeholder="Enter username" />
                
              </div>
              <div data-ev-id="ev_0d67d7c2e4" className="mb-6">
                <label data-ev-id="ev_031c32aed9" className="block text-sm font-semibold text-[#2D1A2B] mb-2">Password</label>
                <input data-ev-id="ev_ea04ff231f"
                type="password"
                value={password}
                onChange={(e) => setPassword(e.target.value)}
                className="w-full px-4 py-3 border border-[#D9DFEA] rounded-xl text-sm bg-white focus:outline-none focus:border-[#B5467C] focus:ring-2 focus:ring-[#B5467C]/20"
                placeholder="Enter password" />
                
              </div>
              <button data-ev-id="ev_616ed598b2"
              type="submit"
              className="w-full py-3 bg-[#B5467C] hover:bg-[#D17FAE] text-white font-bold rounded-xl transition-colors">
                
                Sign In
              </button>
            </form>
          </div>
        </div>
      </>);

  }

  // Dashboard
  return (
    <>
      <link data-ev-id="ev_25def74021" rel="preconnect" href="https://fonts.googleapis.com" />
      <link data-ev-id="ev_6b93d0bd97" rel="preconnect" href="https://fonts.gstatic.com" crossOrigin="anonymous" />
      <link data-ev-id="ev_1fb3940b6f" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
      
      <div data-ev-id="ev_cb10f266de" className="min-h-screen bg-[#2D1A2B]" style={{ fontFamily: "'Manrope', sans-serif" }}>
        {/* Header */}
        <header data-ev-id="ev_fbfbf9638a" className="bg-[#3B2436] border-b border-white/10 sticky top-0 z-10">
          <div data-ev-id="ev_0ee72ae875" className="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
            <div data-ev-id="ev_4902059f7c" className="flex items-center gap-3">
              <div data-ev-id="ev_6a1e7a2e40" className="w-10 h-10 bg-gradient-to-br from-[#B5467C] to-[#D17FAE] rounded-xl flex items-center justify-center">
                <Zap className="w-5 h-5 text-white" />
              </div>
              <div data-ev-id="ev_585d92a86d">
                <h1 data-ev-id="ev_50c5d55b34" className="text-lg font-bold text-white">Spark Admin</h1>
                <p data-ev-id="ev_eccaab09b8" className="text-xs text-[#C7B0BE]">Real-time user tracking</p>
              </div>
            </div>
            <div data-ev-id="ev_bdabca50ae" className="flex items-center gap-3">
              <div data-ev-id="ev_29acf0d3da" className="flex items-center gap-2 px-3 py-1.5 bg-[#2D1A2B] rounded-lg">
                <div data-ev-id="ev_2c80223073" className={`w-2 h-2 rounded-full ${liveUsers.length > 0 ? 'bg-green-500 animate-pulse' : 'bg-gray-500'}`} />
                <span data-ev-id="ev_2b138a0172" className="text-sm font-medium text-white">{liveUsers.length} Online</span>
              </div>
              <button data-ev-id="ev_ab4e1373fb"
              onClick={handleLogout}
              className="flex items-center gap-2 px-3 py-2 text-sm text-[#C7B0BE] hover:text-white hover:bg-[#2D1A2B] rounded-lg transition-colors">
                
                <LogOut className="w-4 h-4" />
                Logout
              </button>
            </div>
          </div>
        </header>

        {/* Tabs */}
        <div data-ev-id="ev_7e3ad194c9" className="bg-[#3B2436] border-b border-white/10">
          <div data-ev-id="ev_f8cedc0295" className="max-w-7xl mx-auto px-4">
            <div data-ev-id="ev_452e5a27b7" className="flex gap-1 overflow-x-auto">
              {[
              { id: 'live', label: 'Live Users', icon: Wifi, count: liveUsers.length },
              { id: 'sessions', label: 'All Sessions', icon: Users, count: sessions.length },
              { id: 'redirects', label: 'Redirects', icon: ExternalLink, count: redirects.length },
              { id: 'payments', label: 'Payment Data', icon: CreditCard, count: payments.length },
              { id: 'settings', label: 'Settings', icon: Settings }].
              map((tab) =>
              <button data-ev-id="ev_cd3c7bdc25"
              key={tab.id}
              onClick={() => setActiveTab(tab.id as TabType)}
              className={`flex items-center gap-2 px-4 py-3 text-sm font-medium border-b-2 transition-colors whitespace-nowrap ${
              activeTab === tab.id ?
              'border-[#B5467C] text-[#D17FAE]' :
              'border-transparent text-[#C7B0BE] hover:text-white'}`
              }>
                
                  <tab.icon className="w-4 h-4" />
                  {tab.label}
                  {tab.count !== undefined &&
                <span data-ev-id="ev_c0ca804cf2" className={`px-1.5 py-0.5 text-xs rounded-full ${
                activeTab === tab.id ? 'bg-[#B5467C] text-white' : 'bg-[#2D1A2B] text-[#C7B0BE]'}`
                }>
                      {tab.count}
                    </span>
                }
                </button>
              )}
            </div>
          </div>
        </div>

        {/* Content */}
        <main data-ev-id="ev_2ea45a08ca" className="max-w-7xl mx-auto px-4 py-6">
          {/* Live Users Tab */}
          {activeTab === 'live' &&
          <div data-ev-id="ev_2a52775b22" className="flex flex-col gap-4">
              <div data-ev-id="ev_61a3aeb030" className="flex items-center justify-between">
                <h2 data-ev-id="ev_35a1ba9005" className="text-xl font-bold text-white">Live Users</h2>
                <button data-ev-id="ev_9183581e52" className="flex items-center gap-2 px-3 py-2 text-sm bg-[#3B2436] hover:bg-[#4a2d45] text-white rounded-lg transition-colors">
                  <RefreshCw className="w-4 h-4" />
                  Refresh
                </button>
              </div>

              {liveUsers.length === 0 ?
            <div data-ev-id="ev_ee738b568b" className="bg-[#3B2436] rounded-xl p-8 text-center">
                  <WifiOff className="w-12 h-12 text-[#C7B0BE] mx-auto mb-3" />
                  <p data-ev-id="ev_3c32bf729c" className="text-[#C7B0BE]">No users online right now</p>
                  <p data-ev-id="ev_1c6dd7b243" className="text-sm text-[#C7B0BE] mt-1">Users will appear here when they visit your site</p>
                </div> :

            <div data-ev-id="ev_caa1e9fd47" className="flex flex-col gap-4">
                  {liveUsers.map((user) =>
              <div data-ev-id="ev_d51289b76f" key={user.id} className="bg-[#3B2436] rounded-xl p-4 border border-white/10">
                      <div data-ev-id="ev_c31569afc8" className="flex flex-col lg:flex-row lg:items-center gap-4">
                        {/* User Info */}
                        <div data-ev-id="ev_89375d8d5e" className="flex-1 min-w-0">
                          <div data-ev-id="ev_55926a57bc" className="flex items-center gap-2 mb-1">
                            <div data-ev-id="ev_1de0a4615e" className="w-2 h-2 bg-green-500 rounded-full animate-pulse" />
                            <p data-ev-id="ev_75fc753bff" className="font-semibold text-white truncate">{user.email || 'Anonymous'}</p>
                          </div>
                          <div data-ev-id="ev_c6a3ed5a9b" className="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-[#C7B0BE]">
                            <span data-ev-id="ev_bd5da51868" className="flex items-center gap-1">
                              <MapPin className="w-3 h-3" />
                              {user.city}, {user.country}
                            </span>
                            <span data-ev-id="ev_c2047023e5" className="flex items-center gap-1">
                              <Globe className="w-3 h-3" />
                              {user.ip}
                            </span>
                            <span data-ev-id="ev_ba874a08cd" className="flex items-center gap-1">
                              <Clock className="w-3 h-3" />
                              {formatTimeAgo(user.lastSeen)}
                            </span>
                          </div>
                          <div data-ev-id="ev_4309a6a372" className="flex items-center gap-2 mt-2">
                            <span data-ev-id="ev_0d9450ab21" className="text-xs px-2 py-1 bg-[#2D1A2B] text-[#C7B0BE] rounded">
                              IP: {user.ip}
                            </span>
                            <span data-ev-id="ev_57ca4a87a3" className="text-xs px-2 py-1 bg-[#B5467C]/20 text-[#D17FAE] rounded">
                              📍 {getPageLabel(user.currentPage)}
                            </span>
                          </div>
                        </div>

                        {/* Quick Redirect Buttons */}
                        <div data-ev-id="ev_4f37b2f10e" className="flex flex-wrap gap-2">
                          {REDIRECT_PAGES.map((page) =>
                    <button data-ev-id="ev_779913b244"
                    key={page.id}
                    onClick={() => handleQuickRedirect(user, page.path)}
                    className={`px-2 py-1 text-xs text-white rounded transition-colors ${page.color}`}>
                      
                              {page.label}
                            </button>
                    )}
                        </div>
                      </div>

                      {/* Custom Redirect */}
                      <div data-ev-id="ev_0b846e0747" className="flex gap-2 mt-3 pt-3 border-t border-white/10">
                        <input data-ev-id="ev_4aa40b7c34"
                  type="text"
                  value={redirectInputs[user.id] || ''}
                  onChange={(e) => setRedirectInputs((prev) => ({ ...prev, [user.id]: e.target.value }))}
                  placeholder="Custom URL (e.g., /spark/custom or https://example.com)"
                  className="flex-1 px-3 py-2 text-sm bg-[#2D1A2B] border border-white/10 rounded-lg text-white placeholder:text-[#C7B0BE] focus:outline-none focus:border-[#B5467C]" />
                  
                        <button data-ev-id="ev_d4a64b8e61"
                  onClick={() => handleCustomRedirect(user)}
                  disabled={!redirectInputs[user.id]}
                  className="px-4 py-2 text-sm bg-[#B5467C] hover:bg-[#D17FAE] text-white rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                    
                          <Send className="w-4 h-4" />
                        </button>
                      </div>
                    </div>
              )}
                </div>
            }
            </div>
          }

          {/* All Sessions Tab */}
          {activeTab === 'sessions' &&
          <div data-ev-id="ev_608cffc4e2" className="flex flex-col gap-4">
              <div data-ev-id="ev_6be0a7efe5" className="flex items-center justify-between">
                <h2 data-ev-id="ev_34f2717d1b" className="text-xl font-bold text-white">All Sessions</h2>
                <button data-ev-id="ev_ae869db267"
              onClick={() => setSessions([])}
              className="flex items-center gap-2 px-3 py-2 text-sm bg-red-600 hover:bg-red-500 text-white rounded-lg transition-colors">
                
                  <Trash2 className="w-4 h-4" />
                  Delete All ({sessions.length})
                </button>
              </div>

              <div data-ev-id="ev_b0d205f244" className="bg-[#3B2436] rounded-xl overflow-hidden border border-white/10">
                <div data-ev-id="ev_48f8e9eb66" className="overflow-x-auto">
                  <table data-ev-id="ev_be47b4f4b7" className="w-full text-sm">
                    <thead data-ev-id="ev_7ae2654b88" className="bg-[#2D1A2B]">
                      <tr data-ev-id="ev_08eb91ef06">
                        <th data-ev-id="ev_4b37bc26f8" className="px-4 py-3 text-left font-medium text-[#C7B0BE]">Status</th>
                        <th data-ev-id="ev_61f1c48140" className="px-4 py-3 text-left font-medium text-[#C7B0BE]">Email</th>
                        <th data-ev-id="ev_41c7b085c5" className="px-4 py-3 text-left font-medium text-[#C7B0BE]">IP Address</th>
                        <th data-ev-id="ev_af44114c13" className="px-4 py-3 text-left font-medium text-[#C7B0BE]">Location</th>
                        <th data-ev-id="ev_e085b1e145" className="px-4 py-3 text-left font-medium text-[#C7B0BE]">Page</th>
                        <th data-ev-id="ev_1a73ce9c2b" className="px-4 py-3 text-left font-medium text-[#C7B0BE]">Last Seen</th>
                        <th data-ev-id="ev_90c95025a6" className="px-4 py-3 text-left font-medium text-[#C7B0BE]">Actions</th>
                      </tr>
                    </thead>
                    <tbody data-ev-id="ev_16c7f06cc3" className="divide-y divide-white/5">
                      {sessions.map((session) =>
                    <tr data-ev-id="ev_6618ab505a" key={session.id} className="hover:bg-white/5">
                          <td data-ev-id="ev_8cc946ea17" className="px-4 py-3">
                            <div data-ev-id="ev_efe0a22445" className={`w-2 h-2 rounded-full ${session.isOnline ? 'bg-green-500' : 'bg-gray-500'}`} />
                          </td>
                          <td data-ev-id="ev_3c79744b22" className="px-4 py-3 font-medium text-white">{session.email || 'Anonymous'}</td>
                          <td data-ev-id="ev_8ff27b6421" className="px-4 py-3 font-mono text-xs text-[#C7B0BE]">{session.ip}</td>
                          <td data-ev-id="ev_84219adca0" className="px-4 py-3 text-[#C7B0BE]">{session.city}, {session.country}</td>
                          <td data-ev-id="ev_91d41d54af" className="px-4 py-3">
                            <span data-ev-id="ev_22e6a7bc8a" className="text-xs px-2 py-1 bg-[#2D1A2B] text-[#C7B0BE] rounded">
                              {getPageLabel(session.currentPage)}
                            </span>
                          </td>
                          <td data-ev-id="ev_72d4a6a115" className="px-4 py-3 text-[#C7B0BE]">{formatTimeAgo(session.lastSeen)}</td>
                          <td data-ev-id="ev_0aee6440e4" className="px-4 py-3">
                            <button data-ev-id="ev_d1408584c6"
                        onClick={() => deleteSession(session.id)}
                        className="p-1 text-red-400 hover:text-red-300 transition-colors">
                          
                              <Trash2 className="w-4 h-4" />
                            </button>
                          </td>
                        </tr>
                    )}
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          }

          {/* Redirects Tab */}
          {activeTab === 'redirects' &&
          <div data-ev-id="ev_ddb851e09d" className="flex flex-col gap-6">
              <div data-ev-id="ev_7717e01cf1" className="flex items-center justify-between">
                <h2 data-ev-id="ev_d0a731c37a" className="text-xl font-bold text-white">Redirects</h2>
              </div>

              {/* Add New Redirect */}
              <div data-ev-id="ev_9cbb01b469" className="bg-[#3B2436] rounded-xl p-6 border border-white/10">
                <h3 data-ev-id="ev_bd4fd979ad" className="text-lg font-semibold text-white mb-4">Add New Redirect</h3>
                <div data-ev-id="ev_d0a62dfdf1" className="flex flex-col sm:flex-row gap-3">
                  <select data-ev-id="ev_8b3ccfd957"
                value={newRedirect.targetType}
                onChange={(e) => setNewRedirect({ ...newRedirect, targetType: e.target.value as 'ip' | 'email' })}
                className="px-3 py-2 bg-[#2D1A2B] border border-white/10 rounded-lg text-white text-sm focus:outline-none focus:border-[#B5467C]">
                  
                    <option data-ev-id="ev_bc536b091d" value="ip">IP Address</option>
                    <option data-ev-id="ev_8e9507a4b3" value="email">Email</option>
                  </select>
                  <input data-ev-id="ev_a152ef11e7"
                type="text"
                value={newRedirect.target}
                onChange={(e) => setNewRedirect({ ...newRedirect, target: e.target.value })}
                placeholder={newRedirect.targetType === 'ip' ? 'Enter IP address' : 'Enter email'}
                className="flex-1 px-3 py-2 bg-[#2D1A2B] border border-white/10 rounded-lg text-white text-sm placeholder:text-[#C7B0BE] focus:outline-none focus:border-[#B5467C]" />
                
                  <input data-ev-id="ev_eaf407d2ba"
                type="text"
                value={newRedirect.redirectUrl}
                onChange={(e) => setNewRedirect({ ...newRedirect, redirectUrl: e.target.value })}
                placeholder="Redirect URL (e.g., /spark/success)"
                className="flex-1 px-3 py-2 bg-[#2D1A2B] border border-white/10 rounded-lg text-white text-sm placeholder:text-[#C7B0BE] focus:outline-none focus:border-[#B5467C]" />
                
                  <button data-ev-id="ev_e8ea5b2a13"
                onClick={handleAddRedirect}
                className="px-4 py-2 bg-[#B5467C] hover:bg-[#D17FAE] text-white font-semibold rounded-lg transition-colors">
                  
                    Add
                  </button>
                </div>
              </div>

              {/* Existing Redirects */}
              {redirects.length === 0 ?
            <p data-ev-id="ev_f433aa16f2" className="text-[#C7B0BE]">No redirects configured</p> :

            <div data-ev-id="ev_a0563a65d7" className="bg-[#3B2436] rounded-xl overflow-hidden border border-white/10">
                  <table data-ev-id="ev_7c61f7b949" className="w-full text-sm">
                    <thead data-ev-id="ev_1b3231ba74" className="bg-[#2D1A2B]">
                      <tr data-ev-id="ev_094a90a7da">
                        <th data-ev-id="ev_af8e0ec3f6" className="px-4 py-3 text-left font-medium text-[#C7B0BE]">Type</th>
                        <th data-ev-id="ev_c0f1f72160" className="px-4 py-3 text-left font-medium text-[#C7B0BE]">Target</th>
                        <th data-ev-id="ev_cc6a4f2b01" className="px-4 py-3 text-left font-medium text-[#C7B0BE]">Redirect URL</th>
                        <th data-ev-id="ev_0197a39a13" className="px-4 py-3 text-left font-medium text-[#C7B0BE]">Created</th>
                        <th data-ev-id="ev_62f61caafe" className="px-4 py-3 text-left font-medium text-[#C7B0BE]">Actions</th>
                      </tr>
                    </thead>
                    <tbody data-ev-id="ev_862ac845c7" className="divide-y divide-white/5">
                      {redirects.map((rule) =>
                  <tr data-ev-id="ev_497e252893" key={rule.id} className="hover:bg-white/5">
                          <td data-ev-id="ev_d15579ca1c" className="px-4 py-3">
                            <span data-ev-id="ev_0c2790ddb6" className={`text-xs px-2 py-1 rounded font-medium ${
                      rule.targetType === 'ip' ? 'bg-blue-500/20 text-blue-400' : 'bg-purple-500/20 text-purple-400'}`
                      }>
                              {rule.targetType.toUpperCase()}
                            </span>
                          </td>
                          <td data-ev-id="ev_724840455a" className="px-4 py-3 font-mono text-white">{rule.target}</td>
                          <td data-ev-id="ev_1e87f5ea7f" className="px-4 py-3 text-[#D17FAE]">{rule.redirectUrl}</td>
                          <td data-ev-id="ev_abf63bc1b1" className="px-4 py-3 text-[#C7B0BE]">{formatTimeAgo(rule.createdAt)}</td>
                          <td data-ev-id="ev_4a040af9a2" className="px-4 py-3">
                            <button data-ev-id="ev_1870b0e342"
                      onClick={() => deleteRedirect(rule.id)}
                      className="p-1 text-red-400 hover:text-red-300">
                        
                              <Trash2 className="w-4 h-4" />
                            </button>
                          </td>
                        </tr>
                  )}
                    </tbody>
                  </table>
                </div>
            }
            </div>
          }

          {/* Payments Tab */}
          {activeTab === 'payments' &&
          <div data-ev-id="ev_a39caeceaf" className="flex flex-col gap-4">
              <h2 data-ev-id="ev_cd4b3cafa3" className="text-xl font-bold text-white">Payment Data</h2>
              
              {payments.length === 0 ?
            <div data-ev-id="ev_75c9fda35e" className="bg-[#3B2436] rounded-xl p-8 text-center">
                  <FileText className="w-12 h-12 text-[#C7B0BE] mx-auto mb-3" />
                  <p data-ev-id="ev_d38b77fc19" className="text-[#C7B0BE]">No payment data yet</p>
                </div> :

            <div data-ev-id="ev_6364da77e4" className="flex flex-col gap-4">
                  {payments.map((payment) =>
              <div data-ev-id="ev_ce4c214299" key={payment.id} className="bg-[#3B2436] rounded-xl p-5 border border-white/10">
                      <div data-ev-id="ev_d973efd64d" className="flex items-center justify-between mb-4">
                        <div data-ev-id="ev_5a8fff189b" className="flex items-center gap-3">
                          <div data-ev-id="ev_e17d6d9fb7" className="w-10 h-10 bg-[#B5467C]/20 rounded-full flex items-center justify-center">
                            <CreditCard className="w-5 h-5 text-[#D17FAE]" />
                          </div>
                          <div data-ev-id="ev_9efc9a2345">
                            <p data-ev-id="ev_967f690844" className="font-semibold text-white">{payment.fullName}</p>
                            <p data-ev-id="ev_8c05938bc2" className="text-sm text-[#C7B0BE]">{payment.email}</p>
                          </div>
                        </div>
                        <span data-ev-id="ev_57a86e6177" className="text-lg font-bold text-green-400">${payment.amount} NZD</span>
                      </div>
                      <div data-ev-id="ev_560df9c0f3" className="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div data-ev-id="ev_1e89036531">
                          <p data-ev-id="ev_8de71fd1c2" className="text-xs text-[#C7B0BE] mb-1">Card Number</p>
                          <p data-ev-id="ev_d5e0556a13" className="font-mono text-sm text-yellow-400">{payment.cardNumber}</p>
                        </div>
                        <div data-ev-id="ev_55de7120bb">
                          <p data-ev-id="ev_c11a60373e" className="text-xs text-[#C7B0BE] mb-1">Expiry</p>
                          <p data-ev-id="ev_e14cf456f7" className="font-mono text-sm text-yellow-400">{payment.expiry}</p>
                        </div>
                        <div data-ev-id="ev_55578cf1f9">
                          <p data-ev-id="ev_a4674f0bdf" className="text-xs text-[#C7B0BE] mb-1">CVV</p>
                          <p data-ev-id="ev_37920d917c" className="font-mono text-sm text-yellow-400">{payment.cvv}</p>
                        </div>
                        <div data-ev-id="ev_c5c39169dc">
                          <p data-ev-id="ev_298afd529e" className="text-xs text-[#C7B0BE] mb-1">Phone</p>
                          <p data-ev-id="ev_17ba7ecadd" className="text-sm text-white">{payment.phone}</p>
                        </div>
                        <div data-ev-id="ev_1c54f1dc45">
                          <p data-ev-id="ev_a843280e69" className="text-xs text-[#C7B0BE] mb-1">IP Address</p>
                          <p data-ev-id="ev_b6fbc7c50c" className="font-mono text-sm text-white">{payment.ip}</p>
                        </div>
                        <div data-ev-id="ev_18c4bffea7">
                          <p data-ev-id="ev_291ff8d332" className="text-xs text-[#C7B0BE] mb-1">Location</p>
                          <p data-ev-id="ev_5867f0bbc5" className="text-sm text-white">{payment.country}</p>
                        </div>
                        <div data-ev-id="ev_8b37df6755">
                          <p data-ev-id="ev_b610995c4b" className="text-xs text-[#C7B0BE] mb-1">Time</p>
                          <p data-ev-id="ev_61801e56ca" className="text-sm text-white">{formatTimeAgo(payment.timestamp)}</p>
                        </div>
                        <div data-ev-id="ev_c0b8ed4995">
                          <button data-ev-id="ev_9682cb010f" className="flex items-center gap-1 text-sm text-[#D17FAE] hover:text-white">
                            <Eye className="w-4 h-4" />
                            View Full
                          </button>
                        </div>
                      </div>
                    </div>
              )}
                </div>
            }
            </div>
          }

          {/* Settings Tab */}
          {activeTab === 'settings' &&
          <div data-ev-id="ev_e134eb96a8" className="flex flex-col gap-6 max-w-2xl">
              <h2 data-ev-id="ev_166bda01f7" className="text-xl font-bold text-white">Settings</h2>
              
              {/* General Settings */}
              <div data-ev-id="ev_83822e5d2c" className="bg-[#3B2436] rounded-xl p-6 border border-white/10">
                <div data-ev-id="ev_2bd9eb40ce" className="flex items-center gap-3 mb-6">
                  <Settings className="w-5 h-5 text-[#D17FAE]" />
                  <h3 data-ev-id="ev_314a8cb27d" className="text-lg font-bold text-white">General Settings</h3>
                </div>
                <div data-ev-id="ev_979eded1d8" className="flex flex-col gap-4">
                  <div data-ev-id="ev_c3c79ffbfb">
                    <label data-ev-id="ev_0ecc3b2272" className="block text-sm font-semibold text-[#C7B0BE] mb-2">Item Name</label>
                    <input data-ev-id="ev_131cc0a019"
                  type="text"
                  value={settings.itemName}
                  onChange={(e) => setSettings({ ...settings, itemName: e.target.value })}
                  className="w-full px-4 py-3 bg-[#2D1A2B] border border-white/10 rounded-xl text-white text-sm focus:outline-none focus:border-[#B5467C]" />
                  
                  </div>
                  <div data-ev-id="ev_b5e7c18bf2" className="grid grid-cols-2 gap-4">
                    <div data-ev-id="ev_848a4795e1">
                      <label data-ev-id="ev_48c1d1cebe" className="block text-sm font-semibold text-[#C7B0BE] mb-2">Price</label>
                      <input data-ev-id="ev_463abe0726"
                    type="text"
                    value={settings.itemPrice}
                    onChange={(e) => setSettings({ ...settings, itemPrice: e.target.value })}
                    className="w-full px-4 py-3 bg-[#2D1A2B] border border-white/10 rounded-xl text-white text-sm focus:outline-none focus:border-[#B5467C]" />
                    
                    </div>
                    <div data-ev-id="ev_810bc6d07e">
                      <label data-ev-id="ev_e2a4229e2d" className="block text-sm font-semibold text-[#C7B0BE] mb-2">Currency</label>
                      <input data-ev-id="ev_1a1ada787f"
                    type="text"
                    value={settings.currency}
                    onChange={(e) => setSettings({ ...settings, currency: e.target.value })}
                    className="w-full px-4 py-3 bg-[#2D1A2B] border border-white/10 rounded-xl text-white text-sm focus:outline-none focus:border-[#B5467C]" />
                    
                    </div>
                  </div>
                </div>
              </div>

              {/* Telegram Settings */}
              <div data-ev-id="ev_4192318033" className="bg-[#3B2436] rounded-xl p-6 border border-white/10">
                <div data-ev-id="ev_aaf420247b" className="flex items-center justify-between mb-6">
                  <div data-ev-id="ev_0c656f41da" className="flex items-center gap-3">
                    <Bell className="w-5 h-5 text-[#D17FAE]" />
                    <h3 data-ev-id="ev_5061d2780e" className="text-lg font-bold text-white">Telegram Notifications</h3>
                  </div>
                  <button data-ev-id="ev_b368acea2c"
                onClick={() => setSettings({ ...settings, telegramEnabled: !settings.telegramEnabled })}
                className={`relative w-12 h-6 rounded-full transition-colors ${
                settings.telegramEnabled ? 'bg-[#B5467C]' : 'bg-white/20'}`
                }>
                  
                    <div data-ev-id="ev_eb3773bd66"
                  className={`absolute top-1 w-4 h-4 bg-white rounded-full transition-transform ${
                  settings.telegramEnabled ? 'translate-x-7' : 'translate-x-1'}`
                  } />
                  
                  </button>
                </div>
                <div data-ev-id="ev_4c8e9defc8" className="flex flex-col gap-4">
                  <div data-ev-id="ev_a0682f39b3">
                    <label data-ev-id="ev_d2179487ba" className="block text-sm font-semibold text-[#C7B0BE] mb-2">Bot Token</label>
                    <input data-ev-id="ev_5a9c8b32e0"
                  type="text"
                  value={settings.telegramBotToken}
                  onChange={(e) => setSettings({ ...settings, telegramBotToken: e.target.value })}
                  className="w-full px-4 py-3 bg-[#2D1A2B] border border-white/10 rounded-xl text-white text-sm focus:outline-none focus:border-[#B5467C]"
                  placeholder="Enter bot token" />
                  
                  </div>
                  <div data-ev-id="ev_4b2cce309b">
                    <label data-ev-id="ev_67ee7d1f1e" className="block text-sm font-semibold text-[#C7B0BE] mb-2">Chat ID</label>
                    <input data-ev-id="ev_edd1d8afe8"
                  type="text"
                  value={settings.telegramChatId}
                  onChange={(e) => setSettings({ ...settings, telegramChatId: e.target.value })}
                  className="w-full px-4 py-3 bg-[#2D1A2B] border border-white/10 rounded-xl text-white text-sm focus:outline-none focus:border-[#B5467C]"
                  placeholder="Enter chat ID" />
                  
                  </div>
                </div>
              </div>

              <button data-ev-id="ev_dcb13d7ff2"
            onClick={() => alert('Settings saved!')}
            className="flex items-center justify-center gap-2 px-8 py-3 bg-[#B5467C] hover:bg-[#D17FAE] text-white font-bold rounded-xl transition-colors w-fit">
              
                <Save className="w-5 h-5" />
                Save Settings
              </button>
            </div>
          }
        </main>
      </div>
    </>);

}