<?php

namespace App\Livewire;

use App\Models\NewsletterSubscriber;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

class NewsletterForm extends Component
{
    public string $email = '';

    /** Honeypot anti-spam: humanos não veem este campo. */
    public string $company = '';

    public bool $subscribed = false;

    #[Locked]
    public string $variant = 'section';

    public function subscribe(): void
    {
        $this->email = mb_strtolower(trim($this->email));

        $this->validate(
            ['email' => ['required', 'email:rfc', 'max:255']],
            [],
            ['email' => 'e-mail'],
        );

        if ($this->company !== '') {
            $this->subscribed = true;

            return;
        }

        $key = 'newsletter:'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('email', 'Muitas tentativas. Tente novamente mais tarde.');

            return;
        }

        RateLimiter::hit($key, 3600);

        NewsletterSubscriber::firstOrCreate(['email' => $this->email], ['ip_address' => request()->ip()]);

        $this->reset('email');
        $this->subscribed = true;
    }

    public function render(): View
    {
        return view('livewire.newsletter-form');
    }
}
