<?php

namespace App\Support;

/**
 * Sumber data dummy terpusat untuk Fase 2.
 *
 * Tidak ada query database di sini. Seluruh halaman Livewire membaca data
 * dari class ini sehingga tampilan dapat diuji tanpa backend.
 */
class MockData
{
    public const TODAY = '2026-12-03T14:00:00+07:00';

    private const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    private static ?array $computers = null;

    public static function roles(): array
    {
        return [
            'asisten' => [
                'label' => 'Asisten Lab',
                'name' => 'Rani Puspitasari',
                'email' => 'rani@lab.ac.id',
                'username' => 'rani.puspita',
                'home' => 'dashboard.asisten',
                'chip' => 'bg-blue-50 text-blue-700 ring-blue-200',
            ],
            'teknisi' => [
                'label' => 'Teknisi',
                'name' => 'Budi Santoso',
                'email' => 'budi@lab.ac.id',
                'username' => 'budi.santoso',
                'home' => 'dashboard.teknisi',
                'chip' => 'bg-orange-50 text-[#C2410C] ring-orange-200',
            ],
            'kepala_lab' => [
                'label' => 'Kepala Lab',
                'name' => 'Dr. Ahmad Fauzi',
                'email' => 'ahmad@lab.ac.id',
                'username' => 'ahmad.fauzi',
                'home' => 'dashboard.kepala_lab',
                'chip' => 'bg-navy-50 text-navy-700 ring-navy-200',
            ],
            'super_admin' => [
                'label' => 'Super Admin',
                'name' => 'Siti Nurhaliza',
                'email' => 'siti@lab.ac.id',
                'username' => 'siti.nurhaliza',
                'home' => 'dashboard.super_admin',
                'chip' => 'bg-slate-100 text-slate-700 ring-slate-200',
            ],
        ];
    }

    public static function resolveRole(?string $role, string $fallback = 'asisten'): string
    {
        return array_key_exists((string) $role, self::roles()) ? (string) $role : $fallback;
    }

    public static function currentUser(string $role): array
    {
        $meta = self::roles()[$role] ?? self::roles()['asisten'];

        return [
            'name' => $meta['name'],
            'email' => $meta['email'],
            'username' => $meta['username'],
            'role' => $role,
            'role_label' => $meta['label'],
        ];
    }

    public static function statusMeta(): array
    {
        return [
            'open' => [
                'label' => 'Terbuka',
                'badge' => 'bg-navy-50 text-navy-700 ring-navy-200',
                'dot' => 'bg-navy-600',
                'rail' => '#1E3A8A',
                'soft' => 'bg-navy-50 text-navy-700',
            ],
            'in_progress' => [
                'label' => 'Dikerjakan',
                'badge' => 'bg-orange-50 text-[#C2410C] ring-orange-200',
                'dot' => 'bg-[#EA580C]',
                'rail' => '#EA580C',
                'soft' => 'bg-orange-50 text-[#C2410C]',
            ],
            'waiting_sparepart' => [
                'label' => 'Menunggu Suku Cadang',
                'badge' => 'bg-amber-50 text-amber-800 ring-amber-200',
                'dot' => 'bg-amber-600',
                'rail' => '#D97706',
                'soft' => 'bg-amber-50 text-amber-800',
            ],
            'resolved' => [
                'label' => 'Menunggu Konfirmasi',
                'badge' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                'dot' => 'bg-emerald-600',
                'rail' => '#16A34A',
                'soft' => 'bg-emerald-50 text-emerald-700',
            ],
            'closed' => [
                'label' => 'Selesai',
                'badge' => 'bg-green-100 text-green-800 ring-green-200',
                'dot' => 'bg-green-600',
                'rail' => '#16A34A',
                'soft' => 'bg-green-100 text-green-800',
            ],
            'cancelled' => [
                'label' => 'Dibatalkan',
                'badge' => 'bg-slate-100 text-slate-500 ring-slate-200',
                'dot' => 'bg-slate-400',
                'rail' => '#94A3B8',
                'soft' => 'bg-slate-100 text-slate-500',
            ],
        ];
    }

    public static function priorityMeta(): array
    {
        return [
            'kritis' => [
                'label' => 'Kritis',
                'badge' => 'bg-[#DC2626] text-white ring-red-700/30',
                'dot' => 'bg-white',
                'bar' => 'bg-[#DC2626]',
                'description' => 'PC mati total atau praktikum terhenti.',
            ],
            'tinggi' => [
                'label' => 'Tinggi',
                'badge' => 'bg-orange-50 text-[#C2410C] ring-orange-200',
                'dot' => 'bg-[#EA580C]',
                'bar' => 'bg-[#EA580C]',
                'description' => 'Fungsi utama terganggu, ada pekerjaan tertunda.',
            ],
            'sedang' => [
                'label' => 'Sedang',
                'badge' => 'bg-blue-50 text-blue-700 ring-blue-200',
                'dot' => 'bg-blue-600',
                'bar' => 'bg-blue-600',
                'description' => 'Masih dapat dipakai terbatas dengan kendala.',
            ],
            'rendah' => [
                'label' => 'Rendah',
                'badge' => 'bg-slate-100 text-slate-600 ring-slate-200',
                'dot' => 'bg-slate-400',
                'bar' => 'bg-slate-400',
                'description' => 'Kenyamanan atau aksesori, tidak mendesak.',
            ],
        ];
    }

