<div x-data="{ confirmId: null, confirmTitle: '' }">
    {{-- Filtros --}}
    <div class="card flex flex-col gap-3 p-4 lg:flex-row lg:items-center">
        <div class="relative flex-1">
            <label for="admin-busca" class="sr-only">Buscar por título</label>
            <x-icon name="search" class="pointer-events-none absolute left-4 top-1/2 size-4 -translate-y-1/2 text-muted" />
            <input id="admin-busca" type="search" wire:model.live.debounce.400ms="search" placeholder="Buscar por título…" class="input h-11 rounded-full pl-10">
        </div>
        <div class="flex gap-1 overflow-x-auto scrollbar-none rounded-full bg-surface p-1" role="tablist" aria-label="Status">
            @foreach (['todas' => 'Todas', 'publicadas' => 'Publicadas', 'rascunhos' => 'Rascunhos', 'destaques' => 'Destaques', 'lixeira' => 'Lixeira'] as $value => $label)
                <button type="button" role="tab" aria-selected="{{ $status === $value ? 'true' : 'false' }}" wire:click="$set('status', '{{ $value }}')"
                    @class(['whitespace-nowrap rounded-full px-4 py-2 text-sm font-medium transition', 'bg-white text-ink shadow-sm' => $status === $value, 'text-muted hover:text-ink' => $status !== $value])>
                    {{ $label }}
                </button>
            @endforeach
        </div>
        <div class="relative">
            <label for="admin-categoria" class="sr-only">Categoria</label>
            <select id="admin-categoria" wire:model.live="category" class="input h-11 appearance-none rounded-full pr-10 lg:w-48">
                <option value="">Todas as categorias</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
            <x-icon name="chevron-down" class="pointer-events-none absolute right-4 top-1/2 size-4 -translate-y-1/2 text-muted" />
        </div>
    </div>

    <div class="mt-6 transition-opacity" wire:loading.class="opacity-60" wire:target="search,status,category,gotoPage,nextPage,previousPage">
        @if ($recipes->isEmpty())
            <div class="card">
                <x-empty-state icon="book" title="Nenhuma receita encontrada" :description="$status === 'lixeira' ? 'A lixeira está vazia.' : 'Ajuste os filtros ou crie uma nova receita.'">
                    <a href="{{ route('admin.recipes.create') }}" class="btn btn-primary"><x-icon name="plus" class="size-4" />Nova receita</a>
                </x-empty-state>
            </div>
        @else
            {{-- Tabela (desktop) --}}
            <div class="card hidden overflow-hidden md:block">
                <table class="w-full text-left text-sm">
                    <caption class="sr-only">Lista de receitas</caption>
                    <thead class="border-b border-line bg-surface/60 text-[11px] uppercase tracking-[0.1em] text-muted">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-semibold">Receita</th>
                            <th scope="col" class="px-3 py-3 font-semibold">Status</th>
                            <th scope="col" class="hidden px-3 py-3 font-semibold xl:table-cell">Engajamento</th>
                            <th scope="col" class="px-3 py-3 font-semibold">Publicar</th>
                            <th scope="col" class="px-3 py-3 font-semibold">Destaque</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold"><span class="sr-only">Ações</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($recipes as $recipe)
                            <tr wire:key="row-{{ $recipe->id }}" class="transition hover:bg-canvas">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-4">
                                        <x-recipe-image :recipe="$recipe" sizes="56px" class="size-14 shrink-0 rounded-xl" />
                                        <div class="min-w-0">
                                            @if ($recipe->trashed())
                                                <p class="truncate font-medium">{{ $recipe->title }}</p>
                                            @else
                                                <a href="{{ route('admin.recipes.edit', $recipe) }}" class="block truncate font-medium hover:text-brand">{{ $recipe->title }}</a>
                                            @endif
                                            <p class="text-[13px] text-muted">{{ $recipe->category->name }} · {{ $recipe->totalTimeLabel() }} · {{ $recipe->difficulty->label() }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 py-3"><x-admin.status :published="$recipe->published" :featured="$recipe->featured" :trashed="$recipe->trashed()" /></td>
                                <td class="hidden px-3 py-3 text-[13px] text-muted xl:table-cell">
                                    {{ $recipe->favorites_count }} ♥ · {{ number_format($recipe->rating_avg, 1, ',', '') }}★ ({{ $recipe->ratings_count }})
                                </td>
                                <td class="px-3 py-3">
                                    @unless ($recipe->trashed())
                                        <x-admin.toggle :on="$recipe->published" wire:click="togglePublished({{ $recipe->id }})" :label="($recipe->published ? 'Despublicar ' : 'Publicar ').$recipe->title" />
                                    @endunless
                                </td>
                                <td class="px-3 py-3">
                                    @unless ($recipe->trashed())
                                        <x-admin.toggle :on="$recipe->featured" wire:click="toggleFeatured({{ $recipe->id }})" :label="($recipe->featured ? 'Remover destaque de ' : 'Destacar ').$recipe->title" />
                                    @endunless
                                </td>
                                <td class="px-5 py-3">
                                    <div class="flex justify-end gap-1">
                                        @if ($recipe->trashed())
                                            <button type="button" wire:click="restore({{ $recipe->id }})" class="btn btn-ghost btn-sm"><x-icon name="restore" class="size-4" />Restaurar</button>
                                        @else
                                            <a href="{{ route('recipes.show', $recipe->slug) }}" target="_blank" rel="noopener" class="icon-btn size-9" aria-label="Ver {{ $recipe->title }} no site"><x-icon name="eye" class="size-4" /></a>
                                            <a href="{{ route('admin.recipes.edit', $recipe) }}" class="icon-btn size-9" aria-label="Editar {{ $recipe->title }}"><x-icon name="edit" class="size-4" /></a>
                                            <button type="button" x-on:click="confirmId = {{ $recipe->id }}; confirmTitle = @js($recipe->title)" class="icon-btn size-9 text-danger hover:bg-danger-soft" aria-label="Excluir {{ $recipe->title }}"><x-icon name="trash" class="size-4" /></button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Cards (mobile) --}}
            <ul class="space-y-3 md:hidden" role="list">
                @foreach ($recipes as $recipe)
                    <li wire:key="card-{{ $recipe->id }}" class="card p-4">
                        <div class="flex gap-4">
                            <x-recipe-image :recipe="$recipe" sizes="64px" class="size-16 shrink-0 rounded-xl" />
                            <div class="min-w-0 flex-1">
                                <p class="font-medium leading-snug">{{ $recipe->title }}</p>
                                <p class="mt-0.5 text-[13px] text-muted">{{ $recipe->category->name }}</p>
                                <x-admin.status class="mt-2" :published="$recipe->published" :featured="$recipe->featured" :trashed="$recipe->trashed()" />
                            </div>
                        </div>
                        <div class="mt-4 flex flex-wrap gap-2 border-t border-line pt-3">
                            @if ($recipe->trashed())
                                <button type="button" wire:click="restore({{ $recipe->id }})" class="btn btn-ghost btn-sm">Restaurar</button>
                            @else
                                <a href="{{ route('admin.recipes.edit', $recipe) }}" class="btn btn-ghost btn-sm">Editar</a>
                                <button type="button" wire:click="togglePublished({{ $recipe->id }})" class="btn btn-ghost btn-sm">{{ $recipe->published ? 'Despublicar' : 'Publicar' }}</button>
                                <button type="button" wire:click="toggleFeatured({{ $recipe->id }})" class="btn btn-ghost btn-sm">{{ $recipe->featured ? 'Tirar destaque' : 'Destacar' }}</button>
                                <button type="button" x-on:click="confirmId = {{ $recipe->id }}; confirmTitle = @js($recipe->title)" class="btn btn-ghost btn-sm text-danger">Excluir</button>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>

            <div class="mt-8">{{ $recipes->links() }}</div>
        @endif
    </div>

    {{-- Modal de confirmação de exclusão --}}
    <div x-cloak x-show="confirmId" class="fixed inset-0 z-50 flex items-end justify-center p-4 sm:items-center" role="alertdialog" aria-modal="true" aria-labelledby="excluir-titulo" aria-describedby="excluir-desc">
        <div x-show="confirmId" x-transition.opacity class="absolute inset-0 bg-ink/40" x-on:click="confirmId = null"></div>
        <div x-show="confirmId" x-transition x-trap.noscroll="confirmId" class="relative w-full max-w-md rounded-3xl bg-white p-6 shadow-float sm:p-8">
            <span class="flex size-12 items-center justify-center rounded-full bg-danger-soft text-danger"><x-icon name="trash" /></span>
            <h2 id="excluir-titulo" class="mt-5 font-serif text-2xl">Mover para a lixeira?</h2>
            <p id="excluir-desc" class="mt-2 text-[15px] text-muted">“<span x-text="confirmTitle"></span>” deixará de aparecer no site. Você pode restaurá-la depois pela aba Lixeira.</p>
            <div class="mt-8 flex justify-end gap-3">
                <button type="button" class="btn btn-ghost" x-on:click="confirmId = null">Cancelar</button>
                <button type="button" class="btn btn-danger" x-on:click="$wire.delete(confirmId); confirmId = null">Excluir</button>
            </div>
        </div>
    </div>
</div>
