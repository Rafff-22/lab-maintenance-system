@props(['ticket', 'role' => 'asisten'])
@php
    use App\Support\MockData;
    $meta = MockData::statusMeta()[$ticket['status']] ?? MockData::statusMeta()['open'];
@endphp
<article class="ticket-rail group relative overflow-hidden rounded-xl border border-slate-200 bg-white shadow-card transition hover:-translate-y-0.5 hover:shadow-lift" style="--rail:{{ $meta['rail'] }}">
    <div class="p-4 pl-5">
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="code-chip rounded-md bg-slate-50 px-1.5 py-0.5 text-[10px] font-semibold text-slate-500 ring-1 ring-inset ring-slate-200">{{ $ticket['code'] }}</span>
                    <x-ui.priority-badge :priority="$ticket['priority']" />
                </div>
                <h3 class="mt-2 text-[13px] font-bold text-navy-900">{{ $ticket['computer'] }} <span class="font-normal text-slate-400">·</span> {{ $ticket['lab'] }}</h3>
                <p class="mt-1 line-clamp-2 text-[11.5px] leading-relaxed text-slate-500">{{ $ticket['description'] }}</p>
            </div>
            <div class="shrink-0"><x-ui.status-badge :status="$ticket['status']" /></div>
        </div>
        <div class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-1.5 text-[10.5px] text-slate-500">
            <x-ui.sla-chip :sla="$ticket['sla']" />
            <span class="inline-flex items-center gap-1">
                <span class="text-[12px] text-slate-400"><x-ui.icon name="user-check" /></span>
                @if ($ticket['technician'])
                    <span class="inline-flex items-center gap-1.5"><x-ui.avatar :name="$ticket['technician']" size="h-5 w-5 text-[8px]" /><span>{{ $ticket['technician'] }}</span></span>
                @else
                    <span class="text-slate-400">Belum ditugaskan</span>
                @endif
            </span>
        </div>
        <div class="mt-3 flex items-center justify-between border-t border-slate-100 pt-3">
            <span class="text-[10.5px] text-slate-400">{{ $ticket['comments'] }} komentar · diperbarui {{ MockData::formatRelative($ticket['updated_at']) }}</span>
            <a href="{{ route('tickets.show', ['code' => $ticket['code'], 'as' => $role]) }}" class="inline-flex items-center gap-1 text-[11px] font-bold text-navy-600 transition group-hover:gap-2 hover:text-navy-800">Lihat detail <span class="text-[13px]"><x-ui.icon name="arrow-right" /></span></a>
        </div>
    </div>
</article>
