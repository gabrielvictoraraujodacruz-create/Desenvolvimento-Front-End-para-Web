<?php

namespace App\Support;

use Closure;
use Illuminate\Support\Facades\Cache;

/**
 * Cache versionado do catálogo público (home, categorias, sitemap).
 *
 * Em vez de depender de cache tags (indisponíveis nos drivers file/database),
 * cada chave carrega um número de versão. Qualquer alteração em receitas,
 * categorias ou tags incrementa a versão e invalida tudo de uma vez.
 */
class CatalogCache
{
    private const VERSION_KEY = 'catalog:version';

    public static function remember(string $key, Closure $callback, int $seconds = 600): mixed
    {
        return Cache::remember(self::key($key), $seconds, $callback);
    }

    public static function flush(): void
    {
        Cache::forever(self::VERSION_KEY, self::version() + 1);
    }

    private static function key(string $key): string
    {
        return 'catalog:'.self::version().':'.$key;
    }

    private static function version(): int
    {
        return (int) Cache::rememberForever(self::VERSION_KEY, fn () => 1);
    }
}
