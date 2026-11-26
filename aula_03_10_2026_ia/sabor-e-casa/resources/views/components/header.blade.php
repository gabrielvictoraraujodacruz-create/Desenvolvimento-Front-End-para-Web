@php
    $nav = [
        ['label' => 'Receitas', 'route' => 'recipes.index', 'active' => request()->routeIs('recipes.*') && ! request()->query('tipo')],
        ['label' => 'Categorias', 'route' => 'categories.index', 'active' => request()->routeIs('categories.*')],
        ['label' => 'Sobremesas', 'url' => route('recipes.index', ['tipo' => 'doce']), 'active' => request()->routeIs('recipes.index') && request()->query('tipo') === 'doce'],
        ['label' => 'Favoritos', 'route' => 'favorites.index', 'active' => request()->routeIs('favorites.*')],
        ['label' => 'Sobre', 'route' => 'about', 'active' => request()->routeIs('about')],
    ];
    $user = auth()->user();
@endphp

<header role="banner" class="glass sticky top-0 z-40 border-b border-line/80"
    x-data="{ menu: false, search: false }"
    x-on:keydown.escape.window="menu = false; search = false">
    <div class="container-page flex h-16 items-center gap-4 lg:h-20">
        <button type="button" class="icon-btn -ml-2 lg:hidden" x-on:click="menu = true" aria-label="Abrir menu" aria-controls="menu-mobile" x-bind:aria-expanded="menu">
            <x-icon name="menu" class="size-6" />
        </button>

        <x-logo class="lg:mr-6" />

        <nav aria-label="Principal" class="hidden lg:block">
            <ul class="flex items-center gap-1">
                @foreach ($nav as $item)
                    <li>
                        <a href="{{ $item['url'] ?? route($item['route']) }}"
                            @if ($item['active']) aria-current="page" @endif
                            @class([
                                'relative rounded-full px-4 py-2 text-[14px] font-medium transition hover:text-brand',
                                'text-brand' => $item['active'],
                                'text-ink/80' => ! $item['active'],
                            ])>
                            {{ $item['label'] }}
                            @if ($item['active'])
                                <span class="absolute inset-x-4 -bottom-0.5 h-px bg-brand"></span>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="ml-auto flex items-center gap-1 sm:gap-2">
            {{-- Busca: campo no desktop, painel no mobile --}}
            <form action="{{ route('search') }}" method="GET" role="search" class="relative hidden xl:block">
                <label for="busca-topo" class="sr-only">Buscar receitas</label>
                <x-icon name="search" class="pointer-events-none absolute left-4 top-1/2 size-4 -translate-y-1/2 text-muted" />
                <input id="busca-topo" name="q" type="search" value="{{ request()->routeIs('search') ? request('q') : '' }}"
                    placeholder="Buscar receitas, ingredientes…" autocomplete="off"
                    class="h-11 w-64 rounded-full border border-line bg-white/80 pl-10 pr-4 text-sm placeholder:text-muted focus:border-brand focus:outline-none focus:ring-4 focus:ring-brand/10 2xl:w-80">
            </form>
            <button type="button" class="icon-btn xl:hidden" x-on:click="search = !search; $nextTick(() => search && $refs.mobileSearch.focus())" aria-label="Buscar" x-bind:aria-expanded="search">
                <x-icon name="search" />
            </button>

            @auth
                <a href="{{ route('favorites.index') }}" class="icon-btn hidden sm:inline-flex" aria-label="Meus favoritos">
                    <x-icon name="heart" />
                </a>

                <div class="relative" x-data="{ open: false }" x-on:click.outside="open = false" x-on:keydown.escape="open = false">
                    <button type="button" x-on:click="open = !open" x-bind:aria-expanded="open" aria-haspopup="menu"
                        class="flex items-center gap-2 rounded-full p-1 pr-1 transition hover:bg-surface sm:pr-3" aria-label="Menu da conta">
                        <x-avatar :user="$user" class="size-9" />
                        <span class="hidden text-sm font-medium sm:inline">{{ $user->firstName() }}</span>
                        <x-icon name="chevron-down" class="hidden size-4 text-muted sm:block" />
                    </button>

                    <div x-cloak x-show="open" x-transition.origin.top.right
                        class="absolute right-0 mt-2 w-60 overflow-hidden rounded-2xl border border-line bg-white py-2 shadow-float" role="menu">
                        <div class="border-b border-line px-4 pb-3 pt-1">
                            <p class="truncate text-sm font-semibold">{{ $user->name }}</p>
                            <p class="truncate text-xs text-muted">{{ $user->email }}</p>
                        </div>
                        @if ($user->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" role="menuitem" class="flex items-center gap-3 px-4 py-2.5 text-sm hover:bg-surface">
                                <x-icon name="dashboard" class="size-4 text-muted" /> Painel administrativo
                            </a>
                        @endif
                        <a href="{{ route('profile.edit') }}" role="menuitem" class="flex items-center gap-3 px-4 py-2.5 text-sm hover:bg-surface">
                            <x-icon name="user" class="size-4 text-muted" /> Meu perfil
                        </a>
                        <a href="{{ route('favorites.index') }}" role="menuitem" class="flex items-center gap-3 px-4 py-2.5 text-sm hover:bg-surface">
                            <x-icon name="heart" class="size-4 text-muted" /> Favoritos
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t border-line pt-1">
                            @csrf
                            <button type="submit" role="menuitem" class="flex w-full items-center gap-3 px-4 py-2.5 text-left text-sm hover:bg-surface">
                                <x-icon name="log-out" class="size-4 text-muted" /> Sair
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="hidden px-3 text-sm font-medium text-ink/80 transition hover:text-brand sm:inline">Entrar</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm hidden sm:inline-flex">Criar conta</a>
                <a href="{{ route('login') }}" class="icon-btn sm:hidden" aria-label="Entrar">
                    <x-icon name="user" />
                </a>
            @endauth
        </div>
    </div>

    {{-- Busca mobile --}}
    <div x-cloak x-show="search" x-transition.opacity class="border-t border-line bg-canvas xl:hidden">
        <form action="{{ route('search') }}" method="GET" role="search" class="container-page py-3">
            <label for="busca-mobile" class="sr-only">Buscar receitas</label>
            <div class="relative">
                <x-icon name="search" class="pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-muted" />
                <input id="busca-mobile" x-ref="mobileSearch" name="q" type="search" placeholder="O que você quer cozinhar hoje?" autocomplete="off"
                    class="input h-12 rounded-full pl-12">
            </div>
        </form>
    </div>

    {{-- Menu mobile (drawer) --}}
    <div x-cloak x-show="menu" class="fixed inset-0 z-50 lg:hidden" role="dialog" aria-modal="true" aria-label="Menu" id="menu-mobile">
        <div x-show="menu" x-transition.opacity class="absolute inset-0 bg-ink/40" x-on:click="menu = false"></div>
        <div x-show="menu" x-trap.noscroll.inert="menu"
            x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
            x-transition:leave="transition duration-200 ease-in" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full"
            class="absolute inset-y-0 left-0 flex w-[86%] max-w-sm flex-col bg-canvas shadow-float">
            <div class="flex h-16 items-center justify-between border-b border-line px-5">
                <x-logo />
                <button type="button" class="icon-btn -mr-2" x-on:click="menu = false" aria-label="Fechar menu">
                    <x-icon name="x" class="size-6" />
                </button>
            </div>
            <nav aria-label="Menu mobile" class="flex-1 overflow-y-auto px-5 py-6">
                <ul class="space-y-1">
                    <li><a href="{{ route('home') }}" class="flex items-center justify-between rounded-xl px-3 py-3.5 font-serif text-xl hover:bg-surface">Início <x-icon name="chevron-right" class="size-4 text-muted" /></a></li>
                    @foreach ($nav as $item)
                        <li>
                            <a href="{{ $item['url'] ?? route($item['route']) }}" @if ($item['active']) aria-current="page" @endif
                                @class(['flex items-center justify-between rounded-xl px-3 py-3.5 font-serif text-xl hover:bg-surface', 'text-brand' => $item['active']])>
                                {{ $item['label'] }} <x-icon name="chevron-right" class="size-4 text-muted" />
                            </a>
                        </li>
                    @endforeach
                    <li><a href="{{ route('contact') }}" class="flex items-center justify-between rounded-xl px-3 py-3.5 font-serif text-xl hover:bg-surface">Contato <x-icon name="chevron-right" class="size-4 text-muted" /></a></li>
                </ul>
            </nav>
            <div class="border-t border-line p-5 safe-bottom">
                @auth
                    <div class="flex items-center gap-3">
                        <x-avatar :user="$user" class="size-10" />
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold">{{ $user->name }}</p>
                            <a href="{{ route('profile.edit') }}" class="text-xs text-brand">Ver perfil</a>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-ghost btn-sm">Sair</button>
                        </form>
                    </div>
                    @if ($user->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary mt-4 w-full">Painel administrativo</a>
                    @endif
                @else
                    <div class="grid grid-cols-2 gap-3">
                        <a href="{{ route('login') }}" class="btn btn-ghost">Entrar</a>
                        <a href="{{ route('register') }}" class="btn btn-primary">Criar conta</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</header>
