<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Services\ImageService;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(ImageService $images): void
    {
        $categories = require database_path('seeders/data/categories.php');

        foreach ($categories as $position => $data) {
            $category = Category::firstOrNew(['slug' => $data['slug']]);
            $category->fill([
                'name' => $data['name'],
                'description' => $data['description'],
                'position' => $position + 1,
            ]);

            // Processa a foto de demonstração só uma vez (não duplica arquivos ao re-semear).
            if (! $category->image && $data['image']) {
                $category->image = $images->storeFromPath(database_path('seeders/images/'.$data['image']), 'categories');
            }

            $category->save();
        }

        $this->command?->info(count($categories).' categorias prontas.');
    }
}
