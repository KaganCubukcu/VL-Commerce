<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            ['name' => 'Apple', 'slug' => 'apple'],
            ['name' => 'Samsung', 'slug' => 'samsung'],
            ['name' => 'Nike', 'slug' => 'nike'],
            ['name' => 'Adidas', 'slug' => 'adidas'],
            ['name' => 'Sony', 'slug' => 'sony'],
            ['name' => 'LG', 'slug' => 'lg'],
            ['name' => 'Dell', 'slug' => 'dell'],
            ['name' => 'HP', 'slug' => 'hp'],
            ['name' => 'Lenovo', 'slug' => 'lenovo'],
            ['name' => 'Asus', 'slug' => 'asus'],
            ['name' => 'Microsoft', 'slug' => 'microsoft'],
            ['name' => 'Google', 'slug' => 'google'],
            ['name' => 'Amazon', 'slug' => 'amazon'],
            ['name' => 'Ebay', 'slug' => 'ebay'],
            ['name' => 'Walmart', 'slug' => 'walmart'],
            ['name' => 'Target', 'slug' => 'target'],
            ['name' => 'Best Buy', 'slug' => 'best-buy'],
        ];

        foreach ($brands as $brand) {
            Brand::factory()->create([
                'name' => $brand['name'],
                'slug' => $brand['slug'],
            ]);
        }

        Brand::factory()->count(15)->create();
    }
}
