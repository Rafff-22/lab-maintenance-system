@props(['priority' => 'sedang'])
@php
    use App\Support\MockData;
    $meta = MockData::priorityMeta()[$priority] ?? MockData::priorityMeta()['sedang'];
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-[11px] font-semibold ring-1 ring-inset '.$meta['badge']]) }}>
    <span class="h-1.5 w-1.5 rounded-full {{ $meta['dot'] }}"></span>{{ $meta['label'] }}
</span>
