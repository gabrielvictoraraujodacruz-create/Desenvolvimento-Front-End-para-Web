<x-layout title="Meus favoritos" noindex>
    <section class="border-b border-line">
        <div class="container-page py-10 sm:py-14">
            <x-breadcrumb :items="[['label' => 'Favoritos']]" />
            <h1 class="mt-6 font-serif text-4xl leading-tight sm:text-5xl">Meus favoritos</h1>
            <p class="mt-4 text-[17px] text-muted">
                @if ($recipes->total())
                    {{ $recipes->total() }} {{ $recipes->total() === 1 ? 'receita salva' : 'receitas salvas' }} no seu caderno.
                @else
                    Seu caderno pessoal de receitas.
                @endif
            </p>
        </div>
    </section>

    <div class="container-page py-10 sm:py-14">
        @if ($recipes->isEmpty())
            <x-empty-state icon="heart" title="Nenhuma receita salva ainda"
                description="Toque no coração de qualquer receita para guardá-la aqui e encontrar rapidinho depois.">
                <a href="{{ route('recipes.index') }}" class="btn btn-primary">Explorar receitas</a>
            </x-empty-state>
        @else
            <x-recipe-grid :recipes="$recipes" :favorited-ids="$favoritedIds" />
            <div class="mt-14">{{ $recipes->links() }}</div>
        @endif
    </div>
</x-layout>
