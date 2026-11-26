@props(['recipe'])

@php
    $groups = $recipe->ingredients->groupBy(fn ($item) => $item->group ?: '');
@endphp

<section aria-labelledby="ingredientes" x-data="ingredientList({{ $recipe->servings }}, 'ing-{{ $recipe->id }}')"
    {{ $attributes->merge(['class' => 'print-avoid-break']) }}>
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="eyebrow" data-print-hidden>Mise en place</p>
            <h2 id="ingredientes" class="mt-1 font-serif text-3xl">Ingredientes</h2>
        </div>

        <div class="flex items-center gap-1 rounded-full border border-line bg-white p-1" data-print-hidden role="group" aria-label="Ajustar rendimento">
            <button type="button" x-on:click="decrement()" class="inline-flex size-9 items-center justify-center rounded-full hover:bg-surface disabled:opacity-40" x-bind:disabled="servings <= 1" aria-label="Diminuir porções">
                <x-icon name="minus" class="size-4" />
            </button>
            <span class="min-w-24 text-center text-sm font-medium" aria-live="polite"><span x-text="servings">{{ $recipe->servings }}</span> <span x-text="servings === 1 ? 'porção' : 'porções'">porções</span></span>
            <button type="button" x-on:click="increment()" class="inline-flex size-9 items-center justify-center rounded-full hover:bg-surface" aria-label="Aumentar porções">
                <x-icon name="plus" class="size-4" />
            </button>
        </div>
    </div>

    <p class="mt-3 text-sm text-muted print-only">Rendimento: {{ $recipe->servings }} {{ $recipe->servings === 1 ? 'porção' : 'porções' }}</p>

    <div class="mt-6 space-y-8">
        @foreach ($groups as $group => $items)
            <div>
                @if ($group !== '')
                    <h3 class="mb-3 flex items-center gap-3 text-[13px] font-semibold uppercase tracking-[0.12em] text-brand">
                        {{ $group }}<span class="h-px flex-1 bg-line" aria-hidden="true"></span>
                    </h3>
                @endif
                <ul class="divide-y divide-line/70">
                    @foreach ($items as $ingredient)
                        <li>
                            <label class="flex cursor-pointer items-start gap-4 py-3.5 text-[16px] leading-snug">
                                <input type="checkbox" class="peer sr-only" x-on:change="toggle({{ $ingredient->id }})" x-bind:checked="isChecked({{ $ingredient->id }})">
                                <span class="mt-0.5 inline-flex size-5 shrink-0 items-center justify-center rounded-full border-[1.5px] border-muted/70 text-white transition peer-checked:border-brand peer-checked:bg-brand peer-focus-visible:ring-2 peer-focus-visible:ring-brand peer-focus-visible:ring-offset-2" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" class="size-3" fill="none" stroke="currentColor" stroke-width="3"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
                                </span>
                                <span class="transition peer-checked:text-muted peer-checked:line-through">
                                    @if ($ingredient->quantity)
                                        <strong class="font-semibold text-ink"><span x-text="scaled(@js($ingredient->quantity))">{{ $ingredient->quantity }}</span>{{ $ingredient->unit ? ' '.$ingredient->unit : '' }}</strong>
                                        {{ $ingredient->name }}
                                    @else
                                        {{ $ingredient->name }}@if ($ingredient->unit) <span class="text-muted">{{ $ingredient->unit }}</span>@endif
                                    @endif
                                </span>
                            </label>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>

    <button type="button" x-show="checked.length" x-cloak x-on:click="reset()" class="mt-4 text-sm text-muted underline underline-offset-4 hover:text-ink" data-print-hidden>
        Desmarcar todos
    </button>
</section>
