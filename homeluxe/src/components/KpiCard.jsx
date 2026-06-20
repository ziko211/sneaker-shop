import { TrendingUp } from 'lucide-react';
import { LineChart, Line, ResponsiveContainer } from 'recharts';
import { sparklineData } from '../data/mockData';

const cards = [
  {
    label: 'Total Properties',
    value: '248',
    change: '+12%',
    dataKey: 'properties',
    color: '#E53E3E',
    bg: 'bg-red-50',
    iconColor: 'text-red-500',
  },
  {
    label: 'Active Listings',
    value: '156',
    change: '+8%',
    dataKey: 'listings',
    color: '#10b981',
    bg: 'bg-green-50',
    iconColor: 'text-green-500',
  },
  {
    label: 'Total Leads',
    value: '1,324',
    change: '+16%',
    dataKey: 'leads',
    color: '#3b82f6',
    bg: 'bg-blue-50',
    iconColor: 'text-blue-500',
  },
  {
    label: 'Closed Deals',
    value: '32',
    change: '+14%',
    dataKey: 'deals',
    color: '#f59e0b',
    bg: 'bg-yellow-50',
    iconColor: 'text-yellow-500',
  },
];

export default function KpiCards() {
  return (
    <div className="grid grid-cols-4 gap-4 mb-5">
      {cards.map((card) => (
        <div key={card.label} className="bg-white rounded-2xl p-4 shadow-sm border border-gray-100">
          <div className="flex items-start justify-between mb-2">
            <div>
              <p className="text-xs text-gray-400 font-medium">{card.label}</p>
              <p className="text-2xl font-bold text-gray-900 mt-1">{card.value}</p>
              <div className="flex items-center gap-1 mt-1">
                <TrendingUp size={12} className="text-green-500" />
                <span className="text-xs font-semibold text-green-500">{card.change}</span>
                <span className="text-xs text-gray-400">vs last month</span>
              </div>
            </div>
            <div className={`w-9 h-9 ${card.bg} rounded-xl flex items-center justify-center`}>
              <TrendingUp size={18} className={card.iconColor} />
            </div>
          </div>

          <div className="h-10 mt-2">
            <ResponsiveContainer width="100%" height="100%">
              <LineChart data={sparklineData[card.dataKey]}>
                <Line
                  type="monotone"
                  dataKey="v"
                  stroke={card.color}
                  strokeWidth={2}
                  dot={false}
                />
              </LineChart>
            </ResponsiveContainer>
          </div>
        </div>
      ))}
    </div>
  );
}
