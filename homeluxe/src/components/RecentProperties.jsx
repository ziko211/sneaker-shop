import { Bed, Bath, Maximize2 } from 'lucide-react';
import { recentProperties } from '../data/mockData';

export default function RecentProperties() {
  return (
    <div className="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 mb-4">
      <div className="flex items-center justify-between mb-4">
        <h3 className="text-sm font-bold text-gray-900">Recent Properties</h3>
        <button className="text-xs font-semibold text-red-500 hover:text-red-600 transition-colors">View All</button>
      </div>

      <div className="space-y-3">
        {recentProperties.map((p) => (
          <div key={p.id} className="flex gap-3 items-start">
            <img
              src={p.img}
              alt={p.name}
              className="w-16 h-12 rounded-xl object-cover flex-shrink-0"
            />
            <div className="flex-1 min-w-0">
              <div className="flex items-start justify-between gap-1">
                <p className="text-xs font-semibold text-gray-800 leading-tight line-clamp-1">{p.name}</p>
                <span className="flex-shrink-0 text-[10px] font-semibold bg-green-50 text-green-600 rounded-md px-1.5 py-0.5">
                  {p.status}
                </span>
              </div>
              <p className="text-sm font-bold text-gray-900 mt-0.5">{p.price}</p>
              <div className="flex items-center gap-3 mt-1 text-gray-400">
                <span className="flex items-center gap-1 text-[11px]">
                  <Bed size={11} /> {p.beds}
                </span>
                <span className="flex items-center gap-1 text-[11px]">
                  <Bath size={11} /> {p.baths}
                </span>
                <span className="flex items-center gap-1 text-[11px]">
                  <Maximize2 size={11} /> {p.sqft} sqft
                </span>
              </div>
            </div>
          </div>
        ))}
      </div>
    </div>
  );
}
