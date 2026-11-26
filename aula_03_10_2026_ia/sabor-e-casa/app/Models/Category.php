<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use App\Support\CatalogCache;
use App\Support\Slug;
use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use HasFactory, HasImage;

    /** @var list<string> */
    protected $fillable = ['name', 'slug', 'description', 'image', 'position'];

    protected function casts(): array
    {
        return ['position' => 'integer'];
    }

    protected static function booted(): void
    {
        static::saving(function (Category $category) {
            if (blank($category->slug) || $category->isDirty('slug')) {
                $category->slug = Slug::unique(static::class, $category->slug ?: $category->name, $category->id, 90);
            }
        });

        static::saved(fn () => CatalogCache::flush());
        static::deleted(fn () => CatalogCache::flush());
    }

    public function recipes(): HasMany
    {
        return $this->hasMany(Recipe::class);
    }

    public function publishedRecipes(): HasMany
    {
        return $this->recipes()->published();
    }

    public function url(): string
    {
        return route('categories.show', $this->slug);
    }

    protected function imageAttribute(): string
    {
        return 'image';
    }

    protected function imageFallback(): string
    {
        return 'images/placeholder-category.svg';
    }
}
