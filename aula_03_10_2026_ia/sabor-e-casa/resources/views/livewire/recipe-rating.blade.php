<div class="rounded-2xl border border-line bg-white p-6 sm:p-8" data-print-hidden>
    <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="eyebrow">Avaliações</p>
            <div class="mt-2 flex items-baseline gap-3">
                <span class="font-serif text-5xl leading-none">{{ number_format($average, 1, ',', '') }}</span>
                <div>
                    <x-rating :value="$average" :count="$count" :show-count="false" />
                    <p class="mt-1 text-sm text-muted">{{ $count }} {{ $count === 1 ? 'avaliação' : 'avaliações' }}</p>
                </div>
            </div>
        </div>

        <div class="sm:text-right">
            @auth
                <p class="text-sm font-medium" id="sua-nota">
                    {{ $userRating ? 'Sua nota (clique para alterar)' : 'Já fez esta receita? Deixe sua nota' }}
                </p>
                <div class="mt-2 flex gap-1 sm:justify-end" role="radiogroup" aria-labelledby="sua-nota"
                    x-data="{ hover: 0 }" x-on:mouseleave="hover = 0">
                    @for ($star = 1; $star <= 5; $star++)
                        <button type="button" role="radio" aria-checked="{{ $userRating === $star ? 'true' : 'false' }}"
                            aria-label="{{ $star }} {{ $star === 1 ? 'estrela' : 'estrelas' }}"
                            wire:click="rate({{ $star }})" wire:loading.attr="disabled" wire:target="rate"
                            x-on:mouseenter="hover = {{ $star }}" x-on:focus="hover = {{ $star }}" x-on:blur="hover = 0"
                            class="rounded-md p-1 transition hover:scale-110 disabled:opacity-60"
                            x-bind:class="(hover || $wire.userRating || 0) >= {{ $star }} ? 'text-accent' : 'text-line'">
                            <svg viewBox="0 0 24 24" class="size-8" fill="currentColor" aria-hidden="true"><path d="m12 3.5 2.6 5.3 5.9.9-4.3 4.1 1 5.8L12 16.9l-5.2 2.7 1-5.8-4.3-4.1 5.9-.9Z"/></svg>
                        </button>
                    @endfor
                </div>
                <x-input-error for="rating" />
            @else
                <p class="text-sm text-muted">Quer avaliar esta receita?</p>
                <a href="{{ route('login', ['redirect' => url()->current()]) }}" class="btn btn-secondary btn-sm mt-3">Entrar para avaliar</a>
            @endauth
        </div>
    </div>
</div>
