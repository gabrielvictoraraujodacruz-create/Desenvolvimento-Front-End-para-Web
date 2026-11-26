<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Slug
{
    /**
     * Gera um slug único para o model (considerando também registros na lixeira,
     * pois a coluna slug tem índice UNIQUE no MySQL).
     *
     * @param  class-string<Model>  $model
     */
    public static function unique(string $model, string $value, ?int $ignoreId = null, int $maxLength = 160): string
    {
        $base = Str::limit(Str::slug($value, '-', 'pt_BR'), $maxLength, '') ?: Str::lower(Str::random(8));
        $base = rtrim($base, '-');
        $slug = $base;
        $suffix = 2;

        while (static::exists($model, $slug, $ignoreId)) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }

    /** @param  class-string<Model>  $model */
    private static function exists(string $model, string $slug, ?int $ignoreId): bool
    {
        $query = in_array(SoftDeletes::class, class_uses_recursive($model), true)
            ? $model::withTrashed()
            : $model::query();

        return $query->where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists();
    }
}
