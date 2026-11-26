<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Services\FavoriteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class RecipeController extends Controller
{
    public function index(): View
    {
        return view('pages.recipes.index');
    }

    public function show(Request $request, Recipe $recipe, FavoriteService $favorites): View
    {
        // Rascunhos e agendadas retornam 404 para o público (não revelam existência).
        abort_unless(Gate::allows('view', $recipe), 404);

        $recipe->load([
            'category:id,name,slug',
            'ingredients',
            'tags:id,name,slug',
            'author:id,name',
        ]);

        $related = Recipe::published()->forCard()
            ->whereKeyNot($recipe->id)
            ->where(function ($query) use ($recipe) {
                $query->where('category_id', $recipe->category_id)
                    ->orWhereHas('tags', fn ($q) => $q->whereIn('tags.id', $recipe->tags->pluck('id')));
            })
            ->orderByRaw('category_id = ? desc', [$recipe->category_id])
            ->popular()
            ->limit(4)
            ->get();

        $favoritedIds = $favorites->idsFor($request->user(), $related->pluck('id')->push($recipe->id));

        return view('pages.recipes.show', [
            'recipe' => $recipe,
            'related' => $related,
            'favoritedIds' => $favoritedIds,
            'isFavorited' => in_array($recipe->id, $favoritedIds, true),
        ]);
    }
}
