<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $name = fake()->words(3, true);
        $price = fake()->randomFloat(2, 10, 1000);
        $hasDiscount = fake()->boolean(30);

        return [
            'name' => ucfirst($name),
            'slug' => Str::slug($name . '-' . fake()->unique()->numberBetween(1, 10000)),
            'description' => fake()->sentence(5, true),
            'short_description' => fake()->sentence(2, true),
            'price' => $price,
            'discount_price' => $hasDiscount ? $price * 0.8 : null,
            'stock' => fake()->numberBetween(0, 100),
            'images' => [
                fake()->imageUrl(640, 480, 'products', true),
                fake()->imageUrl(640, 480, 'products', true),
            ],
            'sku' => strtoupper(fake()->bothify('???-####')),
            'meta_title' => ucfirst($name),
            'meta_description' => fake()->sentence(5, true),
            'is_active' => fake()->boolean(85),
            'is_featured' => fake()->boolean(20),
            'sort_order' => fake()->numberBetween(0, 100),
            'view_count' => fake()->numberBetween(0, 1000),
            'min_stock' => fake()->numberBetween(0, 100),
            'max_stock' => fake()->numberBetween(100, 1000),
            'category_id' => Category::factory(),
            'brand_id' => fake()->boolean(80) ? Brand::factory() : null,
        ];
    }

    public function featured()
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
            'sort_order' => 0,
        ]);
    }

    public function onSale()
    {
        return $this->state(fn (array $attributes) => [
            'discount_price' => $attributes['price'] * 0.8,
        ]);
    }
}
