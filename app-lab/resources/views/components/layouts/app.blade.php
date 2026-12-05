@php
    use App\Services\DashboardService;
    use App\Support\Ui;

    $currentUser = auth()->user();
    $role = $role ?? $currentUser?->dashboardRole() ?? 'asisten';
    $title = $title ?? 'Dasbor';
    $subtitle = $subtitle ?? '';
    $page = $page ?? '';
    $user = [
        'name' => $currentUser?->name ?? 'Pengguna',
        'email' => $currentUser?->email ?? '',
        'role_label' => Ui::roleLabel($role),
    ];
    $nav = Ui::navFor($role);
    $badgeCounts = $currentUser ? app(DashboardService::class)->navigationBadges($currentUser) : [];
    $notifications = $currentUser
        ? $currentUser->notifications()->limit(8)->get()->map(fn ($notification): array => [
            'id' => $notification->id,
            'title' => $notification->data['title'] ?? 'Notifikasi',
            'body' => $notification->data['body'] ?? '',
            'tone' => $notification->data['tone'] ?? 'blue',
            'icon' => $notification->data['icon'] ?? 'bell',
            'at' => $notification->created_at?->toIso8601String(),
            'read' => $notification->read_at !== null,
        ])
        : collect();
    $unreadCount = $currentUser ? $currentUser->unreadNotifications()->count() : 0;
@endphp
<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — LabCare</title>
    <meta name="description" content="Sistem Pemeliharaan Perangkat Keras Lab Komputer.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-canvas font-sans text-ink antialiased">
{{-- Indikator muat global saat Livewire memproses permintaan. --}}
<div wire:loading.delay class="fixed inset-x-0 top-0 z-[999] h-0.5 overflow-hidden bg-navy-100" aria-hidden="true">
    <div class="h-full w-full animate-pulse bg-navy-600"></div>
