<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class FavoriteController extends Controller
{
    public function index(Request $request): View
    {
        $recipes = $request->user()
            ->favoriteRecipes()
            ->published()
            ->forCard()
            ->orderByPivot('created_at', 'desc')
            ->paginate(12);

        return view('pages.favorites', [
            'recipes' => $recipes,
            'favoritedIds' => $recipes->pluck('id')->all(),
        ]);
    }
}
