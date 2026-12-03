@props(['icon' => 'search', 'title' => '', 'body' => '', 'action' => null])
<div class="flex flex-col items-center justify-center px-6 py-12 text-center">
    <span class="grid h-12 w-12 place-items-center rounded-2xl bg-slate-100 text-[22px] text-slate-400"><x-ui.icon :name="$icon" /></span>
    <h3 class="mt-3 text-[13px] font-bold text-navy-900">{{ $title }}</h3>
    <p class="mt-1 max-w-sm text-[11.5px] leading-relaxed text-slate-500">{{ $body }}</p>
    @if ($action)
        <div class="mt-4">{{ $action }}</div>
    @endif
</div>
