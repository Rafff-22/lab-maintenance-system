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
            <span>Shift pagi</span>
        </div>
        <h2 class="mt-1.5 text-[21px] font-extrabold tracking-tight text-navy-900">Halo, {{ $user['name'] }}</h2>
        <p class="mt-1 text-[11.5px] text-slate-500">{{ count($queue) }} tiket aktif dalam antrean · {{ $stats['overdue'] }} melewati SLA.</p>
    </div>
    <a href="{{ route('tickets.index', ['scope' => 'queue', 'as' => $role]) }}" class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-lg bg-navy-600 px-4 py-2.5 text-[11.5px] font-bold text-white shadow-sm transition hover:bg-navy-700">
        <span class="text-[13px]"><x-ui.icon name="ticket" /></span> Buka antrean
    </a>
</section>

<section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
    <x-ui.stat-card label="Antrean terbuka" :value="$stats['open']" icon="ticket" tone="navy" tag="Queue" hint="Menunggu teknisi menerima" />
    <x-ui.stat-card label="Sedang dikerjakan" :value="$stats['in_progress']" icon="wrench" tone="orange" tag="Progres" hint="Tiket yang sedang ditangani" />
    <x-ui.stat-card label="Melewati SLA" :value="$stats['overdue']" icon="alert-triangle" tone="red" tag="Perhatian" hint="Perlu tindakan segera" />
    <x-ui.stat-card label="Tiket terkunci saya" :value="count($locked)" icon="lock" tone="slate" tag="Lock" hint="Tiket yang Anda pegang" />
</section>

