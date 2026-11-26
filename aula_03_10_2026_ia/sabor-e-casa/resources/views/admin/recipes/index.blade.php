<x-admin.layout title="Receitas" heading="Receitas" description="Crie, edite, publique e destaque receitas.">
    <x-slot:actions>
        <a href="{{ route('admin.recipes.create') }}" class="btn btn-primary"><x-icon name="plus" class="size-4" />Nova receita</a>
    </x-slot:actions>

    <livewire:admin.recipe-table />
</x-admin.layout>