    public static function slaStateMeta(): array
    {
        return [
            'overdue' => ['cls' => 'bg-red-50 text-[#B91C1C] ring-red-200', 'icon' => 'alert-triangle'],
            'risk' => ['cls' => 'bg-orange-50 text-[#C2410C] ring-orange-200', 'icon' => 'clock'],
            'safe' => ['cls' => 'bg-emerald-50 text-emerald-700 ring-emerald-200', 'icon' => 'clock'],
            'paused' => ['cls' => 'bg-slate-100 text-slate-600 ring-slate-200', 'icon' => 'lock'],
            'done' => ['cls' => 'bg-slate-100 text-slate-500 ring-slate-200', 'icon' => 'check-circle'],
            'none' => ['cls' => 'bg-slate-100 text-slate-400 ring-slate-200', 'icon' => 'x-circle'],
        ];
    }

    public static function labs(): array
    {
        return [
            ['id' => 'lab-1', 'name' => 'Lab Komputer 1', 'location' => 'Gedung A · Lantai 2', 'capacity' => 30, 'pc_start' => 1, 'pc_end' => 10],
            ['id' => 'lab-2', 'name' => 'Lab Jaringan', 'location' => 'Gedung A · Lantai 3', 'capacity' => 24, 'pc_start' => 11, 'pc_end' => 18],
            ['id' => 'lab-3', 'name' => 'Lab Multimedia', 'location' => 'Gedung B · Lantai 1', 'capacity' => 20, 'pc_start' => 19, 'pc_end' => 24],
            ['id' => 'lab-4', 'name' => 'Lab Pemrograman', 'location' => 'Gedung B · Lantai 2', 'capacity' => 30, 'pc_start' => 25, 'pc_end' => 30],
        ];
    }

    public static function computers(): array
    {
        if (self::$computers !== null) {
            return self::$computers;
        }

        $specs = [
            'Intel Core i5-10400 · RAM 8 GB · SSD 256 GB · Monitor 21,5"',
            'Intel Core i5-11400 · RAM 16 GB · SSD 512 GB · Monitor 24"',
            'AMD Ryzen 5 5600G · RAM 16 GB · SSD 512 GB · Monitor 24"',
            'Intel Core i3-10100 · RAM 8 GB · SSD 256 GB · Monitor 21,5"',
        ];

        $overrides = [
            'PC-03' => ['status' => 'rusak'],
            'PC-05' => ['status' => 'rusak'],
            'PC-07' => ['status' => 'rusak'],
            'PC-08' => ['condition' => 'rusak_permanen', 'status' => 'rusak'],
            'PC-12' => ['status' => 'rusak'],
            'PC-17' => ['status' => 'rusak'],
            'PC-18' => ['status' => 'rusak'],
            'PC-21' => ['status' => 'rusak'],
            'PC-23' => ['condition' => 'rusak_permanen', 'status' => 'rusak'],
            'PC-26' => ['status' => 'rusak'],
            'PC-29' => ['status' => 'rusak'],
            'PC-30' => ['status' => 'rusak'],
        ];

        $computers = [];

        foreach (self::labs() as $labIndex => $lab) {
            for ($n = $lab['pc_start']; $n <= $lab['pc_end']; $n++) {
                $code = 'PC-'.str_pad((string) $n, 2, '0', STR_PAD_LEFT);
                $computers[] = [
                    'id' => $code,
                    'code' => $code,
                    'lab_id' => $lab['id'],
                    'lab' => $lab['name'],
                    'spec' => $specs[($n + $labIndex) % count($specs)],
                    'condition' => 'normal',
                    'status' => 'normal',
                    ...($overrides[$code] ?? []),
                ];
            }
        }

        return self::$computers = $computers;
    }

