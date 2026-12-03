@props([
    'label' => '',
    'value' => '',
    'icon' => 'ticket',
    'tone' => 'navy',
    'tag' => null,
    'hint' => '',
    'unit' => '',
])
@php
    $tones = [
        'navy' => ['wrap' => 'border-slate-200 bg-white', 'icon' => 'bg-navy-50 text-navy-600', 'tag' => 'bg-navy-50 text-navy-600', 'hint' => 'text-slate-400'],
        'green' => ['wrap' => 'border-emerald-200 bg-emerald-50/50', 'icon' => 'bg-white text-emerald-600 ring-1 ring-emerald-200', 'tag' => 'bg-white text-emerald-700 ring-1 ring-emerald-200', 'hint' => 'text-emerald-700/70'],
        'orange' => ['wrap' => 'border-slate-200 bg-white', 'icon' => 'bg-orange-50 text-[#EA580C]', 'tag' => 'bg-orange-50 text-[#C2410C]', 'hint' => 'text-slate-400'],
        'red' => ['wrap' => 'border-red-200 bg-red-50/50', 'icon' => 'bg-white text-[#DC2626] ring-1 ring-red-200', 'tag' => 'bg-white text-[#B91C1C] ring-1 ring-red-200', 'hint' => 'text-red-700/70'],
        'slate' => ['wrap' => 'border-slate-200 bg-white', 'icon' => 'bg-slate-100 text-slate-500', 'tag' => 'bg-slate-100 text-slate-500', 'hint' => 'text-slate-400'],
    ];
    $t = $tones[$tone] ?? $tones['navy'];
@endphp
<article {{ $attributes->merge(['class' => 'rounded-2xl border p-4 shadow-card '.$t['wrap']]) }}>
    <div class="flex items-center justify-between">
        <span class="grid h-8 w-8 place-items-center rounded-lg {{ $t['icon'] }}"><x-ui.icon :name="$icon" /></span>
        @if ($tag)
            <span class="rounded-full px-2 py-0.5 text-[9px] font-bold {{ $t['tag'] }}">{{ $tag }}</span>
        @endif
    </div>
    <p class="mt-3 text-[26px] font-extrabold leading-none tracking-tight text-navy-900">{{ $value }}@if ($unit)<span class="ml-1 text-[12px] font-bold text-slate-400">{{ $unit }}</span>@endif</p>
    <p class="mt-1 text-[10.5px] font-semibold text-slate-500">{{ $label }}</p>
    <p class="mt-0.5 text-[9.5px] {{ $t['hint'] }}">{{ $hint }}</p>
</article>
