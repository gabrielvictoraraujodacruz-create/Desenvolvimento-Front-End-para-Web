<x-layout title="Buscar receitas" :canonical="route('search')" noindex>
    <section class="border-b border-line">
        <div class="container-page py-10 sm:py-14">
            <x-breadcrumb :items="[['label' => 'Buscar']]" />
            <h1 class="mt-6 font-serif text-4xl leading-tight sm:text-5xl">
                {{ request('q') ? 'Resultados da busca' : 'O que você quer cozinhar hoje?' }}
            </h1>
            <p class="mt-4 max-w-2xl text-[17px] text-muted">Busque por nome do prato, ingrediente que tem em casa, categoria ou tag.</p>
        </div>
    </section>

    <div class="container-page py-8 sm:py-12">
        <livewire:recipe-browser search-mode />
    </div>
</x-layout>
