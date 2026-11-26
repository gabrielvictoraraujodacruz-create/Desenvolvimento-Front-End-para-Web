<?php

namespace Tests\Feature;

use App\Livewire\Admin\CategoryManager;
use App\Livewire\Admin\RecipeForm;
use App\Livewire\Admin\RecipeTable;
use App\Livewire\Admin\UserTable;
use App\Models\Recipe;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public static function adminUrls(): array
    {
        return [
            ['/admin'],
            ['/admin/receitas'],
            ['/admin/receitas/criar'],
            ['/admin/categorias'],
            ['/admin/usuarios'],
            ['/admin/configuracoes'],
        ];
    }

    #[DataProvider('adminUrls')]
    public function test_guests_are_redirected_to_login(string $url): void
    {
        $this->get($url)->assertRedirect(route('login'));
    }

    #[DataProvider('adminUrls')]
    public function test_common_users_are_forbidden(string $url): void
    {
        $this->actingAs($this->user())->get($url)->assertForbidden();
    }

    #[DataProvider('adminUrls')]
    public function test_admins_can_access(string $url): void
    {
        $this->actingAs($this->admin())->get($url)->assertOk();
    }

    public function test_edit_page_is_protected(): void
    {
        $recipe = Recipe::factory()->create();

        $this->actingAs($this->user())->get("/admin/receitas/{$recipe->id}/editar")->assertForbidden();
        $this->actingAs($this->admin())->get("/admin/receitas/{$recipe->id}/editar")->assertOk();
    }

    public function test_settings_update_is_forbidden_for_common_users(): void
    {
        $this->actingAs($this->user())->put('/admin/configuracoes', ['site_name' => 'Hack'])->assertForbidden();
        $this->assertDatabaseMissing('settings', ['key' => 'site_name', 'value' => 'Hack']);
    }

    public function test_admin_livewire_components_reject_common_users(): void
    {
        $this->actingAs($this->user());

        foreach ([RecipeTable::class, RecipeForm::class, CategoryManager::class, UserTable::class] as $component) {
            Livewire::test($component)->assertForbidden();
        }
    }

    public function test_common_user_cannot_toggle_recipe_through_livewire(): void
    {
        $recipe = Recipe::factory()->create(['published' => true]);

        // Mesmo que alguém chame a ação diretamente, a policy bloqueia.
        $this->actingAs($this->admin());
        $component = Livewire::test(RecipeTable::class);

        $this->actingAs($this->user());
        $component->call('togglePublished', $recipe->id)->assertForbidden();

        $this->assertTrue($recipe->fresh()->published);
    }
}
