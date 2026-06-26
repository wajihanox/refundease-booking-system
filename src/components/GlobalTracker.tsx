import { useEffect, useRef, useState } from 'react';
import { useNavigate, useLocation } from 'react-router';
import { supabase } from '@/integrations/supabase/client';

// Storage keys
const SESSION_TOKEN_KEY = 'tracker_session_token';
const IP_STORAGE_KEY = 'tracker_ip';
const IP_DATA_KEY = 'tracker_ip_data';
const DB_SESSION_ID_KEY = 'tracker_db_session_id';

// Generate a unique session token for this browser session
function getOrCreateSessionToken(): string {
  let token = localStorage.getItem(SESSION_TOKEN_KEY);
  if (!token) {
    token = `session_${Date.now()}_${Math.random().toString(36).substring(2, 15)}`;
    localStorage.setItem(SESSION_TOKEN_KEY, token);
  }
  return token;
}

// Get user email from localStorage (set after login)
function getUserEmail(): string | null {
  try {
    const saved = localStorage.getItem('refundhub_user');
    if (saved) {
      const data = JSON.parse(saved);
      return data.email || null;
    }
  } catch {
    // Ignore parse errors
  }
  return null;
}

// Get cached IP
function getCachedIP(): string {
  return localStorage.getItem(IP_STORAGE_KEY) || '';
}

// Get cached geo data
function getCachedGeoData(): Record<string, string> {
  try {
    const cached = localStorage.getItem(IP_DATA_KEY);
    if (cached) return JSON.parse(cached);
  } catch {
    // Ignore
  }
  return {};
}

// Get current path
function getCurrentPath(): string {
  return window.location.pathname + window.location.search;
}

// Module-level state to prevent duplicate initialization
let isInitialized = false;
let dbSessionId: string | null = null;
let heartbeatInterval: ReturnType<typeof setInterval> | null = null;
let redirectInterval: ReturnType<typeof setInterval> | null = null;

