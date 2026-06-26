import { useState } from 'react';
import { useNavigate, Link } from 'react-router';
import { useAuth } from '@/hooks/useAuth';
import { Shield } from 'lucide-react';

export default function AdminLogin() {
  const [password, setPassword] = useState('');
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(false);
  const { adminSignIn } = useAuth();
  const navigate = useNavigate();

  async function handleSubmit(e: React.FormEvent) {
    e.preventDefault();
    setError('');
    setLoading(true);

    const result = await adminSignIn(password);

    if (result.error) {
      setError(result.error);
      setLoading(false);
      return;
    }

    navigate('/admin/dashboard');
  }

  return (
    <div data-ev-id="ev_a23c146ef6" className="min-h-screen bg-[var(--color-admin-bg)] flex items-center justify-center p-4">
      <div data-ev-id="ev_d45e345633" className="w-full max-w-md bg-[var(--color-admin-card)] rounded-[var(--radius-xl)] border border-[var(--color-admin-border)] p-8">
        {/* Logo */}
        <div data-ev-id="ev_7ee0f7381d" className="flex justify-center mb-6">
          <div data-ev-id="ev_b75f9951eb" className="w-16 h-16 bg-[var(--color-admin-accent)] rounded-[var(--radius-lg)] flex items-center justify-center">
            <Shield className="w-8 h-8 text-white" />
          </div>
        </div>

        {/* Header */}
        <h1 data-ev-id="ev_175f1989b7" className="text-2xl font-semibold text-center text-[var(--color-admin-text)] mb-2">
          Admin Login
        </h1>
        <p data-ev-id="ev_82210cbac2" className="text-[var(--color-admin-muted)] text-center mb-8">
          Enter admin password to access dashboard
        </p>

        {/* Error Message */}
        {error &&
        <div data-ev-id="ev_68245e56c6" className="bg-red-900/30 border border-red-500/50 text-red-400 px-4 py-3 rounded-[var(--radius-md)] mb-6">
            {error}
          </div>
        }

        {/* Form */}
        <form data-ev-id="ev_3678928a96" onSubmit={handleSubmit} className="flex flex-col gap-4">
          <div data-ev-id="ev_510ac86b5d">
            <label data-ev-id="ev_7ffef570be" className="block text-sm font-medium text-[var(--color-admin-text)] mb-2">
              Admin Password
            </label>
            <input data-ev-id="ev_ec47679cb0"
            type="password"
            value={password}
            onChange={(e) => setPassword(e.target.value)}
            required
            className="w-full px-4 py-3 border border-[var(--color-admin-border)] rounded-[var(--radius-md)] bg-[var(--color-admin-bg)] text-[var(--color-admin-text)] focus:outline-none focus:ring-2 focus:ring-[var(--color-admin-accent)] focus:border-transparent"
            placeholder="Enter password" />

          </div>

          <button data-ev-id="ev_9b7dd44a1b"
          type="submit"
          disabled={loading}
          className="w-full bg-[var(--color-admin-accent)] hover:opacity-90 text-white font-medium py-3 px-4 rounded-[var(--radius-md)] transition-opacity disabled:opacity-50 disabled:cursor-not-allowed mt-2">

            {loading ? 'Signing in...' : 'Access Dashboard'}
          </button>
        </form>

        {/* Back to user login */}
        <p data-ev-id="ev_efad8482ba" className="text-center text-[var(--color-admin-muted)] mt-6 text-sm">
          <Link to="/" className="hover:text-[var(--color-admin-accent)]">
            ← Back to User Login
          </Link>
        </p>
      </div>
    </div>);

}