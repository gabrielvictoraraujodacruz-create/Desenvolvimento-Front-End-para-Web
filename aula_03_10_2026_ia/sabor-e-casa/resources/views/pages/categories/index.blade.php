<x-layout title="Categorias" description="Navegue pelas receitas por categoria: bolos, massas, carnes, frango, saladas, pães, doces e muito mais." :canonical="route('categories.index')">
    <section class="border-b border-line">
        <div class="container-page py-10 sm:py-14">
            <x-breadcrumb :items="[['label' => 'Categorias']]" />
            <h1 class="mt-6 font-serif text-4xl leading-tight sm:text-5xl lg:text-6xl">Categorias</h1>
            <p class="mt-4 max-w-2xl text-[17px] leading-relaxed text-muted">Cada capítulo do nosso livro de receitas, organizado para você encontrar o prato certo para o momento.</p>
        </div>
    </section>

    <div class="container-page py-10 sm:py-14">
        @if ($categories->isEmpty())
            <x-empty-state icon="folder" title="Nenhuma categoria ainda" description="Assim que novas categorias forem criadas, elas aparecerão aqui." />
        @else
            <ul class="grid grid-cols-2 gap-4 sm:grid-cols-3 sm:gap-6 lg:grid-cols-4" role="list">
                @foreach ($categories as $category)
                    <li>
                        <x-category-card :category="$category" :count="$category->published_count" size="lg" />
                        @if ($category->description)
                            <p class="mt-3 line-clamp-2 text-sm leading-relaxed text-muted">{{ $category->description }}</p>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</x-layout>
