@props([
    'title' => null,
    'description' => null,
    'image' => null,
    'canonical' => null,
    'type' => 'website',
    'noindex' => false,
    'bottomNav' => true,
])

<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#FAF8F4">
    <meta name="format-detection" content="telephone=no">

    <x-seo :title="$title" :description="$description" :image="$image" :canonical="$canonical" :type="$type" :noindex="$noindex" />

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="sitemap" type="application/xml" href="{{ route('sitemap') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    {{ $head ?? '' }}
</head>
<body class="min-h-dvh flex flex-col">
    <a href="#conteudo" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-full focus:bg-ink focus:px-5 focus:py-3 focus:text-sm focus:text-white">
        Pular para o conteúdo
    </a>

    <x-header />

    <main id="conteudo" tabindex="-1" @class(['flex-1 focus:outline-none', 'pb-20 lg:pb-0' => $bottomNav])>
        {{ $slot }}
    </main>

    <x-footer @class(['pb-20 lg:pb-0' => $bottomNav]) />

    @if ($bottomNav)
        <x-bottom-nav />
    @endif

    <x-toasts />

    @livewireScripts
</body>
</html>
