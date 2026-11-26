@php
    $isDesserts = request('tipo') === 'doce';
    $title = $isDesserts ? 'Sobremesas' : 'Todas as receitas';
    $hasQuery = collect(request()->except('page'))->filter()->isNotEmpty();
@endphp

<x-layout :title="$title"
    :description="$isDesserts ? 'Bolos, tortas, doces de colher e sobremesas para todas as ocasiões, com passo a passo detalhado.' : null"
    :canonical="$isDesserts ? route('recipes.index', ['tipo' => 'doce']) : route('recipes.index')"
    :noindex="$hasQuery && ! $isDesserts">

    <section class="border-b border-line">
        <div class="container-page py-10 sm:py-14">
            <x-breadcrumb :items="[['label' => $title]]" />
            <h1 class="mt-6 font-serif text-4xl leading-tight sm:text-5xl lg:text-6xl">{{ $title }}</h1>
            <p class="mt-4 max-w-2xl text-[17px] leading-relaxed text-muted">
                {{ $isDesserts
                    ? 'Para fechar a refeição com carinho: receitas doces explicadas com calma, das clássicas às de ocasião.'
                    : 'Do almoço rápido de terça ao jantar especial de sábado. Filtre por categoria, tempo e dificuldade.' }}
            </p>
        </div>
    </section>

    <div class="container-page py-8 sm:py-12">
        <livewire:recipe-browser />
    </div>
</x-layout>
