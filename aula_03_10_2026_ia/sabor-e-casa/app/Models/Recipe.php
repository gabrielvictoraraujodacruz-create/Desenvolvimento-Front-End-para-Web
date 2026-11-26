<?php

namespace App\Models;

use App\Enums\Difficulty;
use App\Enums\RecipeType;
use App\Models\Concerns\HasImage;
use App\Support\CatalogCache;
use App\Support\Slug;
use Database\Factories\RecipeFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Recipe extends Model
{
    /** @use HasFactory<RecipeFactory> */
    use HasFactory, HasImage, SoftDeletes;

    /**
     * Campos editáveis em massa. Contadores (rating_avg, ratings_count,
     * favorites_count) e o autor ficam de fora: só serviços os alteram.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'slug',
        'description',
        'image',
        'category_id',
        'prep_time',
        'cook_time',
        'servings',
        'difficulty',
        'type',
        'instructions',
        'tips',
        'featured',
        'published',
        'meta_title',
        'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'difficulty' => Difficulty::class,
            'type' => RecipeType::class,
            'instructions' => 'array',
            'featured' => 'boolean',
            'published' => 'boolean',
            'published_at' => 'datetime',
            'rating_avg' => 'float',
            'prep_time' => 'integer',
            'cook_time' => 'integer',
            'total_time' => 'integer',
            'servings' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Recipe $recipe) {
            $recipe->total_time = (int) $recipe->prep_time + (int) $recipe->cook_time;

            // O slug nasce do título e não muda sozinho depois (URLs estáveis para SEO).
            if (blank($recipe->slug) || $recipe->isDirty('slug')) {
                $recipe->slug = Slug::unique(static::class, $recipe->slug ?: $recipe->title, $recipe->id);
            }

            if ($recipe->published && ! $recipe->published_at) {
                $recipe->published_at = now();
            }
        });

        static::saved(fn () => CatalogCache::flush());
        static::deleted(fn () => CatalogCache::flush());
        static::restored(fn () => CatalogCache::flush());
    }

    /* ----------------------------------------------------------------- */
    /* Relacionamentos */
    /* ----------------------------------------------------------------- */

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function ingredients(): HasMany
    {
        return $this->hasMany(Ingredient::class)->orderBy('position');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class)->orderBy('name');
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class);
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    /* ----------------------------------------------------------------- */
    /* Escopos */
    /* ----------------------------------------------------------------- */

    public function scopePublished(Builder $query): void
    {
        $query->where('published', true)->where(function (Builder $query) {
            $query->whereNull('published_at')->orWhere('published_at', '<=', now());
        });
    }

    public function scopeFeatured(Builder $query): void
    {
        $query->where('featured', true);
    }

    /** Colunas e relações necessárias para renderizar um card (evita N+1). */
    public function scopeForCard(Builder $query): void
    {
        $query->select([
            'recipes.id', 'recipes.title', 'recipes.slug', 'recipes.description', 'recipes.image',
            'recipes.category_id', 'recipes.total_time', 'recipes.servings', 'recipes.difficulty',
            'recipes.type', 'recipes.rating_avg', 'recipes.ratings_count', 'recipes.favorites_count',
            'recipes.featured', 'recipes.published_at',
        ])->with('category:id,name,slug');
    }

    public function scopePopular(Builder $query): void
    {
        $query->orderByDesc('favorites_count')
            ->orderByDesc('ratings_count')
            ->orderByDesc('rating_avg');
    }

    /* ----------------------------------------------------------------- */
    /* Apresentação */
    /* ----------------------------------------------------------------- */

    public function url(): string
    {
        return route('recipes.show', $this->slug);
    }

    public function excerpt(int $limit = 140): string
    {
        return Str::limit($this->description, $limit);
    }

    /** @return list<array{title: ?string, text: string}> */
    public function steps(): array
    {
        return collect($this->instructions ?? [])
            ->map(fn ($step) => is_array($step)
                ? ['title' => filled($step['title'] ?? null) ? $step['title'] : null, 'text' => (string) ($step['text'] ?? '')]
                : ['title' => null, 'text' => (string) $step])
            ->filter(fn ($step) => filled($step['text']))
            ->values()
            ->all();
    }

    /** @return list<string> */
    public function tipsList(): array
    {
        return collect(preg_split('/\R+/', (string) $this->tips))
            ->map(fn ($tip) => trim(ltrim(trim($tip), '-•*')))
            ->filter()
            ->values()
            ->all();
    }

    public static function formatMinutes(int $minutes): string
    {
        if ($minutes < 60) {
            return $minutes.' min';
        }

        $hours = intdiv($minutes, 60);
        $rest = $minutes % 60;

        return $rest ? "{$hours}h{$rest}" : "{$hours}h";
    }

    public function totalTimeLabel(): string
    {
        return static::formatMinutes($this->total_time);
    }

    /** Duração ISO 8601 para Schema.org (ex.: PT1H20M). */
    public static function isoDuration(int $minutes): string
    {
        $hours = intdiv($minutes, 60);
        $rest = $minutes % 60;

        return 'PT'.($hours ? "{$hours}H" : '').($rest || ! $hours ? "{$rest}M" : '');
    }

    protected function imageAttribute(): string
    {
        return 'image';
    }

    protected function imageFallback(): string
    {
        return 'images/placeholder-recipe.svg';
    }
}
