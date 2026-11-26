<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Protege todas as rotas /admin no servidor: visitantes são enviados ao
 * login e usuários comuns recebem 403 — independentemente do menu exibido.
 */
class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->guest(route('login'));
        }

        abort_unless($user->isAdmin(), 403, 'Acesso restrito à administração.');

        return $next($request);
    }
}
