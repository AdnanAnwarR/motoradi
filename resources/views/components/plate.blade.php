@props(['number'])

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded border-2 border-text bg-surface px-2.5 py-0.5 font-display text-[16px] font-bold uppercase tracking-[0.04em] text-text leading-tight']) }}>
    {{ $number }}
</span>
