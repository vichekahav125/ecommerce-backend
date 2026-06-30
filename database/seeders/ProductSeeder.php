<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::where('status', true)->get();

        $items = [
            ['name' => 'Fresh Spinach Bunch', 'category_slug' => 'leafy-vegetables', 'price' => 2.49, 'description' => 'Crisp farm-fresh spinach.', 'status' => true],
            ['name' => 'Organic Kale', 'category_slug' => 'leafy-vegetables', 'price' => 3.29, 'description' => 'Tender kale leaves, perfect for salads.', 'status' => true],
            ['name' => 'Carrot 1kg', 'category_slug' => 'root-vegetables', 'price' => 1.99, 'description' => 'Sweet crunchy carrots.', 'status' => true],
            ['name' => 'Red Beetroot', 'category_slug' => 'root-vegetables', 'price' => 2.19, 'description' => 'Earthy beets for roasting or salads.', 'status' => true],
            ['name' => 'Hass Avocado', 'category_slug' => 'fruits', 'price' => 3.99, 'description' => 'Creamy ripe avocados.', 'status' => true],
            ['name' => 'Organic Bananas', 'category_slug' => 'fruits', 'price' => 1.49, 'description' => 'Naturally sweet organic bananas.', 'status' => true],
            ['name' => 'Basil Bundle', 'category_slug' => 'herbs', 'price' => 1.79, 'description' => 'Aromatic fresh basil.', 'status' => true],
            ['name' => 'Cilantro Bunch', 'category_slug' => 'herbs', 'price' => 1.29, 'description' => 'Zesty cilantro for cooking.', 'status' => true],
            ['name' => 'Seasonal Veggie Box', 'category_slug' => 'seasonal', 'price' => 12.99, 'description' => 'A curated mix of seasonal vegetables.', 'status' => true],
            ['name' => 'Organic Veggie Box', 'category_slug' => 'organic', 'price' => 15.99, 'description' => 'Certified organic vegetables bundle.', 'status' => true],
        ];

        foreach ($items as $item) {
            $category = $categories->firstWhere('slug', $item['category_slug']) ?? $categories->first();

            Product::create([
                'name' => $item['name'],
                'description' => $item['description'],
                'price' => $item['price'],
                'status' => $item['status'],
                'category_id' => $category?->id,
            ]);
        }
    }
}
