<x-admin.layout title="Dashboard" heading="Olá, {{ auth()->user()->firstName() }}" description="Um resumo do que está acontecendo na sua cozinha.">
    <x-slot:actions>
        <a href="{{ route('admin.recipes.create') }}" class="btn btn-primary"><x-icon name="plus" class="size-4" />Nova receita</a>
    </x-slot:actions>

    @php
        $cards = [
            ['label' => 'Total de receitas', 'value' => $stats['recipes'], 'icon' => 'book', 'url' => route('admin.recipes.index')],
            ['label' => 'Publicadas', 'value' => $stats['published'], 'icon' => 'eye', 'url' => route('admin.recipes.index', ['status' => 'publicadas'])],
            ['label' => 'Rascunhos', 'value' => $stats['drafts'], 'icon' => 'edit', 'url' => route('admin.recipes.index', ['status' => 'rascunhos'])],
            ['label' => 'Categorias', 'value' => $stats['categories'], 'icon' => 'folder', 'url' => route('admin.categories.index')],
            ['label' => 'Usuários', 'value' => $stats['users'], 'icon' => 'users', 'url' => route('admin.users.index')],
            ['label' => 'Avaliação média', 'value' => $stats['ratingsCount'] ? number_format($stats['ratingAverage'], 2, ',', '') : '—', 'icon' => 'star', 'hint' => $stats['ratingsCount'].' avaliações'],
        ];
    @endphp

    <ul class="grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-6" role="list">
        @foreach ($cards as $card)
            <li class="card relative p-5 transition hover:border-ink/20">
                <span class="flex size-10 items-center justify-center rounded-full bg-surface text-brand"><x-icon :name="$card['icon']" class="size-[18px]" /></span>
                <p class="mt-4 font-serif text-3xl leading-none">{{ $card['value'] }}</p>
                <p class="mt-2 text-sm text-muted">
                    @isset($card['url'])
                        <a href="{{ $card['url'] }}" class="after:absolute after:inset-0">{{ $card['label'] }}</a>
                    @else
                        {{ $card['label'] }}
                    @endisset
                </p>
                @isset($card['hint'])<p class="mt-1 text-xs text-muted">{{ $card['hint'] }}</p>@endisset
            </li>
        @endforeach
    </ul>

    <div class="mt-8 grid gap-6 xl:grid-cols-3">
        <section class="card p-6 xl:col-span-2" aria-labelledby="ultimas-title">
            <div class="flex items-center justify-between">
                <h2 id="ultimas-title" class="font-serif text-xl">Atualizadas recentemente</h2>
                <a href="{{ route('admin.recipes.index') }}" class="text-sm font-semibold text-brand">Ver todas</a>
            </div>
            <ul class="mt-4 divide-y divide-line" role="list">
                @forelse ($latestRecipes as $recipe)
                    <li class="flex items-center gap-4 py-3">
                        <x-recipe-image :recipe="$recipe" sizes="56px" class="size-14 shrink-0 rounded-xl" />
                        <div class="min-w-0 flex-1">
                            <a href="{{ route('admin.recipes.edit', $recipe) }}" class="block truncate font-medium hover:text-brand">{{ $recipe->title }}</a>
                            <p class="text-[13px] text-muted">{{ $recipe->category->name }} · {{ $recipe->updated_at->diffForHumans() }}</p>
                        </div>
                        <x-admin.status :published="$recipe->published" :featured="$recipe->featured" />
                    </li>
                @empty
                    <li class="py-6 text-sm text-muted">Nenhuma receita cadastrada ainda.</li>
                @endforelse
            </ul>
        </section>

        <section class="card p-6" aria-labelledby="top-title">
            <h2 id="top-title" class="font-serif text-xl">Mais populares</h2>
            <ol class="mt-4 space-y-4">
                @forelse ($topRecipes as $recipe)
                    <li class="flex items-center gap-3">
                        <span class="w-5 font-serif text-lg text-accent">{{ $loop->iteration }}</span>
                        <div class="min-w-0 flex-1">
                            <a href="{{ $recipe->url() }}" target="_blank" rel="noopener" class="block truncate text-sm font-medium hover:text-brand">{{ $recipe->title }}</a>
                            <p class="text-xs text-muted">{{ $recipe->favorites_count }} favoritos · {{ number_format($recipe->rating_avg, 1, ',', '') }}★ ({{ $recipe->ratings_count }})</p>
                        </div>
                    </li>
                @empty
                    <li class="text-sm text-muted">Sem dados ainda.</li>
                @endforelse
            </ol>
            <p class="mt-6 border-t border-line pt-4 text-sm text-muted">{{ $stats['subscribers'] }} inscritos na newsletter · {{ $stats['featured'] }} receitas em destaque</p>
        </section>
    </div>

    <section class="card mt-6 p-6" aria-labelledby="mensagens-title">
        <div class="flex items-center gap-3">
            <h2 id="mensagens-title" class="font-serif text-xl">Mensagens de contato</h2>
            @if ($unreadMessages)
                <span class="rounded-full bg-brand px-2.5 py-0.5 text-xs font-semibold text-white">{{ $unreadMessages }} {{ $unreadMessages === 1 ? 'nova' : 'novas' }}</span>
            @endif
        </div>
        <ul class="mt-4 divide-y divide-line" role="list">
            @forelse ($messages as $message)
                <li class="flex flex-col gap-3 py-4 sm:flex-row sm:items-start" x-data="{ open: false }">
                    <div class="min-w-0 flex-1">
                        <p class="text-sm">
                            <span @class(['font-semibold' => ! $message->read_at])>{{ $message->subject }}</span>
                            <span class="text-muted">— {{ $message->name }} &lt;<a href="mailto:{{ $message->email }}" class="hover:text-brand">{{ $message->email }}</a>&gt;</span>
                        </p>
                        <p class="mt-1 text-sm text-muted" x-bind:class="!open && 'line-clamp-2'">{{ $message->message }}</p>
                        <button type="button" class="mt-1 text-xs font-semibold text-brand" x-on:click="open = !open" x-text="open ? 'Recolher' : 'Ler mensagem'">Ler mensagem</button>
                    </div>
                    <div class="flex shrink-0 items-center gap-3 text-xs text-muted">
                        {{ $message->created_at->diffForHumans() }}
                        @unless ($message->read_at)
                            <form method="POST" action="{{ route('admin.messages.read', $message) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-ghost btn-sm">Marcar como lida</button>
                            </form>
                        @endunless
                    </div>
                </li>
            @empty
                <li class="py-6 text-sm text-muted">Nenhuma mensagem recebida.</li>
            @endforelse
        </ul>
    </section>
</x-admin.layout>
