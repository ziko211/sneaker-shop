import './index.css';
import Sidebar from './components/Sidebar';
import Topbar from './components/Topbar';
import KpiCards from './components/KpiCard';
import OverviewChart from './components/OverviewChart';
import DonutCharts from './components/DonutCharts';
import RecentProperties from './components/RecentProperties';
import RecentInquiries from './components/RecentInquiries';

export default function App() {
  return (
    <div className="flex min-h-screen bg-gray-100">
      <Sidebar />

      {/* Main content */}
      <div className="flex-1 flex flex-col min-w-0">
        <div className="flex-1 p-6 overflow-auto">
          <Topbar />
          <KpiCards />

          {/* Two-column layout */}
          <div className="flex gap-5">
            {/* Left column */}
            <div className="flex-1 min-w-0">
              <OverviewChart />
              <DonutCharts />
            </div>

            {/* Right column */}
            <div className="w-72 flex-shrink-0">
              <RecentProperties />
              <RecentInquiries />
            </div>
          </div>

          {/* Footer */}
          <p className="text-center text-xs text-gray-400 mt-6 pb-2">
            © 2024 Homeluxe Real Estate. All rights reserved.
          </p>
        </div>
      </div>
    </div>
  );
}
