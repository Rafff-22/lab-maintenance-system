@php
    use App\Support\MockData;
    $user = MockData::currentUser($role);
@endphp
<div class="space-y-5">
<section class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-card sm:flex-row sm:items-center sm:justify-between">
    <div>
        <div class="flex items-center gap-2 text-[10px] font-semibold text-slate-400">
            <span class="inline-flex items-center gap-1"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> {{ MockData::todayLabel() }}</span>
            <span>·</span>
            <span>Administrator sistem</span>
        </div>
        <h2 class="mt-1.5 text-[21px] font-extrabold tracking-tight text-navy-900">Halo, {{ $user['name'] }}</h2>
        <p class="mt-1 text-[11.5px] text-slate-500">{{ $stats['users_active'] }} pengguna aktif · {{ $stats['users_pending'] }} akun menunggu persetujuan.</p>
    </div>
    <a href="{{ route('users.index', ['as' => $role]) }}" class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-lg bg-navy-600 px-4 py-2.5 text-[11.5px] font-bold text-white shadow-sm transition hover:bg-navy-700">
        <span class="text-[13px]"><x-ui.icon name="users" /></span> Kelola pengguna
    </a>
</section>

<section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
    <x-ui.stat-card label="Total pengguna" :value="$stats['users']" icon="users" tone="navy" tag="Akun" hint="{{ $stats['users_active'] }} aktif · {{ $stats['users_inactive'] }} nonaktif" />
    <x-ui.stat-card label="Menunggu persetujuan" :value="$stats['users_pending']" icon="user-plus" tone="orange" tag="Pending" hint="Tetapkan role untuk mengaktifkan" />
    <x-ui.stat-card label="Tiket aktif" :value="$stats['active']" icon="ticket" tone="slate" tag="Sistem" hint="Seluruh tiket yang belum selesai" />
    <x-ui.stat-card label="Unit PC terdaftar" :value="$stats['computers']" icon="monitor" tone="green" tag="Aset" hint="{{ $stats['labs'] }} laboratorium" />
</section>

<div class="grid gap-5 xl:grid-cols-[minmax(0,1.4fr)_minmax(18rem,1fr)]">
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-card">
        <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-3.5">
            <div>
                <h2 class="text-[14px] font-extrabold tracking-tight text-navy-900">Akun menunggu persetujuan</h2>
                <p class="mt-0.5 text-[10.5px] text-slate-400">Tetapkan role agar pengguna dapat masuk.</p>
            </div>
            <a href="{{ route('users.index', ['as' => $role]) }}" class="text-[10.5px] font-bold text-navy-600 hover:text-navy-800">Manajemen →</a>
        </div>
        <div>
            @forelse ($pendingUsers as $pending)
                <div class="flex flex-col gap-3 border-b border-slate-100 p-4 last:border-0 sm:flex-row sm:items-center">
                    <div class="flex min-w-0 flex-1 items-center gap-3">
                        <x-ui.avatar :name="$pending['name']" size="h-9 w-9 text-[11px]" />
                        <div class="min-w-0">
                            <p class="truncate text-[12px] font-bold text-navy-900">{{ $pending['name'] }}</p>
                            <p class="truncate text-[10.5px] text-slate-500">{{ $pending['email'] }} · {{ $pending['lab'] }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="rounded-full bg-amber-50 px-2 py-0.5 text-[10px] font-bold text-amber-700 ring-1 ring-inset ring-amber-200">Menunggu persetujuan</span>
                        <a href="{{ route('users.index', ['as' => $role, 'user' => $pending['id']]) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-navy-600 px-3 py-1.5 text-[10.5px] font-bold text-white transition hover:bg-navy-700"><span class="text-[12px]"><x-ui.icon name="user-check" /></span> Tetapkan role</a>
                    </div>
                </div>
            @empty
                <x-ui.empty-state icon="user-check" title="Tidak ada akun pending" body="Semua pendaftar sudah diverifikasi." />
            @endforelse
        </div>
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-card">
        <div class="border-b border-slate-100 px-4 py-3">
            <h2 class="text-[11.5px] font-bold text-navy-900">Aktivitas sistem</h2>
        </div>
        <div>
            @foreach ($activity as $ticket)
                @php $meta = MockData::statusMeta()[$ticket['status']]; @endphp
                <a href="{{ route('tickets.show', ['code' => $ticket['code'], 'as' => $role]) }}" class="row-link flex items-start gap-3 border-b border-slate-100 px-4 py-3 last:border-0">
                    <span class="mt-0.5 grid h-7 w-7 shrink-0 place-items-center rounded-full text-[12px] text-white" style="background:{{ $meta['rail'] }}">
                        <x-ui.icon :name="in_array($ticket['status'], ['resolved', 'closed']) ? 'check-circle' : ($ticket['status'] === 'waiting_sparepart' ? 'clock' : 'ticket')" />
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="text-[11px] font-semibold text-navy-900">{{ $ticket['code'] }} · {{ $meta['label'] }}</p>
                        <p class="mt-0.5 truncate text-[10.5px] text-slate-500">{{ $ticket['computer'] }} · {{ $ticket['lab'] }} · {{ $ticket['technician'] ?: 'belum ditugaskan' }}</p>
                    </div>
                    <span class="shrink-0 text-[9.5px] text-slate-400">{{ MockData::formatRelative($ticket['updated_at']) }}</span>
                </a>
            @endforeach
        </div>
    </section>
</div>

<section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
    @foreach (MockData::labs() as $lab)
        <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-card">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <h3 class="text-[12px] font-bold text-navy-900">{{ $lab['name'] }}</h3>
                    <p class="mt-0.5 text-[10px] text-slate-400">{{ $lab['location'] }}</p>
                </div>
                <span class="rounded-md bg-slate-50 px-1.5 py-0.5 font-mono text-[9.5px] font-semibold text-slate-500 ring-1 ring-inset ring-slate-200">{{ $lab['pc_end'] - $lab['pc_start'] + 1 }} PC</span>
            </div>
            <a href="{{ route('master.index', ['as' => $role, 'lab' => $lab['id']]) }}" class="mt-3 block text-[10.5px] font-bold text-navy-600 hover:text-navy-800">Kelola unit →</a>
        </article>
    @endforeach
</section>
</div>
