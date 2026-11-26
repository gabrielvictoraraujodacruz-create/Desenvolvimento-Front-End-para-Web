<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Configurações editáveis no painel (/admin/configuracoes).
 *
 * Os valores padrão vêm de config/brand.php (alimentado pelo .env). O que
 * for salvo no painel sobrescreve o padrão — assim a marca pode ser trocada
 * sem alterar código.
 */
class Settings
{
    private const CACHE_KEY = 'settings:all';

    /** @var array<string, string|null>|null */
    private ?array $values = null;

    public function get(string $key, mixed $default = null): mixed
    {
        $value = $this->all()[$key] ?? null;

        if ($value !== null && $value !== '') {
            return $value;
        }

        return config("brand.{$key}", $default);
    }

    /** @param  array<string, mixed>  $values */
    public function set(array $values): void
    {
        foreach ($values as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value === null ? null : (string) $value]);
        }

        Cache::forget(self::CACHE_KEY);
        $this->values = null;
    }

    /** @return array<string, string|null> */
    public function all(): array
    {
        if ($this->values !== null) {
            return $this->values;
        }

        try {
            return $this->values = Cache::rememberForever(
                self::CACHE_KEY,
                fn () => Schema::hasTable('settings') ? Setting::pluck('value', 'key')->all() : [],
            );
        } catch (Throwable) {
            // Banco indisponível (ex.: durante a instalação): usa os padrões.
            return $this->values = [];
        }
    }
}
