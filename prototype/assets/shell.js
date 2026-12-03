/* Shell navigasi, komponen bersama, dan utilitas prototipe. */
(function () {
  const LAB = (window.LAB = window.LAB || {});

  const iconPaths = {
    'layout-dashboard': '<rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/>',
    ticket: '<path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/>',
    plus: '<path d="M12 5v14"/><path d="M5 12h14"/>',
    monitor: '<rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8"/><path d="M12 17v4"/>',
    users: '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
    timer: '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
    menu: '<path d="M4 6h16"/><path d="M4 12h16"/><path d="M4 18h16"/>',
    bell: '<path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>',
    search: '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
    'chevron-down': '<path d="m6 9 6 6 6-6"/>',
    'chevron-right': '<path d="m9 18 6-6-6-6"/>',
    'arrow-right': '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
    'arrow-left': '<path d="M19 12H5"/><path d="m12 19-7-7 7-7"/>',
    'log-out': '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/>',
    wrench: '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76Z"/>',
    lock: '<rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
    unlock: '<rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 9.9-1"/>',
    'alert-triangle': '<path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/>',
    'check-circle': '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m22 4-10 10.01-3-3"/>',
    'x-circle': '<circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/>',
    filter: '<path d="M22 3H2l8 9.46V19l4 2v-8.54L22 3Z"/>',
    edit: '<path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.12 2.12 0 0 1 3 3L12 15l-4 1 1-4Z"/>',
    eye: '<path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>',
    'eye-off': '<path d="m3 3 18 18"/><path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A10.9 10.9 0 0 1 12 5c7 0 10 7 10 7a18.4 18.4 0 0 1-3.1 4.2"/><path d="M6.6 6.6A18.2 18.2 0 0 0 2 12s3 7 10 7a10.9 10.9 0 0 0 5.4-1.4"/>',
    cpu: '<rect x="5" y="5" width="14" height="14" rx="2"/><rect x="9" y="9" width="6" height="6" rx="1"/><path d="M9 2v3"/><path d="M15 2v3"/><path d="M9 19v3"/><path d="M15 19v3"/><path d="M2 9h3"/><path d="M2 15h3"/><path d="M19 9h3"/><path d="M19 15h3"/>',
    shield: '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/>',
    calendar: '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4"/><path d="M8 2v4"/><path d="M3 10h18"/>',
    'message-square': '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2Z"/>',
    history: '<path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/><path d="M12 7v5l4 2"/>',
    paperclip: '<path d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48"/>',
    refresh: '<path d="M3 12a9 9 0 0 1 15-6.7L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-15 6.7L3 16"/><path d="M3 21v-5h5"/>',
    flask: '<path d="M9 3h6"/><path d="M10 3v6.5L5.5 17a2.5 2.5 0 0 0 2.2 3.5h8.6a2.5 2.5 0 0 0 2.2-3.5L14 9.5V3"/><path d="M8 15h8"/>',
    sliders: '<path d="M4 21v-7"/><path d="M4 10V3"/><path d="M12 21v-9"/><path d="M12 8V3"/><path d="M20 21v-5"/><path d="M20 12V3"/><path d="M1 14h6"/><path d="M9 8h6"/><path d="M17 16h6"/>',
    'user-plus': '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6"/><path d="M22 11h-6"/>',
    x: '<path d="M18 6 6 18"/><path d="m6 6 12 12"/>',
    check: '<path d="M20 6 9 17l-5-5"/>',
    info: '<circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/>',
    'external-link': '<path d="M15 3h6v6"/><path d="M10 14 21 3"/><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>',
    home: '<path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z"/><path d="M9 22V12h6v10"/>',
    clock: '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
    tag: '<path d="M12 2H2v10l9.3 9.3a2.4 2.4 0 0 0 3.4 0l6.6-6.6a2.4 2.4 0 0 0 0-3.4L12 2Z"/><circle cx="7" cy="7" r="1.5"/>',
    building: '<path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/><path d="M9 9h.01"/><path d="M9 13h.01"/><path d="M9 17h.01"/>',
    'panel-left': '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 3v18"/>',
    key: '<circle cx="7.5" cy="15.5" r="5.5"/><path d="m21 2-9.6 9.6"/><path d="m15.5 7.5 3 3L22 7l-3-3"/>',
    'more-horizontal': '<circle cx="5" cy="12" r="1"/><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/>',
    download: '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/>',
    sparkles: '<path d="m12 3-1.9 5.8L4 10.7l6.1 1.9L12 18.5l1.9-5.9L20 10.7l-6.1-1.9Z"/><path d="M5 3v4"/><path d="M19 17v4"/><path d="M3 5h4"/><path d="M17 19h4"/>',
    'circle-dot': '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="2"/>',
    'user-check': '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="m16 11 2 2 4-4"/>'
  };

  LAB.icon = (name) =>
    `<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="shrink-0">${iconPaths[name] || iconPaths.info}</svg>`;

  LAB.hydrateIcons = (root = document) => {
    root.querySelectorAll('[data-icon]').forEach((el) => {
      const name = el.getAttribute('data-icon');
      if (name && el.dataset.iconReady !== 'true') {
        el.innerHTML = LAB.icon(name);
        el.dataset.iconReady = 'true';
      }
    });
  };

  const escapeHtml = (value = '') =>
    String(value).replace(/[&<>"']/g, (char) => ({
      '&': '&amp;',
      '<': '&lt;',
      '>': '&gt;',
      '"': '&quot;',
      "'": '&#39;'
    }[char]));
  LAB.escape = escapeHtml;

  const TODAY = new Date('2026-12-03T14:00:00+07:00');
  LAB.TODAY = TODAY;
  const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
  const pad = (n) => String(n).padStart(2, '0');

  LAB.fmtDate = (iso) => {
    if (!iso) return '—';
    const d = new Date(iso);
    return `${d.getDate()} ${MONTHS[d.getMonth()]} ${d.getFullYear()}`;
  };
  LAB.fmtDateTime = (iso) => {
    if (!iso) return '—';
    const d = new Date(iso);
    return `${d.getDate()} ${MONTHS[d.getMonth()]} ${d.getFullYear()} · ${pad(d.getHours())}.${pad(d.getMinutes())}`;
  };
  LAB.fmtTime = (iso) => {
    if (!iso) return '—';
    const d = new Date(iso);
    return `${pad(d.getHours())}.${pad(d.getMinutes())}`;
  };
  LAB.fmtRelative = (iso) => {
    if (!iso) return '—';
    const diff = (TODAY - new Date(iso)) / 86400000;
    if (diff < 0) return LAB.fmtDate(iso);
    if (diff < 0.05) return 'Baru saja';
    if (diff < 1) return 'Hari ini';
    if (diff < 2) return 'Kemarin';
    if (diff < 7) return `${Math.floor(diff)} hari lalu`;
    return LAB.fmtDate(iso);
  };

  const statusMeta = {
    open: {
      label: 'Terbuka',
      badge: 'bg-navy-50 text-navy-700 ring-navy-200',
      dot: 'bg-navy-600',
      rail: '#1E3A8A',
      soft: 'bg-navy-50 text-navy-700'
    },
    in_progress: {
      label: 'Dikerjakan',
      badge: 'bg-orange-50 text-[#C2410C] ring-orange-200',
      dot: 'bg-[#EA580C]',
      rail: '#EA580C',
      soft: 'bg-orange-50 text-[#C2410C]'
    },
    waiting_sparepart: {
      label: 'Menunggu Suku Cadang',
      badge: 'bg-amber-50 text-amber-800 ring-amber-200',
      dot: 'bg-amber-600',
      rail: '#D97706',
      soft: 'bg-amber-50 text-amber-800'
    },
    resolved: {
      label: 'Menunggu Konfirmasi',
      badge: 'bg-emerald-50 text-emerald-700 ring-emerald-200',
      dot: 'bg-emerald-600',
      rail: '#16A34A',
      soft: 'bg-emerald-50 text-emerald-700'
    },
    closed: {
      label: 'Selesai',
      badge: 'bg-green-100 text-green-800 ring-green-200',
      dot: 'bg-green-600',
      rail: '#16A34A',
      soft: 'bg-green-100 text-green-800'
    },
    cancelled: {
      label: 'Dibatalkan',
      badge: 'bg-slate-100 text-slate-500 ring-slate-200',
      dot: 'bg-slate-400',
      rail: '#94A3B8',
      soft: 'bg-slate-100 text-slate-500'
    }
  };

  const priorityMeta = {
    kritis: { label: 'Kritis', badge: 'bg-[#DC2626] text-white ring-red-700/30', dot: 'bg-white', bar: 'bg-[#DC2626]' },
    tinggi: { label: 'Tinggi', badge: 'bg-orange-50 text-[#C2410C] ring-orange-200', dot: 'bg-[#EA580C]', bar: 'bg-[#EA580C]' },
    sedang: { label: 'Sedang', badge: 'bg-blue-50 text-blue-700 ring-blue-200', dot: 'bg-blue-600', bar: 'bg-blue-600' },
    rendah: { label: 'Rendah', badge: 'bg-slate-100 text-slate-600 ring-slate-200', dot: 'bg-slate-400', bar: 'bg-slate-400' }
  };

  const roleMeta = {
    asisten: { label: 'Asisten Lab', chip: 'bg-blue-50 text-blue-700 ring-blue-200' },
    teknisi: { label: 'Teknisi', chip: 'bg-orange-50 text-[#C2410C] ring-orange-200' },
    kepala_lab: { label: 'Kepala Lab', chip: 'bg-navy-50 text-navy-700 ring-navy-200' },
    super_admin: { label: 'Super Admin', chip: 'bg-slate-100 text-slate-700 ring-slate-200' }
  };

  LAB.statusMeta = statusMeta;
  LAB.priorityMeta = priorityMeta;
  LAB.roleMeta = roleMeta;

  LAB.statusBadge = (status) => {
    const meta = statusMeta[status] || statusMeta.open;
    return `<span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-[11px] font-semibold ring-1 ring-inset ${meta.badge}"><span class="h-1.5 w-1.5 rounded-full ${meta.dot}"></span>${meta.label}</span>`;
  };

  LAB.priorityBadge = (priority) => {
    const meta = priorityMeta[priority] || priorityMeta.sedang;
    return `<span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-[11px] font-semibold ring-1 ring-inset ${meta.badge}"><span class="h-1.5 w-1.5 rounded-full ${meta.dot}"></span>${meta.label}</span>`;
  };

  const slaMeta = {
    overdue: { cls: 'bg-red-50 text-[#B91C1C] ring-red-200', icon: 'alert-triangle' },
    risk: { cls: 'bg-orange-50 text-[#C2410C] ring-orange-200', icon: 'clock' },
    safe: { cls: 'bg-emerald-50 text-emerald-700 ring-emerald-200', icon: 'clock' },
    paused: { cls: 'bg-slate-100 text-slate-600 ring-slate-200', icon: 'lock' },
    done: { cls: 'bg-slate-100 text-slate-500 ring-slate-200', icon: 'check-circle' },
    none: { cls: 'bg-slate-100 text-slate-400 ring-slate-200', icon: 'x-circle' }
  };

  LAB.slaChip = (sla) => {
    const data = sla || { state: 'none', label: '—' };
    const meta = slaMeta[data.state] || slaMeta.none;
    return `<span class="inline-flex items-center gap-1 whitespace-nowrap rounded-md px-2 py-0.5 text-[10.5px] font-semibold ring-1 ring-inset ${meta.cls}"><span class="text-[12px]" data-icon="${meta.icon}"></span>${escapeHtml(data.label)}</span>`;
  };

  LAB.roleChip = (role) => {
    const meta = roleMeta[role] || { label: role, chip: 'bg-slate-100 text-slate-600 ring-slate-200' };
    return `<span class="inline-flex items-center whitespace-nowrap rounded-full px-2 py-0.5 text-[10.5px] font-semibold ring-1 ring-inset ${meta.chip}">${meta.label}</span>`;
  };

  LAB.initials = (name = '') =>
    name
      .replace(/^(Dr\.|Ir\.|Drs\.)\s+/i, '')
      .split(/\s+/)
      .filter(Boolean)
      .slice(0, 2)
      .map((part) => part[0])
      .join('')
      .toUpperCase();

  const avatarColors = ['bg-navy-600', 'bg-[#EA580C]', 'bg-[#16A34A]', 'bg-[#7C3AED]', 'bg-[#0F766E]', 'bg-[#B45309]'];

  LAB.avatar = (name = '', extra = 'h-8 w-8 text-[11px]') => {
    const sum = String(name).split('').reduce((acc, char) => acc + char.charCodeAt(0), 0);
    return `<span class="inline-grid shrink-0 place-items-center rounded-full font-bold text-white ring-2 ring-white ${avatarColors[sum % avatarColors.length]} ${extra}" title="${escapeHtml(name)}">${escapeHtml(LAB.initials(name))}</span>`;
  };

  const roles = {
    asisten: {
      label: 'Asisten Lab',
      name: 'Rani Puspitasari',
      email: 'rani@lab.ac.id',
      username: 'rani.puspita',
      home: 'dashboard-asisten.html',
      nav: [
        { group: 'Utama', items: [{ label: 'Dasbor', href: 'dashboard-asisten.html', icon: 'layout-dashboard', page: 'dashboard-asisten' }] },
        {
          group: 'Tiket',
          items: [
            { label: 'Tiket Saya', href: 'daftar-tiket.html?scope=mine&as=asisten', icon: 'ticket', page: 'daftar-tiket' },
            { label: 'Lapor Kerusakan', href: 'laporan-baru.html?as=asisten', icon: 'plus', page: 'laporan-baru' }
          ]
        },
        {
          group: 'Referensi',
          items: [{ label: 'Panduan Pelaporan', href: 'index.html#panduan', icon: 'info', page: 'index' }]
        }
      ]
    },
    teknisi: {
      label: 'Teknisi',
      name: 'Budi Santoso',
      email: 'budi@lab.ac.id',
      username: 'budi.santoso',
      home: 'dashboard-teknisi.html',
      nav: [
        { group: 'Utama', items: [{ label: 'Dasbor', href: 'dashboard-teknisi.html', icon: 'layout-dashboard', page: 'dashboard-teknisi' }] },
        {
          group: 'Tiket',
          items: [
            { label: 'Antrean Tiket', href: 'daftar-tiket.html?scope=queue&as=teknisi', icon: 'ticket', page: 'daftar-tiket', badgeKey: 'queue' },
            { label: 'Semua Tiket', href: 'daftar-tiket.html?as=teknisi', icon: 'history', page: 'daftar-tiket' }
          ]
        },
        {
          group: 'Referensi',
          items: [{ label: 'Master Lab & PC', href: 'master-lab-pc.html?as=teknisi', icon: 'monitor', page: 'master-lab-pc' }]
        }
      ]
    },
    kepala_lab: {
      label: 'Kepala Lab',
      name: 'Dr. Ahmad Fauzi',
      email: 'ahmad@lab.ac.id',
      username: 'ahmad.fauzi',
      home: 'dashboard-kepala-lab.html',
      nav: [
        { group: 'Utama', items: [{ label: 'Dasbor', href: 'dashboard-kepala-lab.html', icon: 'layout-dashboard', page: 'dashboard-kepala-lab' }] },
        {
          group: 'Tiket',
          items: [
            { label: 'Daftar Tiket', href: 'daftar-tiket.html?as=kepala_lab', icon: 'ticket', page: 'daftar-tiket', badgeKey: 'overdue' },
            { label: 'Lapor Kerusakan', href: 'laporan-baru.html?as=kepala_lab', icon: 'plus', page: 'laporan-baru' }
          ]
        },
        {
          group: 'Master Data',
          items: [
            { label: 'Lab & PC', href: 'master-lab-pc.html?as=kepala_lab', icon: 'monitor', page: 'master-lab-pc' },
            { label: 'Pengaturan SLA', href: 'pengaturan-sla.html?as=kepala_lab', icon: 'timer', page: 'pengaturan-sla' }
          ]
        }
      ]
    },
    super_admin: {
      label: 'Super Admin',
      name: 'Siti Nurhaliza',
      email: 'siti@lab.ac.id',
      username: 'siti.nurhaliza',
      home: 'dashboard-super-admin.html',
      nav: [
        { group: 'Utama', items: [{ label: 'Dasbor', href: 'dashboard-super-admin.html', icon: 'layout-dashboard', page: 'dashboard-super-admin' }] },
        {
          group: 'Operasional',
          items: [
            { label: 'Daftar Tiket', href: 'daftar-tiket.html?as=super_admin', icon: 'ticket', page: 'daftar-tiket', badgeKey: 'overdue' },
            { label: 'Lab & PC', href: 'master-lab-pc.html?as=super_admin', icon: 'monitor', page: 'master-lab-pc' }
          ]
        },
        {
          group: 'Administrasi',
          items: [
            { label: 'Manajemen Pengguna', href: 'manajemen-user.html?as=super_admin', icon: 'users', page: 'manajemen-user', badgeKey: 'pendingUsers' },
            { label: 'Pengaturan SLA', href: 'pengaturan-sla.html?as=super_admin', icon: 'timer', page: 'pengaturan-sla' }
          ]
        }
      ]
    }
  };

  LAB.roles = roles;
  LAB.roleHome = (role) => (roles[role] || roles.asisten).home;

  const params = new URLSearchParams(window.location.search);
  const requestedRole = params.get('as');
  const defaultRole = document.body.dataset.role || 'asisten';
  const role = roles[requestedRole] ? requestedRole : roles[defaultRole] ? defaultRole : 'asisten';
  const current = roles[role];

  LAB.role = role;
  LAB.current = current;
  LAB.currentUser = { name: current.name, email: current.email, username: current.username, role };

  /* Pertahankan peran demo saat berpindah halaman lewat tautan dinamis. */
  LAB.withRole = (href) => {
    if (!href || /^(https?:|mailto:|tel:|#)/.test(href)) return href;
    const [pathAndQuery, hash] = href.split('#');
    const [path, query = ''] = pathAndQuery.split('?');
    const params = new URLSearchParams(query);
    params.set('as', LAB.role);
    return `${path}?${params.toString()}${hash ? `#${hash}` : ''}`;
  };

  LAB.roleLabel = (key) => (roleMeta[key] ? roleMeta[key].label : key);

  const tickets = (window.LAB_DATA && window.LAB_DATA.tickets) || [];
  const users = (window.LAB_DATA && window.LAB_DATA.users) || [];
  const counts = {
    queue: tickets.filter((t) => t.status === 'open').length,
    overdue: tickets.filter((t) => t.sla && t.sla.state === 'overdue').length,
    pendingUsers: users.filter((u) => u.status === 'pending').length
  };
  LAB.counts = counts;

  const page = document.body.dataset.page || '';
  const title = document.body.dataset.title || 'Dasbor';
  const subtitle = document.body.dataset.subtitle || '';

  const isActive = (item) => item.page === page;

  const navMarkup = current.nav
    .map((group) => {
      const items = group.items
        .map((item) => {
          const active = isActive(item);
          const badge = item.badgeKey ? counts[item.badgeKey] : 0;
          return `<a href="${item.href}" class="group flex items-center gap-3 rounded-lg px-3 py-2 text-[13px] font-medium transition ${active ? 'bg-white/10 text-white ring-1 ring-inset ring-white/10' : 'text-white/55 hover:bg-white/[0.06] hover:text-white'}">
            <span class="text-[17px] ${active ? 'text-emerald-300' : 'text-white/40 group-hover:text-white/75'}" data-icon="${item.icon}"></span>
            <span class="flex-1">${item.label}</span>
            ${badge ? `<span class="grid h-5 min-w-5 place-items-center rounded-full ${item.badgeKey === 'overdue' ? 'bg-[#DC2626] text-white' : 'bg-white/10 text-white/75'} px-1 text-[10px] font-bold">${badge}</span>` : ''}
          </a>`;
        })
        .join('');
      return `<div class="mt-5 first:mt-0">
        <p class="px-3 pb-2 text-[10px] font-bold uppercase tracking-[0.16em] text-white/30">${group.group}</p>
        <div class="space-y-1">${items}</div>
      </div>`;
    })
    .join('');

  const sidebarMarkup = `
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 -translate-x-full transition-transform duration-200 ease-out lg:translate-x-0" aria-label="Navigasi utama">
      <div class="flex h-full flex-col bg-navy-900 text-white shadow-2xl">
        <div class="border-b border-white/10 px-5 pb-5 pt-6">
          <a href="${current.home}" class="flex items-center gap-3 rounded-lg">
            <span class="grid h-10 w-10 place-items-center rounded-xl bg-white/10 text-[20px] text-emerald-300 ring-1 ring-inset ring-white/15" data-icon="monitor"></span>
            <span>
              <span class="block text-[17px] font-extrabold leading-tight tracking-tight">LabCare</span>
              <span class="block text-[9.5px] font-semibold uppercase tracking-[0.18em] text-white/45">Pemeliharaan Lab</span>
            </span>
          </a>
          <div class="mt-5 flex items-center gap-2 rounded-lg border border-white/10 bg-white/[0.04] px-3 py-2">
            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
            <span class="text-[10.5px] font-medium text-white/55">Sistem berjalan normal</span>
            <span class="ml-auto font-mono text-[9px] text-white/30">v1.0</span>
          </div>
        </div>

        <nav class="no-scrollbar flex-1 overflow-y-auto px-3 pb-6 pt-2" aria-label="Menu ${current.label}">
          ${navMarkup}
        </nav>

        <div class="border-t border-white/10 p-3">
          <div class="flex items-center gap-2.5 rounded-xl bg-white/[0.04] px-2.5 py-2.5 ring-1 ring-inset ring-white/10">
            ${LAB.avatar(current.name, 'h-9 w-9 text-[11px]')}
            <div class="min-w-0 flex-1">
              <p class="truncate text-xs font-bold text-white">${current.name}</p>
              <p class="truncate text-[10px] text-white/45">${current.label}</p>
            </div>
            <a href="login.html" class="grid h-8 w-8 place-items-center rounded-lg text-[16px] text-white/45 transition hover:bg-white/10 hover:text-white" title="Keluar" aria-label="Keluar dari akun">
              <span data-icon="log-out"></span>
            </a>
          </div>
          <a href="index.html" class="mt-2 flex items-center justify-center gap-1.5 rounded-lg py-1.5 text-[10px] font-semibold uppercase tracking-wider text-white/30 transition hover:text-white/60">
            <span data-icon="layout-dashboard"></span> Indeks prototipe
          </a>
        </div>
      </div>
    </aside>
    <div id="sidebar-overlay" class="fixed inset-0 z-30 hidden bg-navy-950/60 backdrop-blur-sm lg:hidden" aria-hidden="true"></div>
  `;

  const roleOptions = Object.keys(roles)
    .map((key) => `<option value="${key}" ${key === role ? 'selected' : ''}>${roles[key].label}</option>`)
    .join('');

  const notifItems = ((window.LAB_DATA && window.LAB_DATA.notifications) || [])
    .map((n) => {
      const tone = {
        green: 'bg-emerald-50 text-emerald-600',
        blue: 'bg-blue-50 text-blue-600',
        red: 'bg-red-50 text-[#DC2626]'
      }[n.tone] || 'bg-slate-100 text-slate-500';
      return `<a href="${n.href}" class="flex gap-3 border-b border-slate-100 px-4 py-3 transition hover:bg-slate-50">
        <span class="mt-0.5 grid h-8 w-8 shrink-0 place-items-center rounded-lg text-[16px] ${tone}" data-icon="${n.icon}"></span>
        <span class="min-w-0 flex-1">
          <span class="block text-[12px] font-semibold leading-snug text-navy-900">${escapeHtml(n.title)}</span>
          <span class="mt-0.5 block line-clamp-2 text-[11px] leading-relaxed text-slate-500">${escapeHtml(n.body)}</span>
          <span class="mt-1 block text-[10px] font-medium text-slate-400">${LAB.fmtRelative(n.at)}</span>
        </span>
      </a>`;
    })
    .join('');

  const topbarMarkup = `
    <header class="sticky top-0 z-20 border-b border-slate-200/80 bg-canvas/85 backdrop-blur-md">
      <div class="flex h-16 items-center gap-2 px-4 sm:gap-3 sm:px-6 lg:px-8">
        <button id="sidebar-toggle" type="button" class="grid h-9 w-9 shrink-0 place-items-center rounded-lg border border-slate-200 bg-white text-[18px] text-slate-600 transition hover:text-navy-600 lg:hidden" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="sidebar">
          <span data-icon="menu"></span>
        </button>

        <div class="min-w-0 flex-1">
          <div class="flex items-center gap-1.5 text-[10.5px] font-medium text-slate-400">
            <a href="${current.home}" class="hidden hover:text-navy-600 sm:inline">${current.label}</a>
            <span class="hidden sm:inline">/</span>
            <span class="truncate text-slate-500">${subtitle || 'Ruang kerja'}</span>
          </div>
          <h1 class="truncate text-[14px] font-extrabold tracking-tight text-navy-900 sm:text-[15px]">${title}</h1>
        </div>

        <form action="daftar-tiket.html" method="get" class="hidden md:block" role="search">
          <div class="relative">
            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[15px] text-slate-400" data-icon="search"></span>
            <input id="global-search-input" type="search" name="q" value="${escapeHtml(params.get('q') || '')}" placeholder="Cari tiket, PC, atau pelapor…" aria-label="Cari tiket, PC, atau pelapor" class="h-9 w-56 rounded-lg border border-slate-200 bg-white pl-9 pr-8 text-[12px] text-ink shadow-sm transition placeholder:text-slate-400 focus:border-navy-300 focus:outline-none lg:w-64">
            <kbd class="pointer-events-none absolute right-2.5 top-1/2 hidden -translate-y-1/2 rounded border border-slate-200 bg-slate-50 px-1.5 py-0.5 font-mono text-[9px] text-slate-400 lg:block">/</kbd>
          </div>
        </form>

        <div class="hidden items-center gap-1.5 rounded-lg border border-dashed border-slate-300 bg-white/70 px-2 py-1.5 xl:flex" title="Pratinjau peran pada prototipe">
          <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Peran demo</span>
          <select id="role-switcher" class="max-w-[7.5rem] cursor-pointer bg-transparent text-[11px] font-bold text-navy-700 focus:outline-none" aria-label="Ganti peran demo">
            ${roleOptions}
          </select>
        </div>

        <div class="relative">
          <button id="notif-button" type="button" class="relative grid h-9 w-9 place-items-center rounded-lg border border-slate-200 bg-white text-[17px] text-slate-500 shadow-sm transition hover:text-navy-600" aria-label="Notifikasi" aria-expanded="false" aria-controls="notif-panel">
            <span data-icon="bell"></span>
            <span id="notif-badge" class="absolute -right-0.5 -top-0.5 grid h-4 min-w-4 place-items-center rounded-full bg-[#DC2626] px-1 text-[9px] font-bold text-white ring-2 ring-canvas">3</span>
          </button>
          <div id="notif-panel" class="absolute right-0 top-full mt-2 hidden w-[21rem] max-w-[calc(100vw-2rem)] overflow-hidden rounded-xl border border-slate-200 bg-white shadow-lift" aria-label="Daftar notifikasi">
            <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
              <p class="text-[12px] font-bold text-navy-900">Notifikasi</p>
              <button id="mark-read" type="button" class="text-[10.5px] font-semibold text-navy-600 hover:text-navy-800">Tandai semua dibaca</button>
            </div>
            <div class="max-h-[22rem] overflow-y-auto thin-scrollbar">${notifItems}</div>
            <a href="${LAB.withRole('daftar-tiket.html?scope=queue')}" class="block bg-slate-50 px-4 py-2.5 text-center text-[11px] font-semibold text-navy-600 hover:bg-slate-100">Lihat semua antrean</a>
          </div>
        </div>

        <div class="relative">
          <button id="user-menu-button" type="button" class="flex items-center gap-2 rounded-lg border border-transparent py-1 pl-1 pr-1 transition hover:bg-white sm:border-slate-200 sm:bg-white sm:pr-2.5" aria-label="Menu akun" aria-expanded="false" aria-controls="user-menu">
            ${LAB.avatar(current.name, 'h-8 w-8 text-[10px]')}
            <span class="hidden text-left sm:block">
              <span class="block max-w-[8rem] truncate text-[11px] font-bold leading-tight text-navy-900">${current.name}</span>
              <span class="block text-[9.5px] font-medium text-slate-400">${current.label}</span>
            </span>
            <span class="hidden text-[13px] text-slate-400 sm:block" data-icon="chevron-down"></span>
          </button>
          <div id="user-menu" class="absolute right-0 top-full mt-2 hidden w-60 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-lift">
            <div class="border-b border-slate-100 px-4 py-3">
              <p class="text-xs font-bold text-navy-900">${current.name}</p>
              <p class="mt-0.5 truncate text-[11px] text-slate-500">${current.email}</p>
              <span class="mt-2 inline-flex">${LAB.roleChip(role)}</span>
            </div>
            <div class="p-1.5">
              <a href="index.html" class="flex items-center gap-2 rounded-lg px-3 py-2 text-[12px] font-medium text-slate-600 hover:bg-slate-50 hover:text-navy-700"><span data-icon="layout-dashboard"></span> Indeks prototipe</a>
              <a href="login.html" class="flex items-center gap-2 rounded-lg px-3 py-2 text-[12px] font-medium text-[#B91C1C] hover:bg-red-50"><span data-icon="log-out"></span> Keluar</a>
            </div>
          </div>
        </div>
      </div>
    </header>
  `;

  const footerMarkup = `
    <footer class="mt-auto border-t border-slate-200 px-4 py-5 sm:px-6 lg:px-8">
      <div class="flex flex-col gap-2 text-[10.5px] text-slate-400 sm:flex-row sm:items-center sm:justify-between">
        <p><span class="font-semibold text-slate-500">LabCare</span> · Sistem Pemeliharaan Perangkat Keras Lab Komputer</p>
        <p class="flex items-center gap-2">
          <span class="inline-flex items-center gap-1"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Prototipe Fase 1</span>
          <span>·</span>
          <span>Data dummy</span>
        </p>
      </div>
    </footer>
  `;

  const mount = () => {
    const sidebar = document.getElementById('sidebar');
    if (sidebar) sidebar.outerHTML = sidebarMarkup;
    const topbar = document.getElementById('topbar');
    if (topbar) topbar.outerHTML = topbarMarkup;
    const footer = document.getElementById('footer');
    if (footer) footer.outerHTML = footerMarkup;

    if (!document.getElementById('toast-root')) {
      const toastRoot = document.createElement('div');
      toastRoot.id = 'toast-root';
      toastRoot.className = 'pointer-events-none fixed bottom-4 right-4 z-[70] flex w-full max-w-sm flex-col gap-2 px-4 sm:px-0';
      toastRoot.setAttribute('aria-live', 'polite');
      toastRoot.setAttribute('aria-atomic', 'false');
      document.body.appendChild(toastRoot);
    }

    LAB.hydrateIcons();
    wireShell();
  };

  const wireShell = () => {
    const sidebarEl = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    const toggle = document.getElementById('sidebar-toggle');

    const closeSidebar = () => {
      if (!sidebarEl) return;
      sidebarEl.classList.add('-translate-x-full');
      sidebarEl.classList.remove('translate-x-0');
      if (overlay) overlay.classList.add('hidden');
      if (toggle) toggle.setAttribute('aria-expanded', 'false');
      document.body.classList.remove('overflow-hidden');
    };

    const openSidebar = () => {
      if (!sidebarEl) return;
      sidebarEl.classList.remove('-translate-x-full');
      sidebarEl.classList.add('translate-x-0');
      if (overlay) overlay.classList.remove('hidden');
      if (toggle) toggle.setAttribute('aria-expanded', 'true');
      document.body.classList.add('overflow-hidden');
    };

    if (toggle) {
      toggle.addEventListener('click', () => {
        const isOpen = toggle.getAttribute('aria-expanded') === 'true';
        if (isOpen) closeSidebar();
        else openSidebar();
      });
    }
    if (overlay) overlay.addEventListener('click', closeSidebar);

    const notifButton = document.getElementById('notif-button');
    const notifPanel = document.getElementById('notif-panel');
    const userButton = document.getElementById('user-menu-button');
    const userMenu = document.getElementById('user-menu');

    const closePanels = () => {
      if (notifPanel) notifPanel.classList.add('hidden');
      if (notifButton) notifButton.setAttribute('aria-expanded', 'false');
      if (userMenu) userMenu.classList.add('hidden');
      if (userButton) userButton.setAttribute('aria-expanded', 'false');
    };

    if (notifButton && notifPanel) {
      notifButton.addEventListener('click', (event) => {
        event.stopPropagation();
        const open = notifPanel.classList.contains('hidden');
        closePanels();
        if (open) {
          notifPanel.classList.remove('hidden');
          notifButton.setAttribute('aria-expanded', 'true');
        }
      });
    }

    if (userButton && userMenu) {
      userButton.addEventListener('click', (event) => {
        event.stopPropagation();
        const open = userMenu.classList.contains('hidden');
        closePanels();
        if (open) {
          userMenu.classList.remove('hidden');
          userButton.setAttribute('aria-expanded', 'true');
        }
      });
    }

    if (notifPanel) notifPanel.addEventListener('click', (event) => event.stopPropagation());
    if (userMenu) userMenu.addEventListener('click', (event) => event.stopPropagation());
    document.addEventListener('click', closePanels);

    const markRead = document.getElementById('mark-read');
    if (markRead) {
      markRead.addEventListener('click', () => {
        const badge = document.getElementById('notif-badge');
        if (badge) badge.remove();
        LAB.toast('Semua notifikasi ditandai sudah dibaca.', 'success');
      });
    }

    const switcher = document.getElementById('role-switcher');
    if (switcher) {
      switcher.addEventListener('change', (event) => {
        window.location.href = LAB.roleHome(event.target.value);
      });
    }

    document.addEventListener('keydown', (event) => {
      const target = event.target;
      const typing = target && (target.tagName === 'INPUT' || target.tagName === 'TEXTAREA' || target.tagName === 'SELECT' || target.isContentEditable);

      if (event.key === 'Escape') {
        closePanels();
        closeSidebar();
        document.querySelectorAll('[data-modal]:not(.hidden)').forEach((modal) => {
          LAB.closeModal(modal.id);
        });
      }

      if (event.key === '/' && !typing) {
        event.preventDefault();
        const search = document.getElementById('global-search-input');
        if (search) search.focus();
      }
    });

    window.addEventListener('resize', () => {
      if (window.innerWidth >= 1024) {
        document.body.classList.remove('overflow-hidden');
        if (overlay) overlay.classList.add('hidden');
      }
    });
  };

  LAB.openModal = (id) => {
    const modal = document.getElementById(id);
    if (!modal) return;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    modal.setAttribute('aria-hidden', 'false');
    document.body.classList.add('overflow-hidden');
    const focusable = modal.querySelector('input, select, textarea, button:not([data-modal-close])');
    if (focusable) {
      window.setTimeout(() => focusable.focus(), 40);
    }
  };

  LAB.closeModal = (id) => {
    const modal = document.getElementById(id);
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    modal.setAttribute('aria-hidden', 'true');
    if (!document.querySelector('[data-modal]:not(.hidden)')) {
      document.body.classList.remove('overflow-hidden');
    }
  };

  LAB.toast = (message, type = 'success') => {
    const root = document.getElementById('toast-root');
    if (!root) return;
    const tones = {
      success: { wrap: 'border-emerald-200 bg-white', icon: 'text-emerald-600 bg-emerald-50', name: 'check-circle' },
      error: { wrap: 'border-red-200 bg-white', icon: 'text-[#DC2626] bg-red-50', name: 'x-circle' },
      info: { wrap: 'border-navy-200 bg-white', icon: 'text-navy-600 bg-navy-50', name: 'info' }
    };
    const tone = tones[type] || tones.success;
    const el = document.createElement('div');
    el.className = `pointer-events-auto flex items-start gap-3 rounded-xl border ${tone.wrap} p-3.5 shadow-lift animate-fade-up`;
    el.setAttribute('role', type === 'error' ? 'alert' : 'status');

    const iconWrap = document.createElement('span');
    iconWrap.className = `grid h-8 w-8 shrink-0 place-items-center rounded-lg text-[16px] ${tone.icon}`;
    iconWrap.innerHTML = LAB.icon(tone.name);

    const text = document.createElement('p');
    text.className = 'flex-1 pt-0.5 text-[12px] font-medium leading-relaxed text-slate-700';
    text.textContent = message;

    const close = document.createElement('button');
    close.type = 'button';
    close.className = 'grid h-6 w-6 shrink-0 place-items-center rounded text-[13px] text-slate-400 hover:bg-slate-100 hover:text-slate-600';
    close.setAttribute('aria-label', 'Tutup notifikasi');
    close.innerHTML = LAB.icon('x');
    close.addEventListener('click', () => el.remove());

    el.append(iconWrap, text, close);
    root.appendChild(el);
    window.setTimeout(() => {
      el.style.transition = 'opacity .2s ease, transform .2s ease';
      el.style.opacity = '0';
      el.style.transform = 'translateY(6px)';
      window.setTimeout(() => el.remove(), 220);
    }, 4200);
  };

  /* Delegasi untuk tombol tutup modal statis */
  document.addEventListener('click', (event) => {
    const closer = event.target.closest('[data-modal-close]');
    if (closer) {
      const modal = closer.closest('[data-modal]');
      if (modal) LAB.closeModal(modal.id);
    }
  });

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', mount);
  } else {
    mount();
  }
})();
