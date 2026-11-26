@props(['eyebrow' => null, 'title', 'description' => null, 'link' => null, 'linkLabel' => 'Ver todas', 'id' => null])

<div {{ $attributes->merge(['class' => 'flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between']) }}>
    <div class="max-w-2xl">
        @if ($eyebrow)
            <p class="eyebrow flex items-center gap-2"><span class="size-1.5 rounded-full bg-accent" aria-hidden="true"></span>{{ $eyebrow }}</p>
        @endif
        <h2 @if ($id) id="{{ $id }}" @endif class="section-title mt-2">{{ $title }}</h2>
        @if ($description)
            <p class="mt-3 text-[15px] leading-relaxed text-muted sm:text-base">{{ $description }}</p>
        @endif
    </div>
    @if ($link)
        <a href="{{ $link }}" class="group inline-flex shrink-0 items-center gap-2 text-sm font-semibold text-brand">
            {{ $linkLabel }}
            <x-icon name="arrow-right" class="size-4 transition group-hover:translate-x-1" />
        </a>
    @endif
</div>
