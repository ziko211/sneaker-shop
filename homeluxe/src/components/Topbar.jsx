import { Search, Bell, ChevronDown } from 'lucide-react';

export default function Topbar() {
  return (
    <div className="flex items-center justify-between mb-6">
      <div>
        <h1 className="text-2xl font-bold text-gray-900">Dashboard</h1>
        <p className="text-sm text-gray-400 mt-0.5">
          Welcome back, John! Here&apos;s what&apos;s happening with your real estate business.
        </p>
      </div>

      <div className="flex items-center gap-3">
        {/* Search */}
        <div className="flex items-center gap-2 bg-white border border-gray-200 rounded-xl px-3 py-2 w-56 shadow-sm">
          <Search size={15} className="text-gray-400" />
          <input
            type="text"
            placeholder="Search properties, clients, leads..."
            className="text-xs text-gray-500 outline-none bg-transparent w-full placeholder-gray-400"
          />
        </div>

        {/* Bell */}
        <button className="relative bg-white border border-gray-200 rounded-xl p-2.5 shadow-sm hover:bg-gray-50 transition-colors">
          <Bell size={16} className="text-gray-500" />
          <span className="absolute -top-1 -right-1 w-4 h-4 bg-red-500 rounded-full text-[10px] text-white flex items-center justify-center font-semibold">
            3
          </span>
        </button>

        {/* Date */}
        <button className="flex items-center gap-2 bg-white border border-gray-200 rounded-xl px-3 py-2.5 shadow-sm hover:bg-gray-50 transition-colors">
          <span className="text-xs text-gray-600 font-medium">May 20, 2024</span>
          <ChevronDown size={13} className="text-gray-400" />
        </button>
      </div>
    </div>
  );
}