    public static function tickets(): array
    {
        return [
            [
                'id' => 'TK-2026-001',
                'code' => 'TK-2026-001',
                'computer' => 'PC-03',
                'lab' => 'Lab Komputer 1',
                'lab_id' => 'lab-1',
                'reporter' => 'Rani Puspitasari',
                'reporter_role' => 'Asisten Lab',
                'technician' => 'Budi Santoso',
                'priority' => 'kritis',
                'status' => 'waiting_sparepart',
                'description' => 'PC tidak menyala sama sekali. Lampu indikator power tidak berkedip dan terdengar bunyi klik saat tombol power ditekan.',
                'created_at' => '2026-11-24T08:20:00+07:00',
                'updated_at' => '2026-11-27T10:05:00+07:00',
                'sla' => ['state' => 'paused', 'label' => 'SLA berhenti · menunggu suku cadang'],
                'locked_by' => 'Budi Santoso',
                'locked_at' => '2026-11-24T09:00:00+07:00',
                'comments' => 5,
                'waiting_reason' => 'Power supply tidak mengeluarkan tegangan. Sudah dicoba PSU cadangan dari unit lain.',
                'spare_estimate' => 'PSU 500W (1 unit)',
            ],
            [
                'id' => 'TK-2026-002',
                'code' => 'TK-2026-002',
                'computer' => 'PC-05',
                'lab' => 'Lab Komputer 1',
                'lab_id' => 'lab-1',
                'reporter' => 'Dinda Maharani',
                'reporter_role' => 'Asisten Lab',
                'technician' => 'Budi Santoso',
                'priority' => 'tinggi',
                'status' => 'in_progress',
                'description' => 'Layar menampilkan garis-garis vertikal setelah 10 menit digunakan. Kabel VGA sudah dicoba diganti.',
                'created_at' => '2026-12-01T09:15:00+07:00',
                'updated_at' => '2026-12-03T08:40:00+07:00',
                'sla' => ['state' => 'risk', 'label' => 'Sisa 1 hari kerja'],
                'locked_by' => 'Budi Santoso',
                'locked_at' => '2026-12-01T10:10:00+07:00',
                'comments' => 3,
            ],
            [
                'id' => 'TK-2026-003',
                'code' => 'TK-2026-003',
                'computer' => 'PC-12',
                'lab' => 'Lab Jaringan',
                'lab_id' => 'lab-2',
                'reporter' => 'Fajar Nugroho',
                'reporter_role' => 'Asisten Lab',
                'technician' => 'Agus Wijaya',
                'priority' => 'sedang',
                'status' => 'in_progress',
                'description' => 'Komputer tidak bisa terhubung ke jaringan lab. Kabel LAN sudah dicek, lampu port tidak menyala.',
                'created_at' => '2026-12-02T08:05:00+07:00',
                'updated_at' => '2026-12-03T09:10:00+07:00',
                'sla' => ['state' => 'safe', 'label' => 'Sisa 2 hari kerja'],
                'locked_by' => 'Agus Wijaya',
                'locked_at' => '2026-12-02T08:30:00+07:00',
                'comments' => 2,
            ],
            [
                'id' => 'TK-2026-004',
                'code' => 'TK-2026-004',
                'computer' => 'PC-17',
                'lab' => 'Lab Jaringan',
                'lab_id' => 'lab-2',
                'reporter' => 'Rani Puspitasari',
                'reporter_role' => 'Asisten Lab',
                'technician' => null,
                'priority' => 'rendah',
                'status' => 'open',
                'description' => 'Mouse tidak terdeteksi di port USB depan maupun belakang. Sudah dicoba dengan mouse lain.',
                'created_at' => '2026-12-03T07:50:00+07:00',
                'updated_at' => '2026-12-03T07:50:00+07:00',
                'sla' => ['state' => 'safe', 'label' => 'Sisa 4 hari kerja'],
                'locked_by' => null,
                'locked_at' => null,
                'comments' => 0,
            ],
            [
                'id' => 'TK-2026-005',
                'code' => 'TK-2026-005',
                'computer' => 'PC-21',
                'lab' => 'Lab Multimedia',
                'lab_id' => 'lab-3',
                'reporter' => 'Nabila Putri',
                'reporter_role' => 'Asisten Lab',
                'technician' => null,
                'priority' => 'tinggi',
                'status' => 'open',
                'description' => 'Proyektor tidak menampilkan gambar dari PC ini. Kabel HDMI sudah diganti, port lain juga dicoba.',
                'created_at' => '2026-11-30T13:20:00+07:00',
                'updated_at' => '2026-11-30T13:20:00+07:00',
                'sla' => ['state' => 'overdue', 'label' => 'Lewat 1 hari kerja'],
                'locked_by' => null,
                'locked_at' => null,
                'comments' => 1,
            ],
            [
                'id' => 'TK-2026-006',
                'code' => 'TK-2026-006',
                'computer' => 'PC-26',
                'lab' => 'Lab Pemrograman',
                'lab_id' => 'lab-4',
                'reporter' => 'Rizky Ramadhan',
                'reporter_role' => 'Asisten Lab',
                'technician' => 'Agus Wijaya',
                'priority' => 'kritis',
                'status' => 'in_progress',
                'description' => 'PC restart sendiri saat menjalankan aplikasi desain grafis. Suhu CPU terasa sangat panas.',
                'created_at' => '2026-11-30T10:05:00+07:00',
                'updated_at' => '2026-12-02T16:20:00+07:00',
                'sla' => ['state' => 'overdue', 'label' => 'Lewat 1 hari kerja'],
                'locked_by' => 'Agus Wijaya',
                'locked_at' => '2026-11-30T10:45:00+07:00',
                'comments' => 4,
            ],
            [
                'id' => 'TK-2026-007',
                'code' => 'TK-2026-007',
                'computer' => 'PC-07',
                'lab' => 'Lab Komputer 1',
                'lab_id' => 'lab-1',
                'reporter' => 'Rani Puspitasari',
                'reporter_role' => 'Asisten Lab',
                'technician' => 'Budi Santoso',
                'priority' => 'tinggi',
                'status' => 'in_progress',
                'description' => 'PC tidak mau boot, layar tetap hitam setelah tombol power ditekan. Lampu CPU menyala.',
                'created_at' => '2026-12-01T09:12:00+07:00',
                'updated_at' => '2026-12-03T13:20:00+07:00',
                'sla' => ['state' => 'safe', 'label' => 'Sisa 2 hari kerja'],
                'locked_by' => 'Budi Santoso',
                'locked_at' => '2026-12-01T09:40:00+07:00',
                'comments' => 4,
                'comments_data' => [
                    [
                        'author' => 'Rani Puspitasari',
                        'role' => 'Asisten Lab',
                        'at' => '2026-12-01T09:12:00+07:00',
                        'body' => 'PC tidak mau boot, layar tetap hitam setelah tombol power ditekan. Lampu CPU menyala. Mohon dicek sebelum praktikum jam 13.00.',
                    ],
                    [
                        'author' => 'Budi Santoso',
                        'role' => 'Teknisi',
                        'at' => '2026-12-01T09:40:00+07:00',
                        'body' => 'Tiket saya terima dan kunci. Saya cek RAM dan kabel display terlebih dahulu.',
                    ],
                    [
                        'author' => 'Rani Puspitasari',
                        'role' => 'Asisten Lab',
                        'at' => '2026-12-01T10:05:00+07:00',
                        'body' => 'Baik Pak Budi, terima kasih. PC ini dipakai praktikum jam 13.00, saya siapkan unit cadangan dulu.',
                    ],
                    [
                        'author' => 'Budi Santoso',
                        'role' => 'Teknisi',
                        'at' => '2026-12-03T13:20:00+07:00',
                        'body' => 'RAM kotor, sudah dibersihkan. Sistem berhasil boot dan sedang diuji stabilitas selama 30 menit.',
                    ],
                ],
                'history_data' => [
                    [
                        'at' => '2026-12-01T09:12:00+07:00',
                        'actor' => 'Rani Puspitasari',
                        'action' => 'Tiket dibuat',
                        'from' => null,
                        'to' => 'open',
                        'note' => 'Laporan diterima sistem.',
                    ],
                    [
                        'at' => '2026-12-01T09:40:00+07:00',
                        'actor' => 'Budi Santoso',
                        'action' => 'Tiket diterima dan dikunci',
                        'from' => 'open',
                        'to' => 'in_progress',
                        'note' => 'Lock dipegang oleh Budi Santoso.',
                    ],
                    [
                        'at' => '2026-12-03T13:20:00+07:00',
                        'actor' => 'Budi Santoso',
                        'action' => 'Catatan perbaikan diperbarui',
                        'from' => 'in_progress',
                        'to' => 'in_progress',
                        'note' => 'Pembersihan RAM dan uji stabilitas sistem.',
                    ],
                ],
            ],
            [
                'id' => 'TK-2026-008',
                'code' => 'TK-2026-008',
                'computer' => 'PC-14',
                'lab' => 'Lab Jaringan',
                'lab_id' => 'lab-2',
                'reporter' => 'Dinda Maharani',
                'reporter_role' => 'Asisten Lab',
                'technician' => 'Budi Santoso',
                'priority' => 'sedang',
                'status' => 'resolved',
                'description' => 'Keyboard beberapa tombol tidak berfungsi (A, S, D, dan spasi).',
                'created_at' => '2026-11-28T10:10:00+07:00',
                'updated_at' => '2026-12-02T15:30:00+07:00',
                'sla' => ['state' => 'done', 'label' => 'Selesai 2 Des'],
                'locked_by' => null,
                'locked_at' => null,
                'comments' => 3,
                'action_taken' => 'Penggantian unit keyboard dengan stok cadangan lab.',
                'spare_parts' => 'Keyboard USB (1 unit)',
                'resolution' => 'diperbaiki',
            ],
            [
                'id' => 'TK-2026-009',
                'code' => 'TK-2026-009',
                'computer' => 'PC-20',
                'lab' => 'Lab Multimedia',
                'lab_id' => 'lab-3',
                'reporter' => 'Nabila Putri',
                'reporter_role' => 'Asisten Lab',
                'technician' => 'Agus Wijaya',
                'priority' => 'rendah',
                'status' => 'closed',
                'description' => 'Sistem operasi gagal masuk ke desktop, muncul pesan disk error.',
                'created_at' => '2026-11-26T08:40:00+07:00',
                'updated_at' => '2026-11-28T14:15:00+07:00',
                'sla' => ['state' => 'done', 'label' => 'Selesai 28 Nov'],
                'locked_by' => null,
                'locked_at' => null,
                'comments' => 2,
                'action_taken' => 'Perbaikan tabel partisi dan instalasi ulang sistem operasi.',
                'spare_parts' => 'Tidak ada',
                'resolution' => 'diperbaiki',
            ],
            [
                'id' => 'TK-2026-010',
                'code' => 'TK-2026-010',
                'computer' => 'PC-09',
                'lab' => 'Lab Komputer 1',
                'lab_id' => 'lab-1',
                'reporter' => 'Rani Puspitasari',
                'reporter_role' => 'Asisten Lab',
                'technician' => null,
                'priority' => 'sedang',
                'status' => 'cancelled',
                'description' => 'Laporan salah input unit, seharusnya PC-09 bukan PC-08.',
                'created_at' => '2026-11-27T11:05:00+07:00',
                'updated_at' => '2026-11-27T11:12:00+07:00',
                'sla' => ['state' => 'none', 'label' => 'Dibatalkan'],
                'locked_by' => null,
                'locked_at' => null,
                'comments' => 0,
            ],
            [
                'id' => 'TK-2026-011',
                'code' => 'TK-2026-011',
                'computer' => 'PC-11',
                'lab' => 'Lab Jaringan',
                'lab_id' => 'lab-2',
                'reporter' => 'Fajar Nugroho',
                'reporter_role' => 'Asisten Lab',
                'technician' => 'Agus Wijaya',
                'priority' => 'kritis',
                'status' => 'closed',
                'description' => 'Monitor berkedip dan mati total setelah 5 menit. Sudah coba kabel power lain.',
                'created_at' => '2026-11-24T09:30:00+07:00',
                'updated_at' => '2026-11-25T16:00:00+07:00',
                'sla' => ['state' => 'done', 'label' => 'Selesai 25 Nov'],
                'locked_by' => null,
                'locked_at' => null,
                'comments' => 4,
                'action_taken' => 'Penggantian monitor cadangan dan pengujian warna.',
                'spare_parts' => 'Monitor LED 21,5" (1 unit)',
                'resolution' => 'diperbaiki',
            ],
            [
                'id' => 'TK-2026-012',
                'code' => 'TK-2026-012',
                'computer' => 'PC-22',
                'lab' => 'Lab Multimedia',
                'lab_id' => 'lab-3',
                'reporter' => 'Nabila Putri',
                'reporter_role' => 'Asisten Lab',
                'technician' => 'Budi Santoso',
                'priority' => 'tinggi',
                'status' => 'resolved',
                'description' => 'Audio tidak keluar dari speaker maupun headphone. Driver sudah diinstal ulang.',
                'created_at' => '2026-12-01T13:00:00+07:00',
                'updated_at' => '2026-12-03T11:20:00+07:00',
                'sla' => ['state' => 'done', 'label' => 'Selesai hari ini'],
                'locked_by' => null,
                'locked_at' => null,
                'comments' => 2,
                'action_taken' => 'Penggantian kabel audio internal dan pembaruan driver.',
                'spare_parts' => 'Kabel audio (1 unit)',
                'resolution' => 'diperbaiki',
            ],
            [
                'id' => 'TK-2026-013',
                'code' => 'TK-2026-013',
                'computer' => 'PC-29',
                'lab' => 'Lab Pemrograman',
                'lab_id' => 'lab-4',
                'reporter' => 'Rizky Ramadhan',
                'reporter_role' => 'Asisten Lab',
                'technician' => null,
                'priority' => 'sedang',
                'status' => 'open',
                'description' => 'PC lambat saat membuka aplikasi, booting lebih dari 5 menit.',
                'created_at' => '2026-12-03T08:25:00+07:00',
                'updated_at' => '2026-12-03T08:25:00+07:00',
                'sla' => ['state' => 'safe', 'label' => 'Sisa 3 hari kerja'],
                'locked_by' => null,
                'locked_at' => null,
                'comments' => 0,
            ],
            [
                'id' => 'TK-2026-014',
                'code' => 'TK-2026-014',
                'computer' => 'PC-02',
                'lab' => 'Lab Komputer 1',
                'lab_id' => 'lab-1',
                'reporter' => 'Dinda Maharani',
                'reporter_role' => 'Asisten Lab',
                'technician' => 'Budi Santoso',
                'priority' => 'rendah',
                'status' => 'closed',
                'description' => 'Kipas CPU berbunyi kasar dan bergetar.',
                'created_at' => '2026-11-19T10:00:00+07:00',
                'updated_at' => '2026-11-20T13:45:00+07:00',
                'sla' => ['state' => 'done', 'label' => 'Selesai 20 Nov'],
                'locked_by' => null,
                'locked_at' => null,
                'comments' => 1,
                'action_taken' => 'Pembersihan dan pelumasan kipas CPU.',
                'spare_parts' => 'Tidak ada',
                'resolution' => 'diperbaiki',
            ],
            [
                'id' => 'TK-2026-015',
                'code' => 'TK-2026-015',
                'computer' => 'PC-18',
                'lab' => 'Lab Jaringan',
                'lab_id' => 'lab-2',
                'reporter' => 'Fajar Nugroho',
                'reporter_role' => 'Asisten Lab',
                'technician' => 'Agus Wijaya',
                'priority' => 'sedang',
                'status' => 'waiting_sparepart',
                'description' => 'Keyboard dan mouse tidak terdeteksi setelah update sistem.',
                'created_at' => '2026-11-29T09:15:00+07:00',
                'updated_at' => '2026-11-29T15:00:00+07:00',
                'sla' => ['state' => 'paused', 'label' => 'SLA berhenti · menunggu suku cadang'],
                'locked_by' => null,
                'locked_at' => null,
                'comments' => 3,
                'waiting_reason' => 'Port PS/2 pada motherboard tidak mendeteksi perangkat. Perlu adaptor USB to PS/2.',
                'spare_estimate' => 'Adaptor USB to PS/2 (2 unit)',
            ],
            [
                'id' => 'TK-2026-016',
                'code' => 'TK-2026-016',
                'computer' => 'PC-24',
                'lab' => 'Lab Multimedia',
                'lab_id' => 'lab-3',
                'reporter' => 'Nabila Putri',
                'reporter_role' => 'Asisten Lab',
                'technician' => null,
                'priority' => 'rendah',
                'status' => 'cancelled',
                'description' => 'Laporan duplikat, tiket sudah dibuat sebelumnya.',
                'created_at' => '2026-11-26T14:10:00+07:00',
                'updated_at' => '2026-11-26T14:20:00+07:00',
                'sla' => ['state' => 'none', 'label' => 'Dibatalkan'],
                'locked_by' => null,
                'locked_at' => null,
                'comments' => 0,
            ],
            [
                'id' => 'TK-2026-017',
                'code' => 'TK-2026-017',
                'computer' => 'PC-30',
                'lab' => 'Lab Pemrograman',
                'lab_id' => 'lab-4',
                'reporter' => 'Rizky Ramadhan',
                'reporter_role' => 'Asisten Lab',
                'technician' => null,
                'priority' => 'tinggi',
                'status' => 'open',
                'description' => 'Port USB belakang tidak berfungsi untuk flashdisk.',
                'created_at' => '2026-12-03T09:05:00+07:00',
                'updated_at' => '2026-12-03T09:05:00+07:00',
                'sla' => ['state' => 'safe', 'label' => 'Sisa 4 hari kerja'],
                'locked_by' => null,
                'locked_at' => null,
                'comments' => 0,
            ],
            [
                'id' => 'TK-2026-018',
                'code' => 'TK-2026-018',
                'computer' => 'PC-06',
                'lab' => 'Lab Komputer 1',
                'lab_id' => 'lab-1',
                'reporter' => 'Rani Puspitasari',
                'reporter_role' => 'Asisten Lab',
                'technician' => 'Budi Santoso',
                'priority' => 'sedang',
                'status' => 'resolved',
                'description' => 'Aplikasi praktikum crash saat dijalankan, muncul error runtime.',
                'created_at' => '2026-11-30T08:30:00+07:00',
                'updated_at' => '2026-12-03T09:45:00+07:00',
                'sla' => ['state' => 'done', 'label' => 'Selesai hari ini'],
                'locked_by' => null,
                'locked_at' => null,
                'comments' => 2,
                'action_taken' => 'Instalasi ulang runtime aplikasi praktikum versi 4.2.',
                'spare_parts' => 'Tidak ada',
                'resolution' => 'diperbaiki',
            ],
        ];
    }

