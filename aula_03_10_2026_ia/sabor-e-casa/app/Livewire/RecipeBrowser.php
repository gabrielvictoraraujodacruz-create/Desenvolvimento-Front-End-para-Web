<?php

namespace App\Livewire;

use App\Enums\Difficulty;
use App\Enums\RecipeType;
use App\Enums\TimeRange;
use App\Models\Category;
use App\Services\FavoriteService;
use App\Services\RecipeSearch;
use App\Support\CatalogCache;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Listagem pública com busca, filtros, ordenação e paginação.
 * Usada em /receitas, /buscar e /categorias/{slug}. O estado fica na URL
 * (links compartilháveis e botão voltar funcionando).
 */
class RecipeBrowser extends Component
{
    use WithPagination;

    #[Url(as: 'q', except: '')]
    public string $q = '';

    #[Url(except: '')]
    public string $categoria = '';

    #[Url(except: '')]
    public string $dificuldade = '';

    #[Url(except: '')]
    public string $tempo = '';

    #[Url(except: '')]
    public string $tipo = '';

    #[Url(except: '')]
    public string $tag = '';

    #[Url(except: 'recentes')]
    public string $ordem = 'recentes';

    /** Página de categoria: a categoria é fixa e o filtro de categoria some. */
    #[Locked]
    public ?string $lockedCategory = null;

    /** Página de busca: foca o campo e mostra cabeçalho de resultados. */
    #[Locked]
    public bool $searchMode = false;

    public function mount(?string $lockedCategory = null, bool $searchMode = false): void
    {
        $this->lockedCategory = $lockedCategory;
        $this->searchMode = $searchMode;
        $this->q = mb_substr(trim($this->q), 0, 80);
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['q', 'categoria', 'dificuldade', 'tempo', 'tipo', 'tag', 'ordem'], true)) {
            $this->resetPage();
        }
    }

    public function clearFilters(): void
    {
        $this->reset(['categoria', 'dificuldade', 'tempo', 'tipo', 'tag']);
        $this->ordem = 'recentes';
        $this->resetPage();
    }

    public function clearSearch(): void
    {
        $this->q = '';
        $this->resetPage();
    }

    public function activeFiltersCount(): int
    {
        return collect([$this->lockedCategory ? '' : $this->categoria, $this->dificuldade, $this->tempo, $this->tipo, $this->tag])
            ->filter()
            ->count();
    }

    public function paginationView(): string
    {
        return 'vendor.pagination.livewire';
    }

    public function render(RecipeSearch $search, FavoriteService $favorites): View
    {
        $recipes = $search->paginate([
            'q' => $this->q,
            'categoria' => $this->lockedCategory ?? $this->categoria,
            'dificuldade' => $this->dificuldade,
            'tempo' => $this->tempo,
            'tipo' => $this->tipo,
            'tag' => $this->tag,
            'ordem' => $this->ordem,
        ]);

        return view('livewire.recipe-browser', [
            'recipes' => $recipes,
            'favoritedIds' => $favorites->idsFor(auth()->user(), $recipes->pluck('id')),
            'categories' => CatalogCache::remember('filters.categories', fn () => Category::orderBy('position')->orderBy('name')->get(['id', 'name', 'slug'])),
            'difficulties' => Difficulty::options(),
            'types' => RecipeType::options(),
            'times' => TimeRange::options(),
            'sorts' => RecipeSearch::SORTS,
        ]);
    }
}
