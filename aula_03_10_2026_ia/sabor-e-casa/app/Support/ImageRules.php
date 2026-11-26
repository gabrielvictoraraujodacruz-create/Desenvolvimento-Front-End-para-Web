<?php

namespace App\Support;

use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

/**
 * Regras de upload de imagem centralizadas: extensão, MIME real (lido do
 * conteúdo do arquivo, não do nome), tamanho e dimensões.
 */
class ImageRules
{
    public const MAX_KB = 4096;

    /** @return list<mixed> */
    public static function recipe(): array
    {
        return ['nullable', self::base()->dimensions(
            Rule::dimensions()->minWidth(800)->minHeight(500)->maxWidth(8000)->maxHeight(8000)
        )];
    }

    /** @return list<mixed> */
    public static function category(): array
    {
        return ['nullable', self::base()->dimensions(
            Rule::dimensions()->minWidth(400)->minHeight(300)->maxWidth(8000)->maxHeight(8000)
        )];
    }

    /** @return list<mixed> */
    public static function avatar(): array
    {
        return ['nullable', self::base()->max(2048)->dimensions(
            Rule::dimensions()->minWidth(120)->minHeight(120)->maxWidth(6000)->maxHeight(6000)
        )];
    }

    private static function base(): File
    {
        return File::image()
            ->types(['jpg', 'jpeg', 'png', 'webp', 'image/jpeg', 'image/png', 'image/webp'])
            ->max(self::MAX_KB);
    }
}
