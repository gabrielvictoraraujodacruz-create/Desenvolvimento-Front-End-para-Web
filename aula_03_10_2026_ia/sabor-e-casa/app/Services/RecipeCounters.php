<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/**
 * Recalcula os contadores desnormalizados (média/total de avaliações e
 * favoritos) a partir das tabelas de origem. Usado quando registros
 * dependentes somem em cascata (ex.: exclusão de um usuário).
 */
class RecipeCounters
{
    /** @param  iterable<int>  $recipeIds */
    public function refresh(iterable $recipeIds): void
    {
        $ids = collect($recipeIds)->unique()->values();

        if ($ids->isEmpty()) {
            return;
        }

        $ids->chunk(500)->each(function ($chunk) {
            DB::table('recipes')->whereIn('id', $chunk)->update([
                'ratings_count' => DB::raw('(SELECT COUNT(*) FROM ratings WHERE ratings.recipe_id = recipes.id)'),
                'rating_avg' => DB::raw('(SELECT COALESCE(ROUND(AVG(rating), 2), 0) FROM ratings WHERE ratings.recipe_id = recipes.id)'),
                'favorites_count' => DB::raw('(SELECT COUNT(*) FROM favorites WHERE favorites.recipe_id = recipes.id)'),
            ]);
        });
    }
}
