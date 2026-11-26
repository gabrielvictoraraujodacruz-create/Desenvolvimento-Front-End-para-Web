<?php

namespace App\Livewire;

use App\Models\Recipe;
use App\Services\FavoriteService;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Renderless;
use Livewire\Component;

/**
 * Botão de favoritar. A interface muda na hora (Alpine, otimista) e o
 * servidor confirma o estado final; sem recarregar a página.
 */
class FavoriteButton extends Component
{
    #[Locked]
    public int $recipeId;

    #[Locked]
    public string $recipeTitle = '';

    public bool $favorited = false;

    /** icon = botão redondo sobre a foto; full = botão com texto */
    #[Locked]
    public string $variant = 'icon';

    #[Renderless]
    public function toggle(FavoriteService $favorites): bool
    {
        $user = auth()->user();

        if (! $user) {
            $this->redirectRoute('login');

            return false;
        }

        $key = 'favorite:'.$user->id;

        if (RateLimiter::tooManyAttempts($key, 40)) {
            $this->dispatch('toast', message: 'Muitas ações seguidas. Aguarde alguns segundos.', type: 'error');

            return $this->favorited;
        }

        RateLimiter::hit($key, 60);

        $recipe = Recipe::published()->findOrFail($this->recipeId);
        $this->favorited = $favorites->toggle($user, $recipe);

        $this->dispatch('toast', message: $this->favorited
            ? 'Receita salva nos seus favoritos.'
            : 'Receita removida dos favoritos.');

        return $this->favorited;
    }

    public function render(): View
    {
        return view('livewire.favorite-button');
    }
}
