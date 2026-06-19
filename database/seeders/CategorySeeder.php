<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name'        => 'Electronics',
                'slug'        => 'electronics',
                'description' => 'Discover the latest gadgets, devices, and electronic accessories for your everyday needs.',
                'image'       => 'https://images.unsplash.com/photo-1498049794561-7780e7231661?w=600&h=400&fit=crop',
                'is_active'   => true,
            ],
            [
                'name'        => 'Clothing & Fashion',
                'slug'        => 'clothing-fashion',
                'description' => 'Explore trending styles for men, women, and kids from top fashion brands.',
                'image'       => 'https://images.unsplash.com/photo-1441984904996-e0b6ba687e04?w=600&h=400&fit=crop',
                'is_active'   => true,
            ],
            [
                'name'        => 'Home & Kitchen',
                'slug'        => 'home-kitchen',
                'description' => 'Everything you need to make your home comfortable, stylish, and functional.',
                'image'       => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=600&h=400&fit=crop',
                'is_active'   => true,
            ],
            [
                'name'        => 'Sports & Outdoors',
                'slug'        => 'sports-outdoors',
                'description' => 'Gear up for your active lifestyle with top-quality sports and outdoor equipment.',
                'image'       => 'https://images.unsplash.com/photo-1517649763962-0c623066013b?w=600&h=400&fit=crop',
                'is_active'   => true,
            ],
            [
                'name'        => 'Beauty & Personal Care',
                'slug'        => 'beauty-personal-care',
                'description' => 'Premium beauty products, skincare, fragrances, and personal care essentials.',
                'image'       => 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?w=600&h=400&fit=crop',
                'is_active'   => true,
            ],
            [
                'name'        => 'Books & Stationery',
                'slug'        => 'books-stationery',
                'description' => 'A wide selection of books, notebooks, pens, and stationery for learners and creators.',
                'image'       => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?w=600&h=400&fit=crop',
                'is_active'   => true,
            ],
            [
                'name'        => 'Toys & Games',
                'slug'        => 'toys-games',
                'description' => 'Fun and educational toys and games for children of all ages.',
                'image'       => 'https://images.unsplash.com/photo-1558060370-d644479cb6f7?w=600&h=400&fit=crop',
                'is_active'   => true,
            ],
            [
                'name'        => 'Automotive',
                'slug'        => 'automotive',
                'description' => 'Car accessories, tools, and maintenance products for every vehicle.',
                'image'       => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=600&h=400&fit=crop',
                'is_active'   => true,
            ],
            [
                'name'        => 'Health & Wellness',
                'slug'        => 'health-wellness',
                'description' => 'Vitamins, supplements, medical devices, and health products for a better life.',
                'image'       => 'https://images.unsplash.com/photo-1505576399279-565b52d4ac71?w=600&h=400&fit=crop',
                'is_active'   => true,
            ],
            [
                'name'        => 'Furniture & Decor',
                'slug'        => 'furniture-decor',
                'description' => 'Beautiful furniture and home decor items to elevate your living spaces.',
                'image'       => 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=600&h=400&fit=crop',
                'is_active'   => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        $this->command->info('✅ Categories seeded successfully (' . count($categories) . ' records).');
    }
}
