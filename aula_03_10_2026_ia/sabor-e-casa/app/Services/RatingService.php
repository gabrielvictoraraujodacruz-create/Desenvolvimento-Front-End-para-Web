<?php

namespace App\Services;

use App\Models\Rating;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class RatingService
{
    /**
     * Registra (ou atualiza) a nota do usuário. Cada usuário tem no máximo
     * uma avaliação por receita (unique user_id + recipe_id): avaliar de novo
     * substitui a nota anterior em vez de duplicar.
     */
    public function rate(User $user, Recipe $recipe, int $value): Rating
    {
        if ($value < 1 || $value > 5) {
            throw new InvalidArgumentException('A nota deve estar entre 1 e 5.');
        }

        return DB::transaction(function () use ($user, $recipe, $value) {
            $rating = Rating::updateOrCreate(
                ['user_id' => $user->id, 'recipe_id' => $recipe->id],
                ['rating' => $value],
            );

            $this->refreshAggregates($recipe);

            return $rating;
        });
    }

    public function refreshAggregates(Recipe $recipe): void
    {
        $stats = Rating::where('recipe_id', $recipe->id)
            ->selectRaw('COUNT(*) as total, COALESCE(AVG(rating), 0) as average')
            ->first();

        Recipe::whereKey($recipe->id)->update([
            'ratings_count' => (int) $stats->total,
            'rating_avg' => round((float) $stats->average, 2),
        ]);

        $recipe->ratings_count = (int) $stats->total;
        $recipe->rating_avg = round((float) $stats->average, 2);
    }
}
