<div x-data="{ filters: false }" x-on:keydown.escape.window="filters = false">
    {{-- Barra de busca + ordenação --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
        <div class="relative flex-1">
            <label for="busca-receitas" class="sr-only">Buscar por nome, ingrediente, categoria ou tag</label>
            <x-icon name="search" class="pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-muted" />
            <input id="busca-receitas" type="search" wire:model.live.debounce.400ms="q"
                placeholder="Buscar por nome, ingrediente, categoria ou tag…" autocomplete="off" enterkeyhint="search"
                @if ($searchMode) autofocus @endif
                class="input h-12 rounded-full pl-12 pr-11">
            @if ($q !== '')
                <button type="button" wire:click="clearSearch" class="absolute right-2 top-1/2 inline-flex size-8 -translate-y-1/2 items-center justify-center rounded-full text-muted hover:bg-surface hover:text-ink" aria-label="Limpar busca">
                    <x-icon name="x" class="size-4" />
                </button>
            @endif
        </div>

        <div class="flex gap-3">
            <button type="button" x-on:click="filters = true" class="btn btn-ghost flex-1 lg:hidden" aria-controls="filtros-drawer" x-bind:aria-expanded="filters">
                <x-icon name="sliders" class="size-[18px]" /> Filtros
                @if ($this->activeFiltersCount())
                    <span class="inline-flex size-5 items-center justify-center rounded-full bg-brand text-[11px] text-white">{{ $this->activeFiltersCount() }}</span>
                @endif
            </button>

            <div class="relative flex-1 sm:flex-none">
                <label for="ordenar" class="sr-only">Ordenar por</label>
                <select id="ordenar" wire:model.live="ordem" class="input h-12 appearance-none rounded-full pr-10 sm:w-56">
                    @foreach ($sorts as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
                <x-icon name="chevron-down" class="pointer-events-none absolute right-4 top-1/2 size-4 -translate-y-1/2 text-muted" />
            </div>
        </div>
    </div>

    <div class="mt-8 grid gap-10 lg:grid-cols-[240px_1fr] xl:grid-cols-[260px_1fr] lg:gap-12">
        {{-- Sidebar de filtros (desktop) --}}
        <aside class="hidden lg:block" aria-label="Filtros">
            <div class="sticky top-28">
                <div class="flex items-center justify-between">
                    <h2 class="font-serif text-xl">Filtrar</h2>
                    @if ($this->activeFiltersCount())
                        <button type="button" wire:click="clearFilters" class="text-sm text-brand underline underline-offset-4">Limpar</button>
                    @endif
                </div>
                <x-filter-panel class="mt-6" id-prefix="d" :categories="$categories" :difficulties="$difficulties" :types="$types" :times="$times" :show-category="! $lockedCategory" />
            </div>
        </aside>

        {{-- Drawer de filtros (mobile/tablet) --}}
        <div x-cloak x-show="filters" class="fixed inset-0 z-50 lg:hidden" role="dialog" aria-modal="true" aria-labelledby="filtros-titulo" id="filtros-drawer">
            <div x-show="filters" x-transition.opacity class="absolute inset-0 bg-ink/40" x-on:click="filters = false"></div>
            <div x-show="filters" x-trap.noscroll.inert="filters"
                x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0"
                x-transition:leave="transition duration-200 ease-in" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full"
                class="absolute inset-x-0 bottom-0 flex max-h-[88dvh] flex-col rounded-t-3xl bg-canvas shadow-float">
                <div class="flex items-center justify-between border-b border-line px-5 py-4">
                    <h2 id="filtros-titulo" class="font-serif text-xl">Filtrar receitas</h2>
                    <button type="button" class="icon-btn -mr-2" x-on:click="filters = false" aria-label="Fechar filtros">
                        <x-icon name="x" class="size-6" />
                    </button>
                </div>
                <div class="flex-1 overflow-y-auto px-5 py-6">
                    <x-filter-panel id-prefix="m" :categories="$categories" :difficulties="$difficulties" :types="$types" :times="$times" :show-category="! $lockedCategory" />
                </div>
                <div class="grid grid-cols-2 gap-3 border-t border-line p-4 safe-bottom">
                    <button type="button" wire:click="clearFilters" class="btn btn-ghost">Limpar</button>
                    <button type="button" x-on:click="filters = false" class="btn btn-primary">
                        Ver {{ $recipes->total() }} {{ $recipes->total() === 1 ? 'receita' : 'receitas' }}
                    </button>
                </div>
            </div>
        </div>

        {{-- Resultados --}}
        <section aria-labelledby="resultados-titulo" class="min-w-0">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                <h2 id="resultados-titulo" class="text-sm text-muted" aria-live="polite">
                    @if ($q !== '')
                        <span class="font-semibold text-ink">{{ $recipes->total() }}</span> {{ $recipes->total() === 1 ? 'resultado' : 'resultados' }} para “<span class="text-ink">{{ $q }}</span>”
                    @else
                        <span class="font-semibold text-ink">{{ $recipes->total() }}</span> {{ $recipes->total() === 1 ? 'receita' : 'receitas' }}
                    @endif
                </h2>

                @if ($this->activeFiltersCount())
                    <ul class="flex flex-wrap gap-2" aria-label="Filtros ativos">
                        @if ($categoria && ! $lockedCategory)
                            <li><button type="button" wire:click="$set('categoria', '')" class="badge gap-1.5 hover:bg-surface-strong">{{ $categories->firstWhere('slug', $categoria)?->name ?? $categoria }} <x-icon name="x" class="size-3" /><span class="sr-only">remover filtro</span></button></li>
                        @endif
                        @if ($tipo)
                            <li><button type="button" wire:click="$set('tipo', '')" class="badge gap-1.5 hover:bg-surface-strong">{{ $types[$tipo] ?? $tipo }} <x-icon name="x" class="size-3" /><span class="sr-only">remover filtro</span></button></li>
                        @endif
                        @if ($dificuldade)
                            <li><button type="button" wire:click="$set('dificuldade', '')" class="badge gap-1.5 hover:bg-surface-strong">{{ $difficulties[$dificuldade] ?? $dificuldade }} <x-icon name="x" class="size-3" /><span class="sr-only">remover filtro</span></button></li>
                        @endif
                        @if ($tempo)
                            <li><button type="button" wire:click="$set('tempo', '')" class="badge gap-1.5 hover:bg-surface-strong">{{ $times[$tempo] ?? $tempo }} <x-icon name="x" class="size-3" /><span class="sr-only">remover filtro</span></button></li>
                        @endif
                        @if ($tag)
                            <li><button type="button" wire:click="$set('tag', '')" class="badge gap-1.5 hover:bg-surface-strong">#{{ $tag }} <x-icon name="x" class="size-3" /><span class="sr-only">remover filtro</span></button></li>
                        @endif
                    </ul>
                @endif
            </div>

            <div wire:loading.delay.class="opacity-50" wire:target="q,categoria,dificuldade,tempo,tipo,tag,ordem,clearFilters,clearSearch,gotoPage,nextPage,previousPage" class="transition-opacity">
                @if ($recipes->isEmpty())
                    <x-empty-state icon="search" title="Nenhuma receita encontrada"
                        description="Tente outro termo ou remova alguns filtros. Às vezes o ingrediente certo está a uma palavra de distância.">
                        @if ($this->activeFiltersCount())
                            <button type="button" wire:click="clearFilters" class="btn btn-primary">Limpar filtros</button>
                        @endif
                        @if ($q !== '')
                            <button type="button" wire:click="clearSearch" class="btn btn-ghost">Limpar busca</button>
                        @endif
                    </x-empty-state>
                @else
                    <x-recipe-grid :recipes="$recipes" :favorited-ids="$favoritedIds" columns="3" :eager-first="2" />

                    <div class="mt-14">
                        {{ $recipes->links(data: ['scrollTo' => '#resultados-titulo']) }}
                    </div>
                @endif
            </div>
        </section>
    </div>
</div>