    public static function users(): array
    {
        return [
            ['id' => 'u-01', 'name' => 'Rani Puspitasari', 'username' => 'rani.puspita', 'email' => 'rani@lab.ac.id', 'roles' => ['asisten'], 'status' => 'active', 'last_login' => '2026-12-03T07:45:00+07:00', 'lab' => 'Lab Komputer 1'],
            ['id' => 'u-02', 'name' => 'Dinda Maharani', 'username' => 'dinda.maharani', 'email' => 'dinda@lab.ac.id', 'roles' => ['asisten'], 'status' => 'active', 'last_login' => '2026-12-02T15:10:00+07:00', 'lab' => 'Lab Komputer 1'],
            ['id' => 'u-03', 'name' => 'Fajar Nugroho', 'username' => 'fajar.nugroho', 'email' => 'fajar@lab.ac.id', 'roles' => ['asisten'], 'status' => 'active', 'last_login' => '2026-12-03T08:20:00+07:00', 'lab' => 'Lab Jaringan'],
            ['id' => 'u-04', 'name' => 'Nabila Putri', 'username' => 'nabila.putri', 'email' => 'nabila@lab.ac.id', 'roles' => ['asisten'], 'status' => 'active', 'last_login' => '2026-12-02T13:35:00+07:00', 'lab' => 'Lab Multimedia'],
            ['id' => 'u-05', 'name' => 'Rizky Ramadhan', 'username' => 'rizky.ramadhan', 'email' => 'rizky@lab.ac.id', 'roles' => ['asisten'], 'status' => 'active', 'last_login' => '2026-12-03T08:05:00+07:00', 'lab' => 'Lab Pemrograman'],
            ['id' => 'u-06', 'name' => 'Budi Santoso', 'username' => 'budi.santoso', 'email' => 'budi@lab.ac.id', 'roles' => ['teknisi'], 'status' => 'active', 'last_login' => '2026-12-03T09:30:00+07:00', 'lab' => 'Lab Komputer 1'],
            ['id' => 'u-07', 'name' => 'Agus Wijaya', 'username' => 'agus.wijaya', 'email' => 'agus@lab.ac.id', 'roles' => ['teknisi'], 'status' => 'active', 'last_login' => '2026-12-03T09:05:00+07:00', 'lab' => 'Lab Jaringan'],
            ['id' => 'u-08', 'name' => 'Dr. Ahmad Fauzi', 'username' => 'ahmad.fauzi', 'email' => 'ahmad@lab.ac.id', 'roles' => ['kepala_lab'], 'status' => 'active', 'last_login' => '2026-12-03T07:20:00+07:00', 'lab' => 'Kepala Lab'],
            ['id' => 'u-09', 'name' => 'Siti Nurhaliza', 'username' => 'siti.nurhaliza', 'email' => 'siti@lab.ac.id', 'roles' => ['super_admin'], 'status' => 'active', 'last_login' => '2026-12-03T06:55:00+07:00', 'lab' => 'Administrator'],
            ['id' => 'u-10', 'name' => 'Yoga Pratama', 'username' => 'yoga.pratama', 'email' => 'yoga@lab.ac.id', 'roles' => [], 'status' => 'pending', 'last_login' => null, 'lab' => 'Lab Pemrograman'],
            ['id' => 'u-11', 'name' => 'Lestari Wulandari', 'username' => 'lestari.wulandari', 'email' => 'lestari@lab.ac.id', 'roles' => [], 'status' => 'pending', 'last_login' => null, 'lab' => 'Lab Multimedia'],
            ['id' => 'u-12', 'name' => 'Hendra Gunawan', 'username' => 'hendra.gunawan', 'email' => 'hendra@lab.ac.id', 'roles' => ['teknisi'], 'status' => 'inactive', 'last_login' => '2026-10-18T11:40:00+07:00', 'lab' => 'Lab Komputer 1'],
        ];
    }

