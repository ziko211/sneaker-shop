import {
  LayoutDashboard, Building2, Users, UserCheck, Handshake,
  CalendarDays, MessageSquare, BarChart2, Megaphone, Settings, ChevronDown,
} from 'lucide-react';

const navItems = [
  { icon: LayoutDashboard, label: 'Dashboard',    active: true },
  { icon: Building2,       label: 'Properties' },
  { icon: Users,           label: 'Leads' },
  { icon: UserCheck,       label: 'Clients' },
  { icon: Handshake,       label: 'Deals' },
  { icon: CalendarDays,    label: 'Appointments' },
  { icon: MessageSquare,   label: 'Messages' },
  { icon: BarChart2,       label: 'Reports' },
  { icon: Megaphone,       label: 'Marketing' },
  { icon: Settings,        label: 'Settings' },
];

export default function Sidebar() {
  return (
    <aside className="w-56 min-h-screen bg-white flex flex-col shadow-sm border-r border-gray-100 flex-shrink-0">
      {/* Logo */}
      <div className="flex items-center gap-2 px-5 py-5 border-b border-gray-100">
        <div className="w-8 h-8 bg-red-600 rounded-lg flex items-center justify-center">
          <Building2 size={18} className="text-white" />
        </div>
        <div>
          <div className="text-sm font-bold text-gray-900 leading-tight tracking-wide">HOMELUXE</div>
          <div className="text-[10px] text-gray-400 tracking-widest uppercase">Real Estate</div>
        </div>
      </div>

      {/* Nav */}
      <nav className="flex-1 px-3 py-4 space-y-0.5">
        {navItems.map(({ icon: Icon, label, active }) => (
          <button
            key={label}
            className={`w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors ${
              active
                ? 'bg-red-50 text-red-600'
                : 'text-gray-500 hover:bg-gray-50 hover:text-gray-800'
            }`}
          >
            <Icon size={18} />
            {label}
          </button>
        ))}
      </nav>

      {/* User */}
      <div className="px-4 py-4 border-t border-gray-100">
        <div className="flex items-center gap-3 cursor-pointer hover:bg-gray-50 rounded-xl px-2 py-2 transition-colors">
          <div className="w-9 h-9 rounded-full bg-gray-300 overflow-hidden flex-shrink-0">
            <img
              src="https://i.pravatar.cc/36?img=12"
              alt="John Smith"
              className="w-full h-full object-cover"
            />
          </div>
          <div className="flex-1 min-w-0">
            <div className="text-sm font-semibold text-gray-800 truncate">John Smith</div>
            <div className="text-xs text-gray-400">Admin</div>
          </div>
          <ChevronDown size={14} className="text-gray-400" />
        </div>
      </div>
    </aside>
  );
}
