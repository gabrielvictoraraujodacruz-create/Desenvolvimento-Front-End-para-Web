<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('pages.contact');
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        // Honeypot preenchido = robô. Responde como sucesso, mas não grava nada.
        if ($request->filled('website')) {
            return to_route('contact')->with('status', 'Mensagem enviada! Responderemos em breve.');
        }

        $message = ContactMessage::create($request->safe()->only(['name', 'email', 'subject', 'message']) + [
            'ip_address' => $request->ip(),
        ]);

        try {
            Mail::to(setting('contact_email'))->send(new ContactMessageReceived($message));
        } catch (Throwable $exception) {
            // A mensagem já está salva no painel; falha de SMTP não deve quebrar o envio.
            report($exception);
        }

        return to_route('contact')->with('status', 'Mensagem enviada! Responderemos em breve.');
    }
}