    public static function slaPolicies(): array
    {
        return [
            ['priority' => 'kritis', 'label' => 'Kritis', 'days' => 1, 'warning' => 75, 'example' => 'Senin 08.00 → Selasa 16.00'],
            ['priority' => 'tinggi', 'label' => 'Tinggi', 'days' => 2, 'warning' => 80, 'example' => 'Senin 08.00 → Rabu 16.00'],
            ['priority' => 'sedang', 'label' => 'Sedang', 'days' => 3, 'warning' => 80, 'example' => 'Senin 08.00 → Kamis 16.00'],
            ['priority' => 'rendah', 'label' => 'Rendah', 'days' => 5, 'warning' => 85, 'example' => 'Senin 08.00 → Senin depan 16.00'],
        ];
    }

    public static function notifications(): array
    {
        return [
            [
                'icon' => 'check-circle',
                'tone' => 'green',
                'title' => 'Tiket TK-2026-018 menunggu konfirmasi Anda',
                'body' => 'Teknisi menandai perbaikan selesai. Konfirmasi untuk menutup tiket.',
                'at' => '2026-12-03T09:45:00+07:00',
                'ticket' => 'TK-2026-018',
                'state' => 'resolved',
            ],
            [
                'icon' => 'message-square',
                'tone' => 'blue',
                'title' => 'Komentar baru pada TK-2026-007',
                'body' => 'Budi Santoso: RAM kotor, sudah dibersihkan. Sistem berhasil boot.',
                'at' => '2026-12-03T13:20:00+07:00',
                'ticket' => 'TK-2026-007',
            ],
            [
                'icon' => 'alert-triangle',
                'tone' => 'red',
                'title' => 'SLA terlewati: TK-2026-006',
                'body' => 'Tiket Kritis di PC-26 melewati target 1 hari kerja.',
                'at' => '2026-12-02T16:20:00+07:00',
                'ticket' => 'TK-2026-006',
            ],
        ];
    }

