<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Entrées', 'slug' => 'entrees'],
            ['name' => 'Plats', 'slug' => 'plats'],
            ['name' => 'Desserts', 'slug' => 'desserts'],
            ['name' => 'Boissons', 'slug' => 'boissons'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
