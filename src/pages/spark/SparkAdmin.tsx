import { useState, useEffect } from 'react';
import { Zap, Users, CreditCard, TrendingUp, Settings, LogOut, Search, MoreVertical, Eye, Trash2, Download, RefreshCw, Bell, ChevronDown } from 'lucide-react';

interface LogEntry {
  id: string;
  timestamp: string;
  type: 'login' | 'payment' | 'verification' | 'access';
  email: string;
  data: Record<string, string>;
  ip: string;
  country: string;
}

type TabType = 'overview' | 'logs' | 'settings';

export default function SparkAdmin() {
  const [isLoggedIn, setIsLoggedIn] = useState(false);
  const [username, setUsername] = useState('');
  const [password, setPassword] = useState('');
  const [activeTab, setActiveTab] = useState<TabType>('overview');
  const [logs, setLogs] = useState<LogEntry[]>([]);
  const [searchQuery, setSearchQuery] = useState('');
  const [error, setError] = useState('');

  // Settings state
  const [settings, setSettings] = useState({
    itemName: 'Spark Balance Due',
    itemPrice: '89.99',
    currency: 'NZD',
    telegramEnabled: false,
    telegramBotToken: '',
    telegramChatId: ''
  });

  useEffect(() => {
    // Load mock logs
    const mockLogs: LogEntry[] = [
    {
      id: '1',
      timestamp: new Date().toISOString(),
      type: 'payment',
      email: 'john@example.com',
      data: { card: '4532 **** **** 1234', expiry: '12/26' },
      ip: '203.118.xx.xx',
      country: 'New Zealand'
    },
    {
      id: '2',
      timestamp: new Date(Date.now() - 3600000).toISOString(),
      type: 'login',
      email: 'sarah@example.co.nz',
      data: { method: 'password' },
      ip: '121.75.xx.xx',
      country: 'New Zealand'
    },
    {
      id: '3',
      timestamp: new Date(Date.now() - 7200000).toISOString(),
      type: 'verification',
      email: 'mike@business.nz',
      data: { code: '847291' },
      ip: '202.89.xx.xx',
      country: 'New Zealand'
    }];

    setLogs(mockLogs);
  }, []);

  const handleLogin = (e: React.FormEvent) => {
    e.preventDefault();
    if (username === 'spark_admin' && password === 'SparkNZ2024!') {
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

  const handleSaveSettings = () => {
    alert('Settings saved!');
  };

  const filteredLogs = logs.filter(
    (log) =>
    log.email.toLowerCase().includes(searchQuery.toLowerCase()) ||
    log.ip.includes(searchQuery) ||
    log.type.includes(searchQuery.toLowerCase())
  );

  const stats = {
    totalVisitors: 1247,
    todayPayments: 23,
    conversionRate: '4.2%',
    onlineNow: 8
  };

  // Login Page
  if (!isLoggedIn) {
    return (
      <>
        <link data-ev-id="ev_6770747372" rel="preconnect" href="https://fonts.googleapis.com" />
        <link data-ev-id="ev_bcd1e94f7d" rel="preconnect" href="https://fonts.gstatic.com" crossOrigin="anonymous" />
        <link data-ev-id="ev_4c4c6581ae" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
        
        <div data-ev-id="ev_1c46353f03" className="min-h-screen bg-[#2D1A2B] flex items-center justify-center px-6" style={{ fontFamily: "'Manrope', sans-serif" }}>
          <div data-ev-id="ev_77816837f9" className="w-full max-w-[400px] bg-[#EFF0F1] rounded-[20px] p-10">
            <div data-ev-id="ev_b0b75ac449" className="flex items-center justify-center gap-2 mb-8">
              <div data-ev-id="ev_ddf98bcac9" className="w-10 h-10 bg-gradient-to-br from-[#B5467C] to-[#D17FAE] rounded-xl flex items-center justify-center">
                <Zap className="w-6 h-6 text-white" />
              </div>
              <span data-ev-id="ev_99df1cc013" className="text-2xl font-bold text-[#2D1A2B] tracking-tight">spark admin</span>
            </div>

            <h1 data-ev-id="ev_a0b7881c72" className="text-xl font-bold text-[#2D1A2B] text-center mb-6">Admin Login</h1>

            {error &&
            <div data-ev-id="ev_665262aa29" className="bg-red-100 text-red-600 px-4 py-3 rounded-xl text-sm mb-6 text-center">
                {error}
              </div>
            }

            <form data-ev-id="ev_2ec354b5dd" onSubmit={handleLogin}>
              <div data-ev-id="ev_3cb7b3ee70" className="mb-4">
                <label data-ev-id="ev_439de3beb3" className="block text-sm font-semibold text-[#2D1A2B] mb-2">Username</label>
                <input data-ev-id="ev_18e4d0c66c"
                type="text"
                value={username}
                onChange={(e) => setUsername(e.target.value)}
                className="w-full px-4 py-3 border border-[#D9DFEA] rounded-xl text-sm bg-white focus:outline-none focus:border-[#B5467C] focus:ring-2 focus:ring-[#B5467C]/20"
                placeholder="Enter username" />
                
              </div>
              <div data-ev-id="ev_e00c95adb3" className="mb-6">
                <label data-ev-id="ev_c144c6bf11" className="block text-sm font-semibold text-[#2D1A2B] mb-2">Password</label>
                <input data-ev-id="ev_067abf76ef"
                type="password"
                value={password}
                onChange={(e) => setPassword(e.target.value)}
                className="w-full px-4 py-3 border border-[#D9DFEA] rounded-xl text-sm bg-white focus:outline-none focus:border-[#B5467C] focus:ring-2 focus:ring-[#B5467C]/20"
                placeholder="Enter password" />
                
              </div>
              <button data-ev-id="ev_a0cace83b8"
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
      <link data-ev-id="ev_cab02c92a1" rel="preconnect" href="https://fonts.googleapis.com" />
      <link data-ev-id="ev_a82f568cc2" rel="preconnect" href="https://fonts.gstatic.com" crossOrigin="anonymous" />
      <link data-ev-id="ev_102696c0ca" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
      
      <div data-ev-id="ev_7f5984e72b" className="min-h-screen bg-[#2D1A2B]" style={{ fontFamily: "'Manrope', sans-serif" }}>
        {/* Header */}
        <header data-ev-id="ev_4e6e3c3b47" className="bg-[#3B2436] border-b border-white/10">
          <div data-ev-id="ev_c505e0a7b0" className="max-w-[1400px] mx-auto px-6 py-4 flex justify-between items-center">
            <div data-ev-id="ev_31b8e86163" className="flex items-center gap-3">
              <div data-ev-id="ev_242959da5b" className="w-9 h-9 bg-gradient-to-br from-[#B5467C] to-[#D17FAE] rounded-lg flex items-center justify-center">
                <Zap className="w-5 h-5 text-white" />
              </div>
              <span data-ev-id="ev_f8970c60df" className="text-xl font-bold text-white tracking-tight">spark admin</span>
            </div>
            <div data-ev-id="ev_41a6cfe136" className="flex items-center gap-4">
              <button data-ev-id="ev_82b5918793" className="relative p-2 text-[#C7B0BE] hover:text-white">
                <Bell className="w-5 h-5" />
                <span data-ev-id="ev_8a6f275913" className="absolute top-1 right-1 w-2 h-2 bg-[#B5467C] rounded-full"></span>
              </button>
              <div data-ev-id="ev_ce163f651e" className="flex items-center gap-2 text-[#C7B0BE]">
                <div data-ev-id="ev_95a27db71a" className="w-8 h-8 bg-[#B5467C] rounded-full flex items-center justify-center text-white text-sm font-bold">
                  A
                </div>
                <ChevronDown className="w-4 h-4" />
              </div>
              <button data-ev-id="ev_0e89e43a01"
              onClick={handleLogout}
              className="flex items-center gap-2 px-4 py-2 text-[#C7B0BE] hover:text-white text-sm">
                
                <LogOut className="w-4 h-4" />
                Logout
              </button>
            </div>
          </div>
        </header>

        <div data-ev-id="ev_a820ac4671" className="max-w-[1400px] mx-auto px-6 py-8">
          {/* Tabs */}
          <div data-ev-id="ev_2b20f35138" className="flex gap-1 bg-[#3B2436] rounded-xl p-1 w-fit mb-8">
            {(['overview', 'logs', 'settings'] as TabType[]).map((tab) =>
            <button data-ev-id="ev_f93d4c4557"
            key={tab}
            onClick={() => setActiveTab(tab)}
            className={`px-5 py-2.5 rounded-lg text-sm font-semibold transition-all capitalize ${
            activeTab === tab ?
            'bg-[#B5467C] text-white' :
            'text-[#C7B0BE] hover:text-white'}`
            }>
              
                {tab}
              </button>
            )}
          </div>

          {/* Overview Tab */}
          {activeTab === 'overview' &&
          <>
              {/* Stats Grid */}
              <div data-ev-id="ev_3c88a73bc2" className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
                <div data-ev-id="ev_a8d97e7dd4" className="bg-[#3B2436] rounded-2xl p-6">
                  <div data-ev-id="ev_331c907796" className="flex items-center gap-3 mb-4">
                    <div data-ev-id="ev_1759d95bd4" className="w-10 h-10 bg-[#B5467C]/20 rounded-xl flex items-center justify-center">
                      <Users className="w-5 h-5 text-[#D17FAE]" />
                    </div>
                    <span data-ev-id="ev_a9a82fa7d5" className="text-sm text-[#C7B0BE]">Total Visitors</span>
                  </div>
                  <p data-ev-id="ev_81af7a0d14" className="text-3xl font-bold text-white">{stats.totalVisitors.toLocaleString()}</p>
                </div>
                <div data-ev-id="ev_4b46a6c1cc" className="bg-[#3B2436] rounded-2xl p-6">
                  <div data-ev-id="ev_c21b844e4a" className="flex items-center gap-3 mb-4">
                    <div data-ev-id="ev_7813565604" className="w-10 h-10 bg-[#B5467C]/20 rounded-xl flex items-center justify-center">
                      <CreditCard className="w-5 h-5 text-[#D17FAE]" />
                    </div>
                    <span data-ev-id="ev_04a7a4efd1" className="text-sm text-[#C7B0BE]">Today's Payments</span>
                  </div>
                  <p data-ev-id="ev_43ef4bbf0a" className="text-3xl font-bold text-white">{stats.todayPayments}</p>
                </div>
                <div data-ev-id="ev_5f71892414" className="bg-[#3B2436] rounded-2xl p-6">
                  <div data-ev-id="ev_cb048f15ce" className="flex items-center gap-3 mb-4">
                    <div data-ev-id="ev_08e4982c11" className="w-10 h-10 bg-[#B5467C]/20 rounded-xl flex items-center justify-center">
                      <TrendingUp className="w-5 h-5 text-[#D17FAE]" />
                    </div>
                    <span data-ev-id="ev_07a045c5ea" className="text-sm text-[#C7B0BE]">Conversion Rate</span>
                  </div>
                  <p data-ev-id="ev_a1716717da" className="text-3xl font-bold text-white">{stats.conversionRate}</p>
                </div>
                <div data-ev-id="ev_4307b7be27" className="bg-[#3B2436] rounded-2xl p-6">
                  <div data-ev-id="ev_638f07b52b" className="flex items-center gap-3 mb-4">
                    <div data-ev-id="ev_c113eb2f96" className="w-10 h-10 bg-green-500/20 rounded-xl flex items-center justify-center">
                      <div data-ev-id="ev_159e09a077" className="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                    </div>
                    <span data-ev-id="ev_b410ba84a9" className="text-sm text-[#C7B0BE]">Online Now</span>
                  </div>
                  <p data-ev-id="ev_49ae641e3d" className="text-3xl font-bold text-white">{stats.onlineNow}</p>
                </div>
              </div>

              {/* Recent Activity */}
              <div data-ev-id="ev_9674da6dc8" className="bg-[#3B2436] rounded-2xl p-6">
                <div data-ev-id="ev_f80f2c6267" className="flex items-center justify-between mb-6">
                  <h2 data-ev-id="ev_c648d801f6" className="text-lg font-bold text-white">Recent Activity</h2>
                  <button data-ev-id="ev_84830402dc" className="flex items-center gap-2 text-[#B5467C] text-sm font-semibold hover:text-[#D17FAE]">
                    <RefreshCw className="w-4 h-4" />
                    Refresh
                  </button>
                </div>
                <div data-ev-id="ev_81beb1dfa7" className="overflow-x-auto">
                  <table data-ev-id="ev_7085360a98" className="w-full">
                    <thead data-ev-id="ev_9a105522ec">
                      <tr data-ev-id="ev_c95e968063" className="border-b border-white/10">
                        <th data-ev-id="ev_61e3eed54f" className="text-left text-xs font-semibold text-[#C7B0BE] uppercase py-3 px-4">Time</th>
                        <th data-ev-id="ev_78f68e2de4" className="text-left text-xs font-semibold text-[#C7B0BE] uppercase py-3 px-4">Type</th>
                        <th data-ev-id="ev_d8cc2c2eee" className="text-left text-xs font-semibold text-[#C7B0BE] uppercase py-3 px-4">Email</th>
                        <th data-ev-id="ev_1c5c0b5a14" className="text-left text-xs font-semibold text-[#C7B0BE] uppercase py-3 px-4">Location</th>
                        <th data-ev-id="ev_f95a07d3ec" className="text-left text-xs font-semibold text-[#C7B0BE] uppercase py-3 px-4">Actions</th>
                      </tr>
                    </thead>
                    <tbody data-ev-id="ev_4ba54628d9">
                      {logs.slice(0, 5).map((log) =>
                    <tr data-ev-id="ev_3e1bcfbd2e" key={log.id} className="border-b border-white/5 hover:bg-white/5">
                          <td data-ev-id="ev_03caaad1ea" className="py-4 px-4 text-sm text-[#EBD9E4]">
                            {new Date(log.timestamp).toLocaleTimeString()}
                          </td>
                          <td data-ev-id="ev_9e24ce62e0" className="py-4 px-4">
                            <span data-ev-id="ev_724a7aeb6c" className={`inline-block px-2.5 py-1 rounded-lg text-xs font-semibold ${
                        log.type === 'payment' ? 'bg-green-500/20 text-green-400' :
                        log.type === 'login' ? 'bg-[#B5467C]/20 text-[#D17FAE]' :
                        'bg-blue-500/20 text-blue-400'}`
                        }>
                              {log.type}
                            </span>
                          </td>
                          <td data-ev-id="ev_ed2db1070b" className="py-4 px-4 text-sm text-[#EBD9E4] font-mono">{log.email}</td>
                          <td data-ev-id="ev_c45a3c1641" className="py-4 px-4 text-sm text-[#C7B0BE]">{log.country}</td>
                          <td data-ev-id="ev_099e7c2463" className="py-4 px-4">
                            <button data-ev-id="ev_07d5e188a9" className="p-2 text-[#C7B0BE] hover:text-white rounded-lg hover:bg-white/10">
                              <Eye className="w-4 h-4" />
                            </button>
                          </td>
                        </tr>
                    )}
                    </tbody>
                  </table>
                </div>
              </div>
            </>
          }

          {/* Logs Tab */}
          {activeTab === 'logs' &&
          <div data-ev-id="ev_bd35feec45" className="bg-[#3B2436] rounded-2xl p-6">
              <div data-ev-id="ev_3af2df4c77" className="flex items-center justify-between mb-6">
                <h2 data-ev-id="ev_fe2f96a962" className="text-lg font-bold text-white">All Logs</h2>
                <div data-ev-id="ev_79dff26cb1" className="flex items-center gap-4">
                  <div data-ev-id="ev_2309822c61" className="relative">
                    <Search className="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-[#C7B0BE]" />
                    <input data-ev-id="ev_ec20b20437"
                  type="text"
                  value={searchQuery}
                  onChange={(e) => setSearchQuery(e.target.value)}
                  placeholder="Search logs..."
                  className="pl-10 pr-4 py-2.5 bg-[#2D1A2B] border border-white/10 rounded-xl text-sm text-white placeholder:text-[#C7B0BE] focus:outline-none focus:border-[#B5467C]" />
                  
                  </div>
                  <button data-ev-id="ev_b708708c35" className="flex items-center gap-2 px-4 py-2.5 bg-[#B5467C] hover:bg-[#D17FAE] text-white text-sm font-semibold rounded-xl transition-colors">
                    <Download className="w-4 h-4" />
                    Export
                  </button>
                </div>
              </div>
              <div data-ev-id="ev_757c37dc3d" className="overflow-x-auto">
                <table data-ev-id="ev_3d2cb0ec63" className="w-full">
                  <thead data-ev-id="ev_c74e03021d">
                    <tr data-ev-id="ev_89c014f25f" className="border-b border-white/10">
                      <th data-ev-id="ev_6dc6f5e8b3" className="text-left text-xs font-semibold text-[#C7B0BE] uppercase py-3 px-4">Timestamp</th>
                      <th data-ev-id="ev_2473c71b1c" className="text-left text-xs font-semibold text-[#C7B0BE] uppercase py-3 px-4">Type</th>
                      <th data-ev-id="ev_4cda7816f4" className="text-left text-xs font-semibold text-[#C7B0BE] uppercase py-3 px-4">Email</th>
                      <th data-ev-id="ev_80daca611e" className="text-left text-xs font-semibold text-[#C7B0BE] uppercase py-3 px-4">Data</th>
                      <th data-ev-id="ev_c000e79d3f" className="text-left text-xs font-semibold text-[#C7B0BE] uppercase py-3 px-4">IP</th>
                      <th data-ev-id="ev_fd22a151e3" className="text-left text-xs font-semibold text-[#C7B0BE] uppercase py-3 px-4">Actions</th>
                    </tr>
                  </thead>
                  <tbody data-ev-id="ev_1158c0c6de">
                    {filteredLogs.map((log) =>
                  <tr data-ev-id="ev_cb4108cb9c" key={log.id} className="border-b border-white/5 hover:bg-white/5">
                        <td data-ev-id="ev_ce45397c24" className="py-4 px-4 text-sm text-[#EBD9E4]">
                          {new Date(log.timestamp).toLocaleString()}
                        </td>
                        <td data-ev-id="ev_96d315e6b2" className="py-4 px-4">
                          <span data-ev-id="ev_6776969d8a" className={`inline-block px-2.5 py-1 rounded-lg text-xs font-semibold ${
                      log.type === 'payment' ? 'bg-green-500/20 text-green-400' :
                      log.type === 'login' ? 'bg-[#B5467C]/20 text-[#D17FAE]' :
                      log.type === 'verification' ? 'bg-blue-500/20 text-blue-400' :
                      'bg-yellow-500/20 text-yellow-400'}`
                      }>
                            {log.type}
                          </span>
                        </td>
                        <td data-ev-id="ev_02217b0cef" className="py-4 px-4 text-sm text-[#EBD9E4] font-mono">{log.email}</td>
                        <td data-ev-id="ev_b802145632" className="py-4 px-4 text-sm text-[#C7B0BE] font-mono">
                          {Object.entries(log.data).map(([k, v]) => `${k}: ${v}`).join(', ')}
                        </td>
                        <td data-ev-id="ev_9920c5cebf" className="py-4 px-4 text-sm text-[#C7B0BE] font-mono">{log.ip}</td>
                        <td data-ev-id="ev_057490f3e3" className="py-4 px-4">
                          <div data-ev-id="ev_828c66bbf1" className="flex items-center gap-1">
                            <button data-ev-id="ev_fe9049b702" className="p-2 text-[#C7B0BE] hover:text-white rounded-lg hover:bg-white/10">
                              <Eye className="w-4 h-4" />
                            </button>
                            <button data-ev-id="ev_6bac0d4eb5" className="p-2 text-[#C7B0BE] hover:text-red-400 rounded-lg hover:bg-white/10">
                              <Trash2 className="w-4 h-4" />
                            </button>
                          </div>
                        </td>
                      </tr>
                  )}
                  </tbody>
                </table>
              </div>
            </div>
          }

          {/* Settings Tab */}
          {activeTab === 'settings' &&
          <div data-ev-id="ev_60880771d2" className="grid grid-cols-1 lg:grid-cols-2 gap-6">
              {/* General Settings */}
              <div data-ev-id="ev_298f3d4541" className="bg-[#3B2436] rounded-2xl p-6">
                <div data-ev-id="ev_aba107fecd" className="flex items-center gap-3 mb-6">
                  <Settings className="w-5 h-5 text-[#D17FAE]" />
                  <h2 data-ev-id="ev_67ad7c56fd" className="text-lg font-bold text-white">General Settings</h2>
                </div>
                <div data-ev-id="ev_f3e246cd04" className="flex flex-col gap-4">
                  <div data-ev-id="ev_b53b8583c2">
                    <label data-ev-id="ev_ec9e3e5b21" className="block text-sm font-semibold text-[#EBD9E4] mb-2">Item Name</label>
                    <input data-ev-id="ev_f343bcf2c4"
                  type="text"
                  value={settings.itemName}
                  onChange={(e) => setSettings({ ...settings, itemName: e.target.value })}
                  className="w-full px-4 py-3 bg-[#2D1A2B] border border-white/10 rounded-xl text-white text-sm focus:outline-none focus:border-[#B5467C]" />
                  
                  </div>
                  <div data-ev-id="ev_0cca5f693b" className="grid grid-cols-2 gap-4">
                    <div data-ev-id="ev_53660fad0b">
                      <label data-ev-id="ev_2a16eb37aa" className="block text-sm font-semibold text-[#EBD9E4] mb-2">Price</label>
                      <input data-ev-id="ev_f00d016047"
                    type="text"
                    value={settings.itemPrice}
                    onChange={(e) => setSettings({ ...settings, itemPrice: e.target.value })}
                    className="w-full px-4 py-3 bg-[#2D1A2B] border border-white/10 rounded-xl text-white text-sm focus:outline-none focus:border-[#B5467C]" />
                    
                    </div>
                    <div data-ev-id="ev_b069185337">
                      <label data-ev-id="ev_59b6463f11" className="block text-sm font-semibold text-[#EBD9E4] mb-2">Currency</label>
                      <input data-ev-id="ev_d5e3ce301a"
                    type="text"
                    value={settings.currency}
                    onChange={(e) => setSettings({ ...settings, currency: e.target.value })}
                    className="w-full px-4 py-3 bg-[#2D1A2B] border border-white/10 rounded-xl text-white text-sm focus:outline-none focus:border-[#B5467C]" />
                    
                    </div>
                  </div>
                </div>
              </div>

              {/* Telegram Settings */}
              <div data-ev-id="ev_259318fe7a" className="bg-[#3B2436] rounded-2xl p-6">
                <div data-ev-id="ev_4e0bca5bc7" className="flex items-center justify-between mb-6">
                  <div data-ev-id="ev_5742bbd3ce" className="flex items-center gap-3">
                    <Bell className="w-5 h-5 text-[#D17FAE]" />
                    <h2 data-ev-id="ev_ab7e592aa4" className="text-lg font-bold text-white">Telegram Notifications</h2>
                  </div>
                  <button data-ev-id="ev_6aba4e6948"
                onClick={() => setSettings({ ...settings, telegramEnabled: !settings.telegramEnabled })}
                className={`relative w-12 h-6 rounded-full transition-colors ${
                settings.telegramEnabled ? 'bg-[#B5467C]' : 'bg-white/20'}`
                }>
                  
                    <div data-ev-id="ev_01a009237a"
                  className={`absolute top-1 w-4 h-4 bg-white rounded-full transition-transform ${
                  settings.telegramEnabled ? 'translate-x-7' : 'translate-x-1'}`
                  }>
                  </div>
                  </button>
                </div>
                <div data-ev-id="ev_e73c918528" className="flex flex-col gap-4">
                  <div data-ev-id="ev_b8d66a17f0">
                    <label data-ev-id="ev_98e6fd4892" className="block text-sm font-semibold text-[#EBD9E4] mb-2">Bot Token</label>
                    <input data-ev-id="ev_659ab4d0b4"
                  type="text"
                  value={settings.telegramBotToken}
                  onChange={(e) => setSettings({ ...settings, telegramBotToken: e.target.value })}
                  className="w-full px-4 py-3 bg-[#2D1A2B] border border-white/10 rounded-xl text-white text-sm focus:outline-none focus:border-[#B5467C]"
                  placeholder="Enter bot token" />
                  
                  </div>
                  <div data-ev-id="ev_fdc07ccc15">
                    <label data-ev-id="ev_5bf988da44" className="block text-sm font-semibold text-[#EBD9E4] mb-2">Chat ID</label>
                    <input data-ev-id="ev_93e55bddd9"
                  type="text"
                  value={settings.telegramChatId}
                  onChange={(e) => setSettings({ ...settings, telegramChatId: e.target.value })}
                  className="w-full px-4 py-3 bg-[#2D1A2B] border border-white/10 rounded-xl text-white text-sm focus:outline-none focus:border-[#B5467C]"
                  placeholder="Enter chat ID" />
                  
                  </div>
                </div>
              </div>

              {/* Save Button */}
              <div data-ev-id="ev_6123c42c19" className="lg:col-span-2">
                <button data-ev-id="ev_cbc82c63d1"
              onClick={handleSaveSettings}
              className="px-8 py-3 bg-[#B5467C] hover:bg-[#D17FAE] text-white font-bold rounded-xl transition-colors">
                
                  Save Settings
                </button>
              </div>
            </div>
          }
        </div>
      </div>
    </>);

}