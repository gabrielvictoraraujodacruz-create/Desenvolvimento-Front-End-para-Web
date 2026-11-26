@props(['value' => 0, 'count' => 0, 'size' => 'md', 'showCount' => true])

@php
    $value = round((float) $value, 1);
    $starSize = $size === 'sm' ? 'size-3.5' : 'size-[18px]';
    $label = $count
        ? sprintf('Avaliação média %s de 5, com %d %s', number_format($value, 1, ',', ''), $count, $count === 1 ? 'avaliação' : 'avaliações')
        : 'Ainda sem avaliações';
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5']) }} role="img" aria-label="{{ $label }}">
    <span class="relative inline-flex" aria-hidden="true">
        <span class="flex text-line">
            @for ($i = 0; $i < 5; $i++)
                <svg viewBox="0 0 24 24" class="{{ $starSize }}" fill="currentColor"><path d="m12 3.5 2.6 5.3 5.9.9-4.3 4.1 1 5.8L12 16.9l-5.2 2.7 1-5.8-4.3-4.1 5.9-.9Z"/></svg>
            @endfor
        </span>
        <span class="absolute inset-0 flex overflow-hidden text-accent" style="width: {{ $value / 5 * 100 }}%">
            @for ($i = 0; $i < 5; $i++)
                <svg viewBox="0 0 24 24" class="{{ $starSize }} shrink-0" fill="currentColor"><path d="m12 3.5 2.6 5.3 5.9.9-4.3 4.1 1 5.8L12 16.9l-5.2 2.7 1-5.8-4.3-4.1 5.9-.9Z"/></svg>
            @endfor
        </span>
    </span>
    <span @class(['font-semibold text-ink', 'text-[13px]' => $size === 'sm', 'text-sm' => $size !== 'sm']) aria-hidden="true">{{ number_format($value, 1, ',', '') }}</span>
    @if ($showCount)
        <span @class(['text-muted', 'text-[13px]' => $size === 'sm', 'text-sm' => $size !== 'sm']) aria-hidden="true">({{ $count }})</span>
    @endif
</span>
