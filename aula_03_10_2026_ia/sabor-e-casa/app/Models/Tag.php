<?php

namespace App\Models;

use App\Support\CatalogCache;
use App\Support\Slug;
use Database\Factories\TagFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Tag extends Model
{
    /** @use HasFactory<TagFactory> */
    use HasFactory;

    /** @var list<string> */
    protected $fillable = ['name', 'slug'];

    protected static function booted(): void
    {
        static::saving(function (Tag $tag) {
            if (blank($tag->slug) || $tag->isDirty('slug')) {
                $tag->slug = Slug::unique(static::class, $tag->slug ?: $tag->name, $tag->id, 70);
            }
        });

        static::saved(fn () => CatalogCache::flush());
        static::deleted(fn () => CatalogCache::flush());
    }

    public function recipes(): BelongsToMany
    {
        return $this->belongsToMany(Recipe::class);
    }

    /**
     * Converte uma lista de nomes em IDs de tags, criando as que faltarem.
     *
     * @param  iterable<string>  $names
     * @return list<int>
     */
    public static function idsFromNames(iterable $names): array
    {
        return collect($names)
            ->map(fn ($name) => trim(preg_replace('/\s+/', ' ', strip_tags((string) $name))))
            ->filter(fn ($name) => $name !== '' && mb_strlen($name) <= 60)
            ->unique(fn ($name) => mb_strtolower($name))
            ->map(function (string $name) {
                $slug = Str::slug($name);

                return static::firstOrCreate(['slug' => $slug], ['name' => $name])->id;
            })
            ->values()
            ->all();
    }
}
