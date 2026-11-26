<?php

namespace Database\Factories;

use App\Models\Ingredient;
use App\Models\Recipe;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Ingredient> */
class IngredientFactory extends Factory
{
    protected $model = Ingredient::class;

    public function definition(): array
    {
        return [
            'recipe_id' => Recipe::factory(),
            'group' => null,
            'name' => $this->faker->randomElement(['farinha de trigo', 'açúcar', 'ovos', 'leite', 'manteiga', 'sal', 'azeite', 'alho', 'cebola', 'tomate']),
            'quantity' => (string) $this->faker->numberBetween(1, 500),
            'unit' => $this->faker->randomElement(['g', 'ml', 'xícara', 'colher (sopa)', null]),
            'position' => 1,
        ];
    }
}
