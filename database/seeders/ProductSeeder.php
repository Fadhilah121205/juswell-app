<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $jusCategory = Category::where('slug', 'jus')->first();
        $smoothiesCategory = Category::where('slug', 'smoothies')->first();
        
        $products = [
            [
                'name' => 'Jus Alpukat',
                'slug' => 'jus-alpukat',
                'description' => 'Jus alpukat segar dengan susu dan madu alami. Kaya akan lemak sehat dan vitamin E.',
                'price' => 25000,
                'quantity' => 20,
                'is_available' => true,
                'category_id' => $jusCategory->id,
            ],
            [
                'name' => 'Jus Mangga',
                'slug' => 'jus-mangga',
                'description' => 'Jus mangga manis dan segar tanpa tambahan gula. Kaya akan vitamin A dan C.',
                'price' => 22000,
                'quantity' => 15,
                'is_available' => true,
                'category_id' => $jusCategory->id,
            ],
            [
                'name' => 'Jus Wortel',
                'slug' => 'jus-wortel',
                'description' => 'Jus wortel segar dengan campuran apel. Tinggi vitamin A dan antioksidan.',
                'price' => 20000,
                'quantity' => 10,
                'is_available' => true,
                'category_id' => $jusCategory->id,
            ],
            [
                'name' => 'Jus Jeruk',
                'slug' => 'jus-jeruk',
                'description' => 'Jus jeruk segar tanpa gula. Kaya akan vitamin C untuk meningkatkan daya tahan tubuh.',
                'price' => 18000,
                'quantity' => 25,
                'is_available' => true,
                'category_id' => $jusCategory->id,
            ],
            [
                'name' => 'Smoothie Berry',
                'slug' => 'smoothie-berry',
                'description' => 'Smoothie campuran stroberi, blueberry, dan raspberry dengan yogurt. Kaya akan antioksidan.',
                'price' => 30000,
                'quantity' => 12,
                'is_available' => true,
                'category_id' => $smoothiesCategory->id,
            ],
            [
                'name' => 'Green Smoothie',
                'slug' => 'green-smoothie',
                'description' => 'Smoothie hijau dari bayam, pisang, dan apel. Detoksifikasi tubuh secara alami.',
                'price' => 28000,
                'quantity' => 8,
                'is_available' => true,
                'category_id' => $smoothiesCategory->id,
            ],
            [
                'name' => 'Chocolate Banana Smoothie',
                'slug' => 'chocolate-banana-smoothie',
                'description' => 'Smoothie coklat dengan pisang dan susu. Camilan lezat yang menyehatkan.',
                'price' => 32000,
                'quantity' => 18,
                'is_available' => true,
                'category_id' => $smoothiesCategory->id,
            ],
        ];
        
        foreach ($products as $product) {
    Product::updateOrCreate(
        ['slug' => $product['slug']],
        $product
    );
}
    }
}