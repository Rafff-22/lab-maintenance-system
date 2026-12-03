@props(['ticket', 'role' => 'asisten'])
@php
    use App\Support\MockData;
@endphp
<a href="{{ route('tickets.show', ['code' => $ticket['code'], 'as' => $role]) }}" class="row-link flex items-center gap-3 border-b border-slate-100 px-4 py-3 last:border-0">
    <span class="code-chip shrink-0 text-[10px] font-semibold text-slate-400">{{ $ticket['code'] }}</span>
    <div class="min-w-0 flex-1">
        <p class="truncate text-[11.5px] font-semibold text-navy-900">{{ $ticket['computer'] }} <span class="font-normal text-slate-400">·</span> {{ $ticket['lab'] }}</p>
        <p class="text-[10px] text-slate-400">{{ MockData::formatRelative($ticket['updated_at']) }} · {{ $ticket['comments'] }} komentar</p>
    </div>
    <span class="shrink-0"><x-ui.status-badge :status="$ticket['status']" /></span>
</a>
