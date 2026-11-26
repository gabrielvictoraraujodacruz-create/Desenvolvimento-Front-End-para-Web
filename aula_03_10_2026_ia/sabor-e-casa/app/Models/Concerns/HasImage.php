<?php

namespace App\Models\Concerns;

use App\Services\ImageService;
use Illuminate\Support\Facades\Storage;

/**
 * URLs de imagem com variações de tamanho e fallback.
 *
 * O ImageService grava a imagem principal em "{pasta}/{nome}.webp" e a
 * miniatura em "{pasta}/{nome}-sm.webp".
 */
trait HasImage
{
    abstract protected function imageAttribute(): string;

    abstract protected function imageFallback(): string;

    public function imageUrl(string $size = 'lg'): string
    {
        $path = $this->{$this->imageAttribute()};

        if (! $path) {
            return asset($this->imageFallback());
        }

        if ($size === 'sm') {
            $path = ImageService::thumbnailPath($path);
        }

        return Storage::disk('public')->url($path);
    }

    public function hasImage(): bool
    {
        return filled($this->{$this->imageAttribute()});
    }
}
