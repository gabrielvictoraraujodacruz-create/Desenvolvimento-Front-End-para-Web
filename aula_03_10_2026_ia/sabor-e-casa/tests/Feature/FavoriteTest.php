<?php

namespace Tests\Feature;

use App\Livewire\FavoriteButton;
use App\Models\Recipe;
use App\Services\FavoriteService;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Livewire;
use Tests\TestCase;

class FavoriteTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_favorite_and_unfavorite_without_reload(): void
    {
        $user = $this->user();
        $recipe = Recipe::factory()->create();

        $component = Livewire::actingAs($user)->test(FavoriteButton::class, ['recipeId' => $recipe->id, 'recipeTitle' => $recipe->title]);

        $component->call('toggle')->assertReturned(true)->assertDispatched('toast');
        $this->assertDatabaseHas('favorites', ['user_id' => $user->id, 'recipe_id' => $recipe->id]);
        $this->assertSame(1, $recipe->fresh()->favorites_count);

        $component->call('toggle')->assertReturned(false);
        $this->assertDatabaseMissing('favorites', ['user_id' => $user->id, 'recipe_id' => $recipe->id]);
        $this->assertSame(0, $recipe->fresh()->favorites_count);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $recipe = Recipe::factory()->create();

        Livewire::test(FavoriteButton::class, ['recipeId' => $recipe->id])
            ->call('toggle')
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('favorites', 0);
    }

    public function test_database_prevents_duplicate_favorites(): void
    {
        $user = $this->user();
        $recipe = Recipe::factory()->create();
        DB::table('favorites')->insert(['user_id' => $user->id, 'recipe_id' => $recipe->id]);

        $this->expectException(QueryException::class);
        DB::table('favorites')->insert(['user_id' => $user->id, 'recipe_id' => $recipe->id]);
    }

    public function test_cannot_favorite_draft(): void
    {
        $draft = Recipe::factory()->draft()->create();

        Livewire::actingAs($this->user())
            ->test(FavoriteButton::class, ['recipeId' => $draft->id])
            ->call('toggle')
            ->assertNotFound();
    }

    public function test_recipe_id_cannot_be_tampered(): void
    {
        $recipe = Recipe::factory()->create();

        $this->expectException(CannotUpdateLockedPropertyException::class);

        Livewire::actingAs($this->user())
            ->test(FavoriteButton::class, ['recipeId' => $recipe->id])
            ->set('recipeId', 999);
    }

    public function test_favorites_page_lists_only_my_recipes(): void
    {
        $user = $this->user();
        $mine = Recipe::factory()->create(['title' => 'Minha favorita']);
        $other = Recipe::factory()->create(['title' => 'De outra pessoa']);
        app(FavoriteService::class)->toggle($user, $mine);
        app(FavoriteService::class)->toggle($this->user(), $other);

        $this->get('/favoritos')->assertRedirect(route('login'));

        $this->actingAs($user)->get('/favoritos')
            ->assertOk()
            ->assertSee('Minha favorita')
            ->assertDontSee('De outra pessoa');
    }

    public function test_empty_favorites_state(): void
    {
        $this->actingAs($this->user())->get('/favoritos')->assertOk()->assertSee('Nenhuma receita salva ainda');
    }
}
