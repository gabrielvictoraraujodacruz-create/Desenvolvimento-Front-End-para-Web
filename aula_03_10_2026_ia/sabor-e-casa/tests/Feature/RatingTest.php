<?php

namespace Tests\Feature;

use App\Livewire\RecipeRating;
use App\Models\Rating;
use App\Models\Recipe;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class RatingTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_rate_and_average_is_updated(): void
    {
        $recipe = Recipe::factory()->create();

        Livewire::actingAs($this->user())->test(RecipeRating::class, ['recipe' => $recipe])
            ->call('rate', 5)
            ->assertSet('userRating', 5)
            ->assertSet('count', 1)
            ->assertSet('average', 5.0);

        Livewire::actingAs($this->user())->test(RecipeRating::class, ['recipe' => $recipe->fresh()])
            ->call('rate', 2)
            ->assertSet('count', 2)
            ->assertSet('average', 3.5);

        $this->assertSame(3.5, $recipe->fresh()->rating_avg);
        $this->assertSame(2, $recipe->fresh()->ratings_count);
    }

    public function test_rating_again_updates_instead_of_duplicating(): void
    {
        $user = $this->user();
        $recipe = Recipe::factory()->create();

        $component = Livewire::actingAs($user)->test(RecipeRating::class, ['recipe' => $recipe]);
        $component->call('rate', 3);
        $component->call('rate', 4);

        $this->assertSame(1, Rating::where('recipe_id', $recipe->id)->count());
        $this->assertSame(4, Rating::first()->rating);
        $this->assertSame(1, $recipe->fresh()->ratings_count);
    }

    public function test_invalid_rating_values_are_rejected(): void
    {
        $recipe = Recipe::factory()->create();

        Livewire::actingAs($this->user())->test(RecipeRating::class, ['recipe' => $recipe])
            ->call('rate', 6)
            ->assertHasErrors('rating')
            ->call('rate', 0)
            ->assertHasErrors('rating');

        $this->assertDatabaseCount('ratings', 0);
    }

    public function test_database_enforces_unique_and_range(): void
    {
        $user = $this->user();
        $recipe = Recipe::factory()->create();
        DB::table('ratings')->insert(['user_id' => $user->id, 'recipe_id' => $recipe->id, 'rating' => 4]);

        try {
            DB::table('ratings')->insert(['user_id' => $user->id, 'recipe_id' => $recipe->id, 'rating' => 5]);
            $this->fail('Avaliação duplicada não deveria ser aceita.');
        } catch (QueryException) {
            $this->assertTrue(true);
        }

        $this->expectException(QueryException::class);
        DB::table('ratings')->insert(['user_id' => $this->user()->id, 'recipe_id' => $recipe->id, 'rating' => 9]);
    }

    public function test_guest_cannot_rate(): void
    {
        $recipe = Recipe::factory()->create();

        Livewire::test(RecipeRating::class, ['recipe' => $recipe])
            ->call('rate', 5)
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('ratings', 0);
    }

    public function test_deleting_user_refreshes_recipe_counters(): void
    {
        $user = $this->user();
        $recipe = Recipe::factory()->create();

        Livewire::actingAs($user)->test(RecipeRating::class, ['recipe' => $recipe])->call('rate', 5);
        $this->assertSame(1, $recipe->fresh()->ratings_count);

        $user->delete();

        $this->assertSame(0, $recipe->fresh()->ratings_count);
        $this->assertSame(0.0, $recipe->fresh()->rating_avg);
    }
}
