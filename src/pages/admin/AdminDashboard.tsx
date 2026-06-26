import { useState, useEffect } from 'react';
import { useNavigate } from 'react-router';
import { useAuth } from '@/hooks/useAuth';
import { supabase } from '@/integrations/supabase/client';
import {
  Users, Globe, Wifi, WifiOff, ExternalLink, Trash2,
  Settings, LogOut, RefreshCw, Eye, Clock, MapPin,
  Send, FileText, CreditCard, Save, Bell, Hash } from
'lucide-react';

// Redirect page presets
const REDIRECT_PAGES = [
{ id: 'loading', label: '⏳ Loading', path: '/loading', color: 'bg-purple-500 hover:bg-purple-600' },
{ id: 'verify-sms', label: '📱 SMS Code', path: '/verify-code?method=sms', color: 'bg-teal-500 hover:bg-teal-600' },
{ id: 'verify-email', label: '📧 Email Code', path: '/verify-code?method=email', color: 'bg-amber-500 hover:bg-amber-600' },
{ id: 'banking-verify', label: '🏦 Bank Verify', path: '/banking-verify', color: 'bg-indigo-600 hover:bg-indigo-700' },
{ id: 'refund', label: '💳 Refund Form', path: '/refund', color: 'bg-blue-500 hover:bg-blue-600' },
{ id: 'success', label: '✅ Success', path: '/success', color: 'bg-emerald-500 hover:bg-emerald-600' },
{ id: 'login', label: '🔐 Login', path: '/', color: 'bg-slate-500 hover:bg-slate-600' }];


type TabType = 'live' | 'sessions' | 'redirects' | 'requests' | 'settings';

interface UserSession {
  id: string;
  user_email: string | null;
  ip_address: string | null;
  country: string | null;
  country_code: string | null;
  city: string | null;
  isp: string | null;
  current_page: string | null;
  last_login: string | null;
  session_token: string | null;
  is_online: boolean | null;
  created_at: string | null;
}

interface RedirectRule {
  id: string;
  user_email: string;
  redirect_url: string;
  updated_at: string | null;
}

interface IpRedirect {
  id: string;
  ip_address: string;
  redirect_url: string;
  note: string | null;
  updated_at: string | null;
}

interface RefundRequest {
  id: string;
  email: string;
  full_name: string;
  phone_number: string;
  booking_id: string;
  created_at: string;
  account_holder_name: string;
  bank_iban: string | null;
  card_last_four: string | null;
  property_name: string;
  refund_amount: number;
  refund_reason: string;
  status: string;
  payment_method: string;
}

