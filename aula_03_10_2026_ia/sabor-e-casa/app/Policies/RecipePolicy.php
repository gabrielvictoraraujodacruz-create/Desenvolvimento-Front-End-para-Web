<?php

namespace App\Policies;

use App\Models\Recipe;
use App\Models\User;

class RecipePolicy
{
    /** Receitas publicadas são públicas; rascunhos só para administradores. */
    public function view(?User $user, Recipe $recipe): bool
    {
        return ($recipe->published && (! $recipe->published_at || $recipe->published_at->isPast()))
            || ($user?->isAdmin() ?? false);
    }

    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Recipe $recipe): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Recipe $recipe): bool
    {
        return $user->isAdmin();
    }

    public function restore(User $user, Recipe $recipe): bool
    {
        return $user->isAdmin();
    }

    /** Favoritar/avaliar: qualquer usuário autenticado, apenas em receitas publicadas. */
    public function interact(User $user, Recipe $recipe): bool
    {
        return $recipe->published;
    }
}