</div>
<div x-data="{ sidebar: false, toasts: [] }" @keydown.escape.window="sidebar = false"
     @notify.window="toasts.push({ message: $event.detail.message, type: $event.detail.type || 'success' }); setTimeout(() => toasts.shift(), 4200)">
    <div class="min-h-screen lg:pl-64">
        {{-- Sidebar --}}
        <aside
            class="fixed inset-y-0 left-0 z-40 w-64 -translate-x-full transition-transform duration-200 ease-out lg:translate-x-0"
            :class="sidebar ? 'translate-x-0' : '-translate-x-full'"
            aria-label="Navigasi utama"
        >
            <div class="flex h-full flex-col bg-navy-900 text-white shadow-2xl">
                <div class="border-b border-white/10 px-5 pb-5 pt-6">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-lg">
                        <span class="grid h-10 w-10 place-items-center rounded-xl bg-white/10 text-[20px] text-emerald-300 ring-1 ring-inset ring-white/15">
                            <x-ui.icon name="monitor" />
                        </span>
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

                <nav class="no-scrollbar flex-1 overflow-y-auto px-3 pb-6 pt-2" aria-label="Menu {{ $user['role_label'] }}">
                    @foreach ($nav as $group)
                        <div class="mt-5 first:mt-0">
                            <p class="px-3 pb-2 text-[10px] font-bold uppercase tracking-[0.16em] text-white/30">{{ $group['group'] }}</p>
                            <div class="space-y-1">
                                @foreach ($group['items'] as $item)
                                    @php
                                        $active = ($item['active'] ?? '') === $page;
                                        $badge = isset($item['badge_key']) ? ($badgeCounts[$item['badge_key']] ?? 0) : 0;
                                        $href = route($item['route'], $item['params'] ?? []);
                                    @endphp
                                    <a href="{{ $href }}"
                                       class="group flex items-center gap-3 rounded-lg px-3 py-2 text-[13px] font-medium transition {{ $active ? 'bg-white/10 text-white ring-1 ring-inset ring-white/10' : 'text-white/55 hover:bg-white/[0.06] hover:text-white' }}">
                                        <span class="text-[17px] {{ $active ? 'text-emerald-300' : 'text-white/40 group-hover:text-white/75' }}">
                                            <x-ui.icon :name="$item['icon']" />
                                        </span>
                                        <span class="flex-1">{{ $item['label'] }}</span>
                                        @if ($badge)
                                            <span class="grid h-5 min-w-5 place-items-center rounded-full px-1 text-[10px] font-bold {{ $item['badge_key'] === 'overdue' ? 'bg-[#DC2626] text-white' : 'bg-white/10 text-white/75' }}">{{ $badge }}</span>
                                        @endif
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </nav>

                <div class="border-t border-white/10 p-3">
                    <div class="flex items-center gap-2.5 rounded-xl bg-white/[0.04] px-2.5 py-2.5 ring-1 ring-inset ring-white/10">
                        <x-ui.avatar :name="$user['name']" size="h-9 w-9 text-[11px]" />
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-xs font-bold text-white">{{ $user['name'] }}</p>
                            <p class="truncate text-[10px] text-white/45">{{ $user['role_label'] }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="grid h-8 w-8 place-items-center rounded-lg text-[16px] text-white/45 transition hover:bg-white/10 hover:text-white" title="Keluar" aria-label="Keluar dari akun">
                                <x-ui.icon name="log-out" />
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        {{-- Overlay mobile --}}
        <div x-show="sidebar" x-transition.opacity @click="sidebar = false" class="fixed inset-0 z-30 bg-navy-950/60 backdrop-blur-sm lg:hidden" aria-hidden="true"></div>

        <div class="flex min-h-screen flex-col">
            {{-- Topbar --}}
            <header class="sticky top-0 z-20 border-b border-slate-200/80 bg-canvas/85 backdrop-blur-md">
                <div class="flex h-16 items-center gap-2 px-4 sm:gap-3 sm:px-6 lg:px-8" x-data="{ notif: false, menu: false }" @click.outside="notif = false; menu = false">
                    <button type="button" @click="sidebar = !sidebar" class="grid h-9 w-9 shrink-0 place-items-center rounded-lg border border-slate-200 bg-white text-[18px] text-slate-600 transition hover:text-navy-600 lg:hidden" aria-label="Buka menu navigasi" :aria-expanded="sidebar">
                        <x-ui.icon name="menu" />
                    </button>

                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-1.5 text-[10.5px] font-medium text-slate-400">
                            <a href="{{ route('dashboard') }}" class="hidden hover:text-navy-600 sm:inline">{{ $user['role_label'] }}</a>
                            <span class="hidden sm:inline">/</span>
                            <span class="truncate text-slate-500">{{ $subtitle ?: 'Ruang kerja' }}</span>
                        </div>
                        <h1 class="truncate text-[14px] font-extrabold tracking-tight text-navy-900 sm:text-[15px]">{{ $title }}</h1>
                    </div>

                    <form action="{{ route('tickets.index') }}" method="get" class="hidden md:block" role="search">
                        <div class="relative">
                            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[15px] text-slate-400"><x-ui.icon name="search" /></span>
                            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari tiket, PC, atau pelapor…" aria-label="Cari tiket, PC, atau pelapor" class="h-9 w-56 rounded-lg border border-slate-200 bg-white pl-9 pr-8 text-[12px] text-ink shadow-sm transition placeholder:text-slate-400 focus:border-navy-300 focus:outline-none lg:w-64">
                        </div>
                    </form>

                    <div class="relative">
                        <button type="button" @click="notif = !notif; menu = false" class="relative grid h-9 w-9 place-items-center rounded-lg border border-slate-200 bg-white text-[17px] text-slate-500 shadow-sm transition hover:text-navy-600" aria-label="Notifikasi" :aria-expanded="notif">
                            <x-ui.icon name="bell" />
                            @if ($unreadCount > 0)
                                <span class="absolute -right-0.5 -top-0.5 grid h-4 min-w-4 place-items-center rounded-full bg-[#DC2626] px-1 text-[9px] font-bold text-white ring-2 ring-canvas">{{ $unreadCount }}</span>
                            @endif
                        </button>
                        <div x-show="notif" x-transition x-cloak class="absolute right-0 top-full mt-2 w-[21rem] max-w-[calc(100vw-2rem)] overflow-hidden rounded-xl border border-slate-200 bg-white shadow-lift" aria-label="Daftar notifikasi">
                            <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                                <p class="text-[12px] font-bold text-navy-900">Notifikasi</p>
                                <form method="POST" action="{{ route('notifications.read-all') }}">
                                    @csrf
                                    <button type="submit" class="text-[10.5px] font-semibold text-navy-600 hover:text-navy-800">Tandai semua dibaca</button>
                                </form>
                            </div>
                            <div class="max-h-[22rem] overflow-y-auto thin-scrollbar">
                                @forelse ($notifications as $notif)
                                    @php
                                        $tone = ['green' => 'bg-emerald-50 text-emerald-600', 'blue' => 'bg-blue-50 text-blue-600', 'red' => 'bg-red-50 text-[#DC2626]'][$notif['tone']] ?? 'bg-slate-100 text-slate-500';
                                    @endphp
                                    <a href="{{ route('notifications.open', $notif['id']) }}" class="flex gap-3 border-b border-slate-100 px-4 py-3 transition hover:bg-slate-50 {{ $notif['read'] ? 'opacity-70' : '' }}">
                                        <span class="mt-0.5 grid h-8 w-8 shrink-0 place-items-center rounded-lg text-[16px] {{ $tone }}"><x-ui.icon :name="$notif['icon']" /></span>
                                        <span class="min-w-0 flex-1">
                                            <span class="block text-[12px] font-semibold leading-snug text-navy-900">{{ $notif['title'] }}</span>
                                            <span class="mt-0.5 block line-clamp-2 text-[11px] leading-relaxed text-slate-500">{{ $notif['body'] }}</span>
                                            <span class="mt-1 block text-[10px] font-medium text-slate-400">{{ Ui::formatRelative($notif['at']) }}</span>
                                        </span>
                                    </a>
                                @empty
                                    <p class="px-4 py-6 text-center text-[11px] text-slate-400">Belum ada notifikasi.</p>
                                @endforelse
                            </div>
                            <a href="{{ route('tickets.index', ['scope' => 'queue']) }}" class="block bg-slate-50 px-4 py-2.5 text-center text-[11px] font-semibold text-navy-600 hover:bg-slate-100">Lihat semua antrean</a>
                        </div>
                    </div>

                    <div class="relative">
                        <button type="button" @click="menu = !menu; notif = false" class="flex items-center gap-2 rounded-lg border border-transparent py-1 pl-1 pr-1 transition hover:bg-white sm:border-slate-200 sm:bg-white sm:pr-2.5" aria-label="Menu akun" :aria-expanded="menu">
                            <x-ui.avatar :name="$user['name']" size="h-8 w-8 text-[10px]" />
                            <span class="hidden text-left sm:block">
                                <span class="block max-w-[8rem] truncate text-[11px] font-bold leading-tight text-navy-900">{{ $user['name'] }}</span>
                                <span class="block text-[9.5px] font-medium text-slate-400">{{ $user['role_label'] }}</span>
                            </span>
                            <span class="hidden text-[13px] text-slate-400 sm:block"><x-ui.icon name="chevron-down" /></span>
                        </button>
                        <div x-show="menu" x-transition x-cloak class="absolute right-0 top-full mt-2 w-60 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-lift">
                            <div class="border-b border-slate-100 px-4 py-3">
                                <p class="text-xs font-bold text-navy-900">{{ $user['name'] }}</p>
                                <p class="mt-0.5 truncate text-[11px] text-slate-500">{{ $user['email'] }}</p>
                                <span class="mt-2 inline-flex"><x-ui.role-chip :role="$role" /></span>
                            </div>
                            <div class="p-1.5">
                                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-[12px] font-medium text-slate-600 hover:bg-slate-50 hover:text-navy-700"><x-ui.icon name="layout-dashboard" /> Dasbor</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-[12px] font-medium text-[#B91C1C] hover:bg-red-50"><x-ui.icon name="log-out" /> Keluar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 px-4 py-5 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-[1400px] space-y-5">
                    {{ $slot }}
                </div>
            </main>

            <footer class="mt-auto border-t border-slate-200 px-4 py-5 sm:px-6 lg:px-8">
                <div class="flex flex-col gap-2 text-[10.5px] text-slate-400 sm:flex-row sm:items-center sm:justify-between">
                    <p><span class="font-semibold text-slate-500">LabCare</span> · Sistem Pemeliharaan Perangkat Keras Lab Komputer</p>
                    <p class="flex items-center gap-2">
                        <span class="inline-flex items-center gap-1"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Sistem aktif</span>
                        <span>·</span>
                        <span>Data tersimpan di basis data</span>
                    </p>
                </div>
            </footer>
        </div>
    </div>

    {{-- Toast notifikasi --}}
    <div class="pointer-events-none fixed bottom-4 right-4 z-[70] flex w-full max-w-sm flex-col gap-2 px-4 sm:px-0" aria-live="polite">
        <template x-for="(toast, index) in toasts" :key="index">
            <div class="pointer-events-auto flex items-start gap-3 rounded-xl border bg-white p-3.5 shadow-lift"
                 :class="toast.type === 'error' ? 'border-red-200' : (toast.type === 'info' ? 'border-navy-200' : 'border-emerald-200')">
                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg text-[16px]"
                      :class="toast.type === 'error' ? 'bg-red-50 text-[#DC2626]' : (toast.type === 'info' ? 'bg-navy-50 text-navy-600' : 'bg-emerald-50 text-emerald-600')">
                    <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                </span>
                <p class="flex-1 pt-0.5 text-[12px] font-medium leading-relaxed text-slate-700" x-text="toast.message"></p>
                <button type="button" class="grid h-6 w-6 shrink-0 place-items-center rounded text-[13px] text-slate-400 hover:bg-slate-100" @click="toasts.splice(index, 1)" aria-label="Tutup notifikasi">
                    <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>
        </template>
    </div>
</div>
@livewireScripts
</body>
</html>
