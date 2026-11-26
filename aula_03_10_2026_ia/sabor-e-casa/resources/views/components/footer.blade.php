@php
    $socials = array_filter([
        'instagram' => setting('instagram_url'),
        'youtube' => setting('youtube_url'),
        'pinterest' => setting('pinterest_url'),
    ]);
@endphp

<footer role="contentinfo" {{ $attributes->merge(['class' => 'mt-24 border-t border-line bg-white']) }}>
    <div class="container-page grid gap-12 py-14 md:grid-cols-2 lg:grid-cols-12 lg:py-20">
        <div class="lg:col-span-4">
            <x-logo />
            <p class="mt-5 max-w-sm text-[15px] leading-relaxed text-muted">{{ setting('description') }}</p>
            @if ($socials)
                <ul class="mt-6 flex gap-2" aria-label="Redes sociais">
                    @foreach ($socials as $network => $url)
                        <li>
                            <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="icon-btn border border-line" aria-label="{{ ucfirst($network) }} (abre em nova aba)">
                                <x-icon :name="$network" class="size-[18px]" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <nav aria-label="Explorar" class="lg:col-span-2">
            <h2 class="eyebrow text-muted">Explorar</h2>
            <ul class="mt-5 space-y-3 text-[15px]">
                <li><a href="{{ route('recipes.index') }}" class="transition hover:text-brand">Todas as receitas</a></li>
                <li><a href="{{ route('categories.index') }}" class="transition hover:text-brand">Categorias</a></li>
                <li><a href="{{ route('recipes.index', ['tipo' => 'doce']) }}" class="transition hover:text-brand">Sobremesas</a></li>
                <li><a href="{{ route('recipes.index', ['ordem' => 'populares']) }}" class="transition hover:text-brand">Mais populares</a></li>
                <li><a href="{{ route('recipes.index', ['tempo' => 'ate-30']) }}" class="transition hover:text-brand">Até 30 minutos</a></li>
            </ul>
        </nav>

        <nav aria-label="Institucional" class="lg:col-span-2">
            <h2 class="eyebrow text-muted">{{ setting('site_name') }}</h2>
            <ul class="mt-5 space-y-3 text-[15px]">
                <li><a href="{{ route('about') }}" class="transition hover:text-brand">Sobre</a></li>
                <li><a href="{{ route('contact') }}" class="transition hover:text-brand">Contato</a></li>
                @auth
                    <li><a href="{{ route('favorites.index') }}" class="transition hover:text-brand">Meus favoritos</a></li>
                    <li><a href="{{ route('profile.edit') }}" class="transition hover:text-brand">Meu perfil</a></li>
                @else
                    <li><a href="{{ route('login') }}" class="transition hover:text-brand">Entrar</a></li>
                    <li><a href="{{ route('register') }}" class="transition hover:text-brand">Criar conta</a></li>
                @endauth
            </ul>
        </nav>

        <div class="md:col-span-2 lg:col-span-4">
            <h2 class="eyebrow text-muted">Receitas na sua caixa de entrada</h2>
            <p class="mt-5 text-[15px] text-muted">Uma seleção semanal, sem excesso de e-mails.</p>
            <div class="mt-4">
                <livewire:newsletter-form variant="compact" />
            </div>
        </div>
    </div>

    <div class="border-t border-line">
        <div class="container-page flex flex-col gap-2 py-6 text-[13px] text-muted sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ now()->year }} {{ setting('site_name') }}. Todos os direitos reservados.</p>
            <p>Feito com calma, para cozinhas de verdade.</p>
        </div>
    </div>
</footer>
