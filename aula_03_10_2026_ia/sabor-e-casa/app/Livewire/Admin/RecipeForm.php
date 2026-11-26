<?php

namespace App\Livewire\Admin;

use App\Enums\Difficulty;
use App\Enums\RecipeType;
use App\Models\Category;
use App\Models\Recipe;
use App\Services\RecipeService;
use App\Support\ImageRules;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

/**
 * Formulário de criação/edição de receitas com ingredientes e etapas
 * dinâmicos (adicionar, remover, reordenar) e upload com pré-visualização.
 */
class RecipeForm extends Component
{
    use WithFileUploads;

    #[Locked]
    public ?int $recipeId = null;

    public string $title = '';

    public string $slug = '';

    public string $description = '';

    public ?int $category_id = null;

    public int $prep_time = 15;

    public int $cook_time = 30;

    public int $servings = 4;

    public string $difficulty = 'facil';

    public string $type = 'salgado';

    public string $tips = '';

    public bool $featured = false;

    public bool $published = false;

    public string $meta_title = '';

    public string $meta_description = '';

    /** @var list<array{group: string, name: string, quantity: string, unit: string}> */
    public array $ingredients = [];

    /** @var list<array{title: string, text: string}> */
    public array $steps = [];

    public string $tags = '';

    /** @var TemporaryUploadedFile|null */
    public $image = null;

    public bool $removeImage = false;

    #[Locked]
    public ?string $currentImageUrl = null;

    public function mount(?Recipe $recipe = null): void
    {
        if ($recipe?->exists) {
            Gate::authorize('update', $recipe);
            $recipe->load(['ingredients', 'tags']);

            $this->recipeId = $recipe->id;
            $this->fill($recipe->only([
                'title', 'slug', 'description', 'category_id', 'prep_time', 'cook_time',
                'servings', 'featured', 'published',
            ]));
            $this->difficulty = $recipe->difficulty->value;
            $this->type = $recipe->type->value;
            $this->tips = (string) $recipe->tips;
            $this->meta_title = (string) $recipe->meta_title;
            $this->meta_description = (string) $recipe->meta_description;
            $this->ingredients = $recipe->ingredients->map(fn ($item) => [
                'group' => (string) $item->group,
                'name' => $item->name,
                'quantity' => (string) $item->quantity,
                'unit' => (string) $item->unit,
            ])->all();
            $this->steps = collect($recipe->steps())->map(fn ($step) => [
                'title' => (string) $step['title'],
                'text' => $step['text'],
            ])->all();
            $this->tags = $recipe->tags->pluck('name')->implode(', ');
            $this->currentImageUrl = $recipe->hasImage() ? $recipe->imageUrl() : null;
        } else {
            Gate::authorize('create', Recipe::class);
        }

        if ($this->ingredients === []) {
            $this->addIngredient();
            $this->addIngredient();
        }

        if ($this->steps === []) {
            $this->addStep();
        }
    }

    /* ---------------- Ingredientes ---------------- */

    public function addIngredient(?string $group = null): void
    {
        $last = end($this->ingredients);

        $this->ingredients[] = [
            'group' => $group ?? ($last['group'] ?? ''),
            'name' => '',
            'quantity' => '',
            'unit' => '',
        ];
    }

    public function removeIngredient(int $index): void
    {
        unset($this->ingredients[$index]);
        $this->ingredients = array_values($this->ingredients);
    }

    public function moveIngredient(int $index, int $direction): void
    {
        $this->ingredients = $this->swap($this->ingredients, $index, $direction);
    }

    /* ---------------- Etapas ---------------- */

    public function addStep(): void
    {
        $this->steps[] = ['title' => '', 'text' => ''];
    }

    public function removeStep(int $index): void
    {
        unset($this->steps[$index]);
        $this->steps = array_values($this->steps);
    }

    public function moveStep(int $index, int $direction): void
    {
        $this->steps = $this->swap($this->steps, $index, $direction);
    }

    public function updatedImage(): void
    {
        $this->validateOnly('image');
        $this->removeImage = false;
    }

    public function clearImage(): void
    {
        $this->image = null;
        $this->removeImage = true;
    }