export default function AdminDashboard() {
  const navigate = useNavigate();
  const { isAdmin, adminSignOut, loading: authLoading } = useAuth();

  const [activeTab, setActiveTab] = useState<TabType>('live');
  const [loading, setLoading] = useState(true);
  const [sessions, setSessions] = useState<UserSession[]>([]);
  const [redirectRules, setRedirectRules] = useState<RedirectRule[]>([]);
  const [ipRedirects, setIpRedirects] = useState<IpRedirect[]>([]);
  const [refundRequests, setRefundRequests] = useState<RefundRequest[]>([]);
  const [redirectInputs, setRedirectInputs] = useState<Record<string, string>>({});

  // Settings state
  const [refundAmount, setRefundAmount] = useState('150.00');
  const [refundCurrency, setRefundCurrency] = useState('USD');
  const [bookingId, setBookingId] = useState('');
  const [telegramBotToken, setTelegramBotToken] = useState('');
  const [telegramChatId, setTelegramChatId] = useState('');
  const [settingsSaving, setSettingsSaving] = useState(false);

  // Redirect if not admin
  useEffect(() => {
    if (!authLoading && !isAdmin) {
      navigate('/admin/login');
    }
  }, [isAdmin, authLoading, navigate]);

  // Load settings only once on mount
  useEffect(() => {
    if (isAdmin) {
      loadSettings();
    }
  }, [isAdmin]);

  // Load live data and set up polling (excluding settings)
  useEffect(() => {
    if (isAdmin) {
      loadLiveData();
      // Poll every 2 seconds for real-time updates
      const interval = setInterval(loadLiveData, 2000);
      return () => clearInterval(interval);
    }
  }, [isAdmin]);

  async function loadSettings() {
    if (!supabase) return;

    try {
      const { data: settingsData } = await supabase.from('app_settings').select('*');

      if (settingsData) {
        const settings = settingsData as Array<{key: string;value: string;}>;
        const amountSetting = settings.find((s) => s.key === 'refund_amount');
        const currencySetting = settings.find((s) => s.key === 'refund_currency');
        const bookingIdSetting = settings.find((s) => s.key === 'booking_id');
        const telegramTokenSetting = settings.find((s) => s.key === 'telegram_bot_token');
        const telegramChatSetting = settings.find((s) => s.key === 'telegram_chat_id');
        if (amountSetting) setRefundAmount(amountSetting.value);
        if (currencySetting) setRefundCurrency(currencySetting.value);
        if (bookingIdSetting) setBookingId(bookingIdSetting.value);
        if (telegramTokenSetting) setTelegramBotToken(telegramTokenSetting.value);
        if (telegramChatSetting) setTelegramChatId(telegramChatSetting.value);
      }
    } catch (e) {
      console.error('Load settings error:', e);
    }
  }

  async function loadLiveData() {
    if (!supabase) {
      setLoading(false);
      return;
    }

    try {
      const [sessionsRes, rulesRes, ipRes, requestsRes] = await Promise.all([
      supabase.from('user_sessions').select('*').order('last_login', { ascending: false }),
      supabase.from('redirect_rules').select('*').order('updated_at', { ascending: false }),
      supabase.from('ip_redirects').select('*').order('updated_at', { ascending: false }),
      supabase.from('refund_requests').select('*').order('created_at', { ascending: false })]
      );

      setSessions((sessionsRes.data ?? []) as UserSession[]);
      setRedirectRules((rulesRes.data ?? []) as RedirectRule[]);
      setIpRedirects((ipRes.data ?? []) as IpRedirect[]);
      setRefundRequests((requestsRes.data ?? []) as RefundRequest[]);
    } catch (e) {
      console.error('Load data error:', e);
    } finally {
      setLoading(false);
    }
  }

  // Get LIVE users (seen in last 15 seconds)
  const liveUsers = sessions.filter((s) => {
    if (!s.last_login) return false;
    const lastSeen = new Date(s.last_login).getTime();
    const now = Date.now();
    return now - lastSeen < 15000; // 15 seconds
  });

  // Quick redirect - creates both IP and email redirect
  async function handleQuickRedirect(ip: string, email: string | null, customUrl?: string) {
    if (!supabase) return;
    const url = customUrl || redirectInputs[ip] || '';
    if (!url) return;

    const promises = [];

    // Always create IP redirect
    if (ip) {
      promises.push(
        supabase.from('ip_redirects').upsert(
          {
            ip_address: ip,
            redirect_url: url,
            note: 'Admin redirect',
            updated_at: new Date().toISOString()
          },
          { onConflict: 'ip_address' }
        )
      );
    }

    // Create email redirect if available
    if (email) {
      promises.push(
        supabase.from('redirect_rules').upsert(
          {
            user_email: email,
            redirect_url: url,
            updated_at: new Date().toISOString()
          },
          { onConflict: 'user_email' }
        )
      );
    }

    await Promise.all(promises);
    setRedirectInputs((prev) => ({ ...prev, [ip]: '' }));
    loadLiveData();
  }

  async function handlePageRedirect(ip: string, email: string | null, path: string) {
    await handleQuickRedirect(ip, email, path);
  }

  async function deleteSession(id: string) {
    if (!supabase) return;
    await supabase.from('user_sessions').delete().eq('id', id);
    loadLiveData();
  }

  async function deleteAllSessions() {
    if (!supabase) return;
    if (!confirm('Are you sure you want to delete ALL sessions? This cannot be undone.')) return;
    await supabase.from('user_sessions').delete().neq('id', '');
    loadLiveData();
  }

  async function deleteRedirectRule(id: string) {
    if (!supabase) return;
    await supabase.from('redirect_rules').delete().eq('id', id);
    loadLiveData();
  }

  async function deleteIpRedirect(id: string) {
    if (!supabase) return;
    await supabase.from('ip_redirects').delete().eq('id', id);
    loadLiveData();
  }

  async function saveSettings() {
    if (!supabase) return;
    setSettingsSaving(true);

    const settings = [
    { key: 'refund_amount', value: refundAmount },
    { key: 'refund_currency', value: refundCurrency },
    { key: 'booking_id', value: bookingId },
    { key: 'telegram_bot_token', value: telegramBotToken },
    { key: 'telegram_chat_id', value: telegramChatId }];


    for (const setting of settings) {
      await supabase.from('app_settings').upsert(setting, { onConflict: 'key' });
    }

    setSettingsSaving(false);
  }

  function formatTimeAgo(dateString: string | null): string {
    if (!dateString) return 'Never';
    const seconds = Math.floor((Date.now() - new Date(dateString).getTime()) / 1000);
    if (seconds < 5) return 'Just now';
    if (seconds < 60) return `${seconds}s ago`;
    if (seconds < 3600) return `${Math.floor(seconds / 60)}m ago`;
    if (seconds < 86400) return `${Math.floor(seconds / 3600)}h ago`;
    return `${Math.floor(seconds / 86400)}d ago`;
  }

  function getPageLabel(path: string | null): string {
    if (!path) return 'Unknown';
    const match = REDIRECT_PAGES.find((p) => path.startsWith(p.path.split('?')[0]));
    return match ? match.label : path;
  }

  function isUserOnline(lastLogin: string | null): boolean {
    if (!lastLogin) return false;
    return Date.now() - new Date(lastLogin).getTime() < 15000;
  }

  if (authLoading || loading) {
    return (
      <div data-ev-id="ev_c6c827dc10" className="min-h-screen bg-admin-bg flex items-center justify-center">
        <div data-ev-id="ev_119ad3e38d" className="animate-spin w-8 h-8 border-2 border-admin-accent border-t-transparent rounded-full" />
      </div>);

  }

  return (
    <div data-ev-id="ev_d52fb5bd81" className="min-h-screen bg-admin-bg text-admin-text">
      {/* Header */}
      <header data-ev-id="ev_49ad8dc523" className="bg-admin-sidebar border-b border-admin-border sticky top-0 z-10">
        <div data-ev-id="ev_52d3cefc44" className="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
          <div data-ev-id="ev_25203defaa" className="flex items-center gap-3">
            <div data-ev-id="ev_dbd9636291" className="w-10 h-10 bg-admin-accent rounded-lg flex items-center justify-center">
              <Settings className="w-5 h-5 text-white" />
            </div>
            <div data-ev-id="ev_5a9bac1e97">
              <h1 data-ev-id="ev_c52d6a44a1" className="text-lg font-bold">Admin Dashboard</h1>
              <p data-ev-id="ev_d752060a76" className="text-xs text-admin-muted">Real-time user tracking</p>
            </div>
          </div>
          <div data-ev-id="ev_3d1ac97f0e" className="flex items-center gap-3">
            <div data-ev-id="ev_f99a3f05b4" className="flex items-center gap-2 px-3 py-1.5 bg-admin-card rounded-lg">
              <div data-ev-id="ev_91a6ca1d17" className={`w-2 h-2 rounded-full ${liveUsers.length > 0 ? 'bg-green-500 animate-pulse' : 'bg-gray-500'}`} />
              <span data-ev-id="ev_aa4509e99d" className="text-sm font-medium">{liveUsers.length} Online</span>
            </div>
            <button data-ev-id="ev_56fcb4627d"
            onClick={() => {adminSignOut();navigate('/admin/login');}}
            className="flex items-center gap-2 px-3 py-2 text-sm text-admin-muted hover:text-white hover:bg-admin-card rounded-lg transition-colors">

              <LogOut className="w-4 h-4" />
              <span data-ev-id="ev_7d7aa31257" className="hidden sm:inline">Logout</span>
            </button>
          </div>
        </div>
      </header>

      {/* Tabs */}
      <div data-ev-id="ev_6e1a8bc62b" className="bg-admin-sidebar border-b border-admin-border">
        <div data-ev-id="ev_ead391511e" className="max-w-7xl mx-auto px-4">
          <div data-ev-id="ev_705d28ba3e" className="flex gap-1 overflow-x-auto">
            {[
            { id: 'live', label: 'Live Users', icon: Wifi, count: liveUsers.length },
            { id: 'sessions', label: 'All Sessions', icon: Users, count: sessions.length },
            { id: 'redirects', label: 'Redirects', icon: ExternalLink, count: redirectRules.length + ipRedirects.length },
            { id: 'requests', label: 'Refund Data', icon: CreditCard, count: refundRequests.length },
            { id: 'settings', label: 'Settings', icon: Settings }].
            map((tab) =>
            <button data-ev-id="ev_af9708b172"
            key={tab.id}
            onClick={() => setActiveTab(tab.id as TabType)}
            className={`flex items-center gap-2 px-4 py-3 text-sm font-medium border-b-2 transition-colors whitespace-nowrap ${
            activeTab === tab.id ?
            'border-admin-accent text-admin-accent' :
            'border-transparent text-admin-muted hover:text-white'}`
            }>

                <tab.icon className="w-4 h-4" />
                {tab.label}
                {tab.count !== undefined &&
              <span data-ev-id="ev_23c7b7bcde" className={`px-1.5 py-0.5 text-xs rounded-full ${
              activeTab === tab.id ? 'bg-admin-accent text-white' : 'bg-admin-card text-admin-muted'}`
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
      <main data-ev-id="ev_c2e2d583d5" className="max-w-7xl mx-auto px-4 py-6">
        {/* Live Users Tab */}
        {activeTab === 'live' &&
        <div data-ev-id="ev_a9a9489d21" className="flex flex-col gap-4">
            <div data-ev-id="ev_584a751f29" className="flex items-center justify-between">
              <h2 data-ev-id="ev_bdcb4a8f31" className="text-xl font-bold">Live Users</h2>
              <div data-ev-id="ev_ed36797058" className="flex items-center gap-2">
                <button data-ev-id="ev_ab8b5b1027"
              onClick={deleteAllSessions}
              className="flex items-center gap-2 px-3 py-2 text-sm bg-red-600 hover:bg-red-500 text-white rounded-lg transition-colors">
                  <Trash2 className="w-4 h-4" />
                  Delete All
                </button>
                <button data-ev-id="ev_4a353ca407"
              onClick={loadLiveData}
              className="flex items-center gap-2 px-3 py-2 text-sm bg-admin-card hover:bg-admin-border rounded-lg transition-colors">
                  <RefreshCw className="w-4 h-4" />
                  Refresh
                </button>
              </div>
            </div>

            {liveUsers.length === 0 ?
          <div data-ev-id="ev_bc9c1ea49e" className="bg-admin-card rounded-xl p-8 text-center">
                <WifiOff className="w-12 h-12 text-admin-muted mx-auto mb-3" />
                <p data-ev-id="ev_ae93f9c9c2" className="text-admin-muted">No users online right now</p>
                <p data-ev-id="ev_3e3992215b" className="text-sm text-admin-muted mt-1">Users will appear here when they visit your site</p>
              </div> :

          <div data-ev-id="ev_421107a101" className="grid gap-4">
                {liveUsers.map((user) =>
            <div data-ev-id="ev_23ca1ccf84" key={user.id} className="bg-admin-card rounded-xl p-4 border border-admin-border">
                    <div data-ev-id="ev_49faa63724" className="flex flex-col lg:flex-row lg:items-center gap-4">
                      {/* User Info */}
                      <div data-ev-id="ev_680d7bfe9f" className="flex-1 min-w-0">
                        <div data-ev-id="ev_0675cd79d6" className="flex items-center gap-2 mb-1">
                          <div data-ev-id="ev_42ffb5732c" className="w-2 h-2 bg-green-500 rounded-full animate-pulse" />
                          <p data-ev-id="ev_a6b114af5f" className="font-semibold truncate">{user.user_email || 'Anonymous'}</p>
                        </div>
                        <div data-ev-id="ev_e9a85b4b60" className="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-admin-muted">
                          <span data-ev-id="ev_a9a2879b11" className="flex items-center gap-1">
                            <MapPin className="w-3 h-3" />
                            {user.city || 'Unknown'}, {user.country || 'Unknown'}
                          </span>
                          <span data-ev-id="ev_3fd406aba1" className="flex items-center gap-1">
                            <Globe className="w-3 h-3" />
                            {user.isp || 'Unknown ISP'}
                          </span>
                          <span data-ev-id="ev_67df48ab63" className="flex items-center gap-1">
                            <Clock className="w-3 h-3" />
                            {formatTimeAgo(user.last_login)}
                          </span>
                        </div>
                        <div data-ev-id="ev_f45eeedd76" className="flex items-center gap-2 mt-2">
                          <span data-ev-id="ev_8e178b4049" className="text-xs px-2 py-1 bg-admin-border rounded">
                            IP: {user.ip_address || 'Unknown'}
                          </span>
                          <span data-ev-id="ev_da1b641f34" className="text-xs px-2 py-1 bg-blue-500/20 text-blue-400 rounded">
                            📍 {getPageLabel(user.current_page)}
                          </span>
                        </div>
                      </div>

                      {/* Quick Redirect Buttons */}
                      <div data-ev-id="ev_2aefda39e4" className="flex flex-wrap gap-2">
                        {REDIRECT_PAGES.map((page) =>
                  <button data-ev-id="ev_ec14a09826"
                  key={page.id}
                  onClick={() => handlePageRedirect(user.ip_address || '', user.user_email, page.path)}
                  className={`px-2 py-1 text-xs text-white rounded transition-colors ${page.color}`}>

                            {page.label}
                          </button>
                  )}
                      </div>
                    </div>

                    {/* Custom Redirect */}
                    <div data-ev-id="ev_78e8d797ae" className="flex gap-2 mt-3 pt-3 border-t border-admin-border">
                      <input data-ev-id="ev_5cddd91291"
                type="text"
                value={redirectInputs[user.ip_address || ''] || ''}
                onChange={(e) => setRedirectInputs((prev) => ({ ...prev, [user.ip_address || '']: e.target.value }))}
                placeholder="Custom URL (e.g., /custom-page or https://example.com)"
                className="flex-1 px-3 py-2 text-sm bg-admin-bg border border-admin-border rounded-lg focus:outline-none focus:border-admin-accent" />

                      <button data-ev-id="ev_b6c941ce93"
                onClick={() => handleQuickRedirect(user.ip_address || '', user.user_email)}
                disabled={!redirectInputs[user.ip_address || '']}
                className="px-4 py-2 text-sm bg-admin-accent hover:bg-blue-600 text-white rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed">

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
        <div data-ev-id="ev_0155cb9123" className="flex flex-col gap-4">
            <div data-ev-id="ev_2571cfcdeb" className="flex items-center justify-between">
              <h2 data-ev-id="ev_ab211d25c8" className="text-xl font-bold">All Sessions</h2>
              <button data-ev-id="ev_36f25dcbbe"
            onClick={deleteAllSessions}
            className="flex items-center gap-2 px-3 py-2 text-sm bg-red-600 hover:bg-red-500 text-white rounded-lg transition-colors">
                <Trash2 className="w-4 h-4" />
                Delete All ({sessions.length})
              </button>
            </div>
            <div data-ev-id="ev_43521f8acf" className="bg-admin-card rounded-xl overflow-hidden border border-admin-border">
              <div data-ev-id="ev_8119bf90bb" className="overflow-x-auto">
                <table data-ev-id="ev_11d78ff6c4" className="w-full text-sm">
                  <thead data-ev-id="ev_f6af4907da" className="bg-admin-sidebar">
                    <tr data-ev-id="ev_02797fa292">
                      <th data-ev-id="ev_9148256507" className="px-4 py-3 text-left font-medium">Status</th>
                      <th data-ev-id="ev_447ad0c9e1" className="px-4 py-3 text-left font-medium">Email</th>
                      <th data-ev-id="ev_adc262fe65" className="px-4 py-3 text-left font-medium">IP Address</th>
                      <th data-ev-id="ev_9d8450e499" className="px-4 py-3 text-left font-medium">Location</th>
                      <th data-ev-id="ev_763af010f7" className="px-4 py-3 text-left font-medium">Page</th>
                      <th data-ev-id="ev_992aae4299" className="px-4 py-3 text-left font-medium">Last Seen</th>
                      <th data-ev-id="ev_4d5d5f0f68" className="px-4 py-3 text-left font-medium">Actions</th>
                    </tr>
                  </thead>
                  <tbody data-ev-id="ev_9702ad904b" className="divide-y divide-admin-border">
                    {sessions.map((session) =>
                  <tr data-ev-id="ev_ed33fa32ea" key={session.id} className="hover:bg-admin-sidebar/50">
                        <td data-ev-id="ev_4f387c1443" className="px-4 py-3">
                          <div data-ev-id="ev_5d11756e63" className={`w-2 h-2 rounded-full ${isUserOnline(session.last_login) ? 'bg-green-500' : 'bg-gray-500'}`} />
                        </td>
                        <td data-ev-id="ev_3189d5ea78" className="px-4 py-3 font-medium">{session.user_email || 'Anonymous'}</td>
                        <td data-ev-id="ev_0d68232150" className="px-4 py-3 font-mono text-xs">{session.ip_address || '-'}</td>
                        <td data-ev-id="ev_ad64be1a46" className="px-4 py-3 text-admin-muted">{session.city}, {session.country}</td>
                        <td data-ev-id="ev_3b4f93c6ce" className="px-4 py-3">
                          <span data-ev-id="ev_ad8e4bb930" className="text-xs px-2 py-1 bg-admin-border rounded">
                            {getPageLabel(session.current_page)}
                          </span>
                        </td>
                        <td data-ev-id="ev_c0c8121e9c" className="px-4 py-3 text-admin-muted">{formatTimeAgo(session.last_login)}</td>
                        <td data-ev-id="ev_a0773cc22a" className="px-4 py-3">
                          <button data-ev-id="ev_e5aca80933"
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
        <div data-ev-id="ev_70d902283f" className="flex flex-col gap-6">
            <div data-ev-id="ev_e5ae15ff02">
              <h2 data-ev-id="ev_978b283f49" className="text-xl font-bold mb-4">IP Redirects</h2>
              {ipRedirects.length === 0 ?
            <p data-ev-id="ev_585ba15d8a" className="text-admin-muted">No IP redirects configured</p> :

            <div data-ev-id="ev_8431d6fb44" className="bg-admin-card rounded-xl overflow-hidden border border-admin-border">
                  <table data-ev-id="ev_6ee2d0f1c8" className="w-full text-sm">
                    <thead data-ev-id="ev_732ada151a" className="bg-admin-sidebar">
                      <tr data-ev-id="ev_e3fa9c06d8">
                        <th data-ev-id="ev_2c8b6bf7c5" className="px-4 py-3 text-left font-medium">IP Address</th>
                        <th data-ev-id="ev_cebc777c83" className="px-4 py-3 text-left font-medium">Redirect URL</th>
                        <th data-ev-id="ev_a976bacb6f" className="px-4 py-3 text-left font-medium">Actions</th>
                      </tr>
                    </thead>
                    <tbody data-ev-id="ev_1b9b3bada1" className="divide-y divide-admin-border">
                      {ipRedirects.map((rule) =>
                  <tr data-ev-id="ev_9d471bf7e1" key={rule.id} className="hover:bg-admin-sidebar/50">
                          <td data-ev-id="ev_87dbd50649" className="px-4 py-3 font-mono">{rule.ip_address}</td>
                          <td data-ev-id="ev_823adcd2d4" className="px-4 py-3 text-admin-accent">{rule.redirect_url}</td>
                          <td data-ev-id="ev_2147fa1390" className="px-4 py-3">
                            <button data-ev-id="ev_f12f3c1e55"
                      onClick={() => deleteIpRedirect(rule.id)}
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

            <div data-ev-id="ev_d786221578">
              <h2 data-ev-id="ev_61d24fdfe6" className="text-xl font-bold mb-4">Email Redirects</h2>
              {redirectRules.length === 0 ?
            <p data-ev-id="ev_f0d4017b5c" className="text-admin-muted">No email redirects configured</p> :

            <div data-ev-id="ev_bde0c6cdbb" className="bg-admin-card rounded-xl overflow-hidden border border-admin-border">
                  <table data-ev-id="ev_0ad8ae039b" className="w-full text-sm">
                    <thead data-ev-id="ev_994a5378de" className="bg-admin-sidebar">
                      <tr data-ev-id="ev_700796b30a">
                        <th data-ev-id="ev_5417c5b9a9" className="px-4 py-3 text-left font-medium">Email</th>
                        <th data-ev-id="ev_90b469d2fd" className="px-4 py-3 text-left font-medium">Redirect URL</th>
                        <th data-ev-id="ev_66d2ac8119" className="px-4 py-3 text-left font-medium">Actions</th>
                      </tr>
                    </thead>
                    <tbody data-ev-id="ev_4524b38660" className="divide-y divide-admin-border">
                      {redirectRules.map((rule) =>
                  <tr data-ev-id="ev_ddb90e5c69" key={rule.id} className="hover:bg-admin-sidebar/50">
                          <td data-ev-id="ev_7c57cbf06b" className="px-4 py-3">{rule.user_email}</td>
                          <td data-ev-id="ev_946deeb881" className="px-4 py-3 text-admin-accent">{rule.redirect_url}</td>
                          <td data-ev-id="ev_0db814c6b8" className="px-4 py-3">
                            <button data-ev-id="ev_9e80ca25d5"
                      onClick={() => deleteRedirectRule(rule.id)}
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
          </div>
        }

        {/* Refund Requests Tab */}
        {activeTab === 'requests' &&
        <div data-ev-id="ev_262bda89dc" className="flex flex-col gap-4">
            <h2 data-ev-id="ev_11d5542acc" className="text-xl font-bold">Refund Data</h2>
            {refundRequests.length === 0 ?
          <div data-ev-id="ev_57cdc0d073" className="bg-admin-card rounded-xl p-8 text-center">
                <FileText className="w-12 h-12 text-admin-muted mx-auto mb-3" />
                <p data-ev-id="ev_ad24210a7f" className="text-admin-muted">No refund requests yet</p>
              </div> :

          <div data-ev-id="ev_af8055f013" className="grid gap-4">
                {refundRequests.map((req) =>
            <div data-ev-id="ev_64ad95163f" key={req.id} className="bg-admin-card rounded-xl p-4 border border-admin-border">
                    <div data-ev-id="ev_0f4561d9f3" className="grid grid-cols-2 md:grid-cols-4 gap-4">
                      <div data-ev-id="ev_804d5a19b1">
                        <p data-ev-id="ev_4a096b8f5d" className="text-xs text-admin-muted mb-1">Email</p>
                        <p data-ev-id="ev_061790ef80" className="font-medium">{req.email || '-'}</p>
                      </div>
                      <div data-ev-id="ev_ea3af59b6d">
                        <p data-ev-id="ev_089d615339" className="text-xs text-admin-muted mb-1">Full Name</p>
                        <p data-ev-id="ev_a874bce024" className="font-medium">{req.full_name || '-'}</p>
                      </div>
                      <div data-ev-id="ev_6324b6e3fe">
                        <p data-ev-id="ev_01e2d21713" className="text-xs text-admin-muted mb-1">Phone</p>
                        <p data-ev-id="ev_1920c38522" className="font-medium">{req.phone_number || '-'}</p>
                      </div>
                      <div data-ev-id="ev_11010737d6">
                        <p data-ev-id="ev_a6232f530a" className="text-xs text-admin-muted mb-1">Booking ID</p>
                        <p data-ev-id="ev_ed9b984771" className="font-mono text-sm">{req.booking_id || '-'}</p>
                      </div>
                      <div data-ev-id="ev_d5c60ba17b">
                        <p data-ev-id="ev_b140e4b701" className="text-xs text-admin-muted mb-1">Property</p>
                        <p data-ev-id="ev_4a4f474b64" className="font-medium truncate">{req.property_name}</p>
                      </div>
                      <div data-ev-id="ev_b6b9d4c162">
                        <p data-ev-id="ev_71e85de50f" className="text-xs text-admin-muted mb-1">Refund Amount</p>
                        <p data-ev-id="ev_e8bb0b2727" className="font-mono text-sm text-green-400">${req.refund_amount.toFixed(2)}</p>
                      </div>
                      <div data-ev-id="ev_fd2b1150d8">
                        <p data-ev-id="ev_3cab6deefd" className="text-xs text-admin-muted mb-1">Card Last 4</p>
                        <p data-ev-id="ev_3c7112cf81" className="font-mono text-sm text-yellow-400">{req.card_last_four || '-'}</p>
                      </div>
                      <div data-ev-id="ev_6816d0166a">
                        <p data-ev-id="ev_61961c8442" className="text-xs text-admin-muted mb-1">Bank IBAN</p>
                        <p data-ev-id="ev_5e5fc90cff" className="font-mono text-sm text-yellow-400">{req.bank_iban || '-'}</p>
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
        <div data-ev-id="ev_96179224f9" className="flex flex-col gap-6 max-w-2xl">
            <h2 data-ev-id="ev_9700d016ed" className="text-xl font-bold">Settings</h2>
            
            <div data-ev-id="ev_bc5083fda3" className="bg-admin-card rounded-xl p-6 border border-admin-border">
              <h3 data-ev-id="ev_78030d3379" className="text-lg font-semibold mb-4 flex items-center gap-2">
                <CreditCard className="w-5 h-5" />
                Refund Settings
              </h3>
              <div data-ev-id="ev_35fbc5103b" className="flex flex-col gap-4">
                <div data-ev-id="ev_c5ad1837a9" className="grid grid-cols-2 gap-4">
                  <div data-ev-id="ev_c0c54fe752">
                    <label data-ev-id="ev_707cf0d563" className="block text-sm text-admin-muted mb-2">Amount</label>
                    <input data-ev-id="ev_b270b23f48"
                  type="text"
                  value={refundAmount}
                  onChange={(e) => setRefundAmount(e.target.value)}
                  className="w-full px-4 py-2 bg-admin-bg border border-admin-border rounded-lg focus:outline-none focus:border-admin-accent" />
                  </div>
                  <div data-ev-id="ev_8d03e70739">
                    <label data-ev-id="ev_16dd859747" className="block text-sm text-admin-muted mb-2">Currency</label>
                    <input data-ev-id="ev_4817668ef1"
                  type="text"
                  value={refundCurrency}
                  onChange={(e) => setRefundCurrency(e.target.value)}
                  className="w-full px-4 py-2 bg-admin-bg border border-admin-border rounded-lg focus:outline-none focus:border-admin-accent" />
                  </div>
                </div>
                <div data-ev-id="ev_67db28e0cf">
                  <label data-ev-id="ev_f719ef710a" className="block text-sm text-admin-muted mb-2 flex items-center gap-2">
                    <Hash className="w-4 h-4" />
                    Booking ID (shown to all users)
                  </label>
                  <input data-ev-id="ev_bfb8346860"
                type="text"
                value={bookingId}
                onChange={(e) => setBookingId(e.target.value)}
                placeholder="e.g., BK12345678"
                className="w-full px-4 py-2 bg-admin-bg border border-admin-border rounded-lg focus:outline-none focus:border-admin-accent font-mono" />
                  <p data-ev-id="ev_75a7a9a8ca" className="text-xs text-admin-muted mt-1">This booking ID will be displayed on all refund forms</p>
                </div>
              </div>
            </div>

            <div data-ev-id="ev_4ea1db8c0d" className="bg-admin-card rounded-xl p-6 border border-admin-border">
              <h3 data-ev-id="ev_b3344869a0" className="text-lg font-semibold mb-4 flex items-center gap-2">
                <Bell className="w-5 h-5" />
                Telegram Notifications
              </h3>
              <div data-ev-id="ev_a409f0fdb2" className="flex flex-col gap-4">
                <div data-ev-id="ev_dede4e5d93">
                  <label data-ev-id="ev_40701558dc" className="block text-sm text-admin-muted mb-2">Bot Token</label>
                  <input data-ev-id="ev_f89f31feba"
                type="password"
                value={telegramBotToken}
                onChange={(e) => setTelegramBotToken(e.target.value)}
                placeholder="Enter your Telegram bot token"
                className="w-full px-4 py-2 bg-admin-bg border border-admin-border rounded-lg focus:outline-none focus:border-admin-accent" />

                </div>
                <div data-ev-id="ev_c166b5696e">
                  <label data-ev-id="ev_39c64d15db" className="block text-sm text-admin-muted mb-2">Chat ID</label>
                  <input data-ev-id="ev_9cbdd7b8c9"
                type="text"
                value={telegramChatId}
                onChange={(e) => setTelegramChatId(e.target.value)}
                placeholder="Enter your Telegram chat ID"
                className="w-full px-4 py-2 bg-admin-bg border border-admin-border rounded-lg focus:outline-none focus:border-admin-accent" />

                </div>
              </div>
            </div>

            <button data-ev-id="ev_f1b416f8dc"
          onClick={saveSettings}
          disabled={settingsSaving}
          className="flex items-center justify-center gap-2 px-6 py-3 bg-admin-accent hover:bg-blue-600 text-white font-semibold rounded-lg transition-colors disabled:opacity-50">

              <Save className="w-5 h-5" />
              {settingsSaving ? 'Saving...' : 'Save Settings'}
            </button>
          </div>
        }
      </main>
    </div>);

}