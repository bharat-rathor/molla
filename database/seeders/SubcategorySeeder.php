<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Database\Seeder;

class SubcategorySeeder extends Seeder
{
    public function run(): void
    {
        // Each subcategory has a curated Unsplash image matching its topic
        $subcategoriesMap = [
            'electronics' => [
                ['name' => 'Mobile Phones',  'slug' => 'mobile-phones',  'description' => 'Latest smartphones and feature phones from top brands.',          'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=400&h=400&fit=crop'],
                ['name' => 'Laptops',         'slug' => 'laptops',         'description' => 'High-performance laptops for work, gaming, and everyday use.',    'image' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=400&h=400&fit=crop'],
                ['name' => 'Headphones',      'slug' => 'headphones',      'description' => 'Wired and wireless headphones and earbuds for premium audio.',    'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400&h=400&fit=crop'],
                ['name' => 'Cameras',         'slug' => 'cameras',         'description' => 'DSLR, mirrorless, and compact cameras for photography lovers.',   'image' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=400&h=400&fit=crop'],
                ['name' => 'Televisions',     'slug' => 'televisions',     'description' => 'Smart TVs and displays in all sizes for entertainment.',          'image' => 'https://images.unsplash.com/photo-1593305841991-05c297ba4575?w=400&h=400&fit=crop'],
            ],
            'clothing-fashion' => [
                ['name' => "Men's Clothing",  'slug' => 'mens-clothing',   'description' => 'Shirts, trousers, suits, and casual wear for men.',               'image' => 'https://images.unsplash.com/photo-1617137968427-85924c800a22?w=400&h=400&fit=crop'],
                ['name' => "Women's Clothing",'slug' => 'womens-clothing', 'description' => 'Dresses, tops, ethnic wear, and western styles for women.',       'image' => 'https://images.unsplash.com/photo-1567401893414-76b7b1e5a7a5?w=400&h=400&fit=crop'],
                ['name' => "Kids' Clothing",  'slug' => 'kids-clothing',   'description' => 'Comfortable and stylish clothing for boys and girls.',             'image' => 'https://images.unsplash.com/photo-1522771930-78848d9293e8?w=400&h=400&fit=crop'],
                ['name' => 'Footwear',        'slug' => 'footwear',        'description' => 'Shoes, sandals, boots, and sneakers for all occasions.',           'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400&h=400&fit=crop'],
                ['name' => 'Accessories',     'slug' => 'accessories',     'description' => 'Bags, belts, wallets, sunglasses, and fashion accessories.',       'image' => 'https://images.unsplash.com/photo-1523779917675-b6ed3a42a561?w=400&h=400&fit=crop'],
            ],
            'home-kitchen' => [
                ['name' => 'Cookware',               'slug' => 'cookware',             'description' => 'Pans, pots, pressure cookers, and bakeware.',           'image' => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=400&h=400&fit=crop'],
                ['name' => 'Bedding',                'slug' => 'bedding',              'description' => 'Bed sheets, pillows, duvets, and comforters.',           'image' => 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=400&h=400&fit=crop'],
                ['name' => 'Storage & Organisation', 'slug' => 'storage-organisation', 'description' => 'Shelves, boxes, and organisers for a tidy home.',       'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=400&fit=crop'],
                ['name' => 'Lighting',               'slug' => 'lighting',             'description' => 'Indoor and outdoor lighting solutions for every space.',  'image' => 'https://images.unsplash.com/photo-1524484485831-a92ffc0de03f?w=400&h=400&fit=crop'],
                ['name' => 'Cleaning Supplies',      'slug' => 'cleaning-supplies',    'description' => 'Mops, vacuum cleaners, detergents, and cleaning tools.', 'image' => 'https://images.unsplash.com/photo-1563453392212-326f5e854473?w=400&h=400&fit=crop'],
            ],
            'sports-outdoors' => [
                ['name' => 'Gym Equipment',    'slug' => 'gym-equipment',    'description' => 'Dumbbells, barbells, treadmills, and home gym gear.',    'image' => 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=400&h=400&fit=crop'],
                ['name' => 'Cycling',          'slug' => 'cycling',          'description' => 'Bicycles, helmets, gloves, and cycling accessories.',    'image' => 'https://images.unsplash.com/photo-1558981403-c5f9899a28bc?w=400&h=400&fit=crop'],
                ['name' => 'Running',          'slug' => 'running',          'description' => 'Running shoes, apparel, and hydration gear.',             'image' => 'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?w=400&h=400&fit=crop'],
                ['name' => 'Yoga & Pilates',   'slug' => 'yoga-pilates',     'description' => 'Yoga mats, blocks, straps, and pilates equipment.',      'image' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=400&h=400&fit=crop'],
                ['name' => 'Outdoor Camping',  'slug' => 'outdoor-camping',  'description' => 'Tents, sleeping bags, torches, and survival gear.',      'image' => 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?w=400&h=400&fit=crop'],
            ],
            'beauty-personal-care' => [
                ['name' => 'Skincare',    'slug' => 'skincare',    'description' => 'Moisturisers, serums, sunscreens, and face masks.',   'image' => 'https://images.unsplash.com/photo-1556228578-0d85b1a4d571?w=400&h=400&fit=crop'],
                ['name' => 'Haircare',    'slug' => 'haircare',    'description' => 'Shampoos, conditioners, hair oils, styling products.', 'image' => 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?w=400&h=400&fit=crop'],
                ['name' => 'Fragrances',  'slug' => 'fragrances',  'description' => 'Perfumes and body mists for men and women.',           'image' => 'https://images.unsplash.com/photo-1541643600914-78b084683702?w=400&h=400&fit=crop'],
                ['name' => 'Makeup',      'slug' => 'makeup',      'description' => 'Foundation, lipstick, eyeshadow, makeup essentials.',  'image' => 'https://images.unsplash.com/photo-1512496015851-a90fb38ba796?w=400&h=400&fit=crop'],
                ['name' => 'Oral Care',   'slug' => 'oral-care',   'description' => 'Toothbrushes, toothpastes, mouthwash, dental care.',  'image' => 'https://images.unsplash.com/photo-1571942676516-bcab84649e44?w=400&h=400&fit=crop'],
            ],
            'books-stationery' => [
                ['name' => 'Fiction',        'slug' => 'fiction',      'description' => 'Novels, short stories, and fantasy books.',                  'image' => 'https://images.unsplash.com/photo-1535398089889-dd807df1dfaa?w=400&h=400&fit=crop'],
                ['name' => 'Non-Fiction',    'slug' => 'non-fiction',  'description' => 'Self-help, biographies, history, educational books.',        'image' => 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=400&h=400&fit=crop'],
                ['name' => 'Notebooks',      'slug' => 'notebooks',    'description' => 'Journals, diaries, and spiral notebooks.',                  'image' => 'https://images.unsplash.com/photo-1531346878377-a5be20888e57?w=400&h=400&fit=crop'],
                ['name' => 'Pens & Pencils', 'slug' => 'pens-pencils', 'description' => 'Ballpoint pens, fountain pens, coloured pencils, markers.', 'image' => 'https://images.unsplash.com/photo-1585336261022-680e295ce3fe?w=400&h=400&fit=crop'],
                ['name' => 'Art Supplies',   'slug' => 'art-supplies', 'description' => 'Canvases, paints, brushes, and sketching tools.',           'image' => 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?w=400&h=400&fit=crop'],
            ],
            'toys-games' => [
                ['name' => 'Action Figures',      'slug' => 'action-figures',      'description' => 'Superheroes, anime, and movie character figurines.', 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=400&fit=crop'],
                ['name' => 'Board Games',         'slug' => 'board-games',         'description' => 'Strategy and family board games for all ages.',      'image' => 'https://images.unsplash.com/photo-1611996575749-79a3a250f948?w=400&h=400&fit=crop'],
                ['name' => 'Puzzles',             'slug' => 'puzzles',             'description' => 'Jigsaw puzzles, 3D puzzles, and brain teasers.',     'image' => 'https://images.unsplash.com/photo-1609770231080-e321deccc34c?w=400&h=400&fit=crop'],
                ['name' => 'Remote Control Toys', 'slug' => 'remote-control-toys', 'description' => 'RC cars, drones, and boats for fun and hobby.',     'image' => 'https://images.unsplash.com/photo-1563460716037-460a3ad24ba9?w=400&h=400&fit=crop'],
                ['name' => 'Educational Toys',    'slug' => 'educational-toys',    'description' => 'STEM kits, building blocks, and learning games.',    'image' => 'https://images.unsplash.com/photo-1587654780291-39c9404d746b?w=400&h=400&fit=crop'],
            ],
            'automotive' => [
                ['name' => 'Car Accessories', 'slug' => 'car-accessories', 'description' => 'Seat covers, dash cams, car chargers, and organisers.', 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=400&fit=crop'],
                ['name' => 'Tyres & Wheels',  'slug' => 'tyres-wheels',    'description' => 'Tyres, alloy wheels, and tyre care products.',          'image' => 'https://images.unsplash.com/photo-1580273916550-e323be2ae537?w=400&h=400&fit=crop'],
                ['name' => 'Tools & Equipment','slug' => 'tools-equipment', 'description' => 'Car jacks, spanners, tyre inflators, repair kits.',    'image' => 'https://images.unsplash.com/photo-1504222490345-c075b626c359?w=400&h=400&fit=crop'],
                ['name' => 'Car Care',        'slug' => 'car-care',        'description' => 'Car wash, wax, polishes, and detailing products.',      'image' => 'https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=400&h=400&fit=crop'],
                ['name' => 'Bike Parts',      'slug' => 'bike-parts',      'description' => 'Motorcycle helmets, gloves, and spare parts.',          'image' => 'https://images.unsplash.com/photo-1558981001-5864b3250a69?w=400&h=400&fit=crop'],
            ],
            'health-wellness' => [
                ['name' => 'Vitamins',           'slug' => 'vitamins',           'description' => 'Multivitamins, Vitamin C, D, and B12 supplements.',         'image' => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=400&h=400&fit=crop'],
                ['name' => 'Protein Supplements','slug' => 'protein-supplements','description' => 'Whey protein, plant protein, and mass gainers.',             'image' => 'https://images.unsplash.com/photo-1593095948071-474c5cc2989d?w=400&h=400&fit=crop'],
                ['name' => 'Medical Devices',    'slug' => 'medical-devices',    'description' => 'Blood pressure monitors, glucometers, thermometers.',        'image' => 'https://images.unsplash.com/photo-1530026405186-ed1f139313f8?w=400&h=400&fit=crop'],
                ['name' => 'First Aid',          'slug' => 'first-aid',          'description' => 'First aid kits, bandages, antiseptics, and wound care.',    'image' => 'https://images.unsplash.com/photo-1603398938378-e54eab446dde?w=400&h=400&fit=crop'],
                ['name' => 'Herbal Products',    'slug' => 'herbal-products',    'description' => 'Ayurvedic, herbal, and natural wellness supplements.',       'image' => 'https://images.unsplash.com/photo-1540420773420-3366772f4999?w=400&h=400&fit=crop'],
            ],
            'furniture-decor' => [
                ['name' => 'Sofas',         'slug' => 'sofas',         'description' => 'Fabric, leather, and sectional sofas for your living room.',  'image' => 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=400&h=400&fit=crop'],
                ['name' => 'Beds',          'slug' => 'beds',          'description' => 'Single, double, king, and queen-size beds with storage.',     'image' => 'https://images.unsplash.com/photo-1505693314120-0d443867891c?w=400&h=400&fit=crop'],
                ['name' => 'Wardrobes',     'slug' => 'wardrobes',     'description' => 'Sliding, hinged, and walk-in wardrobes for smart storage.',  'image' => 'https://images.unsplash.com/photo-1595428774223-ef52624120d2?w=400&h=400&fit=crop'],
                ['name' => 'Dining Tables', 'slug' => 'dining-tables', 'description' => 'Wooden, glass, and metal dining tables for every home.',     'image' => 'https://images.unsplash.com/photo-1615968679312-9bda03eda1e7?w=400&h=400&fit=crop'],
                ['name' => 'Wall Decor',    'slug' => 'wall-decor',    'description' => 'Paintings, mirrors, clocks, and wall art for your space.',   'image' => 'https://images.unsplash.com/photo-1513519245088-0e12902e35ca?w=400&h=400&fit=crop'],
            ],
        ];

        $total = 0;

        foreach ($subcategoriesMap as $categorySlug => $subcategories) {
            $category = Category::where('slug', $categorySlug)->first();

            if (! $category) {
                $this->command->warn("⚠️  Category '{$categorySlug}' not found, skipping...");
                continue;
            }

            foreach ($subcategories as $sub) {
                Subcategory::create([
                    'category_id' => $category->id,
                    'name'        => $sub['name'],
                    'slug'        => $sub['slug'],
                    'description' => $sub['description'],
                    'image'       => $sub['image'],
                    'is_active'   => true,
                ]);
                $total++;
            }
        }

        $this->command->info("✅ Subcategories seeded successfully ({$total} records).");
    }
}
