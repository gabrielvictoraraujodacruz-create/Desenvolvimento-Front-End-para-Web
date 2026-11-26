<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Recipe;
use App\Support\CatalogCache;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        $stats = CatalogCache::remember('about.stats', fn () => [
            'recipes' => Recipe::published()->count(),
            'categories' => Category::count(),
        ]);

        return view('pages.about', ['stats' => $stats]);
    }
}
