<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

abstract class Controller
{
    /**
     * Guarda "?redirect=" como destino pós-login, aceitando apenas URLs do
     * próprio site (impede open redirect para domínios externos).
     */
    protected function rememberIntendedUrl(Request $request): void
    {
        $redirect = $request->query('redirect');

        if (is_string($redirect) && Str::startsWith($redirect, url('/').'/')) {
            $request->session()->put('url.intended', $redirect);
        }
    }
}
