<?php

namespace App\Services;

use App\Models\Favorite;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class FavoriteService
{
    /**
     * Alterna o favorito e mantém o contador desnormalizado consistente.
     * A unique (user_id, recipe_id) no MySQL garante que não haja duplicidade
     * mesmo com cliques simultâneos.
     *
     * @return bool true se a receita ficou favoritada
     */
    public function toggle(User $user, Recipe $recipe): bool
    {
        return DB::transaction(function () use ($user, $recipe) {
            $deleted = Favorite::where('user_id', $user->id)->where('recipe_id', $recipe->id)->delete();

            if ($deleted) {
                Recipe::whereKey($recipe->id)->where('favorites_count', '>', 0)->decrement('favorites_count');

                return false;
            }

            $inserted = Favorite::insertOrIgnore([
                'user_id' => $user->id,
                'recipe_id' => $recipe->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if ($inserted) {
                Recipe::whereKey($recipe->id)->increment('favorites_count');
            }

            return true;
        });
    }

    public function isFavorited(?User $user, Recipe $recipe): bool
    {
        return $user !== null
            && Favorite::where('user_id', $user->id)->where('recipe_id', $recipe->id)->exists();
    }

    /**
     * IDs favoritados pelo usuário dentro de um conjunto — uma única query
     * para uma página inteira de cards.
     *
     * @param  iterable<int>  $recipeIds
     * @return list<int>
     */
    public function idsFor(?User $user, iterable $recipeIds): array
    {
        $ids = collect($recipeIds)->all();

        if (! $user || $ids === []) {
            return [];
        }

        return Favorite::where('user_id', $user->id)
            ->whereIn('recipe_id', $ids)
            ->pluck('recipe_id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }
}
