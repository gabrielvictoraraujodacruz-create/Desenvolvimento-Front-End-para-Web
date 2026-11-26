<?php

namespace App\Services;

use App\Enums\Difficulty;
use App\Enums\RecipeType;
use App\Enums\TimeRange;
use App\Models\Recipe;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

/**
 * Monta a consulta pública de receitas a partir dos filtros da interface.
 *
 * Busca textual em: título, descrição, ingredientes, categoria e tags.
 * Os filtros usam colunas indexadas (category_id, difficulty, type,
 * total_time, published) e o resultado já vem com a categoria carregada
 * (eager loading) para evitar N+1 nos cards.
 */
class RecipeSearch
{
    public const SORTS = [
        'recentes' => 'Mais recentes',
        'populares' => 'Mais populares',
        'avaliadas' => 'Mais bem avaliadas',
        'rapidas' => 'Mais rápidas',
    ];

    public const PER_PAGE = 12;

    /**
     * @param  array{q?: ?string, categoria?: ?string, dificuldade?: ?string, tempo?: ?string, tipo?: ?string, tag?: ?string, ordem?: ?string}  $filters
     */
    public function query(array $filters): Builder
    {
        $query = Recipe::query()->published()->forCard();

        if ($term = $this->normalizeTerm($filters['q'] ?? null)) {
            $like = '%'.$this->escapeLike($term).'%';

            $query->where(function (Builder $query) use ($like) {
                $query->where('recipes.title', 'like', $like)
                    ->orWhere('recipes.description', 'like', $like)
                    ->orWhereHas('ingredients', fn (Builder $q) => $q->where('name', 'like', $like))
                    ->orWhereHas('category', fn (Builder $q) => $q->where('name', 'like', $like))
                    ->orWhereHas('tags', fn (Builder $q) => $q->where('name', 'like', $like));
            });
        }

        if ($category = $filters['categoria'] ?? null) {
            $query->whereHas('category', fn (Builder $q) => $q->where('slug', $category));
        }

        if ($tag = $filters['tag'] ?? null) {
            $query->whereHas('tags', fn (Builder $q) => $q->where('slug', $tag));
        }

        if ($difficulty = Difficulty::tryFrom((string) ($filters['dificuldade'] ?? ''))) {
            $query->where('recipes.difficulty', $difficulty->value);
        }

        if ($type = RecipeType::tryFrom((string) ($filters['tipo'] ?? ''))) {
            $query->where('recipes.type', $type->value);
        }

        if ($range = TimeRange::tryFrom((string) ($filters['tempo'] ?? ''))) {
            [$min, $max] = $range->bounds();
            $query->when($min !== null, fn ($q) => $q->where('recipes.total_time', '>', $min))
                ->when($max !== null, fn ($q) => $q->where('recipes.total_time', '<=', $max));
        }

        return $this->applySort($query, $filters['ordem'] ?? null);
    }

    public function paginate(array $filters, int $perPage = self::PER_PAGE): LengthAwarePaginator
    {
        return $this->query($filters)->paginate($perPage);
    }

    private function applySort(Builder $query, ?string $sort): Builder
    {
        match ($sort) {
            'populares' => $query->popular(),
            'avaliadas' => $query->orderByDesc('recipes.rating_avg')->orderByDesc('recipes.ratings_count'),
            'rapidas' => $query->orderBy('recipes.total_time'),
            default => $query->orderByDesc('recipes.published_at'),
        };

        // Desempate estável para a paginação não repetir/pular itens.
        return $query->orderByDesc('recipes.id');
    }

    private function normalizeTerm(?string $term): ?string
    {
        $term = trim(preg_replace('/\s+/', ' ', strip_tags((string) $term)));

        return $term === '' ? null : Str::limit($term, 80, '');
    }

    private function escapeLike(string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $value);
    }
}
