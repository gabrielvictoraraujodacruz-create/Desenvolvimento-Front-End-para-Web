<?php

namespace Database\Seeders;

use App\Models\Recipe;
use App\Models\User;
use App\Services\RecipeCounters;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Usuários leitores de demonstração com favoritos e avaliações, para que
 * "populares", médias e contadores tenham dados realistas.
 */
class DemoActivitySeeder extends Seeder
{
    public function run(RecipeCounters $counters): void
    {
        $readers = User::where('role', 'user')->count() >= 12
            ? User::where('role', 'user')->limit(12)->get()
            : User::factory()->count(12)->create();

        $recipes = Recipe::published()->pluck('id');
        $now = now();
        $favorites = [];
        $ratings = [];

        foreach ($readers as $reader) {
            foreach ($recipes->random(min(8, $recipes->count())) as $recipeId) {
                $favorites[] = ['user_id' => $reader->id, 'recipe_id' => $recipeId, 'created_at' => $now, 'updated_at' => $now];
            }

            foreach ($recipes->random(min(10, $recipes->count())) as $recipeId) {
                $ratings[] = ['user_id' => $reader->id, 'recipe_id' => $recipeId, 'rating' => fake()->randomElement([3, 4, 4, 5, 5, 5]), 'created_at' => $now, 'updated_at' => $now];
            }
        }

        // insertOrIgnore respeita as uniques (user_id, recipe_id).
        DB::table('favorites')->insertOrIgnore($favorites);
        DB::table('ratings')->insertOrIgnore($ratings);

        $counters->refresh($recipes);

        $this->command?->info('Atividade de demonstração criada ('.$readers->count().' leitores).');
    }
}
