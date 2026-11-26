<div x-data="{ confirmId: null, confirmName: '' }">
    <div class="mb-6 flex justify-end">
        <button type="button" wire:click="create" class="btn btn-primary"><x-icon name="plus" class="size-4" />Nova categoria</button>
    </div>

    @if ($categories->isEmpty())
        <div class="card">
            <x-empty-state icon="folder" title="Nenhuma categoria" description="Crie a primeira categoria para organizar as receitas." />
        </div>
    @else
        <ul class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3" role="list">
            @foreach ($categories as $category)
                <li wire:key="cat-{{ $category->id }}" class="card flex gap-4 p-4">
                    @if ($category->hasImage())
                        <img src="{{ $category->imageUrl('sm') }}" alt="" width="80" height="80" loading="lazy" class="size-20 shrink-0 rounded-xl object-cover">
                    @else
                        <span class="flex size-20 shrink-0 items-center justify-center rounded-xl bg-brand-soft font-serif text-3xl italic text-brand/40">{{ mb_substr($category->name, 0, 1) }}</span>
                    @endif
                    <div class="min-w-0 flex-1">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="truncate font-serif text-lg">{{ $category->name }}</p>
                                <p class="truncate text-[13px] text-muted">/categorias/{{ $category->slug }}</p>
                            </div>
                            <span class="shrink-0 rounded-full bg-surface px-2 py-0.5 text-xs text-muted" title="Ordem de exibição">#{{ $category->position }}</span>
                        </div>
                        <p class="mt-2 text-[13px] text-muted">{{ $category->published_count }} publicadas · {{ $category->recipes_count }} no total</p>
                        <div class="mt-3 flex gap-1">
                            <button type="button" wire:click="edit({{ $category->id }})" class="btn btn-ghost btn-sm"><x-icon name="edit" class="size-4" />Editar</button>
                            <a href="{{ $category->url() }}" target="_blank" rel="noopener" class="icon-btn size-9" aria-label="Ver {{ $category->name }} no site"><x-icon name="eye" class="size-4" /></a>
                            <button type="button" x-on:click="confirmId = {{ $category->id }}; confirmName = @js($category->name)" class="icon-btn size-9 text-danger hover:bg-danger-soft" aria-label="Excluir {{ $category->name }}"><x-icon name="trash" class="size-4" /></button>
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif

    {{-- Formulário (drawer) --}}
    <div x-data="{ open: $wire.entangle('showForm') }" x-cloak x-show="open" class="fixed inset-0 z-50" role="dialog" aria-modal="true" aria-labelledby="categoria-form-titulo">
        <div x-show="open" x-transition.opacity class="absolute inset-0 bg-ink/40" x-on:click="$wire.cancel()"></div>
        <div x-show="open" x-trap.noscroll="open"
            x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
            x-transition:leave="transition duration-200 ease-in" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
            class="absolute inset-y-0 right-0 flex w-full max-w-lg flex-col bg-white shadow-float">
            <form wire:submit="save" class="flex h-full flex-col" novalidate>
                <div class="flex items-center justify-between border-b border-line px-6 py-4">
                    <h2 id="categoria-form-titulo" class="font-serif text-2xl">{{ $editingId ? 'Editar categoria' : 'Nova categoria' }}</h2>
                    <button type="button" class="icon-btn -mr-2" wire:click="cancel" aria-label="Fechar"><x-icon name="x" /></button>
                </div>
                <div class="flex-1 space-y-5 overflow-y-auto px-6 py-6">
                    <div>
                        <label for="cat-name" class="label">Nome</label>
                        <input id="cat-name" type="text" wire:model="name" maxlength="80" required class="input" @error('name') aria-invalid="true" aria-describedby="name-erro" @enderror>
                        <x-input-error for="name" />
                    </div>
                    <div>
                        <label for="cat-slug" class="label">Slug <span class="font-normal text-muted">(opcional)</span></label>
                        <input id="cat-slug" type="text" wire:model="slug" maxlength="100" class="input" placeholder="gerado a partir do nome">
                        <x-input-error for="slug" />
                    </div>
                    <div>
                        <label for="cat-description" class="label">Descrição</label>
                        <textarea id="cat-description" wire:model="description" rows="3" maxlength="1000" class="input resize-y"></textarea>
                        <x-input-error for="description" />
                    </div>
                    <div>
                        <label for="cat-position" class="label">Ordem de exibição</label>
                        <input id="cat-position" type="number" wire:model="position" min="0" max="999" class="input w-32">
                        <x-input-error for="position" />
                    </div>
                    <div>
                        <span class="label">Imagem</span>
                        <div class="flex items-center gap-4">
                            <div class="size-24 shrink-0 overflow-hidden rounded-xl bg-surface">
                                @if ($image && ! $errors->has('image'))
                                    <img src="{{ $image->temporaryUrl() }}" alt="Pré-visualização" class="size-full object-cover">
                                @elseif ($currentImageUrl)
                                    <img src="{{ $currentImageUrl }}" alt="Imagem atual" class="size-full object-cover">
                                @else
                                    <span class="flex size-full items-center justify-center text-muted"><x-icon name="image" /></span>
                                @endif
                            </div>
                            <div class="space-y-2">
                                <label for="cat-image" class="btn btn-ghost btn-sm cursor-pointer"><x-icon name="upload" class="size-4" />Escolher arquivo</label>
                                <input id="cat-image" type="file" wire:model="image" accept="image/jpeg,image/png,image/webp" class="sr-only">
                                @if ($currentImageUrl || $image)
                                    <button type="button" wire:click="clearImage" class="block text-sm text-danger hover:underline">Remover imagem</button>
                                @endif
                                <p class="text-[12px] text-muted">JPG, PNG ou WebP · até 4 MB · mín. 400×300 px</p>
                                <div wire:loading wire:target="image" class="text-[12px] text-brand">Enviando…</div>
                            </div>
                        </div>
                        <x-input-error for="image" />
                    </div>
                </div>
                <div class="flex justify-end gap-3 border-t border-line px-6 py-4">
                    <button type="button" wire:click="cancel" class="btn btn-ghost">Cancelar</button>
                    <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="save,image">Salvar</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Confirmação de exclusão --}}
    <div x-cloak x-show="confirmId" class="fixed inset-0 z-50 flex items-end justify-center p-4 sm:items-center" role="alertdialog" aria-modal="true" aria-labelledby="cat-excluir-titulo">
        <div x-show="confirmId" x-transition.opacity class="absolute inset-0 bg-ink/40" x-on:click="confirmId = null"></div>
        <div x-show="confirmId" x-transition x-trap.noscroll="confirmId" class="relative w-full max-w-md rounded-3xl bg-white p-6 shadow-float sm:p-8">
            <h2 id="cat-excluir-titulo" class="font-serif text-2xl">Excluir “<span x-text="confirmName"></span>”?</h2>
            <p class="mt-2 text-[15px] text-muted">Só é possível excluir categorias sem receitas vinculadas.</p>
            <div class="mt-8 flex justify-end gap-3">
                <button type="button" class="btn btn-ghost" x-on:click="confirmId = null">Cancelar</button>
                <button type="button" class="btn btn-danger" x-on:click="$wire.delete(confirmId); confirmId = null">Excluir</button>
            </div>
        </div>
    </div>
</div>
