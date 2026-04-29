<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(rand(2, 4), true);
        $slug = Str::slug($name);
        $sku = 'PRD-' . fake()->unique()->numerify('####');

        return [
            'category_id' => Category::inRandomOrder()->value('id') ?? Category::factory(),
            'name' => Str::title($name),
            'slug' => $slug,
            'description' => fake()->paragraphs(rand(2, 4), true),
            'price' => fake()->randomFloat(2, 2990, 39990),
            'stock' => fake()->numberBetween(0, 100),
            'sku' => $sku,
            'main_image' => 'products/default-product.jpg',
            'is_active' => fake()->boolean(90),
            'is_featured' => fake()->boolean(25),
        ];
    }
}