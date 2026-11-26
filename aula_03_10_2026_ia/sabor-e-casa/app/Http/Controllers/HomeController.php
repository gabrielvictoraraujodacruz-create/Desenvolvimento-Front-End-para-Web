<?php

namespace App\Http\Controllers;

use App\Enums\RecipeType;
use App\Models\Category;
use App\Models\Recipe;
use App\Services\FavoriteService;
use App\Support\CatalogCache;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(Request $request, FavoriteService $favorites): View
    {
        $data = CatalogCache::remember('home', function () {
            $featured = Recipe::published()->featured()->forCard()
                ->orderByRaw('recipes.image IS NULL')
                ->orderByDesc('published_at')->limit(7)->get();

            $weekId = (int) setting('recipe_of_week_id');
            $recipeOfWeek = ($weekId ? Recipe::published()->forCard()->find($weekId) : null)
                ?? Recipe::published()->forCard()
                    ->orderByRaw('recipes.image IS NULL')
                    ->orderByDesc('rating_avg')->orderByDesc('ratings_count')->first();

            return [
                'categories' => Category::query()
                    ->withCount(['recipes as published_count' => fn ($q) => $q->published()])
                    ->orderBy('position')->orderBy('name')
                    ->get(),
                'hero' => $featured->first(),
                'featured' => $featured->slice(1)->values(),
                'recipeOfWeek' => $recipeOfWeek,
                'popular' => Recipe::published()->forCard()->popular()->limit(8)->get(),
                'desserts' => Recipe::published()->forCard()
                    ->where('type', RecipeType::Sweet->value)
                    ->orderByDesc('published_at')->limit(4)->get(),
            ];
        });

        $ids = collect([$data['hero']?->id, $data['recipeOfWeek']?->id])
            ->merge($data['featured']->pluck('id'))
            ->merge($data['popular']->pluck('id'))
            ->merge($data['desserts']->pluck('id'))
            ->filter()->unique();

        return view('pages.home', $data + [
            'favoritedIds' => $favorites->idsFor($request->user(), $ids),
        ]);
    }
}
