<div x-data="{ on: @js($favorited), busy: false, pop: false }" class="contents">
    @if ($variant === 'full')
        <button type="button"
            x-on:click="if (busy) return; busy = true; on = !on; pop = true; $wire.toggle().then(r => on = r).catch(() => on = !on).finally(() => { busy = false; setTimeout(() => pop = false, 350) })"
            x-bind:aria-pressed="on.toString()"
            class="btn btn-ghost" x-bind:class="on && 'border-brand/40 bg-brand-soft text-brand'" data-print-hidden>
            <svg viewBox="0 0 24 24" class="size-[18px]" x-bind:class="pop && 'animate-pop'" x-bind:fill="on ? 'currentColor' : 'none'" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" aria-hidden="true"><path d="M19.5 12.6 12 20l-7.5-7.4A4.9 4.9 0 0 1 12 6.1a4.9 4.9 0 0 1 7.5 6.5Z"/></svg>
            <span x-text="on ? 'Salva' : 'Salvar'">{{ $favorited ? 'Salva' : 'Salvar' }}</span>
        </button>
    @else
        <button type="button"
            x-on:click.prevent.stop="if (busy) return; busy = true; on = !on; pop = true; $wire.toggle().then(r => on = r).catch(() => on = !on).finally(() => { busy = false; setTimeout(() => pop = false, 350) })"
            x-bind:aria-pressed="on.toString()"
            x-bind:aria-label="on ? @js('Remover “'.$recipeTitle.'” dos favoritos') : @js('Salvar “'.$recipeTitle.'” nos favoritos')"
            aria-label="{{ $favorited ? 'Remover dos favoritos' : 'Salvar nos favoritos' }}"
            @class([
                'inline-flex size-10 items-center justify-center rounded-full transition active:scale-90',
                'bg-white/92 shadow-sm backdrop-blur hover:text-brand' => $variant === 'icon',
                'hover:bg-surface' => $variant === 'plain',
            ])
            x-bind:class="on ? 'text-brand' : '{{ $variant === 'plain' ? 'text-muted' : 'text-ink' }}'" data-print-hidden>
            <svg viewBox="0 0 24 24" class="size-[18px]" x-bind:class="pop && 'animate-pop'" x-bind:fill="on ? 'currentColor' : 'none'" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" aria-hidden="true"><path d="M19.5 12.6 12 20l-7.5-7.4A4.9 4.9 0 0 1 12 6.1a4.9 4.9 0 0 1 7.5 6.5Z"/></svg>
        </button>
    @endif
</div>
