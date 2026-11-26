@php
    $items = [
        ['label' => 'Início', 'icon' => 'home', 'url' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Receitas', 'icon' => 'book', 'url' => route('recipes.index'), 'active' => request()->routeIs('recipes.*', 'categories.*')],
        ['label' => 'Buscar', 'icon' => 'search', 'url' => route('search'), 'active' => request()->routeIs('search')],
        ['label' => 'Favoritos', 'icon' => 'heart', 'url' => route('favorites.index'), 'active' => request()->routeIs('favorites.*')],
        ['label' => auth()->check() ? 'Perfil' : 'Entrar', 'icon' => 'user', 'url' => auth()->check() ? route('profile.edit') : route('login'), 'active' => request()->routeIs('profile.*', 'login', 'register')],
    ];
@endphp

<nav aria-label="Navegação rápida" class="glass fixed inset-x-0 bottom-0 z-40 border-t border-line safe-bottom lg:hidden print-hidden">
    <ul class="mx-auto grid max-w-lg grid-cols-5">
        @foreach ($items as $item)
            <li>
                <a href="{{ $item['url'] }}" @if ($item['active']) aria-current="page" @endif
                    @class([
                        'flex min-h-16 flex-col items-center justify-center gap-1 text-[11px] font-medium transition',
                        'text-brand' => $item['active'],
                        'text-muted hover:text-ink' => ! $item['active'],
                    ])>
                    <x-icon :name="$item['icon']" class="size-[22px]" :filled="$item['active'] && $item['icon'] === 'heart'" :stroke="$item['active'] ? 1.9 : 1.6" />
                    {{ $item['label'] }}
                </a>
            </li>
        @endforeach
    </ul>
</nav>
