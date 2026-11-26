@props(['difficulty'])

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5']) }}>
    <span class="flex items-end gap-0.5" aria-hidden="true">
        @for ($i = 1; $i <= 3; $i++)
            <span @class([
                'w-[3px] rounded-full',
                'h-1.5' => $i === 1, 'h-2' => $i === 2, 'h-2.5' => $i === 3,
                'bg-accent' => $i <= $difficulty->level(),
                'bg-line' => $i > $difficulty->level(),
            ])></span>
        @endfor
    </span>
    {{ $difficulty->label() }}
</span>
