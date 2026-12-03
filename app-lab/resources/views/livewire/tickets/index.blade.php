@php
    use App\Support\MockData;
@endphp
<div class="space-y-5">
<section class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-card sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h2 class="text-[18px] font-extrabold tracking-tight text-navy-900">Daftar Tiket</h2>
        <p class="mt-1 text-[11.5px] text-slate-500">Cari, filter, dan telusuri seluruh laporan kerusakan perangkat.</p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        @if ($scope !== 'all')
            <span class="inline-flex items-center gap-1.5 rounded-full bg-navy-50 px-2.5 py-1 text-[10.5px] font-bold text-navy-700 ring-1 ring-inset ring-navy-200">
                {{ $scope === 'mine' ? 'Tiket saya' : 'Antrean aktif' }}
                <button type="button" wire:click="$set('scope', 'all')" class="text-navy-400 hover:text-navy-700" aria-label="Hapus filter cakupan"><x-ui.icon name="x" /></button>
            </span>
        @endif
        <a href="{{ route('tickets.create', ['as' => $role]) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-navy-600 px-3.5 py-2 text-[11px] font-bold text-white shadow-sm transition hover:bg-navy-700">
            <span class="text-[12px]"><x-ui.icon name="plus" /></span> Lapor kerusakan
        </a>
    </div>
</section>

