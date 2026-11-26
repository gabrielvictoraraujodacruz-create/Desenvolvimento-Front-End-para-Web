<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'string', 'email']]);

        Password::sendResetLink(['email' => mb_strtolower(trim($request->string('email')))]);

        // Mesma resposta exista ou não a conta: não permite descobrir e-mails cadastrados.
        return back()->with('status', 'Se houver uma conta com esse e-mail, enviaremos um link para redefinir a senha.');
    }
}
