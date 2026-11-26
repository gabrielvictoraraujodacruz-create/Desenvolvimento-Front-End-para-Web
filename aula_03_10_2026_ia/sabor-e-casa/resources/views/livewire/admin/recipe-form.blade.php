<form wire:submit="save" class="grid gap-6 xl:grid-cols-12" novalidate>
    @if ($errors->any())
        <div class="xl:col-span-12 rounded-2xl border border-danger/30 bg-danger-soft px-5 py-4 text-sm text-danger" role="alert">
            <p class="font-semibold">Revise os campos destacados ({{ $errors->count() }} {{ $errors->count() === 1 ? 'problema' : 'problemas' }}).</p>
        </div>
    @endif

    <div class="space-y-6 xl:col-span-8">
        {{-- Informações básicas --}}
        <section class="card p-6 sm:p-8" aria-labelledby="sec-basico">
            <h2 id="sec-basico" class="font-serif text-2xl">Informações básicas</h2>
            <div class="mt-6 space-y-6">
                <div>
                    <label for="title" class="label">Título</label>
                    <input id="title" type="text" wire:model="title" maxlength="160" required class="input text-lg"
                        placeholder="Ex.: Bolo de cenoura com cobertura de chocolate" @error('title') aria-invalid="true" aria-describedby="title-erro" @enderror>
                    <x-input-error for="title" />
                </div>
                <div>
                    <label for="description" class="label">Descrição</label>
                    <textarea id="description" wire:model="description" rows="3" maxlength="600" required class="input resize-y"
                        placeholder="Uma frase que dê vontade de cozinhar: o que torna esta receita especial?" @error('description') aria-invalid="true" aria-describedby="description-erro" @enderror></textarea>
                    <p class="mt-1.5 text-[13px] text-muted">Aparece nos cards e nos resultados de busca. Entre 20 e 600 caracteres.</p>
                    <x-input-error for="description" />
                </div>
            </div>
        </section>

        {{-- Ingredientes --}}
        <section class="card p-6 sm:p-8" aria-labelledby="sec-ingredientes">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h2 id="sec-ingredientes" class="font-serif text-2xl">Ingredientes</h2>
                    <p class="mt-1 text-sm text-muted">Use “Grupo” para separar partes (ex.: Massa, Cobertura). A ordem é mantida.</p>
                </div>
                <span class="text-sm text-muted">{{ count($ingredients) }} {{ count($ingredients) === 1 ? 'item' : 'itens' }}</span>
            </div>
            <x-input-error for="ingredients" />

            <datalist id="lista-grupos">
                @foreach ($groups as $group)<option value="{{ $group }}">@endforeach
            </datalist>
            <datalist id="lista-unidades">
                @foreach (['g', 'kg', 'ml', 'l', 'xícara', 'xícaras', 'colher (sopa)', 'colheres (sopa)', 'colher (chá)', 'colheres (chá)', 'unidade', 'unidades', 'dente', 'dentes', 'pitada', 'maço', 'lata', 'fatias', 'a gosto'] as $unit)<option value="{{ $unit }}">@endforeach
            </datalist>

            <ol class="mt-6 space-y-3">
                @foreach ($ingredients as $i => $ingredient)
                    <li wire:key="ingredient-{{ $i }}" class="rounded-2xl border border-line bg-canvas/60 p-3 sm:p-4">
                        <div class="grid grid-cols-6 gap-2 sm:grid-cols-12 sm:gap-3">
                            <div class="col-span-6 sm:col-span-3">
                                <label for="ing-{{ $i }}-group" class="mb-1 block text-[12px] font-medium text-muted">Grupo</label>
                                <input id="ing-{{ $i }}-group" type="text" wire:model="ingredients.{{ $i }}.group" list="lista-grupos" maxlength="80" class="input py-2.5 text-sm" placeholder="Opcional">
                            </div>
                            <div class="col-span-2 sm:col-span-2">
                                <label for="ing-{{ $i }}-qty" class="mb-1 block text-[12px] font-medium text-muted">Qtd.</label>
                                <input id="ing-{{ $i }}-qty" type="text" wire:model="ingredients.{{ $i }}.quantity" maxlength="30" inputmode="decimal" class="input py-2.5 text-sm" placeholder="200">
                            </div>
                            <div class="col-span-4 sm:col-span-2">
                                <label for="ing-{{ $i }}-unit" class="mb-1 block text-[12px] font-medium text-muted">Unidade</label>
                                <input id="ing-{{ $i }}-unit" type="text" wire:model="ingredients.{{ $i }}.unit" list="lista-unidades" maxlength="30" class="input py-2.5 text-sm" placeholder="g">
                            </div>
                            <div class="col-span-6 sm:col-span-5">
                                <label for="ing-{{ $i }}-name" class="mb-1 block text-[12px] font-medium text-muted">Ingrediente</label>
                                <input id="ing-{{ $i }}-name" type="text" wire:model="ingredients.{{ $i }}.name" maxlength="160" class="input py-2.5 text-sm" placeholder="farinha de trigo"
                                    @error('ingredients.'.$i.'.name') aria-invalid="true" aria-describedby="ingredients-{{ $i }}-name-erro" @enderror>
                            </div>
                        </div>
                        <x-input-error :for="'ingredients.'.$i.'.name'" />
                        <div class="mt-2 flex items-center justify-end gap-1">
                            <button type="button" wire:click="moveIngredient({{ $i }}, -1)" @disabled($loop->first) class="icon-btn size-8 disabled:opacity-30" aria-label="Mover ingrediente {{ $i + 1 }} para cima"><x-icon name="arrow-up" class="size-4" /></button>
                            <button type="button" wire:click="moveIngredient({{ $i }}, 1)" @disabled($loop->last) class="icon-btn size-8 disabled:opacity-30" aria-label="Mover ingrediente {{ $i + 1 }} para baixo"><x-icon name="arrow-down" class="size-4" /></button>
                            <button type="button" wire:click="removeIngredient({{ $i }})" @disabled(count($ingredients) === 1) class="icon-btn size-8 text-danger hover:bg-danger-soft disabled:opacity-30" aria-label="Remover ingrediente {{ $i + 1 }}"><x-icon name="trash" class="size-4" /></button>
                        </div>
                    </li>
                @endforeach
            </ol>
            <button type="button" wire:click="addIngredient" class="btn btn-ghost mt-4 w-full border-dashed sm:w-auto"><x-icon name="plus" class="size-4" />Adicionar ingrediente</button>
        </section>

        {{-- Modo de preparo --}}
        <section class="card p-6 sm:p-8" aria-labelledby="sec-preparo">
            <h2 id="sec-preparo" class="font-serif text-2xl">Modo de preparo</h2>
            <p class="mt-1 text-sm text-muted">Uma etapa por bloco, na ordem em que devem ser feitas. O título da etapa é opcional.</p>
            <x-input-error for="steps" />

            <ol class="mt-6 space-y-4">
                @foreach ($steps as $i => $step)
                    <li wire:key="step-{{ $i }}" class="flex gap-4 rounded-2xl border border-line bg-canvas/60 p-4">
                        <span class="flex size-10 shrink-0 items-center justify-center rounded-full border border-brand/30 font-serif text-brand" aria-hidden="true">{{ $i + 1 }}</span>
                        <div class="min-w-0 flex-1 space-y-3">
                            <div>
                                <label for="step-{{ $i }}-title" class="sr-only">Título da etapa {{ $i + 1 }}</label>
                                <input id="step-{{ $i }}-title" type="text" wire:model="steps.{{ $i }}.title" maxlength="120" class="input py-2.5 text-sm font-medium" placeholder="Título da etapa (opcional) — ex.: Prepare a massa">
                            </div>
                            <div>
                                <label for="step-{{ $i }}-text" class="sr-only">Descrição da etapa {{ $i + 1 }}</label>
                                <textarea id="step-{{ $i }}-text" wire:model="steps.{{ $i }}.text" rows="3" maxlength="3000" class="input resize-y text-[15px]" placeholder="Descreva o que fazer nesta etapa…"
                                    @error('steps.'.$i.'.text') aria-invalid="true" aria-describedby="steps-{{ $i }}-text-erro" @enderror></textarea>
                                <x-input-error :for="'steps.'.$i.'.text'" />
                            </div>
                            <div class="flex justify-end gap-1">
                                <button type="button" wire:click="moveStep({{ $i }}, -1)" @disabled($loop->first) class="icon-btn size-8 disabled:opacity-30" aria-label="Mover etapa {{ $i + 1 }} para cima"><x-icon name="arrow-up" class="size-4" /></button>
                                <button type="button" wire:click="moveStep({{ $i }}, 1)" @disabled($loop->last) class="icon-btn size-8 disabled:opacity-30" aria-label="Mover etapa {{ $i + 1 }} para baixo"><x-icon name="arrow-down" class="size-4" /></button>
                                <button type="button" wire:click="removeStep({{ $i }})" @disabled(count($steps) === 1) class="icon-btn size-8 text-danger hover:bg-danger-soft disabled:opacity-30" aria-label="Remover etapa {{ $i + 1 }}"><x-icon name="trash" class="size-4" /></button>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ol>
            <button type="button" wire:click="addStep" class="btn btn-ghost mt-4 w-full border-dashed sm:w-auto"><x-icon name="plus" class="size-4" />Adicionar etapa</button>
        </section>

        {{-- Dicas --}}
        <section class="card p-6 sm:p-8" aria-labelledby="sec-dicas">
            <h2 id="sec-dicas" class="font-serif text-2xl">Dicas</h2>
            <label for="tips" class="mt-1 block text-sm text-muted">Uma dica por linha.</label>
            <textarea id="tips" wire:model="tips" rows="4" maxlength="3000" class="input mt-4 resize-y" placeholder="Use ovos em temperatura ambiente para a massa crescer mais."></textarea>
            <x-input-error for="tips" />
        </section>

        {{-- SEO --}}
        <section class="card p-6 sm:p-8" aria-labelledby="sec-seo" x-data="{ open: @js(filled($meta_title) || filled($meta_description) || filled($slug) && ! $recipeId) }">
            <button type="button" class="flex w-full items-center justify-between text-left" x-on:click="open = !open" x-bind:aria-expanded="open" aria-controls="seo-campos">
                <span>
                    <span id="sec-seo" class="block font-serif text-2xl">SEO</span>
                    <span class="mt-1 block text-sm text-muted">Opcional: endereço e textos para o Google e redes sociais.</span>
                </span>
                <x-icon name="chevron-down" class="size-5 transition" x-bind:class="open && 'rotate-180'" />
            </button>
            <div id="seo-campos" x-show="open" x-collapse class="space-y-6 pt-6">
                <div>
                    <label for="slug" class="label">Endereço (slug)</label>
                    <div class="flex items-center rounded-xl border border-line bg-white focus-within:border-brand focus-within:ring-4 focus-within:ring-brand/10">
                        <span class="hidden pl-4 text-sm text-muted sm:inline">/receitas/</span>
                        <input id="slug" type="text" wire:model="slug" maxlength="180" class="w-full rounded-xl border-0 bg-transparent px-4 py-3 text-[15px] focus:outline-none sm:pl-1" placeholder="gerado automaticamente a partir do título">
                    </div>
                    <p class="mt-1.5 text-[13px] text-muted">Apenas letras minúsculas, números e hífens. Evite alterar depois de publicada.</p>
                    <x-input-error for="slug" />
                </div>
                <div>
                    <label for="meta_title" class="label">Título para buscadores</label>
                    <input id="meta_title" type="text" wire:model="meta_title" maxlength="70" class="input" placeholder="Usa o título da receita se vazio">
                    <x-input-error for="meta_title" />
                </div>
                <div>
                    <label for="meta_description" class="label">Descrição para buscadores</label>
                    <textarea id="meta_description" wire:model="meta_description" rows="2" maxlength="170" class="input resize-y" placeholder="Usa a descrição da receita se vazio"></textarea>
                    <x-input-error for="meta_description" />
                </div>
            </div>
        </section>
    </div>

    {{-- Lateral --}}
    <div class="space-y-6 xl:col-span-4">
        <div class="space-y-6 xl:sticky xl:top-24">
            <section class="card p-6" aria-labelledby="sec-publicacao">
                <h2 id="sec-publicacao" class="font-serif text-xl">Publicação</h2>
                <div class="mt-5 space-y-4">
                    <label class="flex items-center justify-between gap-4">
                        <span>
                            <span class="block text-sm font-medium">Publicada</span>
                            <span class="block text-[13px] text-muted">Visível para todos no site.</span>
                        </span>
                        <input type="checkbox" wire:model="published" class="peer sr-only">
                        <span class="relative inline-flex h-6 w-11 shrink-0 rounded-full bg-surface-strong transition peer-checked:bg-brand peer-focus-visible:ring-2 peer-focus-visible:ring-brand peer-focus-visible:ring-offset-2 after:absolute after:left-0.5 after:top-0.5 after:size-5 after:rounded-full after:bg-white after:shadow-sm after:transition peer-checked:after:translate-x-5" aria-hidden="true"></span>
                    </label>
                    <label class="flex items-center justify-between gap-4">
                        <span>
                            <span class="block text-sm font-medium">Destaque</span>
                            <span class="block text-[13px] text-muted">Aparece em “Receitas em destaque” na home.</span>
                        </span>
                        <input type="checkbox" wire:model="featured" class="peer sr-only">
                        <span class="relative inline-flex h-6 w-11 shrink-0 rounded-full bg-surface-strong transition peer-checked:bg-brand peer-focus-visible:ring-2 peer-focus-visible:ring-brand peer-focus-visible:ring-offset-2 after:absolute after:left-0.5 after:top-0.5 after:size-5 after:rounded-full after:bg-white after:shadow-sm after:transition peer-checked:after:translate-x-5" aria-hidden="true"></span>
                    </label>
                </div>
                <button type="submit" class="btn btn-primary mt-6 w-full" wire:loading.attr="disabled" wire:target="save,image">
                    <span wire:loading.remove wire:target="save">{{ $recipeId ? 'Salvar alterações' : 'Criar receita' }}</span>
                    <span wire:loading wire:target="save">Salvando…</span>
                </button>
            </section>

            <section class="card p-6" aria-labelledby="sec-imagem">
                <h2 id="sec-imagem" class="font-serif text-xl">Imagem principal</h2>
                <div class="mt-5" x-data="{ uploading: false, progress: 0 }"
                    x-on:livewire-upload-start="uploading = true" x-on:livewire-upload-finish="uploading = false"
                    x-on:livewire-upload-error="uploading = false" x-on:livewire-upload-progress="progress = $event.detail.progress">
                    <div class="relative aspect-[4/3] overflow-hidden rounded-xl border border-dashed border-line bg-surface">
                        @if ($image && ! $errors->has('image'))
                            <img src="{{ $image->temporaryUrl() }}" alt="Pré-visualização da nova imagem" class="size-full object-cover">
                        @elseif ($currentImageUrl && ! $removeImage)
                            <img src="{{ $currentImageUrl }}" alt="Imagem atual da receita" class="size-full object-cover">
                        @else
                            <div class="flex size-full flex-col items-center justify-center gap-2 text-muted">
                                <x-icon name="image" class="size-8" />
                                <span class="text-sm">Nenhuma imagem</span>
                            </div>
                        @endif
                        <div x-show="uploading" x-cloak class="absolute inset-x-4 bottom-4 h-1.5 overflow-hidden rounded-full bg-white/70" role="progressbar" aria-label="Enviando imagem" x-bind:aria-valuenow="progress" aria-valuemin="0" aria-valuemax="100">
                            <div class="h-full bg-brand transition-all" x-bind:style="`width: ${progress}%`"></div>
                        </div>
                    </div>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <label for="image" class="btn btn-ghost btn-sm cursor-pointer"><x-icon name="upload" class="size-4" />{{ ($currentImageUrl && ! $removeImage) || $image ? 'Trocar imagem' : 'Enviar imagem' }}</label>
                        <input id="image" type="file" wire:model="image" accept="image/jpeg,image/png,image/webp" class="sr-only">
                        @if (($currentImageUrl && ! $removeImage) || $image)
                            <button type="button" wire:click="clearImage" class="btn btn-ghost btn-sm text-danger">Remover</button>
                        @endif
                    </div>
                    <p class="mt-2 text-[13px] text-muted">JPG, PNG ou WebP · até 4 MB · mínimo 800×500 px. Convertida para WebP otimizado.</p>
                    <x-input-error for="image" />
                </div>
            </section>

            <section class="card p-6" aria-labelledby="sec-detalhes">
                <h2 id="sec-detalhes" class="font-serif text-xl">Detalhes</h2>
                <div class="mt-5 space-y-5">
                    <div>
                        <label for="category_id" class="label">Categoria</label>
                        <select id="category_id" wire:model="category_id" class="input" required @error('category_id') aria-invalid="true" aria-describedby="category_id-erro" @enderror>
                            <option value="">Selecione…</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error for="category_id" />
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="type" class="label">Tipo</label>
                            <select id="type" wire:model="type" class="input">
                                @foreach ($types as $value => $label)<option value="{{ $value }}">{{ $label }}</option>@endforeach
                            </select>
                            <x-input-error for="type" />
                        </div>
                        <div>
                            <label for="difficulty" class="label">Dificuldade</label>
                            <select id="difficulty" wire:model="difficulty" class="input">
                                @foreach ($difficulties as $value => $label)<option value="{{ $value }}">{{ $label }}</option>@endforeach
                            </select>
                            <x-input-error for="difficulty" />
                        </div>
                        <div>
                            <label for="prep_time" class="label">Preparo <span class="font-normal text-muted">(min)</span></label>
                            <input id="prep_time" type="number" wire:model="prep_time" min="0" max="1440" inputmode="numeric" class="input" @error('prep_time') aria-invalid="true" @enderror>
                            <x-input-error for="prep_time" />
                        </div>
                        <div>
                            <label for="cook_time" class="label">Cozimento <span class="font-normal text-muted">(min)</span></label>
                            <input id="cook_time" type="number" wire:model="cook_time" min="0" max="1440" inputmode="numeric" class="input" @error('cook_time') aria-invalid="true" @enderror>
                            <x-input-error for="cook_time" />
                        </div>
                        <div class="col-span-2">
                            <label for="servings" class="label">Rendimento <span class="font-normal text-muted">(porções)</span></label>
                            <input id="servings" type="number" wire:model="servings" min="1" max="99" inputmode="numeric" class="input" @error('servings') aria-invalid="true" @enderror>
                            <x-input-error for="servings" />
                        </div>
                    </div>
                    <div>
                        <label for="tags" class="label">Tags</label>
                        <input id="tags" type="text" wire:model="tags" maxlength="500" class="input" placeholder="chocolate, festa, sem glúten">
                        <p class="mt-1.5 text-[13px] text-muted">Separe por vírgulas. Tags novas são criadas automaticamente.</p>
                        <x-input-error for="tags" />
                    </div>
                </div>
            </section>
        </div>
    </div>
</form>
