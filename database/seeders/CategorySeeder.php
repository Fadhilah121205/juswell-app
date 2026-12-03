<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            [
                'name' => 'Jus',
                'slug' => 'jus',
                'description' => 'Berbagai pilihan jus buah segar yang menyehatkan',
            ],
            [
                'name' => 'Smoothies',
                'slug' => 'smoothies',
                'description' => 'Smoothies creamy yang lezat dan bergizi',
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