<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Livewire\Admin\CategoryManager;
use App\Livewire\Admin\RecipeForm;
use App\Livewire\Admin\RecipeTable;
use App\Livewire\Admin\UserTable;
use App\Models\Category;
use App\Models\Recipe;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AdminRecipeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    private function fillValidRecipe($component, Category $category)
    {
        return $component
            ->set('title', 'Bolo de banana caramelizada')
            ->set('description', 'Um bolo úmido com bananas caramelizadas no fundo da forma.')
            ->set('category_id', $category->id)
            ->set('prep_time', 20)
            ->set('cook_time', 45)
            ->set('servings', 10)
            ->set('difficulty', 'medio')
            ->set('type', 'doce')
            ->set('ingredients', [
                ['group' => 'Massa', 'name' => 'bananas maduras', 'quantity' => '4', 'unit' => ''],
                ['group' => 'Massa', 'name' => 'farinha de trigo', 'quantity' => '2', 'unit' => 'xícaras'],
                ['group' => 'Calda', 'name' => 'açúcar', 'quantity' => '1', 'unit' => 'xícara'],
            ])
            ->set('steps', [
                ['title' => 'Calda', 'text' => 'Derreta o açúcar até ficar dourado e despeje na forma.'],
                ['title' => '', 'text' => 'Bata a massa e asse por 45 minutos.'],
            ])
            ->set('tags', 'banana, café da tarde, Banana')
            ->set('published', true);
    }

    public function test_admin_creates_recipe_with_ingredients_steps_tags_and_image(): void
    {
        $admin = $this->admin();
        $category = Category::factory()->create();

        $component = Livewire::actingAs($admin)->test(RecipeForm::class);
        $this->fillValidRecipe($component, $category)
            ->set('image', UploadedFile::fake()->image('bolo.jpg', 1200, 800))
            ->call('save')
            ->assertHasNoErrors();

        $recipe = Recipe::where('slug', 'bolo-de-banana-caramelizada')->firstOrFail();

        $component->assertRedirect(route('admin.recipes.edit', $recipe));
        $this->assertTrue($recipe->published);
        $this->assertNotNull($recipe->published_at);
        $this->assertSame(65, $recipe->total_time);
        $this->assertSame($admin->id, $recipe->user_id);
        $this->assertSame(['bananas maduras', 'farinha de trigo', 'açúcar'], $recipe->ingredients->pluck('name')->all());
        $this->assertSame([1, 2, 3], $recipe->ingredients->pluck('position')->all());
        $this->assertCount(2, $recipe->steps());
        $this->assertEqualsCanonicalizing(['banana', 'café da tarde'], $recipe->tags->pluck('name')->all());

        // Imagem convertida para WebP com miniatura.
        $this->assertStringEndsWith('.webp', $recipe->image);
        Storage::disk('public')->assertExists($recipe->image);
        Storage::disk('public')->assertExists(str_replace('.webp', '-sm.webp', $recipe->image));
    }

    public function test_recipe_form_validation(): void
    {
        Livewire::actingAs($this->admin())->test(RecipeForm::class)
            ->set('title', '')
            ->set('description', 'curta')
            ->set('category_id', null)
            ->set('servings', 0)
            ->set('difficulty', 'impossivel')
            ->set('ingredients', [['group' => '', 'name' => '', 'quantity' => '', 'unit' => '']])
            ->set('steps', [['title' => '', 'text' => '']])
            ->call('save')
            ->assertHasErrors(['title', 'description', 'category_id', 'servings', 'difficulty', 'ingredients.0.name', 'steps.0.text']);

        $this->assertDatabaseCount('recipes', 0);
    }

    public function test_upload_rejects_invalid_files(): void
    {
        $category = Category::factory()->create();

        $form = fn () => $this->fillValidRecipe(Livewire::actingAs($this->admin())->test(RecipeForm::class), $category);

        $form()->set('image', UploadedFile::fake()->create('virus.php', 10, 'application/x-php'))->assertHasErrors('image');
        $form()->set('image', UploadedFile::fake()->create('foto.pdf', 100, 'application/pdf'))->assertHasErrors('image');
        $form()->set('image', UploadedFile::fake()->image('pequena.jpg', 200, 200))->assertHasErrors('image');
        $form()->set('image', UploadedFile::fake()->image('enorme.jpg', 1200, 800)->size(6000))->assertHasErrors('image');
    }

    public function test_dynamic_ingredients_and_steps(): void
    {
        $component = Livewire::actingAs($this->admin())->test(RecipeForm::class);
        $initial = count($component->get('ingredients'));

        $component->call('addIngredient')->assertCount('ingredients', $initial + 1);
        $component->set('ingredients.0.name', 'primeiro')->set('ingredients.1.name', 'segundo');
        $component->call('moveIngredient', 0, 1);
        $this->assertSame('segundo', $component->get('ingredients.0.name'));
        $component->call('removeIngredient', 0)->assertCount('ingredients', $initial);

        $component->call('addStep')->assertCount('steps', 2)->call('removeStep', 1)->assertCount('steps', 1);
    }

    public function test_admin_edits_recipe_and_keeps_slug(): void
    {
        $recipe = Recipe::factory()->withIngredients(2)->create(['title' => 'Nome antigo']);
        $slug = $recipe->slug;

        Livewire::actingAs($this->admin())->test(RecipeForm::class, ['recipe' => $recipe])
            ->assertSet('title', 'Nome antigo')
            ->set('title', 'Nome novo')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('Nome novo', $recipe->fresh()->title);
        $this->assertSame($slug, $recipe->fresh()->slug);
    }

    public function test_publish_feature_delete_and_restore(): void
    {
        $recipe = Recipe::factory()->draft()->create();
        $table = Livewire::actingAs($this->admin())->test(RecipeTable::class);

        $table->call('togglePublished', $recipe->id);
        $this->assertTrue($recipe->fresh()->published);

        $table->call('toggleFeatured', $recipe->id);
        $this->assertTrue($recipe->fresh()->featured);

        $table->call('delete', $recipe->id);
        $this->assertSoftDeleted($recipe);

        $table->set('status', 'lixeira')->assertSee($recipe->title)->call('restore', $recipe->id);
        $this->assertNotSoftDeleted($recipe);
    }

    public function test_admin_table_filters(): void
    {
        Recipe::factory()->create(['title' => 'Publicada X']);
        Recipe::factory()->draft()->create(['title' => 'Rascunho Y']);

        Livewire::actingAs($this->admin())->test(RecipeTable::class)
            ->set('status', 'rascunhos')->assertSee('Rascunho Y')->assertDontSee('Publicada X')
            ->set('status', 'todas')->set('search', 'Publicada')->assertSee('Publicada X')->assertDontSee('Rascunho Y');
    }

    public function test_category_crud_and_delete_protection(): void
    {
        $admin = $this->admin();

        Livewire::actingAs($admin)->test(CategoryManager::class)
            ->call('create')
            ->set('name', 'Comida de festa')
            ->set('image', UploadedFile::fake()->image('festa.png', 800, 600))
            ->call('save')
            ->assertHasNoErrors();

        $category = Category::where('slug', 'comida-de-festa')->firstOrFail();
        $this->assertNotNull($category->image);

        Recipe::factory()->for($category)->create();

        Livewire::actingAs($admin)->test(CategoryManager::class)->call('delete', $category->id);
        $this->assertModelExists($category);

        $empty = Category::factory()->create();
        Livewire::actingAs($admin)->test(CategoryManager::class)->call('delete', $empty->id);
        $this->assertModelMissing($empty);
    }

    public function test_admin_manages_user_roles_but_not_self(): void
    {
        $admin = $this->admin();
        $user = $this->user();

        Livewire::actingAs($admin)->test(UserTable::class)->call('changeRole', $user->id, 'admin');
        $this->assertSame(Role::Admin, $user->fresh()->role);

        Livewire::actingAs($admin)->test(UserTable::class)->call('changeRole', $admin->id, 'user')->assertForbidden();
        Livewire::actingAs($admin)->test(UserTable::class)->call('delete', $admin->id)->assertForbidden();
        $this->assertSame(Role::Admin, $admin->fresh()->role);
    }

    public function test_settings_update_changes_brand(): void
    {
        $this->actingAs($this->admin())->put('/admin/configuracoes', [
            'site_name' => 'Cozinha da Lu',
            'tagline' => 'Receitas com afeto',
            'description' => 'Receitas caseiras testadas.',
            'contact_email' => 'oi@cozinhadalu.com',
            'hero_title' => 'Bem-vindo',
            'hero_subtitle' => 'Receitas para todos os dias.',
        ])->assertRedirect(route('admin.settings.edit'));

        $this->get('/')->assertSee('Cozinha da Lu')->assertSee('Bem-vindo');
    }

    public function test_dashboard_shows_stats(): void
    {
        Recipe::factory()->count(2)->create();
        Recipe::factory()->draft()->create();

        $this->actingAs($this->admin())->get('/admin')
            ->assertOk()
            ->assertViewHas('stats', fn ($stats) => $stats['recipes'] === 3 && $stats['published'] === 2 && $stats['drafts'] === 1)
            ->assertSee('Total de receitas')
            ->assertSee('Rascunhos')
            ->assertSee('Avaliação média');
    }
}
