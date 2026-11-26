<?php

namespace App\Livewire;

use App\Models\Rating;
use App\Models\Recipe;
use App\Services\RatingService;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

class RecipeRating extends Component
{
    #[Locked]
    public int $recipeId;

    public float $average = 0;

    public int $count = 0;

    public ?int $userRating = null;

    public function mount(Recipe $recipe): void
    {
        $this->recipeId = $recipe->id;
        $this->average = (float) $recipe->rating_avg;
        $this->count = (int) $recipe->ratings_count;
        $this->userRating = auth()->check()
            ? Rating::where('user_id', auth()->id())->where('recipe_id', $recipe->id)->value('rating')
            : null;
    }

    public function rate(int $value, RatingService $ratings): void
    {
        $user = auth()->user();

        if (! $user) {
            $this->redirectRoute('login');

            return;
        }

        if ($value < 1 || $value > 5) {
            $this->addError('rating', 'Escolha uma nota de 1 a 5 estrelas.');

            return;
        }

        $key = 'rating:'.$user->id;

        if (RateLimiter::tooManyAttempts($key, 20)) {
            $this->addError('rating', 'Muitas avaliações seguidas. Tente novamente em instantes.');

            return;
        }

        RateLimiter::hit($key, 60);

        $recipe = Recipe::published()->findOrFail($this->recipeId);
        $isUpdate = $this->userRating !== null;

        $ratings->rate($user, $recipe, $value);

        $this->userRating = $value;
        $this->average = (float) $recipe->rating_avg;
        $this->count = (int) $recipe->ratings_count;

        $this->dispatch('toast', message: $isUpdate ? 'Sua avaliação foi atualizada.' : 'Obrigado por avaliar esta receita!');
    }

    public function render(): View
    {
        return view('livewire.recipe-rating');
    }
}
