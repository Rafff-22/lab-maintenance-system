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
            <span>Pantauan seluruh lab</span>
        </div>
        <h2 class="mt-1.5 text-[21px] font-extrabold tracking-tight text-navy-900">Selamat pagi, {{ $user['name'] }}</h2>
        <p class="mt-1 text-[11.5px] text-slate-500">{{ $stats['active'] }} tiket aktif · {{ $stats['overdue'] }} melewati SLA · {{ $stats['computers_broken'] }} unit bermasalah.</p>
    </div>
    <a href="{{ route('tickets.index', ['as' => $role]) }}" class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-lg bg-navy-600 px-4 py-2.5 text-[11.5px] font-bold text-white shadow-sm transition hover:bg-navy-700">
        <span class="text-[13px]"><x-ui.icon name="ticket" /></span> Daftar tiket
    </a>
</section>

<section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
    <x-ui.stat-card label="Tiket aktif" :value="$stats['active']" icon="ticket" tone="navy" tag="Operasional" hint="Terbuka, dikerjakan, menunggu suku cadang" />
    <x-ui.stat-card label="Melewati SLA" :value="$stats['overdue']" icon="alert-triangle" tone="red" tag="Perhatian" hint="Perlu eskalasi ke teknisi" />
    <x-ui.stat-card label="Unit bermasalah" :value="$stats['computers_broken']" icon="cpu" tone="orange" tag="Aset" hint="Dari {{ $stats['computers'] }} unit PC terdaftar" />
    <x-ui.stat-card label="Tiket selesai" :value="$stats['closed']" icon="check-circle" tone="green" tag="Bulan ini" hint="Tiket yang sudah ditutup" />
</section>

<div class="grid gap-5 xl:grid-cols-[minmax(0,1.35fr)_minmax(18rem,1fr)]">
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-card">
        <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-3.5">
            <div>
                <h2 class="text-[14px] font-extrabold tracking-tight text-navy-900">Perlu perhatian</h2>
                <p class="mt-0.5 text-[10.5px] text-slate-400">Tiket aktif dengan SLA berisiko atau terlewati.</p>
            </div>
            <a href="{{ route('tickets.index', ['as' => $role]) }}" class="text-[10.5px] font-bold text-navy-600 hover:text-navy-800">Lihat semua →</a>
        </div>
        <div>
            @forelse ($attention as $ticket)
                <a href="{{ route('tickets.show', ['code' => $ticket['code'], 'as' => $role]) }}" class="row-link flex items-center gap-3 border-b border-slate-100 px-4 py-3 last:border-0">
                    <span class="code-chip w-[6.5rem] shrink-0 text-[10px] font-semibold text-slate-400">{{ $ticket['code'] }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-[11.5px] font-bold text-navy-900">{{ $ticket['computer'] }} · {{ $ticket['lab'] }}</p>
                        <p class="truncate text-[10px] text-slate-400">{{ $ticket['technician'] ?: 'Belum ditugaskan' }} · {{ MockData::priorityMeta()[$ticket['priority']]['label'] }}</p>
                    </div>
                    <span class="shrink-0"><x-ui.sla-chip :sla="$ticket['sla']" /></span>
                </a>
            @empty
                <x-ui.empty-state icon="check-circle" title="Tidak ada tiket berisiko" body="Semua tiket aktif masih dalam target SLA." />
            @endforelse
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-card">
        <h2 class="text-[11.5px] font-bold text-navy-900">Distribusi prioritas</h2>
        <p class="mt-0.5 text-[10px] text-slate-400">Tiket aktif per tingkat prioritas.</p>
        <div class="mt-4 space-y-3">
            @foreach ($priorityBars as $bar)
                @php $meta = MockData::priorityMeta()[$bar['priority']]; @endphp
                <div>
                    <div class="flex items-center justify-between text-[11px]">
                        <span class="flex items-center gap-1.5 font-semibold text-slate-600"><span class="h-2 w-2 rounded-full {{ $meta['bar'] }}"></span>{{ $meta['label'] }}</span>
                        <span class="font-bold text-navy-900">{{ $bar['count'] }}</span>
                    </div>
                    <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full rounded-full {{ $meta['bar'] }}" style="width:{{ $bar['percent'] }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</div>

<section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-card">
    <div class="flex items-center justify-between gap-3">
        <div>
            <h2 class="text-[14px] font-extrabold tracking-tight text-navy-900">Kondisi lab</h2>
            <p class="mt-0.5 text-[10.5px] text-slate-400">Ringkasan unit bermasalah per laboratorium.</p>
        </div>
        <a href="{{ route('master.index', ['as' => $role]) }}" class="text-[10.5px] font-bold text-navy-600 hover:text-navy-800">Master data →</a>
    </div>
    <div class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($labCondition as $lab)
            <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-card">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <h3 class="text-[12px] font-bold text-navy-900">{{ $lab['name'] }}</h3>
                        <p class="mt-0.5 text-[10px] text-slate-400">{{ $lab['location'] }}</p>
                    </div>
                    <span class="rounded-md bg-slate-50 px-1.5 py-0.5 font-mono text-[9.5px] font-semibold text-slate-500 ring-1 ring-inset ring-slate-200">{{ $lab['total'] }} PC</span>
                </div>
                <div class="mt-3 flex items-end justify-between">
                    <div><p class="text-[20px] font-extrabold leading-none text-navy-900">{{ $lab['broken'] }}</p><p class="mt-0.5 text-[10px] text-slate-400">unit bermasalah</p></div>
                    <p class="text-[10px] font-semibold {{ $lab['permanent'] ? 'text-[#DC2626]' : 'text-slate-400' }}">{{ $lab['permanent'] }} rusak permanen</p>
                </div>
                <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-slate-100">
                    <div class="h-full rounded-full {{ $lab['percent'] > 40 ? 'bg-[#DC2626]' : ($lab['percent'] > 20 ? 'bg-[#EA580C]' : 'bg-[#16A34A]') }}" style="width:{{ $lab['percent'] }}%"></div>
                </div>
                <div class="mt-3 flex items-center justify-between border-t border-slate-100 pt-2.5">
                    <span class="text-[10px] text-slate-400">{{ $lab['percent'] }}% unit bermasalah</span>
                    <a href="{{ route('master.index', ['as' => $role]) }}" class="text-[10.5px] font-bold text-navy-600 hover:text-navy-800">Kelola →</a>
                </div>
            </article>
        @endforeach
    </div>
</section>

<section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-card">
    <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-3.5">
        <h2 class="text-[13px] font-bold text-navy-900">Aktivitas tiket terbaru</h2>
        <a href="{{ route('tickets.index', ['as' => $role]) }}" class="text-[10.5px] font-bold text-navy-600 hover:text-navy-800">Lihat semua →</a>
    </div>
    <div>
        @foreach ($recent as $ticket)
            <x-ui.mini-history-row :ticket="$ticket" :role="$role" />
        @endforeach
    </div>
</section>
</div>
