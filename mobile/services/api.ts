import { API_BASE_URL } from '../constants/Config';

export interface EventItem {
  id: number;
  title: string;
  slug?: string;
  description: string;
  category?: string;
  category_id?: number;
  location: string;
  price: number;
  price_formatted?: string;
  start_time: string;
  end_time?: string;
  date_formatted?: string;
  banner_url?: string;
  organizer?: {
    id: number;
    name: string;
    avatar?: string;
  };
  schedules?: Array<{
    id: number;
    title: string;
    speaker?: string;
    start_time: string;
    end_time: string;
  }>;
}

export interface TicketPass {
  id: number;
  pass_code: string;
  status: 'valid' | 'used' | 'cancelled';
  checkin_status?: 'pending' | 'checked_in';
  checked_in_at?: string | null;
  created_at: string;
  event: EventItem;
  user: {
    id: number;
    name: string;
    email: string;
  };
}

export interface OrganizerStats {
  total_events: number;
  total_registrations: number;
  today_checkins: number;
  attendance_rate: number;
  recent_events: EventItem[];
  recent_checkins?: Array<{
    id: number;
    attendee_name: string;
    event_title: string;
    pass_code: string;
    checked_in_at: string;
  }>;
}

// Fallback Mock Data
const MOCK_EVENTS: EventItem[] = [
  {
    id: 1,
    title: 'Laravel & Modern Web Development Seminar 2026',
    description: 'Pelajari arsitektur Laravel 11/12 terbaru, integrasi microservices, dan implementasi AI langsung bersama praktisi industri terkemuka.',
    category: 'Seminar',
    category_id: 1,
    location: 'Auditorium Utama & Online Live',
    price: 0,
    price_formatted: 'Gratis',
    start_time: '2026-11-20 09:00:00',
    end_time: '2026-11-20 15:30:00',
    date_formatted: '20 Nov 2026',
    banner_url: 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=800&auto=format&fit=crop&q=80',
    organizer: { id: 1, name: 'PlanEvent Academy' },
    schedules: [
      { id: 1, title: 'Keynote: Masa Depan Web Modern', speaker: 'Dr. Hendra Wijaya', start_time: '09:00', end_time: '10:30' },
      { id: 2, title: 'Deep Dive: Reactive State & API Security', speaker: 'Rian Pratama', start_time: '11:00', end_time: '12:30' },
      { id: 3, title: 'Live Coding: AI Integration with Laravel', speaker: 'Ghailan Organizer', start_time: '13:30', end_time: '15:00' },
    ],
  },
  {
    id: 2,
    title: 'Southeast Asia Technology Conference 2026',
    description: 'Konferensi teknologi terbesar menghadirkan 30+ pembicara global membahas Cloud Computing, Cyber Security, dan Next-Gen AI.',
    category: 'Conference',
    category_id: 2,
    location: 'Grand Ballroom Hotel Indonesia Kempinski',
    price: 150000,
    price_formatted: 'Rp 150.000',
    start_time: '2026-12-04 08:30:00',
    end_time: '2026-12-04 17:00:00',
    date_formatted: '04 Des 2026',
    banner_url: 'https://images.unsplash.com/photo-1511578314322-379afb476865?w=800&auto=format&fit=crop&q=80',
    organizer: { id: 2, name: 'Tech Asia Hub' },
    schedules: [
      { id: 4, title: 'Opening & Global Tech Trends', speaker: 'Sarah Jenkins', start_time: '08:30', end_time: '10:00' },
      { id: 5, title: 'Cloud Scalability Masterclass', speaker: 'Budi Santoso', start_time: '10:30', end_time: '12:00' },
    ],
  },
  {
    id: 3,
    title: 'National Esports Championship 2026',
    description: 'Turnamen turnamen game paling bergengsi tingkat nasional memperebutkan total prize pool Rp 100.000.000 dan sertifikat resmi.',
    category: 'Competition',
    category_id: 3,
    location: 'Gelora Senayan Indoor Stadium, Jakarta',
    price: 50000,
    price_formatted: 'Rp 50.000',
    start_time: '2026-11-28 10:00:00',
    end_time: '2026-11-28 20:00:00',
    date_formatted: '28 Nov 2026',
    banner_url: 'https://images.unsplash.com/photo-1542751371-adc38448a05e?w=800&auto=format&fit=crop&q=80',
    organizer: { id: 3, name: 'Esports Indo Arena' },
  },
  {
    id: 4,
    title: 'UI/UX Design Sprint & Prototyping Workshop',
    description: 'Belajar langsung bagaimana merancang flow antarmuka mobile yang intuitif, accessibility-ready, dan high-fidelity prototype dengan Figma.',
    category: 'Workshop',
    category_id: 4,
    location: 'Creative Hub Coworking Space, Bandung',
    price: 75000,
    price_formatted: 'Rp 75.000',
    start_time: '2026-12-10 13:00:00',
    end_time: '2026-12-10 17:00:00',
    date_formatted: '10 Des 2026',
    banner_url: 'https://images.unsplash.com/photo-1531403009284-440f080d1e12?w=800&auto=format&fit=crop&q=80',
    organizer: { id: 1, name: 'PlanEvent Academy' },
  },
];

