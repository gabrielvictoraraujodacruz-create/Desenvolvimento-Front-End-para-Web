<?php

namespace Database\Factories;

use App\Enums\Difficulty;
use App\Enums\RecipeType;
use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Recipe;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Recipe> */
class RecipeFactory extends Factory
{
    protected $model = Recipe::class;

    public function definition(): array
    {
        $dishes = ['Torta', 'Bolo', 'Creme', 'Salada', 'Risoto', 'Sopa', 'Pão', 'Mousse', 'Assado', 'Refogado'];
        $flavors = ['de limão', 'de laranja', 'de ervas', 'de cogumelos', 'de abóbora', 'de chocolate', 'de milho', 'de banana', 'de tomate', 'de queijo'];

        return [
            'category_id' => Category::factory(),
            'title' => $this->faker->randomElement($dishes).' '.$this->faker->randomElement($flavors).' '.$this->faker->unique()->numberBetween(1, 99999),
            'description' => $this->faker->sentence(18),
            'prep_time' => $this->faker->numberBetween(5, 60),
            'cook_time' => $this->faker->numberBetween(0, 90),
            'servings' => $this->faker->numberBetween(1, 12),
            'difficulty' => $this->faker->randomElement(Difficulty::cases()),
            'type' => $this->faker->randomElement(RecipeType::cases()),
            'instructions' => [
                ['title' => 'Prepare', 'text' => $this->faker->paragraph()],
                ['title' => null, 'text' => $this->faker->paragraph()],
            ],
            'tips' => $this->faker->sentence(),
            'featured' => false,
            'published' => true,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => ['published' => false]);
    }

    public function featured(): static
    {
        return $this->state(fn () => ['featured' => true]);
    }

    public function withIngredients(int $count = 4): static
    {
        return $this->has(Ingredient::factory()->count($count)->sequence(fn ($sequence) => ['position' => $sequence->index + 1]));
    }
}
