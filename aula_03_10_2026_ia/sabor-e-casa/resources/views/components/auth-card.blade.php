@props(['title', 'subtitle' => null, 'pageTitle' => null])

<x-layout :title="$pageTitle ?? $title" noindex :bottom-nav="false">
    <div class="container-page grid min-h-[calc(100dvh-5rem)] items-stretch gap-10 py-8 lg:grid-cols-2 lg:gap-16 lg:py-12">
        <div class="relative hidden overflow-hidden rounded-[1.75rem] lg:block">
            <img src="{{ asset('images/auth-cover.webp') }}" alt="" width="1200" height="1500" class="absolute inset-0 size-full object-cover">
            <div class="absolute inset-0 bg-linear-to-t from-ink/80 via-ink/10 to-transparent"></div>
            <div class="absolute inset-x-0 bottom-0 p-10 text-white">
                <p class="text-[12px] font-semibold uppercase tracking-[0.14em] text-accent">{{ setting('site_name') }}</p>
                <p class="mt-3 max-w-md font-serif text-3xl leading-snug">“Cozinhar é transformar tempo em lembrança.”</p>
            </div>
        </div>

        <div class="flex items-center justify-center">
            <div class="w-full max-w-md animate-fade-in">
                <h1 class="font-serif text-4xl leading-tight">{{ $title }}</h1>
                @if ($subtitle)
                    <p class="mt-3 text-[16px] text-muted">{{ $subtitle }}</p>
                @endif

                @if (session('status'))
                    <div class="mt-6 flex items-start gap-3 rounded-2xl bg-success-soft px-4 py-3 text-sm text-success" role="status">
                        <x-icon name="check" class="mt-0.5 size-5" />
                        <p>{{ session('status') }}</p>
                    </div>
                @endif

                <div class="mt-8">{{ $slot }}</div>
            </div>
        </div>
    </div>
</x-layout>