<section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-card">
    {{-- Status tabs --}}
    <div class="no-scrollbar flex gap-1 overflow-x-auto border-b border-slate-100 px-3 pt-3">
        @php
            $tabs = ['all' => 'Semua'] + collect($statuses)->map(fn ($meta) => $meta['label'])->all();
        @endphp
        @foreach ($tabs as $key => $label)
            @php
                $count = $key === 'all'
                    ? count(MockData::tickets())
                    : count(array_filter(MockData::tickets(), fn ($t) => $t['status'] === $key));
                $active = $status === $key;
            @endphp
            <button type="button" wire:click="setStatus('{{ $key }}')" class="flex shrink-0 items-center gap-1.5 rounded-t-lg border-b-2 px-3 py-2.5 text-[11.5px] font-semibold transition {{ $active ? 'border-navy-600 text-navy-900' : 'border-transparent text-slate-500 hover:text-navy-700' }}">
                {{ $label }}
                <span class="rounded-full px-1.5 py-0.5 text-[9px] font-bold {{ $active ? 'bg-navy-50 text-navy-700' : 'bg-slate-100 text-slate-500' }}">{{ $count }}</span>
            </button>
        @endforeach
    </div>

    {{-- Filters --}}
    <div class="grid gap-2 border-b border-slate-100 p-3 md:grid-cols-[minmax(0,1fr)_9rem_11rem_auto]">
        <div class="relative">
            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[14px] text-slate-400"><x-ui.icon name="search" /></span>
            <input type="search" wire:model.live.debounce.300ms="q" placeholder="Cari kode tiket, PC, pelapor…" class="h-9 w-full rounded-lg border border-slate-200 bg-white pl-9 pr-3 text-[11.5px] shadow-sm placeholder:text-slate-400 focus:border-navy-300 focus:outline-none">
        </div>
        <select wire:model.live="priority" class="h-9 rounded-lg border border-slate-200 bg-white px-2.5 text-[11.5px] text-slate-600 shadow-sm focus:border-navy-300 focus:outline-none">
            <option value="all">Semua prioritas</option>
            @foreach (MockData::priorityMeta() as $key => $meta)
                <option value="{{ $key }}">{{ $meta['label'] }}</option>
            @endforeach
        </select>
        <select wire:model.live="lab" class="h-9 rounded-lg border border-slate-200 bg-white px-2.5 text-[11.5px] text-slate-600 shadow-sm focus:border-navy-300 focus:outline-none">
            <option value="all">Semua lab</option>
            @foreach ($labs as $lab)
                <option value="{{ $lab['id'] }}">{{ $lab['name'] }}</option>
            @endforeach
        </select>
        <button type="button" wire:click="resetFilters" class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 text-[11px] font-semibold text-slate-600 transition hover:border-navy-200 hover:text-navy-700">
            <x-ui.icon name="refresh" /> Reset
        </button>
    </div>

    <div class="flex items-center justify-between px-4 py-2.5 text-[10.5px] text-slate-500">
        <span>Menampilkan <b class="text-navy-900">{{ count($tickets) }}</b> dari <b class="text-navy-900">{{ $total }}</b> tiket</span>
        <span class="hidden sm:inline">Diurutkan berdasarkan pembaruan terakhir</span>
    </div>

    <div>
        @forelse ($tickets as $ticket)
            @php $meta = MockData::statusMeta()[$ticket['status']]; @endphp
            <a href="{{ route('tickets.show', ['code' => $ticket['code'], 'as' => $role]) }}" class="row-link group grid grid-cols-1 gap-3 border-b border-slate-100 px-4 py-3.5 last:border-0 md:grid-cols-[minmax(0,2.6fr)_1fr_1.05fr_1.15fr_1.1fr_auto] md:items-center md:gap-4">
                <div class="flex min-w-0 items-start gap-3">
                    <span class="mt-0.5 grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-slate-50 text-[16px] text-slate-400 ring-1 ring-inset ring-slate-200"><x-ui.icon name="monitor" /></span>
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="code-chip text-[10px] font-semibold text-slate-500">{{ $ticket['code'] }}</span>
                            <span class="text-[9.5px] text-slate-400">{{ MockData::formatRelative($ticket['created_at']) }}</span>
                        </div>
                        <p class="mt-0.5 truncate text-[12.5px] font-bold text-navy-900">{{ $ticket['computer'] }} <span class="font-normal text-slate-400">·</span> {{ $ticket['lab'] }}</p>
                        <p class="truncate text-[10.5px] text-slate-500">{{ $ticket['reporter'] }}</p>
                    </div>
                </div>
                <div class="flex items-center justify-between gap-2 md:block">
                    <span class="text-[9.5px] font-bold uppercase tracking-wider text-slate-400 md:hidden">Prioritas</span>
                    <x-ui.priority-badge :priority="$ticket['priority']" />
                </div>
                <div class="flex items-center justify-between gap-2 md:block">
                    <span class="text-[9.5px] font-bold uppercase tracking-wider text-slate-400 md:hidden">Status</span>
                    <x-ui.status-badge :status="$ticket['status']" />
                </div>
                <div class="flex items-center justify-between gap-2 md:block">
                    <span class="text-[9.5px] font-bold uppercase tracking-wider text-slate-400 md:hidden">Teknisi</span>
                    @if ($ticket['technician'])
                        <span class="inline-flex items-center gap-1.5 text-[11px] text-slate-600"><x-ui.avatar :name="$ticket['technician']" size="h-5 w-5 text-[8px]" /><span class="truncate">{{ $ticket['technician'] }}</span></span>
                    @else
                        <span class="text-[11px] text-slate-400">Belum ditugaskan</span>
                    @endif
                </div>
                <div class="flex items-center justify-between gap-2 md:block">
                    <span class="text-[9.5px] font-bold uppercase tracking-wider text-slate-400 md:hidden">SLA</span>
                    <x-ui.sla-chip :sla="$ticket['sla']" />
                </div>
                <div class="hidden justify-end md:flex">
                    <span class="grid h-7 w-7 place-items-center rounded-lg text-[13px] text-slate-300 transition group-hover:bg-navy-50 group-hover:text-navy-600"><x-ui.icon name="chevron-right" /></span>
                </div>
            </a>
        @empty
            <x-ui.empty-state icon="search" title="Tidak ada tiket ditemukan" body="Coba ubah kata kunci, status, prioritas, atau filter lab.">
                <button type="button" wire:click="resetFilters" class="rounded-lg border border-slate-200 px-3 py-1.5 text-[11px] font-semibold text-slate-600 hover:border-navy-200 hover:text-navy-700">Reset filter</button>
            </x-ui.empty-state>
        @endforelse
    </div>
</section>
</div>
