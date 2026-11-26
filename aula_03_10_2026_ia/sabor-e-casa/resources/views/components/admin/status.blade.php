@props(['published' => false, 'featured' => false, 'trashed' => false])

<span {{ $attributes->merge(['class' => 'flex flex-wrap items-center gap-1.5']) }}>
    @if ($trashed)
        <span class="inline-flex items-center rounded-full bg-danger-soft px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wide text-danger">Lixeira</span>
    @elseif ($published)
        <span class="inline-flex items-center gap-1 rounded-full bg-success-soft px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wide text-success"><span class="size-1.5 rounded-full bg-success"></span>Publicada</span>
    @else
        <span class="inline-flex items-center gap-1 rounded-full bg-surface px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wide text-muted"><span class="size-1.5 rounded-full bg-muted"></span>Rascunho</span>
    @endif
    @if ($featured && ! $trashed)
        <span class="inline-flex items-center rounded-full bg-accent-soft px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wide text-brand">Destaque</span>
    @endif
</span>
