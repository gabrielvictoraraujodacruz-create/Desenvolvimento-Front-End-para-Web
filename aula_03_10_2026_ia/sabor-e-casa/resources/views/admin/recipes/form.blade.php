@php($editing = $recipe !== null)

<x-admin.layout :title="$editing ? 'Editar receita' : 'Nova receita'" :heading="$editing ? $recipe->title : 'Nova receita'"
    :description="$editing ? 'Última atualização '.$recipe->updated_at->diffForHumans().'.' : 'Preencha as informações e publique quando estiver pronta.'">
    <x-slot:actions>
        <a href="{{ route('admin.recipes.index') }}" class="btn btn-ghost"><x-icon name="chevron-left" class="size-4" />Voltar</a>
        @if ($editing && ! $recipe->trashed())
            <a href="{{ route('recipes.show', $recipe->slug) }}" target="_blank" rel="noopener" class="btn btn-ghost"><x-icon name="eye" class="size-4" />{{ $recipe->published ? 'Ver no site' : 'Pré-visualizar' }}</a>
        @endif
    </x-slot:actions>

    @if ($editing && $recipe->trashed())
        <div class="mb-6 rounded-2xl border border-danger/30 bg-danger-soft px-5 py-4 text-sm text-danger" role="status">
            Esta receita está na lixeira. Restaure-a na listagem para que volte a aparecer no site.
        </div>
    @endif

    <livewire:admin.recipe-form :recipe="$recipe" />
</x-admin.layout>
