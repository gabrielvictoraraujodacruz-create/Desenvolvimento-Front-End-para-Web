<?php

namespace App\Services;

use App\Models\Recipe;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

/**
 * Persistência de receitas vinda do painel: dados principais, ingredientes
 * ordenados, etapas, tags e imagem — tudo numa única transação.
 */
class RecipeService
{
    public function __construct(private readonly ImageService $images) {}

    /**
     * @param  array{
     *     title: string, description: string, category_id: int, prep_time: int, cook_time: int,
     *     servings: int, difficulty: string, type: string, tips?: ?string, featured?: bool, published?: bool,
     *     slug?: ?string, meta_title?: ?string, meta_description?: ?string,
     *     ingredients: list<array{group?: ?string, name: string, quantity?: ?string, unit?: ?string}>,
     *     steps: list<array{title?: ?string, text: string}>,
     *     tags?: list<string>
     * }  $data
     */
    public function save(array $data, ?Recipe $recipe = null, ?UploadedFile $image = null, bool $removeImage = false, ?User $author = null): Recipe
    {
        $recipe ??= new Recipe;
        $oldImage = $recipe->image;
        $newImage = $image ? $this->images->store($image, 'recipes') : null;

        try {
            DB::transaction(function () use ($recipe, $data, $newImage, $removeImage, $author) {
                $recipe->fill([
                    'title' => $data['title'],
                    'slug' => filled($data['slug'] ?? null) ? $data['slug'] : $recipe->slug,
                    'description' => $data['description'],
                    'category_id' => $data['category_id'],
                    'prep_time' => $data['prep_time'],
                    'cook_time' => $data['cook_time'],
                    'servings' => $data['servings'],
                    'difficulty' => $data['difficulty'],
                    'type' => $data['type'],
                    'tips' => $data['tips'] ?? null,
                    'featured' => (bool) ($data['featured'] ?? false),
                    'published' => (bool) ($data['published'] ?? false),
                    'meta_title' => $data['meta_title'] ?? null,
                    'meta_description' => $data['meta_description'] ?? null,
                    'instructions' => collect($data['steps'])
                        ->map(fn ($step) => [
                            'title' => filled($step['title'] ?? null) ? trim($step['title']) : null,
                            'text' => trim($step['text']),
                        ])
                        ->filter(fn ($step) => $step['text'] !== '')
                        ->values()
                        ->all(),
                ]);

                if ($newImage) {
                    $recipe->image = $newImage;
                } elseif ($removeImage) {
                    $recipe->image = null;
                }

                if (! $recipe->exists && $author) {
                    $recipe->user_id = $author->id;
                }

                $recipe->save();

                $recipe->ingredients()->delete();
                $recipe->ingredients()->createMany(
                    collect($data['ingredients'])
                        ->filter(fn ($item) => filled($item['name'] ?? null))
                        ->values()
                        ->map(fn ($item, $index) => [
                            'group' => filled($item['group'] ?? null) ? trim($item['group']) : null,
                            'name' => trim($item['name']),
                            'quantity' => filled($item['quantity'] ?? null) ? trim($item['quantity']) : null,
                            'unit' => filled($item['unit'] ?? null) ? trim($item['unit']) : null,
                            'position' => $index + 1,
                        ])
                        ->all()
                );

                $recipe->tags()->sync(Tag::idsFromNames($data['tags'] ?? []));
            });
        } catch (\Throwable $exception) {
            // Falhou ao gravar: não deixa arquivo órfão no storage.
            $this->images->delete($newImage);

            throw $exception;
        }

        if (($newImage || $removeImage) && $oldImage && $oldImage !== $recipe->image) {
            $this->images->delete($oldImage);
        }

        return $recipe->refresh();
    }

    public function delete(Recipe $recipe): void
    {
        // Soft delete: a imagem é mantida para permitir restauração.
        $recipe->delete();
    }
}
