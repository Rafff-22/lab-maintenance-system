/* Data dummy terpusat untuk prototipe Fase 1. Semua nama, tiket, dan aset fiktif. */
window.LAB_DATA = (() => {
  const labs = [
    { id: 'lab-1', name: 'Lab Komputer 1', location: 'Gedung A · Lantai 2', capacity: 30, pcStart: 1, pcEnd: 10 },
    { id: 'lab-2', name: 'Lab Jaringan', location: 'Gedung A · Lantai 3', capacity: 24, pcStart: 11, pcEnd: 18 },
    { id: 'lab-3', name: 'Lab Multimedia', location: 'Gedung B · Lantai 1', capacity: 20, pcStart: 19, pcEnd: 24 },
    { id: 'lab-4', name: 'Lab Pemrograman', location: 'Gedung B · Lantai 2', capacity: 30, pcStart: 25, pcEnd: 30 }
  ];

  const specs = [
    'Intel Core i5-10400 · RAM 8 GB · SSD 256 GB · Monitor 21,5"',
    'Intel Core i5-11400 · RAM 16 GB · SSD 512 GB · Monitor 24"',
    'AMD Ryzen 5 5600G · RAM 16 GB · SSD 512 GB · Monitor 24"',
    'Intel Core i3-10100 · RAM 8 GB · SSD 256 GB · Monitor 21,5"'
  ];

  /* Kondisi khusus per PC. PC dengan tiket aktif berstatus rusak. */
  const pcOverrides = {
    'PC-03': { status: 'rusak' },
    'PC-05': { status: 'rusak' },
    'PC-07': { status: 'rusak' },
    'PC-08': { condition: 'rusak_permanen', status: 'rusak' },
    'PC-12': { status: 'rusak' },
    'PC-17': { status: 'rusak' },
    'PC-18': { status: 'rusak' },
    'PC-21': { status: 'rusak' },
    'PC-23': { condition: 'rusak_permanen', status: 'rusak' },
    'PC-26': { status: 'rusak' },
    'PC-29': { status: 'rusak' },
    'PC-30': { status: 'rusak' }
  };

  const computers = [];
  labs.forEach((lab, labIndex) => {
    for (let n = lab.pcStart; n <= lab.pcEnd; n += 1) {
      const code = `PC-${String(n).padStart(2, '0')}`;
      computers.push({
        id: code,
        code,
        labId: lab.id,
        lab: lab.name,
        spec: specs[(n + labIndex) % specs.length],
        condition: 'normal',
        status: 'normal',
        ...(pcOverrides[code] || {})
      });
    }
  });

  const tickets = [
    {
      id: 'TK-2026-001',
      code: 'TK-2026-001',
      computer: 'PC-03',
      lab: 'Lab Komputer 1',
      reporter: 'Rani Puspitasari',
      reporterRole: 'Asisten Lab',
      technician: 'Budi Santoso',
      priority: 'kritis',
      status: 'waiting_sparepart',
      description: 'PC tidak menyala sama sekali. Lampu indikator power tidak berkedip dan terdengar bunyi klik saat tombol power ditekan.',
      createdAt: '2026-11-24T08:20:00+07:00',
      updatedAt: '2026-11-27T10:05:00+07:00',
      sla: { state: 'paused', label: 'SLA berhenti · menunggu suku cadang' },
      lockedBy: 'Budi Santoso',
      lockedAt: '2026-11-24T09:00:00+07:00',
      comments: 5,
      waitingReason: 'Power supply tidak mengeluarkan tegangan. Sudah dicoba PSU cadangan dari unit lain.',
      spareEstimate: 'PSU 500W (1 unit)'
    },
    {
      id: 'TK-2026-002',
      code: 'TK-2026-002',
      computer: 'PC-05',
      lab: 'Lab Komputer 1',
      reporter: 'Dinda Maharani',
      reporterRole: 'Asisten Lab',
      technician: 'Budi Santoso',
      priority: 'tinggi',
      status: 'in_progress',
      description: 'Layar menampilkan garis-garis vertikal setelah 10 menit digunakan. Kabel VGA sudah dicoba diganti.',
      createdAt: '2026-12-01T09:15:00+07:00',
      updatedAt: '2026-12-03T08:40:00+07:00',
      sla: { state: 'risk', label: 'Sisa 1 hari kerja' },
      lockedBy: 'Budi Santoso',
      lockedAt: '2026-12-01T10:10:00+07:00',
      comments: 3
    },
    {
      id: 'TK-2026-003',
      code: 'TK-2026-003',
      computer: 'PC-12',
      lab: 'Lab Jaringan',
      reporter: 'Fajar Nugroho',
      reporterRole: 'Asisten Lab',
      technician: 'Agus Wijaya',
      priority: 'sedang',
      status: 'in_progress',
      description: 'Komputer tidak bisa terhubung ke jaringan lab. Kabel LAN sudah dicek, lampu port tidak menyala.',
      createdAt: '2026-12-02T08:05:00+07:00',
      updatedAt: '2026-12-03T09:10:00+07:00',
      sla: { state: 'safe', label: 'Sisa 2 hari kerja' },
      lockedBy: 'Agus Wijaya',
      lockedAt: '2026-12-02T08:30:00+07:00',
      comments: 2
    },
    {
      id: 'TK-2026-004',
      code: 'TK-2026-004',
      computer: 'PC-17',
      lab: 'Lab Jaringan',
      reporter: 'Rani Puspitasari',
      reporterRole: 'Asisten Lab',
      technician: null,
      priority: 'rendah',
      status: 'open',
      description: 'Mouse tidak terdeteksi di port USB depan maupun belakang. Sudah dicoba dengan mouse lain.',
      createdAt: '2026-12-03T07:50:00+07:00',
      updatedAt: '2026-12-03T07:50:00+07:00',
      sla: { state: 'safe', label: 'Sisa 4 hari kerja' },
      lockedBy: null,
      lockedAt: null,
      comments: 0
    },
    {
      id: 'TK-2026-005',
      code: 'TK-2026-005',
      computer: 'PC-21',
      lab: 'Lab Multimedia',
      reporter: 'Nabila Putri',
      reporterRole: 'Asisten Lab',
      technician: null,
      priority: 'tinggi',
      status: 'open',
      description: 'Proyektor tidak menampilkan gambar dari PC ini. Kabel HDMI sudah diganti, port lain juga dicoba.',
      createdAt: '2026-11-30T13:20:00+07:00',
      updatedAt: '2026-11-30T13:20:00+07:00',
      sla: { state: 'overdue', label: 'Lewat 1 hari kerja' },
      lockedBy: null,
      lockedAt: null,
      comments: 1
    },
    {
      id: 'TK-2026-006',
      code: 'TK-2026-006',
      computer: 'PC-26',
      lab: 'Lab Pemrograman',
      reporter: 'Rizky Ramadhan',
      reporterRole: 'Asisten Lab',
      technician: 'Agus Wijaya',
      priority: 'kritis',
      status: 'in_progress',
      description: 'PC restart sendiri saat menjalankan aplikasi desain grafis. Suhu CPU terasa sangat panas.',
      createdAt: '2026-11-30T10:05:00+07:00',
      updatedAt: '2026-12-02T16:20:00+07:00',
      sla: { state: 'overdue', label: 'Lewat 1 hari kerja' },
      lockedBy: 'Agus Wijaya',
      lockedAt: '2026-11-30T10:45:00+07:00',
      comments: 4
    },
    {
      id: 'TK-2026-007',
      code: 'TK-2026-007',
      computer: 'PC-07',
      lab: 'Lab Komputer 1',
      reporter: 'Rani Puspitasari',
      reporterRole: 'Asisten Lab',
      technician: 'Budi Santoso',
      priority: 'tinggi',
      status: 'in_progress',
      description: 'PC tidak mau boot, layar tetap hitam setelah tombol power ditekan. Lampu CPU menyala.',
      createdAt: '2026-12-01T09:12:00+07:00',
      updatedAt: '2026-12-03T13:20:00+07:00',
      sla: { state: 'safe', label: 'Sisa 2 hari kerja' },
      lockedBy: 'Budi Santoso',
      lockedAt: '2026-12-01T09:40:00+07:00',
      comments: 4,
      commentsData: [
        {
          author: 'Rani Puspitasari',
          role: 'Asisten Lab',
          at: '2026-12-01T09:12:00+07:00',
          body: 'PC tidak mau boot, layar tetap hitam setelah tombol power ditekan. Lampu CPU menyala. Mohon dicek sebelum praktikum jam 13.00.'
        },
        {
          author: 'Budi Santoso',
          role: 'Teknisi',
          at: '2026-12-01T09:40:00+07:00',
          body: 'Tiket saya terima dan kunci. Saya cek RAM dan kabel display terlebih dahulu.'
        },
        {
          author: 'Rani Puspitasari',
          role: 'Asisten Lab',
          at: '2026-12-01T10:05:00+07:00',
          body: 'Baik Pak Budi, terima kasih. PC ini dipakai praktikum jam 13.00, saya siapkan unit cadangan dulu.'
        },
        {
          author: 'Budi Santoso',
          role: 'Teknisi',
          at: '2026-12-03T13:20:00+07:00',
          body: 'RAM kotor, sudah dibersihkan. Sistem berhasil boot dan sedang diuji stabilitas selama 30 menit.'
        }
      ],
      historyData: [
        {
          at: '2026-12-01T09:12:00+07:00',
          actor: 'Rani Puspitasari',
          action: 'Tiket dibuat',
          from: null,
          to: 'open',
          note: 'Laporan diterima sistem.'
        },
        {
          at: '2026-12-01T09:40:00+07:00',
          actor: 'Budi Santoso',
          action: 'Tiket diterima dan dikunci',
          from: 'open',
          to: 'in_progress',
          note: 'Lock dipegang oleh Budi Santoso.'
        },
        {
          at: '2026-12-03T13:20:00+07:00',
          actor: 'Budi Santoso',
          action: 'Catatan perbaikan diperbarui',
          from: 'in_progress',
          to: 'in_progress',
          note: 'Pembersihan RAM dan uji stabilitas sistem.'
        }
      ]
    },
    {
      id: 'TK-2026-008',
      code: 'TK-2026-008',
      computer: 'PC-14',
      lab: 'Lab Jaringan',
      reporter: 'Dinda Maharani',
      reporterRole: 'Asisten Lab',
      technician: 'Budi Santoso',
      priority: 'sedang',
      status: 'resolved',
      description: 'Keyboard beberapa tombol tidak berfungsi (A, S, D, dan spasi).',
      createdAt: '2026-11-28T10:10:00+07:00',
      updatedAt: '2026-12-02T15:30:00+07:00',
      sla: { state: 'done', label: 'Selesai 2 Des' },
      lockedBy: null,
      lockedAt: null,
      comments: 3,
      actionTaken: 'Penggantian unit keyboard dengan stok cadangan lab.',
      spareParts: 'Keyboard USB (1 unit)',
      resolution: 'diperbaiki'
    },
    {
      id: 'TK-2026-009',
      code: 'TK-2026-009',
      computer: 'PC-20',
      lab: 'Lab Multimedia',
      reporter: 'Nabila Putri',
      reporterRole: 'Asisten Lab',
      technician: 'Agus Wijaya',
      priority: 'rendah',
      status: 'closed',
      description: 'Sistem operasi gagal masuk ke desktop, muncul pesan disk error.',
      createdAt: '2026-11-26T08:40:00+07:00',
      updatedAt: '2026-11-28T14:15:00+07:00',
      sla: { state: 'done', label: 'Selesai 28 Nov' },
      lockedBy: null,
      lockedAt: null,
      comments: 2,
      actionTaken: 'Perbaikan tabel partisi dan instalasi ulang sistem operasi.',
      spareParts: 'Tidak ada',
      resolution: 'diperbaiki'
    },
    {
      id: 'TK-2026-010',
      code: 'TK-2026-010',
      computer: 'PC-09',
      lab: 'Lab Komputer 1',
      reporter: 'Rani Puspitasari',
      reporterRole: 'Asisten Lab',
      technician: null,
      priority: 'sedang',
      status: 'cancelled',
      description: 'Laporan salah input unit, seharusnya PC-09 bukan PC-08.',
      createdAt: '2026-11-27T11:05:00+07:00',
      updatedAt: '2026-11-27T11:12:00+07:00',
      sla: { state: 'none', label: 'Dibatalkan' },
      lockedBy: null,
      lockedAt: null,
      comments: 0
    },
    {
      id: 'TK-2026-011',
      code: 'TK-2026-011',
      computer: 'PC-11',
      lab: 'Lab Jaringan',
      reporter: 'Fajar Nugroho',
      reporterRole: 'Asisten Lab',
      technician: 'Agus Wijaya',
      priority: 'kritis',
      status: 'closed',
      description: 'Monitor berkedip dan mati total setelah 5 menit. Sudah coba kabel power lain.',
      createdAt: '2026-11-24T09:30:00+07:00',
      updatedAt: '2026-11-25T16:00:00+07:00',
      sla: { state: 'done', label: 'Selesai 25 Nov' },
      lockedBy: null,
      lockedAt: null,
      comments: 4,
      actionTaken: 'Penggantian monitor cadangan dan pengujian warna.',
      spareParts: 'Monitor LED 21,5" (1 unit)',
      resolution: 'diperbaiki'
    },
    {
      id: 'TK-2026-012',
      code: 'TK-2026-012',
      computer: 'PC-22',
      lab: 'Lab Multimedia',
      reporter: 'Nabila Putri',
      reporterRole: 'Asisten Lab',
      technician: 'Budi Santoso',
      priority: 'tinggi',
      status: 'resolved',
      description: 'Audio tidak keluar dari speaker maupun headphone. Driver sudah diinstal ulang.',
      createdAt: '2026-12-01T13:00:00+07:00',
      updatedAt: '2026-12-03T11:20:00+07:00',
      sla: { state: 'done', label: 'Selesai hari ini' },
      lockedBy: null,
      lockedAt: null,
      comments: 2,
      actionTaken: 'Penggantian kabel audio internal dan pembaruan driver.',
      spareParts: 'Kabel audio (1 unit)',
      resolution: 'diperbaiki'
    },
    {
      id: 'TK-2026-013',
      code: 'TK-2026-013',
      computer: 'PC-29',
      lab: 'Lab Pemrograman',
      reporter: 'Rizky Ramadhan',
      reporterRole: 'Asisten Lab',
      technician: null,
      priority: 'sedang',
      status: 'open',
      description: 'PC lambat saat membuka aplikasi, booting lebih dari 5 menit.',
      createdAt: '2026-12-03T08:25:00+07:00',
      updatedAt: '2026-12-03T08:25:00+07:00',
      sla: { state: 'safe', label: 'Sisa 3 hari kerja' },
      lockedBy: null,
      lockedAt: null,
      comments: 0
    },
    {
      id: 'TK-2026-014',
      code: 'TK-2026-014',
      computer: 'PC-02',
      lab: 'Lab Komputer 1',
      reporter: 'Dinda Maharani',
      reporterRole: 'Asisten Lab',
      technician: 'Budi Santoso',
      priority: 'rendah',
      status: 'closed',
      description: 'Kipas CPU berbunyi kasar dan bergetar.',
      createdAt: '2026-11-19T10:00:00+07:00',
      updatedAt: '2026-11-20T13:45:00+07:00',
      sla: { state: 'done', label: 'Selesai 20 Nov' },
      lockedBy: null,
      lockedAt: null,
      comments: 1,
      actionTaken: 'Pembersihan dan pelumasan kipas CPU.',
      spareParts: 'Tidak ada',
      resolution: 'diperbaiki'
    },
    {
      id: 'TK-2026-015',
      code: 'TK-2026-015',
      computer: 'PC-18',
      lab: 'Lab Jaringan',
      reporter: 'Fajar Nugroho',
      reporterRole: 'Asisten Lab',
      technician: 'Agus Wijaya',
      priority: 'sedang',
      status: 'waiting_sparepart',
      description: 'Keyboard dan mouse tidak terdeteksi setelah update sistem.',
      createdAt: '2026-11-29T09:15:00+07:00',
      updatedAt: '2026-11-29T15:00:00+07:00',
      sla: { state: 'paused', label: 'SLA berhenti · menunggu suku cadang' },
      lockedBy: null,
      lockedAt: null,
      comments: 3,
      waitingReason: 'Port PS/2 pada motherboard tidak mendeteksi perangkat. Perlu adaptor USB to PS/2.',
      spareEstimate: 'Adaptor USB to PS/2 (2 unit)'
    },
    {
      id: 'TK-2026-016',
      code: 'TK-2026-016',
      computer: 'PC-24',
      lab: 'Lab Multimedia',
      reporter: 'Nabila Putri',
      reporterRole: 'Asisten Lab',
      technician: null,
      priority: 'rendah',
      status: 'cancelled',
      description: 'Laporan duplikat, tiket sudah dibuat sebelumnya.',
      createdAt: '2026-11-26T14:10:00+07:00',
      updatedAt: '2026-11-26T14:20:00+07:00',
      sla: { state: 'none', label: 'Dibatalkan' },
      lockedBy: null,
      lockedAt: null,
      comments: 0
    },
    {
      id: 'TK-2026-017',
      code: 'TK-2026-017',
      computer: 'PC-30',
      lab: 'Lab Pemrograman',
      reporter: 'Rizky Ramadhan',
      reporterRole: 'Asisten Lab',
      technician: null,
      priority: 'tinggi',
      status: 'open',
      description: 'Port USB belakang tidak berfungsi untuk flashdisk.',
      createdAt: '2026-12-03T09:05:00+07:00',
      updatedAt: '2026-12-03T09:05:00+07:00',
      sla: { state: 'safe', label: 'Sisa 4 hari kerja' },
      lockedBy: null,
      lockedAt: null,
      comments: 0
    },
    {
      id: 'TK-2026-018',
      code: 'TK-2026-018',
      computer: 'PC-06',
      lab: 'Lab Komputer 1',
      reporter: 'Rani Puspitasari',
      reporterRole: 'Asisten Lab',
      technician: 'Budi Santoso',
      priority: 'sedang',
      status: 'resolved',
      description: 'Aplikasi praktikum crash saat dijalankan, muncul error runtime.',
      createdAt: '2026-11-30T08:30:00+07:00',
      updatedAt: '2026-12-03T09:45:00+07:00',
      sla: { state: 'done', label: 'Selesai hari ini' },
      lockedBy: null,
      lockedAt: null,
      comments: 2,
      actionTaken: 'Instalasi ulang runtime aplikasi praktikum versi 4.2.',
      spareParts: 'Tidak ada',
      resolution: 'diperbaiki'
    }
  ];

  const users = [
    {
      id: 'u-01',
      name: 'Rani Puspitasari',
      username: 'rani.puspita',
      email: 'rani@lab.ac.id',
      roles: ['asisten'],
      status: 'active',
      lastLogin: '2026-12-03T07:45:00+07:00',
      lab: 'Lab Komputer 1'
    },
    {
      id: 'u-02',
      name: 'Dinda Maharani',
      username: 'dinda.maharani',
      email: 'dinda@lab.ac.id',
      roles: ['asisten'],
      status: 'active',
      lastLogin: '2026-12-02T15:10:00+07:00',
      lab: 'Lab Komputer 1'
    },
    {
      id: 'u-03',
      name: 'Fajar Nugroho',
      username: 'fajar.nugroho',
      email: 'fajar@lab.ac.id',
      roles: ['asisten'],
      status: 'active',
      lastLogin: '2026-12-03T08:20:00+07:00',
      lab: 'Lab Jaringan'
    },
    {
      id: 'u-04',
      name: 'Nabila Putri',
      username: 'nabila.putri',
      email: 'nabila@lab.ac.id',
      roles: ['asisten'],
      status: 'active',
      lastLogin: '2026-12-02T13:35:00+07:00',
      lab: 'Lab Multimedia'
    },
    {
      id: 'u-05',
      name: 'Rizky Ramadhan',
      username: 'rizky.ramadhan',
      email: 'rizky@lab.ac.id',
      roles: ['asisten'],
      status: 'active',
      lastLogin: '2026-12-03T08:05:00+07:00',
      lab: 'Lab Pemrograman'
    },
    {
      id: 'u-06',
      name: 'Budi Santoso',
      username: 'budi.santoso',
      email: 'budi@lab.ac.id',
      roles: ['teknisi'],
      status: 'active',
      lastLogin: '2026-12-03T09:30:00+07:00',
      lab: 'Lab Komputer 1'
    },
    {
      id: 'u-07',
      name: 'Agus Wijaya',
      username: 'agus.wijaya',
      email: 'agus@lab.ac.id',
      roles: ['teknisi'],
      status: 'active',
      lastLogin: '2026-12-03T09:05:00+07:00',
      lab: 'Lab Jaringan'
    },
    {
      id: 'u-08',
      name: 'Dr. Ahmad Fauzi',
      username: 'ahmad.fauzi',
      email: 'ahmad@lab.ac.id',
      roles: ['kepala_lab'],
      status: 'active',
      lastLogin: '2026-12-03T07:20:00+07:00',
      lab: 'Kepala Lab'
    },
    {
      id: 'u-09',
      name: 'Siti Nurhaliza',
      username: 'siti.nurhaliza',
      email: 'siti@lab.ac.id',
      roles: ['super_admin'],
      status: 'active',
      lastLogin: '2026-12-03T06:55:00+07:00',
      lab: 'Administrator'
    },
    {
      id: 'u-10',
      name: 'Yoga Pratama',
      username: 'yoga.pratama',
      email: 'yoga@lab.ac.id',
      roles: [],
      status: 'pending',
      lastLogin: null,
      lab: 'Lab Pemrograman'
    },
    {
      id: 'u-11',
      name: 'Lestari Wulandari',
      username: 'lestari.wulandari',
      email: 'lestari@lab.ac.id',
      roles: [],
      status: 'pending',
      lastLogin: null,
      lab: 'Lab Multimedia'
    },
    {
      id: 'u-12',
      name: 'Hendra Gunawan',
      username: 'hendra.gunawan',
      email: 'hendra@lab.ac.id',
      roles: ['teknisi'],
      status: 'inactive',
      lastLogin: '2026-10-18T11:40:00+07:00',
      lab: 'Lab Komputer 1'
    }
  ];

  const sla = [
    { priority: 'kritis', label: 'Kritis', days: 1, warning: 75, example: 'Senin 08.00 → Selasa 16.00' },
    { priority: 'tinggi', label: 'Tinggi', days: 2, warning: 80, example: 'Senin 08.00 → Rabu 16.00' },
    { priority: 'sedang', label: 'Sedang', days: 3, warning: 80, example: 'Senin 08.00 → Kamis 16.00' },
    { priority: 'rendah', label: 'Rendah', days: 5, warning: 85, example: 'Senin 08.00 → Senin depan 16.00' }
  ];

  const notifications = [
    {
      icon: 'check-circle',
      tone: 'green',
      title: 'Tiket TK-2026-018 menunggu konfirmasi Anda',
      body: 'Teknisi menandai perbaikan selesai. Konfirmasi untuk menutup tiket.',
      at: '2026-12-03T09:45:00+07:00',
      href: 'detail-tiket.html?ticket=TK-2026-018&state=resolved&as=asisten'
    },
    {
      icon: 'message-square',
      tone: 'blue',
      title: 'Komentar baru pada TK-2026-007',
      body: 'Budi Santoso: RAM kotor, sudah dibersihkan. Sistem berhasil boot.',
      at: '2026-12-03T13:20:00+07:00',
      href: 'detail-tiket.html?ticket=TK-2026-007'
    },
    {
      icon: 'alert-triangle',
      tone: 'red',
      title: 'SLA terlewati: TK-2026-006',
      body: 'Tiket Kritis di PC-26 melewati target 1 hari kerja.',
      at: '2026-12-02T16:20:00+07:00',
      href: 'detail-tiket.html?ticket=TK-2026-006'
    }
  ];

  return { labs, computers, tickets, users, sla, notifications };
})();
