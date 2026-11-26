<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use App\Models\Recipe;
use App\Services\RecipeService;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class RecipeTable extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    /** todas | publicadas | rascunhos | destaques | lixeira */
    #[Url(except: 'todas')]
    public string $status = 'todas';

    #[Url(except: '')]
    public string $category = '';

    public function mount(): void
    {
        Gate::authorize('viewAny', Recipe::class);
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'status', 'category'], true)) {
            $this->resetPage();
        }
    }

    public function togglePublished(int $id): void
    {
        $recipe = Recipe::findOrFail($id);
        Gate::authorize('update', $recipe);

        $recipe->update(['published' => ! $recipe->published]);

        $this->dispatch('toast', message: $recipe->published ? 'Receita publicada.' : 'Receita movida para rascunhos.');
    }

    public function toggleFeatured(int $id): void
    {
        $recipe = Recipe::findOrFail($id);
        Gate::authorize('update', $recipe);

        $recipe->update(['featured' => ! $recipe->featured]);

        $this->dispatch('toast', message: $recipe->featured ? 'Receita destacada na home.' : 'Destaque removido.');
    }

    public function delete(int $id, RecipeService $service): void
    {
        $recipe = Recipe::findOrFail($id);
        Gate::authorize('delete', $recipe);

        $service->delete($recipe);

        $this->dispatch('toast', message: 'Receita movida para a lixeira.');
    }

    public function restore(int $id): void
    {
        $recipe = Recipe::onlyTrashed()->findOrFail($id);
        Gate::authorize('restore', $recipe);

        $recipe->restore();

        $this->dispatch('toast', message: 'Receita restaurada.');
    }

    public function paginationView(): string
    {
        return 'vendor.pagination.livewire';
    }

    public function render(): View
    {
        $term = trim($this->search);

        $recipes = Recipe::query()
            ->with('category:id,name')
            ->select(['id', 'title', 'slug', 'image', 'category_id', 'difficulty', 'total_time', 'published', 'featured', 'rating_avg', 'ratings_count', 'favorites_count', 'updated_at', 'deleted_at'])
            ->when($this->status === 'lixeira', fn ($q) => $q->onlyTrashed())
            ->when($this->status === 'publicadas', fn ($q) => $q->where('published', true))
            ->when($this->status === 'rascunhos', fn ($q) => $q->where('published', false))
            ->when($this->status === 'destaques', fn ($q) => $q->where('featured', true))
            ->when($this->category !== '', fn ($q) => $q->where('category_id', (int) $this->category))
            ->when($term !== '', fn ($q) => $q->where('title', 'like', '%'.str_replace(['%', '_'], ['\%', '\_'], $term).'%'))
            ->latest('updated_at')
            ->paginate(15);

        return view('livewire.admin.recipe-table', [
            'recipes' => $recipes,
            'categories' => Category::orderBy('name')->get(['id', 'name']),
        ]);
    }
}
