@props(['status'])

@php
    $config = match($status) {
        'ready' => [
            'bg' => 'bg-ready-bg',
            'text' => 'text-ready',
            'label' => 'Ready',
            'icon' => 'check',
        ],
        'booked' => [
            'bg' => 'bg-booked-bg',
            'text' => 'text-booked',
            'label' => 'Booked',
            'icon' => 'clock',
        ],
        default => [
            'bg' => 'bg-sold-bg',
            'text' => 'text-sold',
            'label' => 'Terjual',
            'icon' => 'lock',
        ],
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1 rounded px-2 py-1 text-[13px] font-medium leading-[1.4] {$config['bg']} {$config['text']}"]) }}>
    <x-icon :name="$config['icon']" class="h-3.5 w-3.5 shrink-0" />
    <span>{{ $config['label'] }}</span>
</span>
