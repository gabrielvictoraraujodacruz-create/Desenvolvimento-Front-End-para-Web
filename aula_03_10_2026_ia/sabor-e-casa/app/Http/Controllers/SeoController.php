<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Recipe;
use App\Support\CatalogCache;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $xml = CatalogCache::remember('sitemap', function () {
            $recipes = Recipe::published()
                ->select(['slug', 'image', 'title', 'updated_at'])
                ->orderByDesc('published_at')
                ->get();

            $categories = Category::select(['slug', 'updated_at'])->orderBy('position')->get();

            return view('seo.sitemap', compact('recipes', 'categories'))->render();
        }, 3600);

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        $lines = app()->isProduction()
            ? ['User-agent: *', 'Disallow: /admin', 'Disallow: /perfil', 'Disallow: /favoritos', 'Disallow: /buscar', 'Allow: /', '', 'Sitemap: '.route('sitemap')]
            : ['User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
