{{-- Página de erro independente do banco de dados (funciona mesmo com o MySQL fora do ar). --}}
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $title }} | {{ config('brand.site_name') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css'])
    @endif
</head>
<body class="flex min-h-dvh flex-col items-center justify-center bg-canvas px-6 py-16 text-center text-ink" style="background:#FAF8F4;color:#24221F">
    <a href="{{ url('/') }}" class="font-serif text-xl tracking-tight">{{ config('brand.site_name') }}</a>
    <p class="mt-16 font-serif text-[7rem] leading-none text-brand/20" style="font-size:7rem;line-height:1;color:rgba(122,78,45,.2)" aria-hidden="true">{{ $code }}</p>
    <h1 class="mt-4 font-serif text-4xl leading-tight">{{ $title }}</h1>
    <p class="mx-auto mt-4 max-w-md text-[17px] leading-relaxed text-muted">{{ $message }}</p>
    <div class="mt-10 flex flex-wrap justify-center gap-3">
        <a href="{{ url('/') }}" class="btn btn-primary">Voltar ao início</a>
        @if ($code === 404)
            <a href="{{ url('/receitas') }}" class="btn btn-ghost">Ver receitas</a>
        @endif
    </div>
</body>
</html>
