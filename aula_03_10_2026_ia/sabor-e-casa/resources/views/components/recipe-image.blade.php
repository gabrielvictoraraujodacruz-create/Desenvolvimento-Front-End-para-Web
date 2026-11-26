@props(['recipe', 'sizes' => '(min-width: 1024px) 25vw, (min-width: 640px) 50vw, 100vw', 'eager' => false, 'alt' => null])

{{-- Imagem responsiva: miniatura (640px) e principal (1600px) em WebP, com fallback ilustrado. --}}
@if ($recipe->hasImage())
    <img src="{{ $recipe->imageUrl('sm') }}"
        srcset="{{ $recipe->imageUrl('sm') }} 640w, {{ $recipe->imageUrl() }} 1600w"
        sizes="{{ $sizes }}"
        alt="{{ $alt ?? $recipe->title }}"
        width="640" height="400"
        @if ($eager) fetchpriority="high" @else loading="lazy" @endif
        decoding="async"
        {{ $attributes->merge(['class' => 'object-cover']) }}>
@else
    <div role="img" aria-label="{{ $alt ?? $recipe->title }} (sem foto)"
        {{ $attributes->merge(['class' => 'relative flex items-center justify-center overflow-hidden bg-surface']) }}
        style="background-image: radial-gradient(circle at 30% 20%, rgb(200 155 99 / .18), transparent 55%), radial-gradient(circle at 80% 90%, rgb(122 78 45 / .10), transparent 50%);">
        <svg viewBox="0 0 120 120" class="h-2/5 max-h-40 min-h-10 w-auto text-brand/35" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" aria-hidden="true">
            <circle cx="60" cy="64" r="34"/>
            <circle cx="60" cy="64" r="24" stroke-dasharray="2 4"/>
            <path d="M20 28v20a6 6 0 0 0 12 0V28M26 28v52"/>
            <path d="M100 28c-6 4-8 12-8 22h8v30"/>
            <path d="M52 58c4-8 12-8 16 0" stroke="var(--color-accent)"/>
        </svg>
    </div>
@endif
