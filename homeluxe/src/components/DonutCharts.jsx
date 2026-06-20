import { PieChart, Pie, Cell, ResponsiveContainer, Tooltip } from 'recharts';
import { propertyStatusData, leadsSourceData } from '../data/mockData';

function DonutCard({ title, total, data }) {
  return (
    <div className="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex-1">
      <h3 className="text-sm font-bold text-gray-900 mb-4">{title}</h3>
      <div className="flex items-center gap-4">
        {/* Donut */}
        <div className="relative w-32 h-32 flex-shrink-0">
          <ResponsiveContainer width="100%" height="100%">
            <PieChart>
              <Pie
                data={data}
                cx="50%"
                cy="50%"
                innerRadius={38}
                outerRadius={55}
                paddingAngle={2}
                dataKey="value"
                startAngle={90}
                endAngle={-270}
              >
                {data.map((entry) => (
                  <Cell key={entry.name} fill={entry.color} />
                ))}
              </Pie>
              <Tooltip
                contentStyle={{ borderRadius: 8, border: 'none', boxShadow: '0 4px 12px rgba(0,0,0,0.1)', fontSize: 12 }}
                formatter={(val, name) => [val, name]}
              />
            </PieChart>
          </ResponsiveContainer>
          <div className="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
            <span className="text-lg font-bold text-gray-900">{total}</span>
            <span className="text-[10px] text-gray-400">Total</span>
          </div>
        </div>

        {/* Legend */}
        <div className="space-y-2 flex-1">
          {data.map((item) => {
            const pct = ((item.value / total) * 100).toFixed(1);
            return (
              <div key={item.name} className="flex items-center justify-between gap-2">
                <div className="flex items-center gap-2 min-w-0">
                  <div className="w-2 h-2 rounded-full flex-shrink-0" style={{ background: item.color }} />
                  <span className="text-xs text-gray-500 truncate">{item.name}</span>
                </div>
                <span className="text-xs font-semibold text-gray-700 flex-shrink-0">{pct}%</span>
              </div>
            );
          })}
        </div>
      </div>
    </div>
  );
}

export default function DonutCharts() {
  return (
    <div className="flex gap-4">
      <DonutCard title="Property Status" total={248} data={propertyStatusData} />
      <DonutCard title="Leads Source"    total={1324} data={leadsSourceData} />
    </div>
  );
}
