<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Dish;
use Illuminate\Database\Seeder;

class DishSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('id', 'slug');

        $dishes = [
            [
                'category' => 'entrees',
                'name' => 'Salade marocaine',
                'description' => 'Tomates, concombres, oignons et coriandre fraîche.',
                'price' => 30,
            ],
            [
                'category' => 'entrees',
                'name' => 'Harira',
                'description' => 'Soupe traditionnelle aux lentilles, pois chiches et tomates.',
                'price' => 25,
            ],
            [
                'category' => 'plats',
                'name' => 'Tajine de poulet aux olives',
                'description' => 'Poulet mijoté aux olives et citron confit.',
                'price' => 85,
            ],
            [
                'category' => 'plats',
                'name' => 'Couscous royal',
                'description' => 'Semoule, légumes, agneau, poulet et merguez.',
                'price' => 110,
            ],
            [
                'category' => 'plats',
                'name' => 'Pastilla au poulet',
                'description' => 'Feuilles croustillantes, poulet, amandes et cannelle.',
                'price' => 95,
            ],
            [
                'category' => 'desserts',
                'name' => 'Pastilla au lait',
                'description' => 'Crème pâtissière, amandes et sucre glace.',
                'price' => 40,
            ],
            [
                'category' => 'desserts',
                'name' => 'Cornes de gazelle',
                'description' => 'Petits gâteaux à la pâte d\'amande.',
                'price' => 35,
            ],
            [
                'category' => 'boissons',
                'name' => 'Thé à la menthe',
                'description' => 'Thé vert à la menthe fraîche, servi en théière.',
                'price' => 20,
            ],
            [
                'category' => 'boissons',
                'name' => 'Jus d\'orange frais',
                'description' => 'Pressé minute.',
                'price' => 25,
            ],
        ];

        foreach ($dishes as $dish) {
            Dish::updateOrCreate(
                ['name' => $dish['name']],
                [
                    'category_id' => $categories[$dish['category']],
                    'description' => $dish['description'],
                    'price' => $dish['price'],
                    'is_available' => true,
                ]
            );
        }
    }
}
