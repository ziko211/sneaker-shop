import { recentInquiries } from '../data/mockData';

export default function RecentInquiries() {
  return (
    <div className="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
      <div className="flex items-center justify-between mb-4">
        <h3 className="text-sm font-bold text-gray-900">Recent Inquiries</h3>
        <button className="text-xs font-semibold text-red-500 hover:text-red-600 transition-colors">View All</button>
      </div>

      <div className="space-y-3">
        {recentInquiries.map((inq) => (
          <div key={inq.id} className="flex items-center gap-3">
            {/* Avatar */}
            <div
              className="w-8 h-8 rounded-full flex items-center justify-center text-white text-[11px] font-bold flex-shrink-0"
              style={{ background: inq.avatarColor }}
            >
              {inq.avatar}
            </div>

            {/* Info */}
            <div className="flex-1 min-w-0">
              <p className="text-xs font-semibold text-gray-800 truncate">{inq.name}</p>
              <p className="text-[11px] text-gray-400 truncate">{inq.interest}</p>
            </div>

            {/* Time + badge */}
            <div className="flex flex-col items-end gap-1 flex-shrink-0">
              <span className="text-[10px] text-gray-400">{inq.time}</span>
              <span
                className={`text-[10px] font-semibold rounded-md px-2 py-0.5 ${
                  inq.status === 'New'
                    ? 'bg-red-50 text-red-500'
                    : 'bg-gray-100 text-gray-500'
                }`}
              >
                {inq.status}
              </span>
            </div>
          </div>
        ))}
      </div>
    </div>
  );
}
