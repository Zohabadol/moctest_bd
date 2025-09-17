import Layout from "./dashboardLayout";
import Footer from "./footer";
import Navbar from "./navbar";

export const LayoutPageWrapper = ({ children, router }) => {
  const isDashboardRoute = router.pathname.startsWith("/dashboard");
  return (
    <div>
      <Navbar />
      <main>{isDashboardRoute ? <Layout>{children}</Layout> : children}</main>
      <Footer />
    </div>
  );
};
