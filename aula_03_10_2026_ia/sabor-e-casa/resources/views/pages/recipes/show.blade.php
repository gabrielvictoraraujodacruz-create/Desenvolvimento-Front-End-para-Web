@php
    use App\Models\Recipe;

    $schema = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Recipe',
        'name' => $recipe->title,
        'description' => $recipe->description,
        'image' => $recipe->hasImage() ? [$recipe->imageUrl()] : null,
        'author' => ['@type' => 'Organization', 'name' => setting('site_name')],
        'datePublished' => $recipe->published_at?->toDateString(),
        'dateModified' => $recipe->updated_at?->toIso8601String(),
        'prepTime' => Recipe::isoDuration($recipe->prep_time),
        'cookTime' => Recipe::isoDuration($recipe->cook_time),
        'totalTime' => Recipe::isoDuration($recipe->total_time),
        'recipeYield' => $recipe->servings.' '.($recipe->servings === 1 ? 'porção' : 'porções'),
        'recipeCategory' => $recipe->category->name,
        'recipeCuisine' => 'Brasileira',
        'keywords' => $recipe->tags->pluck('name')->implode(', ') ?: null,
        'recipeIngredient' => $recipe->ingredients->map->label()->all(),
        'recipeInstructions' => collect($recipe->steps())->map(fn ($step, $i) => array_filter([
            '@type' => 'HowToStep',
            'name' => $step['title'],
            'text' => $step['text'],
            'url' => $recipe->url().'#etapa-'.($i + 1),
        ]))->all(),
        'aggregateRating' => $recipe->ratings_count ? [
            '@type' => 'AggregateRating',
            'ratingValue' => round($recipe->rating_avg, 1),
            'ratingCount' => $recipe->ratings_count,
            'bestRating' => 5,
            'worstRating' => 1,
        ] : null,
    ]);

    $stats = [
        ['label' => 'Preparo', 'value' => Recipe::formatMinutes($recipe->prep_time), 'icon' => 'utensils'],
        ['label' => 'Cozimento', 'value' => $recipe->cook_time ? Recipe::formatMinutes($recipe->cook_time) : '—', 'icon' => 'flame'],
        ['label' => 'Tempo total', 'value' => $recipe->totalTimeLabel(), 'icon' => 'timer'],
        ['label' => 'Rendimento', 'value' => $recipe->servings.' '.($recipe->servings === 1 ? 'porção' : 'porções'), 'icon' => 'users'],
        ['label' => 'Dificuldade', 'value' => $recipe->difficulty->label(), 'icon' => 'chef-hat'],
    ];
@endphp