<div class="grid gap-5 xl:grid-cols-[minmax(0,1.65fr)_minmax(18rem,1fr)]">
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-card">
        <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-3.5">
            <div>
                <h2 class="text-[14px] font-extrabold tracking-tight text-navy-900">Antrean tiket</h2>
                <p class="mt-0.5 text-[10.5px] text-slate-400">Diurutkan berdasarkan prioritas dan waktu masuk.</p>
            </div>
            <a href="{{ route('tickets.index', ['as' => $role]) }}" class="text-[10.5px] font-bold text-navy-600 hover:text-navy-800">Semua tiket →</a>
        </div>
        <div>
            @forelse ($queue as $ticket)
                <div class="flex flex-col gap-3 border-b border-slate-100 p-4 last:border-0 sm:flex-row sm:items-center">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="code-chip text-[10px] font-semibold text-slate-500">{{ $ticket['code'] }}</span>
                            <x-ui.priority-badge :priority="$ticket['priority']" />
                            <x-ui.status-badge :status="$ticket['status']" />
                            <x-ui.sla-chip :sla="$ticket['sla']" />
                        </div>
                        <p class="mt-1.5 text-[12.5px] font-bold text-navy-900">{{ $ticket['computer'] }} <span class="font-normal text-slate-400">·</span> {{ $ticket['lab'] }}</p>
                        <p class="mt-0.5 line-clamp-1 text-[11px] text-slate-500">{{ $ticket['description'] }}</p>
                        <p class="mt-1 text-[10px] text-slate-400">Pelapor {{ $ticket['reporter'] }} · {{ MockData::formatRelative($ticket['created_at']) }}</p>
                    </div>
                    <div class="flex shrink-0 items-center gap-2">
                        @if ($ticket['status'] === 'open' && ! in_array($ticket['code'], $accepted, true))
                            <button type="button" wire:click="accept('{{ $ticket['code'] }}')" class="inline-flex items-center gap-1.5 rounded-lg bg-navy-600 px-3 py-2 text-[11px] font-bold text-white shadow-sm transition hover:bg-navy-700">
                                <span class="text-[12px]"><x-ui.icon name="lock" /></span> Terima & kunci
                            </button>
                        @elseif (in_array($ticket['code'], $accepted, true))
                            <span class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-50 px-3 py-2 text-[11px] font-bold text-emerald-700 ring-1 ring-emerald-200"><x-ui.icon name="check" /> Diterima</span>
                        @endif
                        <a href="{{ route('tickets.show', ['code' => $ticket['code'], 'as' => $role]) }}" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-[11px] font-semibold text-slate-600 transition hover:border-navy-200 hover:text-navy-700">Detail</a>
                    </div>
                </div>
            @empty
                <x-ui.empty-state icon="check-circle" title="Antrean bersih" body="Tidak ada tiket aktif yang menunggu dikerjakan saat ini." />
            @endforelse
        </div>
    </section>

    <aside class="space-y-4">
        <section class="overflow-hidden rounded-2xl border border-red-200 bg-white shadow-card">
            <div class="flex items-center gap-2 border-b border-red-100 bg-red-50/70 px-4 py-3">
                <span class="text-[14px] text-[#DC2626]"><x-ui.icon name="alert-triangle" /></span>
                <h2 class="text-[11.5px] font-bold text-[#991B1B]">Peringatan SLA</h2>
            </div>
            <div class="space-y-2 p-3">
                @forelse ($alerts as $ticket)
                    <a href="{{ route('tickets.show', ['code' => $ticket['code'], 'as' => $role]) }}" class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50/70 p-3 transition hover:bg-red-50">
                        <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-white text-[15px] text-[#DC2626] ring-1 ring-red-200"><x-ui.icon name="alert-triangle" /></span>
                        <div class="min-w-0 flex-1">
                            <p class="text-[11px] font-bold text-[#991B1B]">{{ $ticket['code'] }} · {{ $ticket['computer'] }}</p>
                            <p class="mt-0.5 text-[10.5px] leading-snug text-red-800/80">{{ $ticket['sla']['label'] }} · Prioritas {{ MockData::priorityMeta()[$ticket['priority']]['label'] }}</p>
                        </div>
                    </a>
                @empty
                    <x-ui.empty-state icon="check-circle" title="Semua SLA aman" body="Tidak ada tiket yang melewati target SLA." />
                @endforelse
            </div>
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-card">
            <div class="border-b border-slate-100 px-4 py-3">
                <h2 class="flex items-center gap-2 text-[11.5px] font-bold text-navy-900"><span class="text-[14px] text-[#EA580C]"><x-ui.icon name="lock" /></span> Tiket terkunci saya</h2>
            </div>
            <div>
                @forelse ($locked as $ticket)
                    <a href="{{ route('tickets.show', ['code' => $ticket['code'], 'as' => $role]) }}" class="row-link flex items-center gap-3 border-b border-slate-100 px-4 py-3 last:border-0">
                        <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-orange-50 text-[15px] text-[#EA580C] ring-1 ring-orange-200"><x-ui.icon name="lock" /></span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-[11.5px] font-bold text-navy-900">{{ $ticket['computer'] }} <span class="font-normal text-slate-400">·</span> {{ $ticket['code'] }}</p>
                            <p class="text-[10px] text-slate-400">Dikunci {{ MockData::formatRelative($ticket['locked_at']) }}</p>
                        </div>
                        <span class="text-[13px] text-slate-300"><x-ui.icon name="chevron-right" /></span>
                    </a>
                @empty
                    <x-ui.empty-state icon="unlock" title="Tidak ada tiket terkunci" body="Tiket yang Anda terima dan kunci akan tampil di sini." />
                @endforelse
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-card">
            <h2 class="text-[11.5px] font-bold text-navy-900">Beban tiket per lab</h2>
            <div class="mt-3 space-y-3">
                @php $maxLoad = max(1, ...array_column($labLoad, 'count')); @endphp
                @foreach ($labLoad as $row)
                    <div>
                        <div class="flex items-center justify-between text-[11px]">
                            <span class="font-semibold text-slate-600">{{ $row['name'] }}</span>
                            <span class="font-bold text-navy-900">{{ $row['count'] }} tiket</span>
                        </div>
                        <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full bg-navy-600" style="width:{{ (int) round(($row['count'] / $maxLoad) * 100) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </aside>
</div>
</div>
