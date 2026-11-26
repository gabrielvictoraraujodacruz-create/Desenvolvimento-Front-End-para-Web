<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use App\Services\Settings;
use App\Support\CatalogCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SettingsController extends Controller
{
    /** Chaves editáveis no painel. */
    private const KEYS = [
        'site_name', 'tagline', 'description', 'contact_email', 'twitter_handle',
        'instagram_url', 'youtube_url', 'pinterest_url', 'hero_title', 'hero_subtitle',
        'about_text', 'recipe_of_week_id',
    ];

    public function edit(Settings $settings): View
    {
        return view('admin.settings', [
            'values' => collect(self::KEYS)->mapWithKeys(fn ($key) => [$key => $settings->get($key)])->all(),
            'recipes' => Recipe::published()->orderBy('title')->get(['id', 'title']),
        ]);
    }

    public function update(Request $request, Settings $settings): RedirectResponse
    {
        $data = $request->validate([
            'site_name' => ['required', 'string', 'max:60'],
            'tagline' => ['required', 'string', 'max:160'],
            'description' => ['required', 'string', 'max:300'],
            'contact_email' => ['required', 'email:rfc', 'max:255'],
            'twitter_handle' => ['nullable', 'string', 'max:30', 'regex:/^@?[A-Za-z0-9_]+$/'],
            'instagram_url' => ['nullable', 'url:https', 'max:255'],
            'youtube_url' => ['nullable', 'url:https', 'max:255'],
            'pinterest_url' => ['nullable', 'url:https', 'max:255'],
            'hero_title' => ['required', 'string', 'max:120'],
            'hero_subtitle' => ['required', 'string', 'max:240'],
            'about_text' => ['nullable', 'string', 'max:5000'],
            'recipe_of_week_id' => ['nullable', 'integer', Rule::exists('recipes', 'id')->where('published', true)->whereNull('deleted_at')],
        ], [], [
            'site_name' => 'nome do site',
            'tagline' => 'slogan',
            'description' => 'descrição',
            'contact_email' => 'e-mail de contato',
            'hero_title' => 'título do destaque',
            'hero_subtitle' => 'subtítulo do destaque',
            'about_text' => 'texto da página Sobre',
            'recipe_of_week_id' => 'receita da semana',
        ]);

        $data = array_map(fn ($value) => is_string($value) ? trim(strip_tags($value)) : $value, $data);

        if (filled($data['twitter_handle'] ?? null)) {
            $data['twitter_handle'] = '@'.ltrim($data['twitter_handle'], '@');
        }

        $settings->set($data);
        CatalogCache::flush();

        return to_route('admin.settings.edit')->with('toast', 'Configurações salvas.');
    }
}
