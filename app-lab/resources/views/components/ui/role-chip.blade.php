@props(['role' => 'asisten'])
@php
    use App\Support\MockData;
    $meta = MockData::roles()[$role] ?? ['label' => $role, 'chip' => 'bg-slate-100 text-slate-600 ring-slate-200'];
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center whitespace-nowrap rounded-full px-2 py-0.5 text-[10.5px] font-semibold ring-1 ring-inset '.$meta['chip']]) }}>{{ $meta['label'] }}</span>
