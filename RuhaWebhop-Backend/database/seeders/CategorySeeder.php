<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Pólók',
                'slug' => 'polok',
                'description' => 'Férfi és női pólók mindennapi viseletre.',
                'is_active' => true,
            ],
            [
                'name' => 'Pulóverek',
                'slug' => 'puloverek',
                'description' => 'Kapucnis és cipzáras pulóverek.',
                'is_active' => true,
            ],
            [
                'name' => 'Kabátok',
                'slug' => 'kabatok',
                'description' => 'Átmeneti és téli kabátok.',
                'is_active' => true,
            ],
            [
                'name' => 'Nadrágok',
                'slug' => 'nadragok',
                'description' => 'Farmerek, vászonnadrágok és melegítők.',
                'is_active' => true,
            ],
            [
                'name' => 'Kiegészítők',
                'slug' => 'kiegeszitok',
                'description' => 'Sapkák, övek, táskák és egyéb kiegészítők.',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}