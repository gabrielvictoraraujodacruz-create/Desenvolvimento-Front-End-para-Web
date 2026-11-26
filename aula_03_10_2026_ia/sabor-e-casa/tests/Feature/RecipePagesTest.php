<?php

namespace Tests\Feature;

use App\Livewire\RecipeBrowser;
use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class RecipePagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render(): void
    {
        $recipe = Recipe::factory()->featured()->withIngredients()->create(['title' => 'Bolo de laranja da vovó']);

        $this->get('/')->assertOk()->assertSee('Bolo de laranja da vovó');
        $this->get('/receitas')->assertOk()->assertSee('Bolo de laranja da vovó');
        $this->get('/categorias')->assertOk()->assertSee($recipe->category->name);
        $this->get('/categorias/'.$recipe->category->slug)->assertOk()->assertSee('Bolo de laranja da vovó');
        $this->get('/buscar?q=laranja')->assertOk()->assertSee('Bolo de laranja da vovó');
        $this->get('/sobre')->assertOk();
        $this->get('/contato')->assertOk();
    }

    public function test_recipe_page_shows_details_and_seo(): void
    {
        $recipe = Recipe::factory()->create([
            'title' => 'Torta de limão',
            'prep_time' => 20,
            'cook_time' => 40,
            'servings' => 8,
        ]);
        $recipe->ingredients()->create(['name' => 'limões', 'quantity' => '4', 'unit' => null, 'position' => 1]);

        $this->get('/receitas/torta-de-limao')
            ->assertOk()
            ->assertSee('<title>Torta de limão | ', false)
            ->assertSee('<link rel="canonical" href="'.route('recipes.show', 'torta-de-limao').'">', false)
            ->assertSee('property="og:title"', false)
            ->assertSee('name="twitter:card"', false)
            ->assertSee('"@type":"Recipe"', false)
            ->assertSee('"totalTime":"PT1H"', false)
            ->assertSee('"@type":"BreadcrumbList"', false)
            ->assertSee('limões')
            ->assertSee('1h');
    }

    public function test_slug_is_generated_and_unique(): void
    {
        $first = Recipe::factory()->create(['title' => 'Pão de Queijo Mineiro']);
        $second = Recipe::factory()->create(['title' => 'Pão de Queijo Mineiro']);

        $this->assertSame('pao-de-queijo-mineiro', $first->slug);
        $this->assertSame('pao-de-queijo-mineiro-2', $second->slug);
        $this->assertSame(35, Recipe::factory()->create(['prep_time' => 15, 'cook_time' => 20])->total_time);
    }

    public function test_draft_is_hidden_from_public_but_visible_to_admin(): void
    {
        $draft = Recipe::factory()->draft()->create(['title' => 'Receita secreta']);

        $this->get('/receitas/'.$draft->slug)->assertNotFound();
        $this->get('/receitas')->assertDontSee('Receita secreta');
        $this->actingAs($this->user())->get('/receitas/'.$draft->slug)->assertNotFound();

        $this->actingAs($this->admin())->get('/receitas/'.$draft->slug)
            ->assertOk()
            ->assertSee('Pré-visualização')
            ->assertSee('noindex', false);
    }

    public function test_deleted_recipe_returns_404(): void
    {
        $recipe = Recipe::factory()->create();
        $recipe->delete();

        $this->get('/receitas/'.$recipe->slug)->assertNotFound();
    }

    public function test_search_matches_title_ingredient_category_and_tag(): void
    {
        $category = Category::factory()->create(['name' => 'Sopas quentes']);
        $byTitle = Recipe::factory()->create(['title' => 'Creme de abóbora']);
        $byIngredient = Recipe::factory()->create(['title' => 'Prato misterioso']);
        Ingredient::factory()->for($byIngredient)->create(['name' => 'gengibre fresco']);
        $byCategory = Recipe::factory()->for($category)->create(['title' => 'Caldo verde']);
        $byTag = Recipe::factory()->create(['title' => 'Arroz especial']);
        $byTag->tags()->attach(Tag::create(['name' => 'Natal']));
        Recipe::factory()->create(['title' => 'Não deve aparecer']);

        Livewire::test(RecipeBrowser::class)->set('q', 'abóbora')->assertSee('Creme de abóbora')->assertDontSee('Não deve aparecer');
        Livewire::test(RecipeBrowser::class)->set('q', 'gengibre')->assertSee('Prato misterioso')->assertDontSee('Creme de abóbora');
        Livewire::test(RecipeBrowser::class)->set('q', 'sopas')->assertSee('Caldo verde');
        Livewire::test(RecipeBrowser::class)->set('q', 'natal')->assertSee('Arroz especial');
    }

    public function test_search_treats_like_wildcards_literally(): void
    {
        Recipe::factory()->create(['title' => 'Bolo simples']);

        Livewire::test(RecipeBrowser::class)->set('q', '%')->assertSee('Nenhuma receita encontrada');
    }

    public function test_filters_by_difficulty_type_time_and_category(): void
    {
        $quick = Recipe::factory()->create(['title' => 'Salada rápida', 'difficulty' => 'facil', 'type' => 'salgado', 'prep_time' => 10, 'cook_time' => 0]);
        $slow = Recipe::factory()->create(['title' => 'Assado lento', 'difficulty' => 'dificil', 'type' => 'salgado', 'prep_time' => 30, 'cook_time' => 120]);
        $sweet = Recipe::factory()->create(['title' => 'Mousse doce', 'difficulty' => 'medio', 'type' => 'doce', 'prep_time' => 20, 'cook_time' => 0]);

        Livewire::test(RecipeBrowser::class)->set('dificuldade', 'dificil')->assertSee('Assado lento')->assertDontSee('Salada rápida');
        Livewire::test(RecipeBrowser::class)->set('tipo', 'doce')->assertSee('Mousse doce')->assertDontSee('Assado lento');
        Livewire::test(RecipeBrowser::class)->set('tempo', 'ate-30')->assertSee('Salada rápida')->assertSee('Mousse doce')->assertDontSee('Assado lento');
        Livewire::test(RecipeBrowser::class)->set('tempo', 'mais-60')->assertSee('Assado lento')->assertDontSee('Salada rápida');
        Livewire::test(RecipeBrowser::class)->set('categoria', $sweet->category->slug)->assertSee('Mousse doce')->assertDontSee('Salada rápida');
        Livewire::test(RecipeBrowser::class, ['lockedCategory' => $quick->category->slug])->assertSee('Salada rápida')->assertDontSee('Mousse doce');
    }

    public function test_listing_is_paginated(): void
    {
        Recipe::factory()->count(15)->create();

        Livewire::test(RecipeBrowser::class)
            ->assertViewHas('recipes', fn ($recipes) => $recipes->count() === 12 && $recipes->total() === 15)
            ->call('nextPage')
            ->assertViewHas('recipes', fn ($recipes) => $recipes->count() === 3);
    }

    public function test_sitemap_and_robots(): void
    {
        $recipe = Recipe::factory()->create();
        $draft = Recipe::factory()->draft()->create();

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee(route('recipes.show', $recipe->slug), false)
            ->assertDontSee(route('recipes.show', $draft->slug), false)
            ->assertSee(route('categories.show', $recipe->category->slug), false);

        $this->get('/robots.txt')->assertOk()->assertSee('User-agent: *');
    }

    public function test_unknown_pages_return_friendly_404(): void
    {
        $this->get('/receitas/nao-existe')->assertNotFound()->assertSee('Página não encontrada');
    }

    public function test_security_headers_are_present(): void
    {
        $this->get('/')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    }
}