    public static function todayLabel(): string
    {
        return 'Kamis, 3 Desember 2026';
    }

    public static function navFor(string $role): array
    {
        $nav = [
            'asisten' => [
                ['group' => 'Utama', 'items' => [
                    ['label' => 'Dasbor', 'route' => 'dashboard.role', 'params' => ['role' => 'asisten'], 'icon' => 'layout-dashboard', 'active' => 'dashboard.asisten'],
                ]],
                ['group' => 'Tiket', 'items' => [
                    ['label' => 'Tiket Saya', 'route' => 'tickets.index', 'params' => ['scope' => 'mine'], 'icon' => 'ticket', 'active' => 'tickets.index'],
                    ['label' => 'Lapor Kerusakan', 'route' => 'tickets.create', 'icon' => 'plus', 'active' => 'tickets.create'],
                ]],
                ['group' => 'Referensi', 'items' => [
                    ['label' => 'Panduan Pelaporan', 'route' => 'tickets.index', 'icon' => 'info', 'active' => 'panduan'],
                ]],
            ],
            'teknisi' => [
                ['group' => 'Utama', 'items' => [
                    ['label' => 'Dasbor', 'route' => 'dashboard.role', 'params' => ['role' => 'teknisi'], 'icon' => 'layout-dashboard', 'active' => 'dashboard.teknisi'],
                ]],
                ['group' => 'Tiket', 'items' => [
                    ['label' => 'Antrean Tiket', 'route' => 'tickets.index', 'params' => ['scope' => 'queue'], 'icon' => 'ticket', 'active' => 'tickets.index', 'badge_key' => 'queue'],
                    ['label' => 'Semua Tiket', 'route' => 'tickets.index', 'icon' => 'history', 'active' => 'tickets.all'],
                ]],
                ['group' => 'Referensi', 'items' => [
                    ['label' => 'Master Lab & PC', 'route' => 'master.index', 'icon' => 'monitor', 'active' => 'master.index'],
                ]],
            ],
            'kepala_lab' => [
                ['group' => 'Utama', 'items' => [
                    ['label' => 'Dasbor', 'route' => 'dashboard.role', 'params' => ['role' => 'kepala_lab'], 'icon' => 'layout-dashboard', 'active' => 'dashboard.kepala_lab'],
                ]],
                ['group' => 'Tiket', 'items' => [
                    ['label' => 'Daftar Tiket', 'route' => 'tickets.index', 'icon' => 'ticket', 'active' => 'tickets.index', 'badge_key' => 'overdue'],
                    ['label' => 'Lapor Kerusakan', 'route' => 'tickets.create', 'icon' => 'plus', 'active' => 'tickets.create'],
                ]],
                ['group' => 'Master Data', 'items' => [
                    ['label' => 'Lab & PC', 'route' => 'master.index', 'icon' => 'monitor', 'active' => 'master.index'],
                    ['label' => 'Pengaturan SLA', 'route' => 'sla.index', 'icon' => 'timer', 'active' => 'sla.index'],
                ]],
            ],
            'super_admin' => [
                ['group' => 'Utama', 'items' => [
                    ['label' => 'Dasbor', 'route' => 'dashboard.role', 'params' => ['role' => 'super_admin'], 'icon' => 'layout-dashboard', 'active' => 'dashboard.super_admin'],
                ]],
                ['group' => 'Operasional', 'items' => [
                    ['label' => 'Daftar Tiket', 'route' => 'tickets.index', 'icon' => 'ticket', 'active' => 'tickets.index', 'badge_key' => 'overdue'],
                    ['label' => 'Lab & PC', 'route' => 'master.index', 'icon' => 'monitor', 'active' => 'master.index'],
                ]],
                ['group' => 'Administrasi', 'items' => [
                    ['label' => 'Manajemen Pengguna', 'route' => 'users.index', 'icon' => 'users', 'active' => 'users.index', 'badge_key' => 'pending_users'],
                    ['label' => 'Pengaturan SLA', 'route' => 'sla.index', 'icon' => 'timer', 'active' => 'sla.index'],
                ]],
            ],
        ];

        return $nav[$role] ?? $nav['asisten'];
    }