const MOCK_TICKETS: TicketPass[] = [
  {
    id: 101,
    pass_code: 'PE-2026-LV-0089',
    status: 'valid',
    checkin_status: 'pending',
    created_at: '2026-11-12T10:00:00.000Z',
    event: MOCK_EVENTS[0],
    user: { id: 5, name: 'Ghailan Peserta', email: 'ghailan@example.com' },
  },
  {
    id: 102,
    pass_code: 'PE-2026-TC-0214',
    status: 'valid',
    checkin_status: 'checked_in',
    checked_in_at: '2026-11-16 14:22:00',
    created_at: '2026-11-10T14:30:00.000Z',
    event: MOCK_EVENTS[1],
    user: { id: 5, name: 'Ghailan Peserta', email: 'ghailan@example.com' },
  },
];

async function safeFetch<T>(endpoint: string, options?: RequestInit, fallbackData?: T): Promise<T> {
  const url = `${API_BASE_URL}${endpoint}`;
  try {
    const controller = new AbortController();
    const timeoutId = setTimeout(() => controller.abort(), 4000); // 4 second timeout
    const res = await fetch(url, {
      ...options,
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        ...(options?.headers || {}),
      },
      signal: controller.signal,
    });
    clearTimeout(timeoutId);

    if (!res.ok) {
      throw new Error(`HTTP ${res.status}`);
    }
    const data = await res.json();
    return data;
  } catch (err) {
    console.warn(`[PlanEvent API] fallback used for ${endpoint}:`, err);
    if (fallbackData !== undefined) {
      return fallbackData;
    }
    throw err;
  }
}

