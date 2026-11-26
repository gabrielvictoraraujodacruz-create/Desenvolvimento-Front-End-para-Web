<?php

/*
|--------------------------------------------------------------------------
| Identidade da marca
|--------------------------------------------------------------------------
| Valores padrão da marca. Podem ser alterados aqui, no .env ou — sem
| deploy — pelo painel em /admin/configuracoes (que tem prioridade).
| As cores ficam centralizadas em resources/css/app.css (@theme).
*/

return [
    'site_name' => env('BRAND_NAME', 'Sabor & Casa'),
    'tagline' => env('BRAND_TAGLINE', 'Receitas para tornar cada momento especial.'),
    'description' => 'Receitas de comidas e sobremesas testadas em casa, com passo a passo claro, fotos e dicas para acertar de primeira.',
    'contact_email' => env('BRAND_CONTACT_EMAIL', 'contato@saborecasa.com.br'),
    'twitter_handle' => env('BRAND_TWITTER_HANDLE'),
    'instagram_url' => null,
    'youtube_url' => null,
    'pinterest_url' => null,
    'hero_title' => 'Receitas para tornar cada momento especial.',
    'hero_subtitle' => 'Pratos do dia a dia e sobremesas de ocasião, explicados com calma — do mercado à mesa.',
    'about_text' => null,
    'recipe_of_week_id' => null,
];
