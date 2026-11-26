@props(['categories', 'difficulties', 'types', 'times', 'showCategory' => true, 'idPrefix' => 'f'])

{{-- Filtros ligados ao componente Livewire pai (RecipeBrowser) via wire:model.live. --}}
<div {{ $attributes->merge(['class' => 'space-y-8']) }}>
    @if ($showCategory)
        <fieldset>
            <legend class="eyebrow text-muted">Categoria</legend>
            <div class="mt-4 space-y-1">
                <label class="flex cursor-pointer items-center gap-3 rounded-lg px-2 py-2 text-[15px] hover:bg-surface">
                    <input type="radio" wire:model.live="categoria" value="" name="{{ $idPrefix }}-categoria" class="size-4 accent-brand">
                    Todas
                </label>
                @foreach ($categories as $category)
                    <label class="flex cursor-pointer items-center gap-3 rounded-lg px-2 py-2 text-[15px] hover:bg-surface">
                        <input type="radio" wire:model.live="categoria" value="{{ $category->slug }}" name="{{ $idPrefix }}-categoria" class="size-4 accent-brand">
                        {{ $category->name }}
                    </label>
                @endforeach
            </div>
        </fieldset>
    @endif

    <fieldset>
        <legend class="eyebrow text-muted">Tipo</legend>
        <div class="mt-4 flex flex-wrap gap-2">
            <label class="cursor-pointer">
                <input type="radio" wire:model.live="tipo" value="" name="{{ $idPrefix }}-tipo" class="peer sr-only">
                <span class="chip peer-checked:border-brand peer-checked:bg-brand peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-brand peer-focus-visible:ring-offset-2">Todos</span>
            </label>
            @foreach ($types as $value => $label)
                <label class="cursor-pointer">
                    <input type="radio" wire:model.live="tipo" value="{{ $value }}" name="{{ $idPrefix }}-tipo" class="peer sr-only">
                    <span class="chip peer-checked:border-brand peer-checked:bg-brand peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-brand peer-focus-visible:ring-offset-2">{{ $label }}</span>
                </label>
            @endforeach
        </div>
    </fieldset>

    <fieldset>
        <legend class="eyebrow text-muted">Dificuldade</legend>
        <div class="mt-4 flex flex-wrap gap-2">
            <label class="cursor-pointer">
                <input type="radio" wire:model.live="dificuldade" value="" name="{{ $idPrefix }}-dificuldade" class="peer sr-only">
                <span class="chip peer-checked:border-brand peer-checked:bg-brand peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-brand peer-focus-visible:ring-offset-2">Todas</span>
            </label>
            @foreach ($difficulties as $value => $label)
                <label class="cursor-pointer">
                    <input type="radio" wire:model.live="dificuldade" value="{{ $value }}" name="{{ $idPrefix }}-dificuldade" class="peer sr-only">
                    <span class="chip peer-checked:border-brand peer-checked:bg-brand peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-brand peer-focus-visible:ring-offset-2">{{ $label }}</span>
                </label>
            @endforeach
        </div>
    </fieldset>

    <fieldset>
        <legend class="eyebrow text-muted">Tempo total</legend>
        <div class="mt-4 space-y-1">
            <label class="flex cursor-pointer items-center gap-3 rounded-lg px-2 py-2 text-[15px] hover:bg-surface">
                <input type="radio" wire:model.live="tempo" value="" name="{{ $idPrefix }}-tempo" class="size-4 accent-brand">
                Qualquer tempo
            </label>
            @foreach ($times as $value => $label)
                <label class="flex cursor-pointer items-center gap-3 rounded-lg px-2 py-2 text-[15px] hover:bg-surface">
                    <input type="radio" wire:model.live="tempo" value="{{ $value }}" name="{{ $idPrefix }}-tempo" class="size-4 accent-brand">
                    {{ $label }}
                </label>
            @endforeach
        </div>
    </fieldset>
</div>
