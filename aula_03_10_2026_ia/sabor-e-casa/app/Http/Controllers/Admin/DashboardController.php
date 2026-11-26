<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use App\Models\Rating;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        // Aliases distintos das colunas para não sofrerem os casts booleanos do model.
        $recipeStats = Recipe::query()->toBase()
            ->selectRaw('COUNT(*) as total_count, SUM(published = 1) as published_count, SUM(published = 0) as drafts_count, SUM(featured = 1) as featured_count')
            ->first();

        return view('admin.dashboard', [
            'stats' => [
                'recipes' => (int) $recipeStats->total_count,
                'published' => (int) $recipeStats->published_count,
                'drafts' => (int) $recipeStats->drafts_count,
                'featured' => (int) $recipeStats->featured_count,
                'categories' => Category::count(),
                'users' => User::count(),
                'ratingAverage' => round((float) Rating::avg('rating'), 2),
                'ratingsCount' => Rating::count(),
                'subscribers' => NewsletterSubscriber::count(),
            ],
            'latestRecipes' => Recipe::query()
                ->with('category:id,name')
                ->select(['id', 'title', 'slug', 'image', 'category_id', 'published', 'featured', 'updated_at'])
                ->latest('updated_at')
                ->limit(6)
                ->get(),
            'topRecipes' => Recipe::published()
                ->select(['id', 'title', 'slug', 'image', 'rating_avg', 'ratings_count', 'favorites_count'])
                ->popular()
                ->limit(5)
                ->get(),
            'messages' => ContactMessage::latest()->limit(5)->get(),
            'unreadMessages' => ContactMessage::whereNull('read_at')->count(),
        ]);
    }
}
