@props(['icon' => 'utensils', 'title', 'description' => null])

<div {{ $attributes->merge(['class' => 'mx-auto flex max-w-md flex-col items-center px-4 py-16 text-center']) }}>
    <span class="flex size-16 items-center justify-center rounded-full bg-brand-soft text-brand">
        <x-icon :name="$icon" class="size-7" />
    </span>
    <h2 class="mt-6 font-serif text-2xl">{{ $title }}</h2>
    @if ($description)
        <p class="mt-2 text-[15px] leading-relaxed text-muted">{{ $description }}</p>
    @endif
    @if (! $slot->isEmpty())
        <div class="mt-6 flex flex-wrap justify-center gap-3">{{ $slot }}</div>
    @endif
</div>