    protected function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:3', 'max:160'],
            'slug' => ['nullable', 'string', 'max:180', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('recipes', 'slug')->ignore($this->recipeId)],
            'description' => ['required', 'string', 'min:20', 'max:600'],
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
            'prep_time' => ['required', 'integer', 'min:0', 'max:1440'],
            'cook_time' => ['required', 'integer', 'min:0', 'max:1440'],
            'servings' => ['required', 'integer', 'min:1', 'max:99'],
            'difficulty' => ['required', Rule::enum(Difficulty::class)],
            'type' => ['required', Rule::enum(RecipeType::class)],
            'tips' => ['nullable', 'string', 'max:3000'],
            'featured' => ['boolean'],
            'published' => ['boolean'],
            'meta_title' => ['nullable', 'string', 'max:70'],
            'meta_description' => ['nullable', 'string', 'max:170'],
            'ingredients' => ['required', 'array', 'min:1', 'max:80'],
            'ingredients.*.group' => ['nullable', 'string', 'max:80'],
            'ingredients.*.name' => ['required', 'string', 'max:160'],
            'ingredients.*.quantity' => ['nullable', 'string', 'max:30'],
            'ingredients.*.unit' => ['nullable', 'string', 'max:30'],
            'steps' => ['required', 'array', 'min:1', 'max:40'],
            'steps.*.title' => ['nullable', 'string', 'max:120'],
            'steps.*.text' => ['required', 'string', 'min:5', 'max:3000'],
            'tags' => ['nullable', 'string', 'max:500'],
            'image' => ImageRules::recipe(),
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'title' => 'título',
            'description' => 'descrição',
            'category_id' => 'categoria',
            'prep_time' => 'tempo de preparo',
            'cook_time' => 'tempo de cozimento',
            'servings' => 'rendimento',
            'difficulty' => 'dificuldade',
            'type' => 'tipo',
            'tips' => 'dicas',
            'ingredients' => 'ingredientes',
            'ingredients.*.name' => 'nome do ingrediente',
            'ingredients.*.quantity' => 'quantidade',
            'ingredients.*.unit' => 'unidade',
            'ingredients.*.group' => 'grupo',
            'steps' => 'modo de preparo',
            'steps.*.text' => 'descrição da etapa',
            'steps.*.title' => 'título da etapa',
            'image' => 'imagem',
        ];
    }

    public function save(RecipeService $service): void
    {
        $recipe = $this->recipeId ? Recipe::withTrashed()->findOrFail($this->recipeId) : null;
        Gate::authorize($recipe ? 'update' : 'create', $recipe ?? Recipe::class);

        $this->sanitize();
        $data = $this->validate();

        $data['tags'] = array_filter(array_map('trim', explode(',', $this->tags)));

        $recipe = $service->save(
            data: $data,
            recipe: $recipe,
            image: $this->image instanceof TemporaryUploadedFile ? $this->image : null,
            removeImage: $this->removeImage,
            author: auth()->user(),
        );

        session()->flash('toast', $this->recipeId ? 'Receita atualizada.' : 'Receita criada com sucesso.');

        $this->redirectRoute('admin.recipes.edit', $recipe, navigate: false);
    }

    public function render(): View
    {
        return view('livewire.admin.recipe-form', [
            'categories' => Category::orderBy('position')->orderBy('name')->get(['id', 'name']),
            'difficulties' => Difficulty::options(),
            'types' => RecipeType::options(),
            'groups' => collect($this->ingredients)->pluck('group')->filter()->unique()->values(),
        ]);
    }

    /** Remove HTML de todos os campos de texto (o conteúdo é exibido como texto puro). */
    private function sanitize(): void
    {
        $clean = fn ($value) => is_string($value) ? trim(strip_tags($value)) : $value;

        foreach (['title', 'description', 'tips', 'meta_title', 'meta_description', 'tags'] as $field) {
            $this->{$field} = $clean($this->{$field});
        }

        $this->slug = trim(mb_strtolower($this->slug));
        $this->ingredients = array_values(array_map(fn ($item) => array_map($clean, $item), $this->ingredients));
        $this->steps = array_values(array_map(fn ($step) => array_map($clean, $step), $this->steps));
    }

    /** @param  list<array<string, string>>  $items */
    private function swap(array $items, int $index, int $direction): array
    {
        $target = $index + ($direction < 0 ? -1 : 1);

        if (! isset($items[$index], $items[$target])) {
            return $items;
        }

        [$items[$index], $items[$target]] = [$items[$target], $items[$index]];

        return array_values($items);
    }
}
