@php
    $aboutText = setting('about_text');
@endphp

<x-layout title="Sobre" description="Conheça a cozinha por trás do {{ setting('site_name') }}: receitas testadas em casa, explicadas com calma." :canonical="route('about')">
    <section class="border-b border-line">
        <div class="container-page grid items-center gap-10 py-12 sm:py-16 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-6">
                <x-breadcrumb :items="[['label' => 'Sobre']]" />
                <p class="eyebrow mt-8">Nossa história</p>
                <h1 class="mt-3 font-serif text-4xl leading-[1.1] sm:text-5xl lg:text-6xl">Uma cozinha de casa, com cuidado de livro de receitas.</h1>
            </div>
            <div class="lg:col-span-6">
                <img src="{{ asset('images/about-kitchen.webp') }}" alt="Mãos sovando massa sobre bancada de mármore enfarinhada" width="1200" height="800" loading="eager"
                    class="aspect-[4/3] w-full rounded-[1.75rem] object-cover">
            </div>
        </div>
    </section>

    <div class="container-page grid gap-12 py-14 sm:py-20 lg:grid-cols-12 lg:gap-16">
        <div class="prose-recipe space-y-5 lg:col-span-7">
            @if ($aboutText)
                @foreach (preg_split('/\R{2,}/', $aboutText) as $paragraph)
                    <p>{!! nl2br(e($paragraph)) !!}</p>
                @endforeach
            @else
                <p class="font-serif text-2xl leading-snug text-ink">O {{ setting('site_name') }} nasceu de cadernos de receita manchados de farinha e de almoços de domingo que duravam a tarde inteira.</p>
                <p>Aqui você encontra pratos do dia a dia e sobremesas de ocasião, todos testados em cozinhas comuns, com ingredientes que se acham no mercado do bairro. Cada receita traz tempos reais, rendimento honesto e o tipo de dica que normalmente só se aprende errando.</p>
                <p>Acreditamos que cozinhar bem não depende de equipamento caro, e sim de entender o porquê de cada etapa: por que a manteiga precisa estar gelada, por que a massa descansa, por que o forno deve estar preaquecido. É isso que tentamos explicar em cada passo.</p>
                <p>Salve suas favoritas, ajuste as porções para o tamanho da sua mesa, imprima para levar para a cozinha e conte para a gente como ficou.</p>
            @endif
        </div>

        <aside class="lg:col-span-5">
            <dl class="grid grid-cols-2 gap-px overflow-hidden rounded-2xl border border-line bg-line">
                <div class="bg-white p-6">
                    <dt class="text-[11px] font-semibold uppercase tracking-[0.12em] text-muted">Receitas publicadas</dt>
                    <dd class="mt-2 font-serif text-4xl text-brand">{{ $stats['recipes'] }}</dd>
                </div>
                <div class="bg-white p-6">
                    <dt class="text-[11px] font-semibold uppercase tracking-[0.12em] text-muted">Categorias</dt>
                    <dd class="mt-2 font-serif text-4xl text-brand">{{ $stats['categories'] }}</dd>
                </div>
            </dl>
            <div class="mt-6 rounded-2xl bg-surface p-6">
                <h2 class="font-serif text-xl">Fale com a gente</h2>
                <p class="mt-2 text-[15px] text-muted">Sugestões de receita, dúvidas ou parcerias — respondemos todas as mensagens.</p>
                <a href="{{ route('contact') }}" class="btn btn-primary mt-5">Enviar mensagem</a>
            </div>
        </aside>
    </div>
</x-layout>
