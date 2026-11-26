<x-layout :canonical="route('home')">
    <x-slot:head>
        <script type="application/ld+json">{!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => setting('site_name'),
            'url' => route('home'),
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => route('search').'?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
        @if ($hero?->hasImage())
            <link rel="preload" as="image" href="{{ $hero->imageUrl('sm') }}" imagesrcset="{{ $hero->imageUrl('sm') }} 640w, {{ $hero->imageUrl() }} 1600w" imagesizes="(min-width: 1024px) 55vw, 100vw" fetchpriority="high">
        @endif
    </x-slot:head>

    {{-- HERO --}}
    <section class="relative overflow-hidden border-b border-line" aria-labelledby="hero-title">
        <div class="container-page grid items-center gap-10 py-10 sm:py-14 lg:grid-cols-12 lg:gap-14 lg:py-20">
            <div class="lg:col-span-5 animate-fade-in">
                <p class="eyebrow flex items-center gap-2"><span class="size-1.5 rounded-full bg-accent" aria-hidden="true"></span>Livro de receitas · {{ ucfirst(now()->translatedFormat('F \d\e Y')) }}</p>
                <h1 id="hero-title" class="mt-5 font-serif text-[2.6rem] leading-[1.05] tracking-tight sm:text-6xl lg:text-[4.25rem]">
                    {{ setting('hero_title') }}
                </h1>
                <p class="mt-6 max-w-md text-[17px] leading-relaxed text-muted">{{ setting('hero_subtitle') }}</p>

                <x-search-bar class="mt-8 max-w-xl" id="busca-hero" />

                <div class="mt-5 flex flex-wrap items-center gap-2 text-sm text-muted">
                    <span>Populares:</span>
                    @foreach (['chocolate', 'massa', 'frango', 'bolo'] as $term)
                        <a href="{{ route('search', ['q' => $term]) }}" class="rounded-full border border-line bg-white px-3 py-1 transition hover:border-brand hover:text-brand">{{ $term }}</a>
                    @endforeach
                </div>
            </div>

            @if ($hero)
                <div class="lg:col-span-7">
                    <article class="group relative">
                        <div class="relative aspect-[4/3] overflow-hidden rounded-[1.75rem] bg-surface sm:aspect-[16/11]">
                            <x-recipe-image :recipe="$hero" eager sizes="(min-width: 1024px) 55vw, 100vw" class="size-full transition duration-1000 ease-out group-hover:scale-[1.03]" />
                            <div class="absolute inset-0 bg-linear-to-t from-ink/75 via-ink/5 to-transparent"></div>
                            <div class="absolute left-4 top-4 flex gap-2 sm:left-6 sm:top-6">
                                <span class="rounded-full bg-white/92 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.12em] backdrop-blur">Capa da edição</span>
                            </div>
                            <div class="absolute right-4 top-4 z-10 sm:right-6 sm:top-6">
                                <x-favorite-button :recipe="$hero" :favorited="in_array($hero->id, $favoritedIds, true)" />
                            </div>
                            <div class="absolute inset-x-0 bottom-0 p-5 text-white sm:p-8">
                                <p class="text-[12px] font-semibold uppercase tracking-[0.14em] text-white/80">{{ $hero->category->name }}</p>
                                <h2 class="mt-2 max-w-xl font-serif text-[1.75rem] leading-tight text-white sm:text-4xl">
                                    <a href="{{ $hero->url() }}" class="after:absolute after:inset-0 after:rounded-[1.75rem]">{{ $hero->title }}</a>
                                </h2>
                                <div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-white/85">
                                    <span class="inline-flex items-center gap-1.5"><x-icon name="clock" class="size-4" />{{ $hero->totalTimeLabel() }}</span>
                                    <span class="inline-flex items-center gap-1.5"><x-icon name="chef-hat" class="size-4" />{{ $hero->difficulty->label() }}</span>
                                    <span class="inline-flex items-center gap-1.5"><x-icon name="users" class="size-4" />{{ $hero->servings }} porções</span>
                                    @if ($hero->ratings_count)
                                        <span class="inline-flex items-center gap-1.5"><x-icon name="star" class="size-4 text-accent" filled />{{ number_format($hero->rating_avg, 1, ',', '') }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </article>
                </div>
            @endif
        </div>
    </section>

    {{-- CATEGORIAS --}}
    @if ($categories->isNotEmpty())
        <section class="py-14 sm:py-20" aria-labelledby="categorias-title">
            <div class="container-page">
                <x-section-heading id="categorias-title" eyebrow="Capítulos" title="Explore por categoria" :link="route('categories.index')" link-label="Todas as categorias" />
            </div>
            <div class="mt-8 overflow-x-auto scrollbar-none [scroll-padding-inline:1.25rem] snap-x snap-mandatory sm:[scroll-padding-inline:2rem]">
                <ul class="container-page flex gap-3 sm:gap-4 lg:grid lg:grid-cols-5 xl:grid-cols-10" role="list">
                    @foreach ($categories as $category)
                        <li class="w-32 shrink-0 snap-start sm:w-40 lg:w-auto">
                            <x-category-card :category="$category" :count="$category->published_count" />
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    {{-- DESTAQUES --}}
    @if ($featured->isNotEmpty())
        <section class="border-t border-line py-14 sm:py-20" aria-labelledby="destaques-title">
            <div class="container-page">
                <x-section-heading id="destaques-title" eyebrow="Seleção da casa" title="Receitas em destaque"
                    description="Escolhidas a dedo para inspirar a semana — do almoço de domingo ao doce de fim de tarde."
                    :link="route('recipes.index')" />
                <x-recipe-grid class="mt-10" :recipes="$featured->take(4)" :favorited-ids="$favoritedIds" />
            </div>
        </section>
    @endif

    {{-- RECEITA DA SEMANA --}}
    @if ($recipeOfWeek)
        <section class="py-6 sm:py-10" aria-labelledby="semana-title">
            <div class="container-page">
                <article class="group relative grid overflow-hidden rounded-[1.75rem] border border-line bg-white lg:grid-cols-2">
                    <div class="relative aspect-[4/3] overflow-hidden lg:aspect-auto lg:min-h-[460px]">
                        <x-recipe-image :recipe="$recipeOfWeek" sizes="(min-width: 1024px) 50vw, 100vw" class="absolute inset-0 size-full transition duration-1000 ease-out group-hover:scale-[1.03]" />
                    </div>
                    <div class="flex flex-col justify-center p-6 sm:p-10 lg:p-14">
                        <p class="eyebrow flex items-center gap-2"><x-icon name="sparkles" class="size-4 text-accent" />Receita da semana</p>
                        <h2 id="semana-title" class="mt-4 font-serif text-3xl leading-tight sm:text-[2.6rem]">
                            <a href="{{ $recipeOfWeek->url() }}" class="transition hover:text-brand">{{ $recipeOfWeek->title }}</a>
                        </h2>
                        <p class="mt-5 text-[16px] leading-relaxed text-muted">{{ $recipeOfWeek->excerpt(220) }}</p>

                        <dl class="mt-8 grid grid-cols-3 divide-x divide-line border-y border-line py-5 text-center">
                            <div>
                                <dt class="text-[11px] font-semibold uppercase tracking-[0.12em] text-muted">Tempo</dt>
                                <dd class="mt-1 font-serif text-xl">{{ $recipeOfWeek->totalTimeLabel() }}</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-semibold uppercase tracking-[0.12em] text-muted">Nível</dt>
                                <dd class="mt-1 font-serif text-xl">{{ $recipeOfWeek->difficulty->label() }}</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-semibold uppercase tracking-[0.12em] text-muted">Rende</dt>
                                <dd class="mt-1 font-serif text-xl">{{ $recipeOfWeek->servings }} porções</dd>
                            </div>
                        </dl>

                        <div class="mt-8 flex flex-wrap items-center gap-3">
                            <a href="{{ $recipeOfWeek->url() }}" class="btn btn-primary">Ver receita completa <x-icon name="arrow-right" class="size-4" /></a>
                            <x-favorite-button :recipe="$recipeOfWeek" :favorited="in_array($recipeOfWeek->id, $favoritedIds, true)" variant="full" />
                        </div>
                    </div>
                </article>
            </div>
        </section>
    @endif

    {{-- POPULARES --}}
    @if ($popular->isNotEmpty())
        <section class="py-14 sm:py-20" aria-labelledby="populares-title">
            <div class="container-page">
                <x-section-heading id="populares-title" eyebrow="As mais salvas" title="Receitas populares"
                    :link="route('recipes.index', ['ordem' => 'populares'])" />
                <ul class="mt-10 grid gap-4 md:grid-cols-2 lg:gap-5" role="list">
                    @foreach ($popular as $recipe)
                        <li><x-recipe-card :recipe="$recipe" variant="horizontal" :favorited="in_array($recipe->id, $favoritedIds, true)" class="h-full" /></li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    {{-- SOBREMESAS --}}
    @if ($desserts->isNotEmpty())
        <section class="border-y border-line bg-white py-14 sm:py-20" aria-labelledby="sobremesas-title">
            <div class="container-page">
                <x-section-heading id="sobremesas-title" eyebrow="Para adoçar" title="Sobremesas que fazem a mesa suspirar"
                    description="Bolos, tortas e doces de colher — com as medidas certas para dar certo em casa."
                    :link="route('recipes.index', ['tipo' => 'doce'])" link-label="Todas as sobremesas" />
                <x-recipe-grid class="mt-10" :recipes="$desserts" :favorited-ids="$favoritedIds" />
            </div>
        </section>
    @endif

    {{-- NEWSLETTER --}}
    <section class="py-16 sm:py-24" aria-labelledby="newsletter-title">
        <div class="container-page">
            <div class="mx-auto max-w-3xl rounded-[1.75rem] bg-surface px-6 py-12 text-center sm:px-14 sm:py-16">
                <span class="mx-auto flex size-12 items-center justify-center rounded-full bg-white text-brand ring-1 ring-line">
                    <x-icon name="mail" />
                </span>
                <p class="eyebrow mt-6">Carta da cozinha</p>
                <h2 id="newsletter-title" class="mt-3 font-serif text-3xl leading-tight sm:text-[2.6rem]">Receitas novas toda semana, direto no seu e-mail</h2>
                <p class="mx-auto mt-4 max-w-lg text-[16px] leading-relaxed text-muted">Uma seleção curta e cuidadosa. Sem spam — cancele quando quiser.</p>
                <div class="mx-auto mt-8 max-w-lg text-left">
                    <livewire:newsletter-form />
                </div>
            </div>
        </div>
    </section>
</x-layout>
