<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Recipe;
use App\Models\Tag;
use App\Models\User;
use App\Services\ImageService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RecipeSeeder extends Seeder
{
    public function run(ImageService $images): void
    {
        $recipes = require database_path('seeders/data/recipes.php');
        $categories = Category::pluck('id', 'slug');
        $author = User::where('role', 'admin')->value('id');

        foreach ($recipes as $index => $data) {
            DB::transaction(function () use ($data, $index, $categories, $author, $images) {
                $slug = Str::slug($data['title']);
                $recipe = Recipe::withTrashed()->firstOrNew(['slug' => $slug]);

                $recipe->fill([
                    'title' => $data['title'],
                    'slug' => $slug,
                    'description' => $data['description'],
                    'category_id' => $categories[$data['category']],
                    'prep_time' => $data['prep'],
                    'cook_time' => $data['cook'],
                    'servings' => $data['servings'],
                    'difficulty' => $data['difficulty'],
                    'type' => $data['type'],
                    'tips' => $data['tips'],
                    'featured' => $data['featured'],
                    'published' => true,
                    'instructions' => collect($data['steps'])
                        ->map(fn ($step) => ['title' => $step[0], 'text' => $step[1]])
                        ->all(),
                ]);

                $recipe->user_id ??= $author;
                // Datas escalonadas para a listagem "mais recentes" ficar natural.
                $recipe->published_at ??= now()->subDays(($index + 1) * 3)->setTime(9, 0);

                if (! $recipe->image && $data['image']) {
                    $recipe->image = $images->storeFromPath(database_path('seeders/images/'.$data['image']), 'recipes');
                }

                $recipe->save();

                $recipe->ingredients()->delete();
                $position = 0;

                foreach ($data['ingredients'] as $group => $items) {
                    foreach ($items as $line) {
                        [$quantity, $unit, $name] = array_pad(explode('|', $line, 3), 3, null);

                        $recipe->ingredients()->create([
                            'group' => $group !== '' ? $group : null,
                            'quantity' => $quantity !== '' ? $quantity : null,
                            'unit' => $unit !== '' ? $unit : null,
                            'name' => $name,
                            'position' => ++$position,
                        ]);
                    }
                }

                $recipe->tags()->sync(Tag::idsFromNames($data['tags']));
            });
        }

        $this->command?->info(count($recipes).' receitas prontas.');
    }
}
