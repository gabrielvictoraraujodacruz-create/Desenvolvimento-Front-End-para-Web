@props(['recipe', 'favorited' => false, 'variant' => 'icon'])

{{--
    Visitantes: link para o login (volta para a receita depois).
    Autenticados: componente Livewire que alterna sem recarregar a página.
--}}
@auth
    <livewire:favorite-button
        :recipe-id="$recipe->id"
        :recipe-title="$recipe->title"
        :favorited="$favorited"
        :variant="$variant"
        :key="'fav-'.$variant.'-'.$recipe->id" />
@else
    @php($loginUrl = route('login', ['redirect' => $recipe->url()]))
    @if ($variant === 'full')
        <a href="{{ $loginUrl }}" class="btn btn-ghost" data-print-hidden>
            <x-icon name="heart" class="size-[18px]" /> Salvar
        </a>
    @else
        <a href="{{ $loginUrl }}" @class([
                'inline-flex size-10 items-center justify-center rounded-full transition',
                'bg-white/92 text-ink shadow-sm backdrop-blur hover:text-brand' => $variant === 'icon',
                'text-muted hover:bg-surface hover:text-brand' => $variant === 'plain',
            ])
            aria-label="Entre para salvar “{{ $recipe->title }}” nos favoritos" data-print-hidden>
            <x-icon name="heart" class="size-[18px]" />
        </a>
    @endif
@endauth
