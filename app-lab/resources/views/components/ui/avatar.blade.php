@props(['name' => '', 'size' => 'h-8 w-8 text-[11px]'])
@php
    use App\Support\MockData;
@endphp
<span {{ $attributes->merge(['class' => 'inline-grid shrink-0 place-items-center rounded-full font-bold text-white ring-2 ring-white '.MockData::avatarColor($name).' '.$size]) }} title="{{ $name }}">{{ MockData::initials($name) }}</span>
