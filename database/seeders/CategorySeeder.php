<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $mainCategories = [
            ['name' => 'Electronics', 'slug' => 'electronics'],
            ['name' => 'Clothing', 'slug' => 'clothing'],
            ['name' => 'Home & Garden', 'slug' => 'home-garden'],
            ['name' => 'Sports', 'slug' => 'sports'],
            ['name' => 'Books', 'slug' => 'books'],
        ];

        foreach ($mainCategories as $category) {
            $parent = Category::create([
                'name' => $category['name'],
                'slug' => $category['slug'],
                'parent_id' => null,
                'description' => fake()->sentence(),
                'is_active' => true,
                'sort_order' => 0,
            ]);

            Category::factory()->count(fake()->numberBetween(2, 3))->withParent($parent->id)->create();

        }
    }
}
