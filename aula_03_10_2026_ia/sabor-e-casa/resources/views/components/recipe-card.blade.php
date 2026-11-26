@props(['recipe', 'favorited' => false, 'variant' => 'default', 'eager' => false])

@if ($variant === 'horizontal')
    <article {{ $attributes->merge(['class' => 'group relative flex gap-4 rounded-2xl border border-line bg-white p-3 transition hover:border-ink/20 sm:gap-5']) }}>
        <div class="relative aspect-square w-24 shrink-0 overflow-hidden rounded-xl sm:w-32">
            <x-recipe-image :recipe="$recipe" sizes="128px" class="size-full transition duration-700 ease-out group-hover:scale-105" />
        </div>
        <div class="flex min-w-0 flex-1 flex-col justify-center py-1 pr-10">
            <p class="eyebrow">{{ $recipe->category->name }}</p>
            <h3 class="mt-1.5 line-clamp-2 font-serif text-lg leading-snug transition group-hover:text-brand">
                <a href="{{ $recipe->url() }}" class="after:absolute after:inset-0 after:rounded-2xl focus-visible:outline-none focus-visible:after:ring-2 focus-visible:after:ring-brand">{{ $recipe->title }}</a>
            </h3>
            <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-[13px] text-muted">
                <span class="inline-flex items-center gap-1"><x-icon name="clock" class="size-3.5" />{{ $recipe->totalTimeLabel() }}</span>
                <span>{{ $recipe->difficulty->label() }}</span>
                @if ($recipe->ratings_count)
                    <x-rating :value="$recipe->rating_avg" :count="$recipe->ratings_count" size="sm" />
                @endif
            </div>
        </div>
        <div class="absolute right-3 top-3 z-10">
            <x-favorite-button :recipe="$recipe" :favorited="$favorited" variant="plain" />
        </div>
    </article>
@else
    <article {{ $attributes->merge(['class' => 'group relative flex flex-col']) }}>
        <div class="relative aspect-[4/5] overflow-hidden rounded-2xl bg-surface">
            <x-recipe-image :recipe="$recipe" :eager="$eager" class="size-full transition duration-700 ease-out group-hover:scale-[1.04]" />
            <div class="pointer-events-none absolute inset-0 rounded-2xl ring-1 ring-inset ring-ink/5"></div>

            <span class="absolute left-3 top-3 rounded-full bg-white/92 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.1em] text-ink backdrop-blur">
                {{ $recipe->category->name }}
            </span>

            <div class="absolute right-3 top-3 z-10">
                <x-favorite-button :recipe="$recipe" :favorited="$favorited" />
            </div>
        </div>

        <div class="flex flex-1 flex-col pt-4">
            <div class="flex items-center gap-3 text-[12px] font-medium uppercase tracking-[0.08em] text-muted">
                <span class="inline-flex items-center gap-1.5"><x-icon name="clock" class="size-3.5" />{{ $recipe->totalTimeLabel() }}</span>
                <span class="size-1 rounded-full bg-line" aria-hidden="true"></span>
                <x-difficulty :difficulty="$recipe->difficulty" />
            </div>

            <h3 class="mt-2 font-serif text-[1.3rem] leading-snug text-ink transition group-hover:text-brand">
                <a href="{{ $recipe->url() }}" class="after:absolute after:inset-0 after:rounded-2xl focus-visible:outline-none focus-visible:after:ring-2 focus-visible:after:ring-brand focus-visible:after:ring-offset-4 focus-visible:after:ring-offset-canvas">{{ $recipe->title }}</a>
            </h3>

            <div class="mt-auto flex items-center justify-between pt-3">
                @if ($recipe->ratings_count)
                    <x-rating :value="$recipe->rating_avg" :count="$recipe->ratings_count" size="sm" />
                @else
                    <span class="text-[13px] text-muted">Seja o primeiro a avaliar</span>
                @endif
                <span class="inline-flex items-center gap-1 text-[13px] text-muted"><x-icon name="users" class="size-3.5" />{{ $recipe->servings }}</span>
            </div>
        </div>
    </article>
@endif