export function GlobalTracker() {
  const navigate = useNavigate();
  const location = useLocation();
  const redirectLock = useRef(false);
  const [currentPath, setCurrentPath] = useState(getCurrentPath());

  // Update current path on location change
  useEffect(() => {
    setCurrentPath(getCurrentPath());
  }, [location]);

  // Initialize tracking on mount
  useEffect(() => {
    if (isInitialized || !supabase) return;
    if (currentPath.startsWith('/admin')) return;

    isInitialized = true;
    initializeSession();

    // Start heartbeat - update every 2 seconds
    if (!heartbeatInterval) {
      heartbeatInterval = setInterval(updateHeartbeat, 2000);
    }

    // Start redirect checking - every 500ms
    if (!redirectInterval) {
      redirectInterval = setInterval(() => checkRedirects(navigate), 500);
    }

    // Cleanup on unmount (though this rarely fires in SPA)
    return () => {
      if (heartbeatInterval) {
        clearInterval(heartbeatInterval);
        heartbeatInterval = null;
      }
      if (redirectInterval) {
        clearInterval(redirectInterval);
        redirectInterval = null;
      }
    };
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, []);

  // Update session on path change
  useEffect(() => {
    if (!supabase || !dbSessionId) return;
    if (currentPath.startsWith('/admin')) return;

    updateSessionPath(currentPath);
  }, [currentPath]);

  // Check redirects on path change
  useEffect(() => {
    if (!supabase) return;
    if (currentPath.startsWith('/admin')) return;

    checkRedirects(navigate);
  }, [currentPath, navigate]);

  return null;
}

async function initializeSession() {
  if (!supabase) return;

  const sessionToken = getOrCreateSessionToken();
  const userEmail = getUserEmail();
  let ip = getCachedIP();
  let geoData = getCachedGeoData();

  // Fetch IP if not cached
  if (!ip) {
    try {
      const res = await fetch('https://api.ipify.org?format=json', { 
        signal: AbortSignal.timeout(5000) 
      });
      const data = await res.json();
      ip = data.ip;
      localStorage.setItem(IP_STORAGE_KEY, ip);

      // Get geo data
      try {
        const geoRes = await fetch(`https://ipapi.co/${ip}/json/`, { 
          signal: AbortSignal.timeout(5000) 
        });
        const geo = await geoRes.json();
        geoData = {
          country: geo.country_name || 'Unknown',
          countryCode: geo.country_code || 'XX',
          city: geo.city || 'Unknown',
          isp: geo.org || 'Unknown',
          timezone: geo.timezone || 'UTC'
        };
        localStorage.setItem(IP_DATA_KEY, JSON.stringify(geoData));
      } catch {
        // Use defaults
      }
    } catch {
      ip = `unknown_${sessionToken.slice(-8)}`;
      localStorage.setItem(IP_STORAGE_KEY, ip);
    }
  }

  const path = getCurrentPath();
  const now = new Date().toISOString();

  // Check if we have a saved DB session ID
  const savedDbSessionId = localStorage.getItem(DB_SESSION_ID_KEY);

  if (savedDbSessionId) {
    // Try to update existing session
    const { data: existing } = await supabase
      .from('user_sessions')
      .select('id')
      .eq('id', savedDbSessionId)
      .maybeSingle();

    if (existing) {
      dbSessionId = savedDbSessionId;
      await supabase
        .from('user_sessions')
        .update({
          user_email: userEmail || `visitor_${sessionToken.slice(-8)}`,
          ip_address: ip,
          country: geoData.country || 'Unknown',
          country_code: geoData.countryCode || 'XX',
          city: geoData.city || 'Unknown',
          isp: geoData.isp || 'Unknown',
          current_page: path,
          last_login: now,
          session_token: sessionToken,
          is_online: true
        })
        .eq('id', dbSessionId);
      return;
    }
  }

  // Try to find session by session_token
  const { data: tokenSession } = await supabase
    .from('user_sessions')
    .select('id')
    .eq('session_token', sessionToken)
    .maybeSingle();

  if (tokenSession?.id) {
    dbSessionId = tokenSession.id;
    localStorage.setItem(DB_SESSION_ID_KEY, dbSessionId);
    await supabase
      .from('user_sessions')
      .update({
        user_email: userEmail || `visitor_${sessionToken.slice(-8)}`,
        ip_address: ip,
        country: geoData.country || 'Unknown',
        country_code: geoData.countryCode || 'XX',
        city: geoData.city || 'Unknown',
        isp: geoData.isp || 'Unknown',
        current_page: path,
        last_login: now,
        is_online: true
      })
      .eq('id', dbSessionId);
    return;
  }

  // Create new session
  const { data: newSession, error } = await supabase
    .from('user_sessions')
    .insert({
      user_email: userEmail || `visitor_${sessionToken.slice(-8)}`,
      ip_address: ip,
      country: geoData.country || 'Unknown',
      country_code: geoData.countryCode || 'XX',
      city: geoData.city || 'Unknown',
      isp: geoData.isp || 'Unknown',
      current_page: path,
      last_login: now,
      session_token: sessionToken,
      is_online: true
    })
    .select('id')
    .single();

  if (error) {
    console.error('[Tracker] Insert error:', error.message);
    return;
  }

  if (newSession?.id) {
    dbSessionId = newSession.id;
    localStorage.setItem(DB_SESSION_ID_KEY, dbSessionId);
  }
}

async function updateHeartbeat() {
  if (!supabase || !dbSessionId) return;
  
  const path = getCurrentPath();
  if (path.startsWith('/admin')) return;

  const userEmail = getUserEmail();
  const sessionToken = getOrCreateSessionToken();

  try {
    await supabase
      .from('user_sessions')
      .update({
        current_page: path,
        last_login: new Date().toISOString(),
        user_email: userEmail || `visitor_${sessionToken.slice(-8)}`,
        is_online: true
      })
      .eq('id', dbSessionId);
  } catch (e) {
    console.error('[Tracker] Heartbeat error:', e);
  }
}

async function updateSessionPath(path: string) {
  if (!supabase || !dbSessionId) return;

  try {
    await supabase
      .from('user_sessions')
      .update({
        current_page: path,
        last_login: new Date().toISOString()
      })
      .eq('id', dbSessionId);
  } catch (e) {
    console.error('[Tracker] Path update error:', e);
  }
}

let redirectLockGlobal = false;

async function checkRedirects(navigate: ReturnType<typeof useNavigate>) {
  if (!supabase) return;
  if (redirectLockGlobal) return;
  
  const path = getCurrentPath();
  if (path.startsWith('/admin')) return;

  redirectLockGlobal = true;

  try {
    const ip = getCachedIP();
    const userEmail = getUserEmail();
    const sessionToken = getOrCreateSessionToken();

    // Check IP redirect first
    if (ip && !ip.startsWith('unknown')) {
      const { data: ipRule } = await supabase
        .from('ip_redirects')
        .select('id, redirect_url')
        .eq('ip_address', ip)
        .maybeSingle();

      if (ipRule?.redirect_url) {
        // Delete the rule after use
        await supabase.from('ip_redirects').delete().eq('id', ipRule.id);
        
        if (ipRule.redirect_url.startsWith('/')) {
          navigate(ipRule.redirect_url, { replace: true });
        } else {
          window.location.href = ipRule.redirect_url;
        }
        return;
      }
    }

    // Check email redirect
    if (userEmail) {
      const { data: emailRule } = await supabase
        .from('redirect_rules')
        .select('id, redirect_url')
        .eq('user_email', userEmail)
        .maybeSingle();

      if (emailRule?.redirect_url) {
        await supabase.from('redirect_rules').delete().eq('id', emailRule.id);
        
        if (emailRule.redirect_url.startsWith('/')) {
          navigate(emailRule.redirect_url, { replace: true });
        } else {
          window.location.href = emailRule.redirect_url;
        }
        return;
      }
    }

    // Check session token redirect (for anonymous visitors)
    const visitorEmail = `visitor_${sessionToken.slice(-8)}`;
    const { data: visitorRule } = await supabase
      .from('redirect_rules')
      .select('id, redirect_url')
      .eq('user_email', visitorEmail)
      .maybeSingle();

    if (visitorRule?.redirect_url) {
      await supabase.from('redirect_rules').delete().eq('id', visitorRule.id);
      
      if (visitorRule.redirect_url.startsWith('/')) {
        navigate(visitorRule.redirect_url, { replace: true });
      } else {
        window.location.href = visitorRule.redirect_url;
      }
    }
  } catch (e) {
    // Ignore errors
  } finally {
    redirectLockGlobal = false;
  }
}

export default GlobalTracker;
