@props(['inverted' => false, 'compact' => false])

@php
    $name = setting('site_name');
    // Divide "Sabor & Casa" para dar ênfase tipográfica ao "&".
    $parts = preg_split('/\s*&\s*/u', $name, 2);
@endphp

<a href="{{ route('home') }}" {{ $attributes->merge(['class' => 'group inline-flex items-center gap-2.5']) }} aria-label="{{ $name }} — página inicial">
    <svg viewBox="0 0 32 32" class="size-8 shrink-0" aria-hidden="true">
        <circle cx="16" cy="16" r="15" fill="none" stroke="{{ $inverted ? '#C89B63' : 'var(--color-brand)' }}" stroke-width="1.2"/>
        <path d="M16 7.5c-2.6 3-4 5.6-4 8.2a4 4 0 0 0 8 0c0-2.6-1.4-5.2-4-8.2Z" fill="none" stroke="{{ $inverted ? '#FFFFFF' : 'var(--color-brand)' }}" stroke-width="1.4" stroke-linejoin="round"/>
        <circle cx="16" cy="16.6" r="1.6" fill="var(--color-accent)"/>
        <path d="M10 24.5h12" stroke="var(--color-accent)" stroke-width="1.2" stroke-linecap="round"/>
    </svg>
    @unless ($compact)
        <span class="font-serif text-[1.35rem] leading-none tracking-tight {{ $inverted ? 'text-white' : 'text-ink' }}">
            @if (count($parts) === 2)
                {{ $parts[0] }} <span class="italic text-accent">&amp;</span> {{ $parts[1] }}
            @else
                {{ $name }}
            @endif
        </span>
    @endunless
</a>
