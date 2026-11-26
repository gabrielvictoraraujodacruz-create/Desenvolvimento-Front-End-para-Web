@props(['value' => '', 'placeholder' => 'O que você quer cozinhar hoje?', 'size' => 'lg', 'id' => 'busca'])

{{-- Busca simples (GET /buscar) — funciona mesmo sem JavaScript. --}}
<form action="{{ route('search') }}" method="GET" role="search" {{ $attributes->merge(['class' => 'relative']) }}>
    <label for="{{ $id }}" class="sr-only">Buscar receitas</label>
    <x-icon name="search" @class([
        'pointer-events-none absolute top-1/2 -translate-y-1/2 text-muted',
        'left-5 size-5' => $size === 'lg',
        'left-4 size-4' => $size !== 'lg',
    ]) />
    <input id="{{ $id }}" name="q" type="search" value="{{ $value }}" placeholder="{{ $placeholder }}" autocomplete="off" enterkeyhint="search"
        @class([
            'w-full rounded-full border border-line bg-white text-ink shadow-soft placeholder:text-muted focus:border-brand focus:outline-none focus:ring-4 focus:ring-brand/10',
            'h-14 pl-14 pr-32 text-base sm:h-16 sm:text-[17px]' => $size === 'lg',
            'h-12 pl-11 pr-28 text-[15px]' => $size !== 'lg',
        ])>
    <button type="submit" @class([
        'btn btn-primary absolute top-1/2 -translate-y-1/2',
        'right-2' => true,
        'sm:min-h-12 sm:px-7' => $size === 'lg',
        'btn-sm' => $size !== 'lg',
    ])>
        Buscar
    </button>
</form>