    public static function stats(): array
    {
        $tickets = self::tickets();
        $users = self::users();
        $computers = self::computers();
        $mine = array_values(array_filter($tickets, fn (array $ticket) => $ticket['reporter'] === 'Rani Puspitasari'));
        $active = array_values(array_filter($tickets, fn (array $ticket) => self::isActive($ticket)));

        $countByStatus = fn (string $status) => count(array_filter($tickets, fn (array $ticket) => $ticket['status'] === $status));

        return [
            'open' => $countByStatus('open'),
            'in_progress' => $countByStatus('in_progress'),
            'waiting' => $countByStatus('waiting_sparepart'),
            'resolved' => $countByStatus('resolved'),
            'closed' => $countByStatus('closed'),
            'cancelled' => $countByStatus('cancelled'),
            'active' => count($active),
            'overdue' => count(array_filter($tickets, fn (array $ticket) => ($ticket['sla']['state'] ?? null) === 'overdue')),
            'risk' => count(array_filter($tickets, fn (array $ticket) => ($ticket['sla']['state'] ?? null) === 'risk')),
            'mine_active' => count(array_filter($mine, fn (array $ticket) => self::isActive($ticket))),
            'mine_resolved' => count(array_filter($mine, fn (array $ticket) => $ticket['status'] === 'resolved')),
            'mine_total' => count($mine),
            'mine_done' => count(array_filter($mine, fn (array $ticket) => in_array($ticket['status'], ['resolved', 'closed'], true))),
            'computers' => count($computers),
            'computers_broken' => count(array_filter($computers, fn (array $computer) => $computer['status'] === 'rusak')),
            'permanent' => count(array_filter($computers, fn (array $computer) => $computer['condition'] === 'rusak_permanen')),
            'labs' => count(self::labs()),
            'users' => count($users),
            'users_active' => count(array_filter($users, fn (array $user) => $user['status'] === 'active')),
            'users_pending' => count(array_filter($users, fn (array $user) => $user['status'] === 'pending')),
            'users_inactive' => count(array_filter($users, fn (array $user) => $user['status'] === 'inactive')),
            'queue' => $countByStatus('open'),
            'pending_users' => count(array_filter($users, fn (array $user) => $user['status'] === 'pending')),
        ];
    }

