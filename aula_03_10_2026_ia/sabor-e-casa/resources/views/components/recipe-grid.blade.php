@props(['recipes', 'favoritedIds' => [], 'columns' => 4, 'eagerFirst' => 0])

@php
    $grid = match ((int) $columns) {
        2 => 'sm:grid-cols-2',
        3 => 'sm:grid-cols-2 lg:grid-cols-3',
        default => 'sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4',
    };
@endphp

<ul role="list" {{ $attributes->merge(['class' => "grid grid-cols-1 gap-x-6 gap-y-10 min-[420px]:grid-cols-2 min-[420px]:gap-x-4 {$grid} sm:gap-x-6 lg:gap-x-8 lg:gap-y-14"]) }}>
    @foreach ($recipes as $recipe)
        <li wire:key="recipe-{{ $recipe->id }}" class="animate-fade-in">
            <x-recipe-card :recipe="$recipe" :favorited="in_array($recipe->id, $favoritedIds, true)" :eager="$loop->index < $eagerFirst" class="h-full" />
        </li>
    @endforeach
</ul>
