<x-layout :title="$category->name"
    :description="$category->description ?: 'Receitas de '.mb_strtolower($category->name).' com passo a passo, tempo de preparo e dicas.'"
    :image="$category->hasImage() ? $category->imageUrl() : null"
    :canonical="$category->url()"
    :noindex="collect(request()->except('page'))->filter()->isNotEmpty()">

    <section class="border-b border-line">
        <div class="container-page grid items-center gap-8 py-10 sm:py-14 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <x-breadcrumb :items="[['label' => 'Categorias', 'url' => route('categories.index')], ['label' => $category->name]]" />
                <p class="eyebrow mt-6">Categoria</p>
                <h1 class="mt-3 font-serif text-4xl leading-tight sm:text-5xl lg:text-6xl">{{ $category->name }}</h1>
                @if ($category->description)
                    <p class="mt-4 max-w-2xl text-[17px] leading-relaxed text-muted">{{ $category->description }}</p>
                @endif
            </div>
            @if ($category->hasImage())
                <div class="hidden lg:col-span-5 lg:block">
                    <img src="{{ $category->imageUrl() }}" alt="" width="1000" height="625" class="aspect-[16/10] w-full rounded-[1.75rem] object-cover" fetchpriority="high">
                </div>
            @endif
        </div>
    </section>

    <div class="container-page py-8 sm:py-12">
        <livewire:recipe-browser :locked-category="$category->slug" />
    </div>
</x-layout>
