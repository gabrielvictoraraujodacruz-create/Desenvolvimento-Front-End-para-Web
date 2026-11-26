@props(['items' => []])

{{-- $items: [['label' => 'Receitas', 'url' => '...'], ['label' => 'Atual']] --}}
<nav aria-label="Trilha de navegação" {{ $attributes->merge(['class' => 'text-[13px] text-muted']) }}>
    <ol class="flex flex-wrap items-center gap-1.5">
        <li><a href="{{ route('home') }}" class="transition hover:text-brand">Início</a></li>
        @foreach ($items as $item)
            <li class="flex items-center gap-1.5">
                <x-icon name="chevron-right" class="size-3.5 text-line" />
                @if (! empty($item['url']) && ! $loop->last)
                    <a href="{{ $item['url'] }}" class="transition hover:text-brand">{{ $item['label'] }}</a>
                @else
                    <span aria-current="page" class="text-ink">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>

@php
    $trail = collect([['label' => 'Início', 'url' => route('home')]])->merge($items)->values();
@endphp
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => $trail->map(fn ($item, $i) => array_filter([
        '@type' => 'ListItem',
        'position' => $i + 1,
        'name' => $item['label'],
        'item' => $item['url'] ?? url()->current(),
    ]))->all(),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
