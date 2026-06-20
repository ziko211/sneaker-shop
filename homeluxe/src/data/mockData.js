export const sparklineData = {
  properties: [
    { v: 30 }, { v: 35 }, { v: 28 }, { v: 40 }, { v: 38 }, { v: 45 }, { v: 42 },
  ],
  listings: [
    { v: 20 }, { v: 25 }, { v: 22 }, { v: 30 }, { v: 28 }, { v: 35 }, { v: 33 },
  ],
  leads: [
    { v: 50 }, { v: 60 }, { v: 55 }, { v: 70 }, { v: 65 }, { v: 80 }, { v: 75 },
  ],
  deals: [
    { v: 10 }, { v: 12 }, { v: 9 }, { v: 14 }, { v: 13 }, { v: 16 }, { v: 15 },
  ],
};

export const overviewChartData = [
  { date: 'May 1',  views: 18000, inquiries: 1200 },
  { date: 'May 6',  views: 22000, inquiries: 1500 },
  { date: 'May 11', views: 19000, inquiries: 1300 },
  { date: 'May 16', views: 25000, inquiries: 1800 },
  { date: 'May 21', views: 23000, inquiries: 1600 },
  { date: 'May 26', views: 27000, inquiries: 2000 },
  { date: 'May 31', views: 24690, inquiries: 2346 },
];

export const propertyStatusData = [
  { name: 'For Sale', value: 156, color: '#E53E3E' },
  { name: 'For Rent', value: 58,  color: '#1f2937' },
  { name: 'Sold',     value: 34,  color: '#d1d5db' },
];

export const leadsSourceData = [
  { name: 'Website',      value: 562, color: '#E53E3E' },
  { name: 'Referral',     value: 328, color: '#1f2937' },
  { name: 'Social Media', value: 264, color: '#6b7280' },
  { name: 'Others',       value: 170, color: '#d1d5db' },
];

export const recentProperties = [
  {
    id: 1,
    name: 'Modern Villa in Beverly Hills',
    price: '$2,450,000',
    status: 'For Sale',
    beds: 4,
    baths: 3,
    sqft: '2,850',
    img: 'https://images.unsplash.com/photo-1613490493576-7fde63acd811?w=120&h=80&fit=crop',
  },
  {
    id: 2,
    name: 'Downtown Apartment',
    price: '$850,000',
    status: 'For Sale',
    beds: 2,
    baths: 2,
    sqft: '1,350',
    img: 'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?w=120&h=80&fit=crop',
  },
  {
    id: 3,
    name: 'Sunset Beach House',
    price: '$1,950,000',
    status: 'For Sale',
    beds: 3,
    baths: 2,
    sqft: '1,980',
    img: 'https://images.unsplash.com/photo-1499793983690-e29da59ef1c2?w=120&h=80&fit=crop',
  },
  {
    id: 4,
    name: 'Luxury Penthouse',
    price: '$3,750,000',
    status: 'For Sale',
    beds: 4,
    baths: 4,
    sqft: '3,200',
    img: 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?w=120&h=80&fit=crop',
  },
];

export const recentInquiries = [
  {
    id: 1,
    name: 'David Miller',
    interest: 'Interested in Modern Villa',
    time: '2m ago',
    status: 'New',
    avatar: 'DM',
    avatarColor: '#3b82f6',
  },
  {
    id: 2,
    name: 'Sophia Brown',
    interest: 'Interested in Downtown Apartment',
    time: '15m ago',
    status: 'New',
    avatar: 'SB',
    avatarColor: '#8b5cf6',
  },
  {
    id: 3,
    name: 'James Wilson',
    interest: 'Interested in Sunset Beach House',
    time: '1h ago',
    status: 'Contacted',
    avatar: 'JW',
    avatarColor: '#10b981',
  },
  {
    id: 4,
    name: 'Emma Taylor',
    interest: 'Interested in Luxury Penthouse',
    time: '2h ago',
    status: 'Contacted',
    avatar: 'ET',
    avatarColor: '#f59e0b',
  },
];
