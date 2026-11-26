<?php

namespace App\Services;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Processa imagens enviadas: redimensiona, converte para WebP e gera miniatura.
 *
 * Reencodar a imagem com o GD também descarta metadados (EXIF/GPS) e
 * qualquer conteúdo embutido que não seja pixel, o que reforça a segurança
 * do upload além da validação de extensão/MIME.
 */
class ImageService
{
    public const FOLDERS = ['recipes', 'categories', 'avatars'];

    /** @var array<string, array{0: int, 1: int}> larguras [principal, miniatura] por pasta */
    private const SIZES = [
        'recipes' => [1600, 640],
        'categories' => [1000, 480],
        'avatars' => [400, 160],
    ];

    public function store(UploadedFile $file, string $folder): string
    {
        return $this->storeFromPath($file->getRealPath(), $folder);
    }

    public function storeFromPath(string $path, string $folder): string
    {
        if (! in_array($folder, self::FOLDERS, true)) {
            throw new RuntimeException("Pasta de imagem inválida: {$folder}");
        }

        $source = $this->load($path);
        [$large, $small] = self::SIZES[$folder];
        $square = $folder === 'avatars';

        $name = $folder.'/'.Str::uuid()->toString();
        $disk = Storage::disk('public');

        $disk->put("{$name}.webp", $this->encode($this->resize($source, $large, $square)));
        $disk->put("{$name}-sm.webp", $this->encode($this->resize($source, $small, $square)));

        imagedestroy($source);

        return "{$name}.webp";
    }

    public function delete(?string $path): void
    {
        if (! $path) {
            return;
        }

        Storage::disk('public')->delete([$path, self::thumbnailPath($path)]);
    }

    public static function thumbnailPath(string $path): string
    {
        return preg_replace('/\.webp$/', '-sm.webp', $path) ?? $path;
    }

    private function load(string $path): GdImage
    {
        $info = @getimagesize($path);

        $image = match ($info[2] ?? null) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
            IMAGETYPE_PNG => @imagecreatefrompng($path),
            IMAGETYPE_WEBP => @imagecreatefromwebp($path),
            default => false,
        };

        if (! $image instanceof GdImage) {
            throw new RuntimeException('Não foi possível ler a imagem enviada.');
        }

        if (($info[2] ?? null) === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $image = $this->applyExifOrientation($image, $path);
        }

        return $image;
    }

    private function resize(GdImage $source, int $maxWidth, bool $square): GdImage
    {
        $width = imagesx($source);
        $height = imagesy($source);
        $srcX = $srcY = 0;

        if ($square) {
            $side = min($width, $height);
            $srcX = intdiv($width - $side, 2);
            $srcY = intdiv($height - $side, 2);
            $width = $height = $side;
        }

        $targetWidth = min($maxWidth, $width);
        $targetHeight = (int) round($height * ($targetWidth / $width));

        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        imagecopyresampled($canvas, $source, 0, 0, $srcX, $srcY, $targetWidth, $targetHeight, $width, $height);

        return $canvas;
    }

    private function encode(GdImage $image): string
    {
        ob_start();
        imagewebp($image, null, 80);
        imagedestroy($image);

        return (string) ob_get_clean();
    }

    private function applyExifOrientation(GdImage $image, string $path): GdImage
    {
        $orientation = @exif_read_data($path)['Orientation'] ?? 1;

        $rotated = match ($orientation) {
            3 => imagerotate($image, 180, 0),
            6 => imagerotate($image, -90, 0),
            8 => imagerotate($image, 90, 0),
            default => $image,
        };

        return $rotated instanceof GdImage ? $rotated : $image;
    }
}