    public static function isActive(array $ticket): bool
    {
        return in_array($ticket['status'], ['open', 'in_progress', 'waiting_sparepart'], true);
    }

    public static function findTicket(string $code): ?array
    {
        foreach (self::tickets() as $ticket) {
            if ($ticket['code'] === $code) {
                return $ticket;
            }
        }

        return null;
    }

    public static function activeTicketFor(string $code): ?array
    {
        foreach (self::tickets() as $ticket) {
            if ($ticket['computer'] === $code && self::isActive($ticket)) {
                return $ticket;
            }
        }

        return null;
    }

    public static function sortByPriority(array $tickets): array
    {
        $rank = ['kritis' => 0, 'tinggi' => 1, 'sedang' => 2, 'rendah' => 3];

        usort($tickets, function (array $a, array $b) use ($rank) {
            $priority = ($rank[$a['priority']] ?? 9) <=> ($rank[$b['priority']] ?? 9);

            return $priority !== 0 ? $priority : strcmp($b['created_at'], $a['created_at']);
        });

        return $tickets;
    }

    public static function sortByUpdated(array $tickets): array
    {
        usort($tickets, fn (array $a, array $b) => strcmp($b['updated_at'], $a['updated_at']));

        return $tickets;
    }

    public static function formatDate(?string $iso): string
    {
        if (! $iso) {
            return '—';
        }

        $date = new \DateTimeImmutable($iso);

        return $date->format('j').' '.self::MONTHS[(int) $date->format('n') - 1].' '.$date->format('Y');
    }

    public static function formatDateTime(?string $iso): string
    {
        if (! $iso) {
            return '—';
        }

        $date = new \DateTimeImmutable($iso);

        return self::formatDate($iso).' · '.$date->format('H.i');
    }

    public static function formatRelative(?string $iso): string
    {
        if (! $iso) {
            return '—';
        }

        $diff = (new \DateTimeImmutable(self::TODAY))->getTimestamp() - (new \DateTimeImmutable($iso))->getTimestamp();
        $days = $diff / 86400;

        if ($days < 0) {
            return self::formatDate($iso);
        }
        if ($days < 0.05) {
            return 'Baru saja';
        }
        if ($days < 1) {
            return 'Hari ini';
        }
        if ($days < 2) {
            return 'Kemarin';
        }
        if ($days < 7) {
            return (int) floor($days).' hari lalu';
        }

        return self::formatDate($iso);
    }

    public static function initials(string $name): string
    {
        $name = preg_replace('/^(Dr\.|Ir\.|Drs\.)\s+/i', '', $name) ?? $name;
        $parts = array_values(array_filter(preg_split('/\s+/', $name) ?: []));
        $initials = '';

        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= mb_substr($part, 0, 1);
        }

        return mb_strtoupper($initials);
    }

    public static function avatarColor(string $name): string
    {
        $colors = ['bg-navy-600', 'bg-[#EA580C]', 'bg-[#16A34A]', 'bg-[#7C3AED]', 'bg-[#0F766E]', 'bg-[#B45309]'];
        $sum = array_sum(array_map('ord', str_split($name)));

        return $colors[$sum % count($colors)];
    }

    public static function roleLabel(string $role): string
    {
        return self::roles()[$role]['label'] ?? $role;
    }

    public static function roleKeyFromLabel(string $label): string
    {
        foreach (self::roles() as $key => $role) {
            if ($role['label'] === $label) {
                return $key;
            }
        }

        return 'asisten';
    }
}
