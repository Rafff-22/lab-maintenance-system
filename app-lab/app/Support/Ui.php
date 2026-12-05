<?php

namespace App\Support;

use App\Models\Role;
use Illuminate\Support\Carbon;

/**
 * Metadata presentasi (label, warna, navigasi) yang dipakai bersama oleh
 * komponen Blade dan Livewire. Tidak ada data contoh di kelas ini.
 */
class Ui
{
    /**
     * @return array<string, array{label: string, chip: string}>
     */
    public static function roles(): array
    {
        return [
            Role::ASISTEN => [
                'name' => Role::ASISTEN,
                'label' => 'Asisten Lab',
                'chip' => 'bg-blue-50 text-blue-700 ring-blue-200',
            ],
            Role::TEKNISI => [
                'name' => Role::TEKNISI,
                'label' => 'Teknisi',
                'chip' => 'bg-orange-50 text-[#C2410C] ring-orange-200',
            ],
            Role::KEPALA_LAB => [
                'name' => Role::KEPALA_LAB,
                'label' => 'Kepala Lab',
                'chip' => 'bg-navy-50 text-navy-700 ring-navy-200',
            ],
            Role::SUPER_ADMIN => [
                'name' => Role::SUPER_ADMIN,
                'label' => 'Super Admin',
                'chip' => 'bg-slate-100 text-slate-700 ring-slate-200',
            ],
        ];
    }

    /**
     * @return array<string, array<string, string>>
     */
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

    /**
     * @return array<string, array<string, string>>
     */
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

    /**
     * @return array<string, array<string, string>>
     */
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

    /**
     * @return array<int, array{group: string, items: array<int, array<string, mixed>>}>
     */
    public static function navFor(string $role): array
    {
        $nav = [
            Role::ASISTEN => [
                ['group' => 'Utama', 'items' => [
                    ['label' => 'Dasbor', 'route' => 'dashboard', 'icon' => 'layout-dashboard', 'active' => 'dashboard.'.Role::ASISTEN],
                ]],
                ['group' => 'Tiket', 'items' => [
                    ['label' => 'Tiket Saya', 'route' => 'tickets.index', 'params' => ['scope' => 'mine'], 'icon' => 'ticket', 'active' => 'tickets.index'],
                    ['label' => 'Lapor Kerusakan', 'route' => 'tickets.create', 'icon' => 'plus', 'active' => 'tickets.create'],
                ]],
            ],
            Role::TEKNISI => [
                ['group' => 'Utama', 'items' => [
                    ['label' => 'Dasbor', 'route' => 'dashboard', 'icon' => 'layout-dashboard', 'active' => 'dashboard.'.Role::TEKNISI],
                ]],
                ['group' => 'Tiket', 'items' => [
                    ['label' => 'Antrean Tiket', 'route' => 'tickets.index', 'params' => ['scope' => 'queue'], 'icon' => 'ticket', 'active' => 'tickets.index', 'badge_key' => 'queue'],
                    ['label' => 'Semua Tiket', 'route' => 'tickets.index', 'icon' => 'history', 'active' => 'tickets.all'],
                ]],
                ['group' => 'Referensi', 'items' => [
                    ['label' => 'Master Lab & PC', 'route' => 'master.index', 'icon' => 'monitor', 'active' => 'master.index'],
                ]],
            ],
            Role::KEPALA_LAB => [
                ['group' => 'Utama', 'items' => [
                    ['label' => 'Dasbor', 'route' => 'dashboard', 'icon' => 'layout-dashboard', 'active' => 'dashboard.'.Role::KEPALA_LAB],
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
            Role::SUPER_ADMIN => [
                ['group' => 'Utama', 'items' => [
                    ['label' => 'Dasbor', 'route' => 'dashboard', 'icon' => 'layout-dashboard', 'active' => 'dashboard.'.Role::SUPER_ADMIN],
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

        return $nav[$role] ?? $nav[Role::ASISTEN];
    }

    public static function todayLabel(): string
    {
        return now()->locale('id')->translatedFormat('l, j F Y');
    }

    public static function formatDate(?string $iso): string
    {
        if (! $iso) {
            return '—';
        }

        return Carbon::parse($iso)->locale('id')->translatedFormat('j M Y');
    }

    public static function formatDateTime(?string $iso): string
    {
        if (! $iso) {
            return '—';
        }

        return Carbon::parse($iso)->locale('id')->translatedFormat('j M Y · H.i');
    }

    public static function formatRelative(?string $iso): string
    {
        if (! $iso) {
            return '—';
        }

        $date = Carbon::parse($iso);

        if ($date->isFuture()) {
            return self::formatDate($iso);
        }

        return match (true) {
            $date->diffInMinutes(now()) < 1 => 'Baru saja',
            $date->isToday() => 'Hari ini',
            $date->isYesterday() => 'Kemarin',
            $date->diffInDays(now()) < 7 => (int) $date->diffInDays(now()).' hari lalu',
            default => self::formatDate($iso),
        };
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

        return Role::ASISTEN;
    }
}
