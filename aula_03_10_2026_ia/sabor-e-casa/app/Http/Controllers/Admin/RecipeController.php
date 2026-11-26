<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class RecipeController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', Recipe::class);

        return view('admin.recipes.index');
    }

    public function create(): View
    {
        Gate::authorize('create', Recipe::class);

        return view('admin.recipes.form', ['recipe' => null]);
    }

    public function edit(Recipe $recipe): View
    {
        Gate::authorize('update', $recipe);

        return view('admin.recipes.form', ['recipe' => $recipe]);
    }
}