<x-layout
    :title="$recipe->meta_title ?: $recipe->title"
    :description="$recipe->meta_description ?: $recipe->description"
    :image="$recipe->hasImage() ? $recipe->imageUrl() : null"
    :canonical="$recipe->url()"
    type="article"
    :noindex="! $recipe->published">

    <x-slot:head>
        <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
        @if ($recipe->published_at)
            <meta property="article:published_time" content="{{ $recipe->published_at->toIso8601String() }}">
        @endif
        <meta property="article:section" content="{{ $recipe->category->name }}">
        @foreach ($recipe->tags as $tag)
            <meta property="article:tag" content="{{ $tag->name }}">
        @endforeach
    </x-slot:head>

    @unless ($recipe->published)
        <div class="border-b border-accent/40 bg-accent-soft print-hidden" role="status">
            <div class="container-page flex flex-wrap items-center justify-between gap-3 py-3 text-sm">
                <p><strong>Pré-visualização:</strong> esta receita é um rascunho e não está visível ao público.</p>
                <a href="{{ route('admin.recipes.edit', $recipe) }}" class="link">Editar receita</a>
            </div>
        </div>
    @endunless

    <article class="container-page pt-6 sm:pt-10">
        <x-breadcrumb class="print-hidden" :items="[
            ['label' => 'Receitas', 'url' => route('recipes.index')],
            ['label' => $recipe->category->name, 'url' => $recipe->category->url()],
            ['label' => $recipe->title],
        ]" />

        {{-- Cabeçalho --}}
        <header class="mt-8 grid gap-8 lg:mt-12 lg:grid-cols-12 lg:items-end lg:gap-12">
            <div class="lg:col-span-8">
                <a href="{{ $recipe->category->url() }}" class="eyebrow inline-flex items-center gap-2 hover:underline">
                    <span class="size-1.5 rounded-full bg-accent" aria-hidden="true"></span>{{ $recipe->category->name }}
                </a>
                <h1 class="mt-4 font-serif text-[2.4rem] leading-[1.08] tracking-tight sm:text-5xl lg:text-6xl">{{ $recipe->title }}</h1>
                <p class="mt-5 max-w-2xl text-[17px] leading-relaxed text-muted sm:text-lg">{{ $recipe->description }}</p>
            </div>

            <div class="flex flex-col gap-5 lg:col-span-4 lg:items-end" data-print-hidden>
                <a href="#avaliacoes" class="inline-flex items-center gap-2 text-sm hover:text-brand">
                    <x-rating :value="$recipe->rating_avg" :count="$recipe->ratings_count" />
                </a>
                <div class="flex flex-wrap gap-2 lg:justify-end">
                    <x-favorite-button :recipe="$recipe" :favorited="$isFavorited" variant="full" />
                    <x-share-button :url="$recipe->url()" :title="$recipe->title" :text="$recipe->excerpt(100)" />
                    <button type="button" onclick="window.print()" class="btn btn-ghost" aria-label="Imprimir receita">
                        <x-icon name="printer" class="size-[18px]" /> <span class="hidden sm:inline">Imprimir</span>
                    </button>
                </div>
            </div>
        </header>

        {{-- Informações rápidas --}}
        <dl class="mt-8 grid grid-cols-2 gap-px overflow-hidden rounded-2xl border border-line bg-line sm:grid-cols-3 lg:mt-10 lg:grid-cols-5">
            @foreach ($stats as $stat)
                <div @class(['flex items-center gap-3 bg-white px-4 py-4 sm:px-5', 'col-span-2 sm:col-span-1' => $loop->last])>
                    <span class="hidden size-10 shrink-0 items-center justify-center rounded-full bg-surface text-brand min-[380px]:flex" data-print-hidden>
                        <x-icon :name="$stat['icon']" class="size-[18px]" />
                    </span>
                    <div>
                        <dt class="text-[11px] font-semibold uppercase tracking-[0.12em] text-muted">{{ $stat['label'] }}</dt>
                        <dd class="mt-0.5 font-serif text-lg leading-tight">{{ $stat['value'] }}</dd>
                    </div>
                </div>
            @endforeach
        </dl>

        {{-- Imagem principal --}}
        <figure class="mt-8 lg:mt-10">
            <div class="overflow-hidden rounded-[1.75rem] bg-surface">
                <x-recipe-image :recipe="$recipe" eager sizes="(min-width: 1400px) 1300px, 100vw" class="print-image aspect-[4/3] w-full sm:aspect-[16/9] lg:aspect-[21/9]" />
            </div>
        </figure>

        {{-- Corpo: ingredientes (sticky) + preparo --}}
        <div class="print-grid mt-12 grid gap-12 lg:mt-16 lg:grid-cols-12 lg:gap-16">
            <aside class="lg:col-span-5 xl:col-span-4">
                <div class="lg:sticky lg:top-28">
                    <div class="rounded-2xl border border-line bg-white p-6 sm:p-8">
                        <x-recipe-ingredients :recipe="$recipe" />
                    </div>
                </div>
            </aside>

            <div class="space-y-12 lg:col-span-7 xl:col-span-8">
                <x-recipe-instructions :recipe="$recipe" />

                @if ($tips = $recipe->tipsList())
                    <section aria-labelledby="dicas" class="print-avoid-break rounded-2xl bg-surface p-6 sm:p-8">
                        <p class="eyebrow flex items-center gap-2" data-print-hidden><x-icon name="leaf" class="size-4" />Do caderno da cozinha</p>
                        <h2 id="dicas" class="mt-2 font-serif text-2xl">Dicas para acertar</h2>
                        <ul class="mt-5 space-y-4">
                            @foreach ($tips as $tip)
                                <li class="flex gap-3 text-[16px] leading-relaxed">
                                    <span class="mt-2.5 size-1.5 shrink-0 rounded-full bg-accent" aria-hidden="true"></span>
                                    <span>{{ $tip }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                @if ($recipe->tags->isNotEmpty())
                    <div data-print-hidden>
                        <h2 class="sr-only">Tags</h2>
                        <ul class="flex flex-wrap gap-2">
                            @foreach ($recipe->tags as $tag)
                                <li><a href="{{ route('recipes.index', ['tag' => $tag->slug]) }}" class="chip">#{{ $tag->name }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div id="avaliacoes" class="scroll-mt-28">
                    <livewire:recipe-rating :recipe="$recipe" />
                </div>
            </div>
        </div>
    </article>

    {{-- Relacionadas --}}
    @if ($related->isNotEmpty())
        <section class="mt-20 border-t border-line pt-14 sm:pt-20 print-hidden" aria-labelledby="relacionadas-title">
            <div class="container-page">
                <x-section-heading id="relacionadas-title" eyebrow="Continue cozinhando" title="Você também vai gostar"
                    :link="$recipe->category->url()" :link-label="'Mais de '.$recipe->category->name" />
                <x-recipe-grid class="mt-10" :recipes="$related" :favorited-ids="$favoritedIds" />
            </div>
        </section>
    @endif
</x-layout>