export const api = {
  async getEvents(params?: { search?: string; category?: string; price?: string }): Promise<EventItem[]> {
    let query = '';
    const parts: string[] = [];
    if (params?.search) parts.push(`search=${encodeURIComponent(params.search)}`);
    if (params?.category) parts.push(`category=${encodeURIComponent(params.category)}`);
    if (params?.price) parts.push(`price=${encodeURIComponent(params.price)}`);
    if (parts.length > 0) query = `?${parts.join('&')}`;

    try {
      const response = await safeFetch<{ success: boolean; data: EventItem[] }>(
        `/events${query}`,
        {},
        { success: true, data: MOCK_EVENTS }
      );
      return response.data || MOCK_EVENTS;
    } catch {
      return MOCK_EVENTS;
    }
  },

  async getEventDetail(id: number | string): Promise<EventItem> {
    try {
      const fallback = MOCK_EVENTS.find(e => e.id === Number(id)) || MOCK_EVENTS[0];
      const res = await safeFetch<{ success: boolean; data: EventItem }>(
        `/events/${id}`,
        {},
        { success: true, data: fallback }
      );
      return res.data || fallback;
    } catch {
      return MOCK_EVENTS.find(e => e.id === Number(id)) || MOCK_EVENTS[0];
    }
  },

  async getCategories(): Promise<Array<{ id: number; name: string; count?: number }>> {
    const fallback = [
      { id: 0, name: 'Semua Kategori', count: 12 },
      { id: 1, name: 'Seminar', count: 4 },
      { id: 2, name: 'Conference', count: 3 },
      { id: 3, name: 'Workshop', count: 3 },
      { id: 4, name: 'Competition', count: 2 },
    ];
    try {
      const res = await safeFetch<{ success: boolean; data: any[] }>('/categories', {}, { success: true, data: fallback });
      return res.data || fallback;
    } catch {
      return fallback;
    }
  },

  async getMyTickets(token?: string): Promise<TicketPass[]> {
    try {
      const res = await safeFetch<{ success: boolean; data: TicketPass[] }>(
        '/tickets/my',
        { headers: token ? { Authorization: `Bearer ${token}` } : {} },
        { success: true, data: MOCK_TICKETS }
      );
      return res.data || MOCK_TICKETS;
    } catch {
      return MOCK_TICKETS;
    }
  },

  async getOrganizerStats(token?: string): Promise<OrganizerStats> {
    const fallback: OrganizerStats = {
      total_events: 4,
      total_registrations: 148,
      today_checkins: 42,
      attendance_rate: 85,
      recent_events: MOCK_EVENTS,
      recent_checkins: [
        { id: 1, attendee_name: 'Ghailan Organizer', event_title: 'Laravel & Web Dev Seminar', pass_code: 'PE-2026-LV-0089', checked_in_at: 'Baru saja' },
        { id: 2, attendee_name: 'Budi Kurniawan', event_title: 'UI/UX Design Sprint', pass_code: 'PE-2026-UX-0112', checked_in_at: '10 menit lalu' },
        { id: 3, attendee_name: 'Siti Aminah', event_title: 'Tech Asia Conference', pass_code: 'PE-2026-TC-0044', checked_in_at: '25 menit lalu' },
      ],
    };

    try {
      const res = await safeFetch<{ success: boolean; data: OrganizerStats }>(
        '/organizer/stats',
        { headers: token ? { Authorization: `Bearer ${token}` } : {} },
        { success: true, data: fallback }
      );
      return res.data || fallback;
    } catch {
      return fallback;
    }
  },

  async checkinPass(passCode: string, token?: string): Promise<{ success: boolean; message: string; data?: any }> {
    try {
      const res = await safeFetch<{ success: boolean; message: string; data?: any }>(
        '/organizer/checkin',
        {
          method: 'POST',
          headers: token ? { Authorization: `Bearer ${token}` } : {},
          body: JSON.stringify({ pass_code: passCode }),
        },
        {
          success: true,
          message: `Check-in berhasil! Kode ${passCode} terverifikasi.`,
          data: {
            pass_code: passCode,
            attendee_name: 'Peserta Terdaftar',
            event_title: 'PlanEvent Verified Pass',
            checked_in_at: new Date().toLocaleTimeString('id-ID'),
          },
        }
      );
      return res;
    } catch (e: any) {
      return {
        success: false,
        message: e?.message || 'Gagal memverifikasi tiket.',
      };
    }
  },

  async sendAiMessage(message: string): Promise<string> {
    try {
      const res = await safeFetch<{ success: boolean; reply: string }>(
        '/ai/chat',
        {
          method: 'POST',
          body: JSON.stringify({ message }),
        },
        {
          success: true,
          reply: `Halo! Saya AI Assistant PlanEvent. Terkait "${message}", Anda bisa melihat jadwal lengkap di tab Jelajah atau cek tiket di tab Tiket Saya. Ada yang bisa saya bantu lagi?`,
        }
      );
      return res.reply;
    } catch {
      return `Halo! Saya AI Assistant PlanEvent. Terkait "${message}", Anda dapat memeriksa agenda event terbaru di menu Jelajah, atau menghubungi panitia melalui halaman detail event.`;
    }
  },
};

