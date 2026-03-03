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
        $name = $this->faker->unique()->words(rand(2, 4), true);
        $price = $this->faker->numberBetween(10000, 500000);

        return [
            'name' => ucwords($name),
            'slug' => Str::slug($name),
            'price' => $price,
            'discount' => $this->faker->optional(0.3)->numberBetween(5000, intval($price * 0.4)),
            'stock' => $this->faker->numberBetween(0, 100),
            'description' => $this->faker->paragraphs(rand(2, 4), true),
            'category_id' => Category::factory(),
            'image' => 'products/placeholder.jpg',
            'is_active' => true,
            'best_seller' => $this->faker->boolean(20),
            'sold_count' => $this->faker->numberBetween(0, 500),
        ];
    }
}
