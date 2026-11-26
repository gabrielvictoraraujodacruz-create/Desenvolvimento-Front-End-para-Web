@props(['title', 'heading' => null, 'description' => null])

@php
    $links = [
        ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'admin.dashboard', 'match' => 'admin.dashboard'],
        ['label' => 'Receitas', 'icon' => 'book', 'route' => 'admin.recipes.index', 'match' => 'admin.recipes.*'],
        ['label' => 'Categorias', 'icon' => 'folder', 'route' => 'admin.categories.index', 'match' => 'admin.categories.*'],
        ['label' => 'Usuários', 'icon' => 'users', 'route' => 'admin.users.index', 'match' => 'admin.users.*'],
        ['label' => 'Configurações', 'icon' => 'settings', 'route' => 'admin.settings.edit', 'match' => 'admin.settings.*'],
    ];
@endphp

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }} · Painel · {{ setting('site_name') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-dvh bg-canvas" x-data="{ nav: false }" x-on:keydown.escape.window="nav = false">
    <a href="#conteudo" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-full focus:bg-ink focus:px-5 focus:py-3 focus:text-sm focus:text-white">Pular para o conteúdo</a>

    {{-- Sidebar --}}
    <div x-cloak x-show="nav" x-transition.opacity class="fixed inset-0 z-40 bg-ink/40 lg:hidden" x-on:click="nav = false"></div>
    <aside class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col border-r border-line bg-white transition-transform duration-300 lg:translate-x-0"
        x-bind:class="nav && 'translate-x-0'" aria-label="Menu do painel">
        <div class="flex h-20 items-center justify-between px-6">
            <x-logo />
            <button type="button" class="icon-btn -mr-2 lg:hidden" x-on:click="nav = false" aria-label="Fechar menu"><x-icon name="x" /></button>
        </div>
        <p class="px-6 text-[11px] font-semibold uppercase tracking-[0.14em] text-muted">Administração</p>
        <nav class="mt-3 flex-1 px-3">
            <ul class="space-y-1">
                @foreach ($links as $link)
                    @php($active = request()->routeIs($link['match']))
                    <li>
                        <a href="{{ route($link['route']) }}" @if ($active) aria-current="page" @endif
                            @class([
                                'flex items-center gap-3 rounded-xl px-3 py-2.5 text-[15px] font-medium transition',
                                'bg-brand-soft text-brand' => $active,
                                'text-ink/75 hover:bg-surface hover:text-ink' => ! $active,
                            ])>
                            <x-icon :name="$link['icon']" class="size-[18px]" />
                            {{ $link['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
            <a href="{{ route('admin.recipes.create') }}" class="btn btn-primary mt-6 w-full"><x-icon name="plus" class="size-4" />Nova receita</a>
        </nav>
        <div class="border-t border-line p-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-muted hover:bg-surface hover:text-ink" target="_blank" rel="noopener">
                <x-icon name="external" class="size-4" /> Ver o site
            </a>
            <div class="mt-2 flex items-center gap-3 px-3 py-2">
                <x-avatar :user="auth()->user()" class="size-9" />
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold">{{ auth()->user()->name }}</p>
                    <p class="truncate text-xs text-muted">{{ auth()->user()->email }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="icon-btn size-9" aria-label="Sair"><x-icon name="log-out" class="size-4" /></button>
                </form>
            </div>
        </div>
    </aside>

    <div class="lg:pl-72">
        <header class="glass sticky top-0 z-30 border-b border-line">
            <div class="flex h-16 items-center gap-3 px-4 sm:px-8">
                <button type="button" class="icon-btn -ml-2 lg:hidden" x-on:click="nav = true" aria-label="Abrir menu"><x-icon name="menu" class="size-6" /></button>
                <p class="text-sm text-muted"><span class="hidden sm:inline">Painel /</span> <span class="text-ink">{{ $title }}</span></p>
            </div>
        </header>

        <main id="conteudo" tabindex="-1" class="px-4 py-8 focus:outline-none sm:px-8 lg:py-10">
            @if ($heading)
                <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h1 class="font-serif text-3xl leading-tight sm:text-4xl">{{ $heading }}</h1>
                        @if ($description)
                            <p class="mt-2 text-[15px] text-muted">{{ $description }}</p>
                        @endif
                    </div>
                    @isset($actions)
                        <div class="flex shrink-0 flex-wrap gap-2">{{ $actions }}</div>
                    @endisset
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>

    <x-toasts />
    @livewireScripts
</body>
</html>
