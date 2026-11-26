@props(['count' => 8])

{{-- Esqueleto exibido enquanto o Livewire carrega novos resultados. --}}
<div {{ $attributes->merge(['class' => 'grid grid-cols-1 gap-x-6 gap-y-10 min-[420px]:grid-cols-2 min-[420px]:gap-x-4 sm:gap-x-6 lg:grid-cols-3 lg:gap-x-8 xl:grid-cols-4']) }} aria-hidden="true">
    @for ($i = 0; $i < $count; $i++)
        <div>
            <div class="skeleton aspect-[4/5] rounded-2xl"></div>
            <div class="skeleton mt-4 h-3 w-1/3"></div>
            <div class="skeleton mt-3 h-5 w-4/5"></div>
            <div class="skeleton mt-2 h-5 w-3/5"></div>
        </div>
    @endfor
</div>
<span class="sr-only" role="status">Carregando receitas…</span>
