<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all();
        $brands = Brand::all();

        if ($categories->isEmpty() || $brands->isEmpty()) {
            $this->command->error('❌ First, create categories and brands!');
            return;
        }

        $categories->each(function ($category) use ($brands) {
            Product::factory()
                ->count(fake()->numberBetween(5, 10))
                ->create([
                    'category_id' => $category->id,
                    'brand_id' => $brands->random()->id,
                ]);
        });

        Product::factory()
            ->count(10)
            ->featured()
            ->create([
                'category_id' => $categories->random()->id,
                'brand_id' => $brands->random()->id,
            ]);

        Product::factory()
            ->count(20)
            ->onSale()
            ->create([
                'category_id' => $categories->random()->id,
                'brand_id' => $brands->random()->id,
            ]);
    }
}
