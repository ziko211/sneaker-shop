import { TrendingUp, ChevronDown } from 'lucide-react';
import {
  AreaChart, Area, XAxis, YAxis, CartesianGrid, Tooltip,
  Legend, ResponsiveContainer,
} from 'recharts';
import { overviewChartData } from '../data/mockData';

const stats = [
  { label: 'Total Views',     value: '24,690', change: '18.6%' },
  { label: 'Total Inquiries', value: '2,346',  change: '12.4%' },
  { label: 'New Leads',       value: '1,324',  change: '15.7%' },
  { label: 'Property Sold',   value: '32',     change: '14.3%' },
];

const formatY = (v) => {
  if (v >= 1000) return `${v / 1000}k`;
  return v;
};

export default function OverviewChart() {
  return (
    <div className="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 mb-5">
      {/* Header */}
      <div className="flex items-center justify-between mb-4">
        <div className="flex items-center gap-2">
          <span className="text-base font-bold text-gray-900">Overview</span>
        </div>
        <button className="flex items-center gap-1.5 text-xs text-gray-500 border border-gray-200 rounded-lg px-3 py-1.5 hover:bg-gray-50 transition-colors">
          This Month <ChevronDown size={13} />
        </button>
      </div>

      {/* Summary stats */}
      <div className="grid grid-cols-4 gap-4 mb-5">
        {stats.map((s) => (
          <div key={s.label}>
            <p className="text-xs text-gray-400">{s.label}</p>
            <p className="text-xl font-bold text-gray-900 mt-0.5">{s.value}</p>
            <div className="flex items-center gap-1 mt-0.5">
              <TrendingUp size={11} className="text-green-500" />
              <span className="text-xs font-semibold text-green-500">{s.change}</span>
            </div>
          </div>
        ))}
      </div>

      {/* Chart */}
      <div className="h-52">
        <ResponsiveContainer width="100%" height="100%">
          <AreaChart data={overviewChartData} margin={{ top: 5, right: 10, left: -10, bottom: 0 }}>
            <defs>
              <linearGradient id="viewsGrad" x1="0" y1="0" x2="0" y2="1">
                <stop offset="5%" stopColor="#E53E3E" stopOpacity={0.2} />
                <stop offset="95%" stopColor="#E53E3E" stopOpacity={0} />
              </linearGradient>
              <linearGradient id="inquiriesGrad" x1="0" y1="0" x2="0" y2="1">
                <stop offset="5%" stopColor="#1f2937" stopOpacity={0.15} />
                <stop offset="95%" stopColor="#1f2937" stopOpacity={0} />
              </linearGradient>
            </defs>
            <CartesianGrid strokeDasharray="3 3" stroke="#f3f4f6" vertical={false} />
            <XAxis dataKey="date" tick={{ fontSize: 11, fill: '#9ca3af' }} axisLine={false} tickLine={false} />
            <YAxis tickFormatter={formatY} tick={{ fontSize: 11, fill: '#9ca3af' }} axisLine={false} tickLine={false} />
            <Tooltip
              contentStyle={{ borderRadius: 10, border: 'none', boxShadow: '0 4px 20px rgba(0,0,0,0.1)', fontSize: 12 }}
              formatter={(val) => [val.toLocaleString(), '']}
            />
            <Legend
              iconType="circle"
              iconSize={8}
              wrapperStyle={{ fontSize: 12, color: '#6b7280' }}
            />
            <Area type="monotone" dataKey="views" name="Views" stroke="#E53E3E" strokeWidth={2} fill="url(#viewsGrad)" />
            <Area type="monotone" dataKey="inquiries" name="Inquiries" stroke="#1f2937" strokeWidth={2} fill="url(#inquiriesGrad)" />
          </AreaChart>
        </ResponsiveContainer>
      </div>
    </div>
  );
}
