<?php

use App\Services\Settings;

if (! function_exists('setting')) {
    /** Lê uma configuração do site (painel > .env > padrão). */
    function setting(string $key, mixed $default = null): mixed
    {
        return app(Settings::class)->get($key, $default);
    }
}
