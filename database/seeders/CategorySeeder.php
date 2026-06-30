<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Leafy Vegetables', 'slug' => 'leafy-vegetables', 'description' => 'Spinach, kale, lettuce and more.'],
            ['name' => 'Root Vegetables', 'slug' => 'root-vegetables', 'description' => 'Carrots, beets, radishes and tubers.'],
            ['name' => 'Fruits', 'slug' => 'fruits', 'description' => 'Fresh seasonal fruits.'],
            ['name' => 'Organic', 'slug' => 'organic', 'description' => 'Certified organic produce.'],
            ['name' => 'Herbs', 'slug' => 'herbs', 'description' => 'Fresh herbs for cooking.'],
            ['name' => 'Seasonal', 'slug' => 'seasonal', 'description' => 'Seasonal picks from local farms.'],
        ];

        foreach ($items as $item) {
            Category::create($item);
        }
    }
}
