<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Support\CatalogCache;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = CatalogCache::remember('categories.index', fn () => Category::query()
            ->withCount(['recipes as published_count' => fn ($q) => $q->published()])
            ->orderBy('position')->orderBy('name')
            ->get());

        return view('pages.categories.index', ['categories' => $categories]);
    }

    public function show(Category $category): View
    {
        return view('pages.categories.show', ['category' => $category]);
    }
}
