<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use App\Services\ImageService;
use App\Support\ImageRules;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class CategoryManager extends Component
{
    use WithFileUploads;

    public bool $showForm = false;

    #[Locked]
    public ?int $editingId = null;

    public string $name = '';

    public string $slug = '';

    public string $description = '';

    public int $position = 0;

    /** @var TemporaryUploadedFile|null */
    public $image = null;

    public bool $removeImage = false;

    #[Locked]
    public ?string $currentImageUrl = null;

    public function mount(): void
    {
        Gate::authorize('viewAny', Category::class);
    }

    public function create(): void
    {
        Gate::authorize('create', Category::class);

        $this->resetForm();
        $this->position = (int) Category::max('position') + 1;
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $category = Category::findOrFail($id);
        Gate::authorize('update', $category);

        $this->resetForm();
        $this->editingId = $category->id;
        $this->name = $category->name;
        $this->slug = $category->slug;
        $this->description = (string) $category->description;
        $this->position = $category->position;
        $this->currentImageUrl = $category->hasImage() ? $category->imageUrl('sm') : null;
        $this->showForm = true;
    }

    public function save(ImageService $images): void
    {
        $category = $this->editingId ? Category::findOrFail($this->editingId) : new Category;
        Gate::authorize($category->exists ? 'update' : 'create', $category->exists ? $category : Category::class);

        $this->name = trim(strip_tags($this->name));
        $this->description = trim(strip_tags($this->description));
        $this->slug = trim(mb_strtolower($this->slug));

        $data = $this->validate([
            'name' => ['required', 'string', 'min:2', 'max:80'],
            'slug' => ['nullable', 'string', 'max:100', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('categories', 'slug')->ignore($this->editingId)],
            'description' => ['nullable', 'string', 'max:1000'],
            'position' => ['required', 'integer', 'min:0', 'max:999'],
            'image' => ImageRules::category(),
        ], [], ['name' => 'nome', 'description' => 'descrição', 'position' => 'ordem', 'image' => 'imagem']);

        $oldImage = $category->image;

        $category->fill([
            'name' => $data['name'],
            'slug' => $data['slug'] ?: ($category->exists ? $category->slug : null),
            'description' => $data['description'] ?: null,
            'position' => $data['position'],
        ]);

        if ($this->image instanceof TemporaryUploadedFile) {
            $category->image = $images->store($this->image, 'categories');
        } elseif ($this->removeImage) {
            $category->image = null;
        }

        $category->save();

        if ($oldImage && $oldImage !== $category->image) {
            $images->delete($oldImage);
        }

        $this->dispatch('toast', message: $this->editingId ? 'Categoria atualizada.' : 'Categoria criada.');
        $this->showForm = false;
        $this->resetForm();
    }

    public function delete(int $id, ImageService $images): void
    {
        $category = Category::withCount('recipes')->findOrFail($id);
        Gate::authorize('delete', $category);

        // Também há restrictOnDelete na FK: o banco recusaria de qualquer forma.
        if ($category->recipes_count > 0) {
            $this->dispatch('toast', message: 'Mova ou exclua as receitas desta categoria antes de removê-la.', type: 'error');

            return;
        }

        $image = $category->image;
        $category->delete();
        $images->delete($image);

        $this->dispatch('toast', message: 'Categoria excluída.');
    }

    public function cancel(): void
    {
        $this->showForm = false;
        $this->resetForm();
    }

    public function clearImage(): void
    {
        $this->image = null;
        $this->removeImage = true;
        $this->currentImageUrl = null;
    }

    public function render(): View
    {
        return view('livewire.admin.category-manager', [
            'categories' => Category::withCount([
                'recipes',
                'recipes as published_count' => fn ($q) => $q->published(),
            ])->orderBy('position')->orderBy('name')->get(),
        ]);
    }

    private function resetForm(): void
    {
        $this->reset(['editingId', 'name', 'slug', 'description', 'position', 'image', 'removeImage', 'currentImageUrl']);
        $this->resetValidation();
    }
}
