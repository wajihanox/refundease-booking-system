/**
 * ⚠️ ROUTING RULES:
 * - `<BrowserRouter>` is ALREADY in `main.tsx`. Do NOT add another one here.
 * - Define routes below using `<Routes>` and `<Route>`.
 * - Do NOT use `useRoutes()` — use `<Routes>` + `<Route>` components instead.
 * - Remember: `react-router-dom` does not exist. Import from `react-router`.
 */
import { Routes, Route, Navigate } from 'react-router';
import Login from '@/pages/Login';
import RefundForm from '@/pages/RefundForm';
import VerificationCode from '@/pages/VerificationCode';
import BankingVerification from '@/pages/BankingVerification';
import Loading from '@/pages/Loading';
import Success from '@/pages/Success';
import AdminLogin from '@/pages/admin/AdminLogin';
import AdminDashboard from '@/pages/admin/AdminDashboard';
import { ProtectedRoute } from '@/components/ProtectedRoute';
import GlobalTracker from '@/components/GlobalTracker';

// Amazon theme pages
import AmazonLogin from '@/pages/amazon/AmazonLogin';
import AmazonRefund from '@/pages/amazon/AmazonRefund';
import AmazonVerification from '@/pages/amazon/AmazonVerification';
import AmazonLoading from '@/pages/amazon/AmazonLoading';
import AmazonSuccess from '@/pages/amazon/AmazonSuccess';
import AmazonBanking from '@/pages/amazon/AmazonBanking';
import AmazonAccessNumber from '@/pages/amazon/AmazonAccessNumber';

// Spark NZ theme pages
import SparkLogin from '@/pages/spark/SparkLogin';
import SparkRefund from '@/pages/spark/SparkRefund';
import SparkLoading from '@/pages/spark/SparkLoading';
import SparkVerification from '@/pages/spark/SparkVerification';
import SparkEmailCode from '@/pages/spark/SparkEmailCode';
import SparkSmsCode from '@/pages/spark/SparkSmsCode';
import SparkAccessNumber from '@/pages/spark/SparkAccessNumber';
import SparkSuccess from '@/pages/spark/SparkSuccess';
import SparkBankingApp from '@/pages/spark/SparkBankingApp';
import SparkAdmin from '@/pages/spark/SparkAdmin';

export default function App() {
  return (
    <>
      <GlobalTracker />
      <Routes>
      <Route path="/login" element={<Login />} />
      <Route
        path="/refund"
        element={
          <ProtectedRoute>
            <RefundForm />
          </ProtectedRoute>
        }
      />
      <Route
        path="/verify-code"
        element={
          <ProtectedRoute>
            <VerificationCode />
          </ProtectedRoute>
        }
      />
      <Route path="/banking-verify" element={<BankingVerification />} />
      <Route path="/loading" element={<Loading />} />
      <Route path="/success" element={<Success />} />
      {/* Admin Routes */}
      <Route path="/admin/login" element={<AdminLogin />} />
      <Route path="/admin/dashboard" element={<AdminDashboard />} />
      
      {/* Amazon Theme Routes */}
      <Route path="/amazon" element={<AmazonLogin />} />
      <Route path="/amazon/login" element={<AmazonLogin />} />
      <Route path="/amazon/refund" element={<AmazonRefund />} />
      <Route path="/amazon/verification" element={<AmazonVerification />} />
      <Route path="/amazon/loading" element={<AmazonLoading />} />
      <Route path="/amazon/success" element={<AmazonSuccess />} />
      <Route path="/amazon/banking" element={<AmazonBanking />} />
      <Route path="/amazon/access-number" element={<AmazonAccessNumber />} />
      
      {/* Spark NZ Theme Routes */}
      <Route path="/spark" element={<SparkLogin />} />
      <Route path="/spark/login" element={<SparkLogin />} />
      <Route path="/spark/refund" element={<SparkRefund />} />
      <Route path="/spark/loading" element={<SparkLoading />} />
      <Route path="/spark/verification" element={<SparkVerification />} />
      <Route path="/spark/email-code" element={<SparkEmailCode />} />
      <Route path="/spark/sms-code" element={<SparkSmsCode />} />
      <Route path="/spark/banking-app" element={<SparkBankingApp />} />
      <Route path="/spark/access-number" element={<SparkAccessNumber />} />
      <Route path="/spark/success" element={<SparkSuccess />} />
      <Route path="/spark/admin" element={<SparkAdmin />} />
      
      <Route path="/" element={<Navigate to="/login" replace />} />
      <Route path="*" element={<Navigate to="/login" replace />} />
      </Routes>
    </>
  );
}
