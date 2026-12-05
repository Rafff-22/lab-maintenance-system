@props(['sla' => null])
@php
    use App\Support\Ui;
    $data = $sla ?? ['state' => 'none', 'label' => '—'];
    $meta = Ui::slaStateMeta()[$data['state']] ?? Ui::slaStateMeta()['none'];
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 whitespace-nowrap rounded-md px-2 py-0.5 text-[10.5px] font-semibold ring-1 ring-inset '.$meta['cls']]) }}>
    <span class="text-[12px]"><x-ui.icon :name="$meta['icon']" /></span>{{ $data['label'] }}
</span>
