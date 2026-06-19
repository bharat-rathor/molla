<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Subcategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $productsMap = [
            'mobile-phones' => [
                ['name' => 'Samsung Galaxy S24 Ultra',   'price' => 124999, 'stock' => 50,  'description' => '200MP camera, 12GB RAM, 6.8-inch Dynamic AMOLED display with S Pen.', 'image' => 'https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?w=400&h=400&fit=crop'],
                ['name' => 'Apple iPhone 15 Pro Max',    'price' => 159900, 'stock' => 30,  'description' => 'A17 Pro chip, titanium design, 48MP camera system, USB-C.', 'image' => 'https://images.unsplash.com/photo-1695048133142-1a20484d2569?w=400&h=400&fit=crop'],
                ['name' => 'OnePlus 12R',                'price' => 39999,  'stock' => 80,  'description' => 'Snapdragon 8 Gen 2, 100W fast charging, 50MP Sony camera.', 'image' => 'https://images.unsplash.com/photo-1592899677977-9c10ca588bbd?w=400&h=400&fit=crop'],
            ],
            'laptops' => [
                ['name' => 'Apple MacBook Air M3',       'price' => 114900, 'stock' => 25,  'description' => 'M3 chip, 8GB RAM, 256GB SSD, 18-hour battery life.', 'image' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=400&h=400&fit=crop'],
                ['name' => 'Dell XPS 15',                'price' => 139990, 'stock' => 20,  'description' => 'Intel Core i9, 32GB RAM, NVIDIA RTX 4060, 3.5K OLED display.', 'image' => 'https://images.unsplash.com/photo-1593642632559-0c6d3fc62b89?w=400&h=400&fit=crop'],
                ['name' => 'HP Pavilion 15',             'price' => 54990,  'stock' => 60,  'description' => 'Intel Core i5, 16GB RAM, 512GB SSD, Full HD IPS display.', 'image' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=400&h=400&fit=crop'],
            ],
            'headphones' => [
                ['name' => 'Sony WH-1000XM5',            'price' => 29990,  'stock' => 100, 'description' => 'Industry-leading noise cancellation, 30hr battery, multipoint connection.', 'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400&h=400&fit=crop'],
                ['name' => 'Apple AirPods Pro 2nd Gen',  'price' => 24900,  'stock' => 75,  'description' => 'Active noise cancellation, Adaptive Audio, H2 chip.', 'image' => 'https://images.unsplash.com/photo-1588423771073-b8903fbb85b5?w=400&h=400&fit=crop'],
                ['name' => 'boAt Rockerz 550',           'price' => 1499,   'stock' => 200, 'description' => 'Upto 20 hours playback, 40mm drivers, Bluetooth 5.0.', 'image' => 'https://images.unsplash.com/photo-1491927570842-0261e477d937?w=400&h=400&fit=crop'],
            ],
            'mens-clothing' => [
                ["name" => "Levi's 511 Slim Fit Jeans",  'price' => 3999,   'stock' => 150, 'description' => 'Slim fit, stretch denim, classic 5-pocket styling.', 'image' => 'https://images.unsplash.com/photo-1604176354204-9268737828e4?w=400&h=400&fit=crop'],
                ['name' => 'Allen Solly Formal Shirt',   'price' => 1799,   'stock' => 200, 'description' => 'Regular fit, solid cotton blend, full sleeves.', 'image' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=400&h=400&fit=crop'],
                ['name' => 'Nike Dri-FIT T-Shirt',       'price' => 1995,   'stock' => 300, 'description' => 'Moisture-wicking fabric, lightweight, athletic fit.', 'image' => 'https://images.unsplash.com/photo-1618354691373-d851c5c3a990?w=400&h=400&fit=crop'],
            ],
            'womens-clothing' => [
                ['name' => 'Libas Anarkali Kurta Set',   'price' => 1599,   'stock' => 120, 'description' => 'Floral print, flared kurta with palazzo pants, ethnic festive wear.', 'image' => 'https://images.unsplash.com/photo-1567401893414-76b7b1e5a7a5?w=400&h=400&fit=crop'],
                ['name' => 'H&M Linen Blend Blazer',     'price' => 3999,   'stock' => 90,  'description' => 'Relaxed fit, notch lapels, single button closure.', 'image' => 'https://images.unsplash.com/photo-1551488831-00ddcb6c6bd3?w=400&h=400&fit=crop'],
                ['name' => 'Zara Midi Wrap Dress',       'price' => 4990,   'stock' => 70,  'description' => 'Floral print, V-neckline, long sleeves, elegant look.', 'image' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=400&h=400&fit=crop'],
            ],
            'footwear' => [
                ['name' => 'Nike Air Max 270',           'price' => 12995,  'stock' => 80,  'description' => 'Max Air heel unit, breathable mesh upper, lightweight foam.', 'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400&h=400&fit=crop'],
                ['name' => 'Red Tape Formal Oxford',     'price' => 2499,   'stock' => 100, 'description' => 'Genuine leather upper, cushioned footbed, lace-up closure.', 'image' => 'https://images.unsplash.com/photo-1449505278894-297fdb3edbc1?w=400&h=400&fit=crop'],
                ['name' => 'Woodland Trekking Boots',    'price' => 5495,   'stock' => 60,  'description' => 'Water-resistant, rubber outsole, ankle support for rough terrain.', 'image' => 'https://images.unsplash.com/photo-1520639888713-7851133b1ed0?w=400&h=400&fit=crop'],
            ],
            'cookware' => [
                ['name' => 'Prestige Hard Anodised Kadai','price' => 1295,  'stock' => 150, 'description' => '3-litre capacity, anti-stick coating, hard anodised aluminium.', 'image' => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=400&h=400&fit=crop'],
                ['name' => 'Hawkins Pressure Cooker 5L', 'price' => 2499,   'stock' => 200, 'description' => 'Stainless steel inner lid, 5-litre capacity, suitable for induction.', 'image' => 'https://images.unsplash.com/photo-1585515320310-259814833e62?w=400&h=400&fit=crop'],
                ['name' => 'Pigeon Non-Stick Tawa',      'price' => 599,    'stock' => 300, 'description' => '280mm diameter, PFOA-free non-stick coating, aluminium base.', 'image' => 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=400&h=400&fit=crop'],
            ],
            'bedding' => [
                ['name' => 'Spaces Hygro Cotton Bed Sheet','price' => 1799, 'stock' => 100, 'description' => '100% cotton, 300 thread count, king size with 2 pillow covers.', 'image' => 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=400&h=400&fit=crop'],
                ['name' => 'Story@Home Microfibre Duvet', 'price' => 1299,  'stock' => 80,  'description' => 'All-season duvet, microfibre filling, soft shell fabric.', 'image' => 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?w=400&h=400&fit=crop'],
                ['name' => 'Sleepsia Memory Foam Pillow', 'price' => 999,   'stock' => 200, 'description' => 'Cervical support, breathable cover, standard size.', 'image' => 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=400&h=400&fit=crop'],
            ],
            'gym-equipment' => [
                ['name' => 'Kore PVC Dumbbell Set 20kg', 'price' => 1799,   'stock' => 60,  'description' => 'PVC coated, chrome centre rod, includes 2 handles and weights.', 'image' => 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=400&h=400&fit=crop'],
                ['name' => 'PowerMax Fitness Treadmill',  'price' => 34999,  'stock' => 15,  'description' => '2.5HP motor, 12 preset programs, LCD display, max speed 14km/h.', 'image' => 'https://images.unsplash.com/photo-1571902943202-507ec2618e8f?w=400&h=400&fit=crop'],
                ['name' => 'Boldfit Resistance Bands Set','price' => 499,    'stock' => 500, 'description' => 'Set of 5, different resistance levels, latex free, door anchor included.', 'image' => 'https://images.unsplash.com/photo-1598289431512-b97b0917affc?w=400&h=400&fit=crop'],
            ],
            'yoga-pilates' => [
                ['name' => 'Boldfit Yoga Mat 6mm',       'price' => 699,    'stock' => 300, 'description' => 'Anti-slip surface, 6mm thickness, includes carry strap.', 'image' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=400&h=400&fit=crop'],
                ['name' => 'Strauss Yoga Block Set',     'price' => 549,    'stock' => 200, 'description' => 'EVA foam, set of 2, non-slip surface, ideal for beginners.', 'image' => 'https://images.unsplash.com/photo-1575052814086-f385e2e2ad1b?w=400&h=400&fit=crop'],
                ['name' => 'Sarvfit Pilates Ring',       'price' => 799,    'stock' => 150, 'description' => '15-inch magic ring, dual grip handles, builds core strength.', 'image' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?w=400&h=400&fit=crop'],
            ],
            'skincare' => [
                ['name' => 'Minimalist 10% Niacinamide Serum','price' => 599,'stock' => 400,'description' => 'Reduces blemishes, controls oil, improves skin texture, 30ml.', 'image' => 'https://images.unsplash.com/photo-1556228578-0d85b1a4d571?w=400&h=400&fit=crop'],
                ['name' => 'Dot & Key Vitamin C Moisturiser', 'price' => 695,'stock' => 300,'description' => 'SPF 35, brightening, lightweight gel-cream formula.', 'image' => 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=400&h=400&fit=crop'],
                ['name' => 'Neutrogena Sunscreen SPF 50+',    'price' => 399,'stock' => 500,'description' => 'Broad spectrum UVA/UVB protection, non-greasy, 88ml.', 'image' => 'https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?w=400&h=400&fit=crop'],
            ],
            'haircare' => [
                ['name' => 'Dove Intense Repair Shampoo','price' => 399,    'stock' => 500, 'description' => '650ml, keratin actives, repairs damaged hair from root to tip.', 'image' => 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?w=400&h=400&fit=crop'],
                ['name' => 'Mamaearth Onion Hair Oil',   'price' => 349,    'stock' => 400, 'description' => 'With redensyl, reduces hair fall, nourishes scalp, 150ml.', 'image' => 'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?w=400&h=400&fit=crop'],
                ["name" => "L'Oreal Elvive Hair Mask",   'price' => 499,    'stock' => 200, 'description' => 'Extraordinary Oil, deep nourishment mask for dry hair, 300ml.', 'image' => 'https://images.unsplash.com/photo-1531710570-c65ee5cf1bf4?w=400&h=400&fit=crop'],
            ],
            'fiction' => [
                ['name' => 'Atomic Habits by James Clear', 'price' => 499,  'stock' => 500, 'description' => 'Proven framework for building good habits and breaking bad ones.', 'image' => 'https://images.unsplash.com/photo-1535398089889-dd807df1dfaa?w=400&h=400&fit=crop'],
                ['name' => 'The Alchemist by Paulo Coelho','price' => 299,  'stock' => 600, 'description' => 'A magical story about following your dream and listening to your heart.', 'image' => 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=400&h=400&fit=crop'],
                ['name' => 'Ikigai by Hector Garcia',      'price' => 349,  'stock' => 400, 'description' => 'The Japanese secret to a long and happy life.', 'image' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?w=400&h=400&fit=crop'],
            ],
            'notebooks' => [
                ['name' => 'Paperkraft A5 Notebook',     'price' => 199,    'stock' => 1000,'description' => 'A5 size, 200 pages, 80gsm paper, hard cover, ruled.', 'image' => 'https://images.unsplash.com/photo-1531346878377-a5be20888e57?w=400&h=400&fit=crop'],
                ['name' => 'Classmate Spiral Diary',     'price' => 149,    'stock' => 800, 'description' => 'A5 size, 160 pages, spiral binding, perforated pages.', 'image' => 'https://images.unsplash.com/photo-1517842645767-c639042777db?w=400&h=400&fit=crop'],
                ['name' => 'Leuchtturm1917 Journal',     'price' => 1299,   'stock' => 100, 'description' => 'A5 Hardcover, 249 numbered pages, dot grid, indexed.', 'image' => 'https://images.unsplash.com/photo-1501504905252-473c47e087f8?w=400&h=400&fit=crop'],
            ],
            'board-games' => [
                ['name' => 'Catan Board Game',           'price' => 3499,   'stock' => 60,  'description' => 'Award-winning strategy game for 3-4 players, ages 10+.', 'image' => 'https://images.unsplash.com/photo-1611996575749-79a3a250f948?w=400&h=400&fit=crop'],
                ['name' => 'Ludo Classic Board Game',    'price' => 299,    'stock' => 500, 'description' => 'Classic Indian board game, wooden pieces, 2-4 players.', 'image' => 'https://images.unsplash.com/photo-1606503153255-59d5b67a52f9?w=400&h=400&fit=crop'],
                ['name' => 'Jenga Classic Game',         'price' => 899,    'stock' => 200, 'description' => 'The original wood block stacking game for family fun.', 'image' => 'https://images.unsplash.com/photo-1567359781514-3b964e2b04d6?w=400&h=400&fit=crop'],
            ],
            'vitamins' => [
                ['name' => 'HealthKart Multivitamin',    'price' => 699,    'stock' => 500, 'description' => '60 tablets, complete daily multivitamin for men and women.', 'image' => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=400&h=400&fit=crop'],
                ['name' => 'Fast&Up Vitamin C 1000mg',  'price' => 449,    'stock' => 300, 'description' => 'Effervescent tablets, immune support, orange flavour, 20 tabs.', 'image' => 'https://images.unsplash.com/photo-1550572017-edd951aa8f72?w=400&h=400&fit=crop'],
                ['name' => 'Carbamide Forte Vitamin D3','price' => 299,    'stock' => 400, 'description' => '2000 IU, bone health, immune support, 60 vegetarian capsules.', 'image' => 'https://images.unsplash.com/photo-1559757175-5700dde675bc?w=400&h=400&fit=crop'],
            ],
            'protein-supplements' => [
                ['name' => 'MuscleBlaze Whey Protein 1kg',        'price' => 1799, 'stock' => 200, 'description' => '24g protein per serving, chocolate flavour, 30 servings.', 'image' => 'https://images.unsplash.com/photo-1593095948071-474c5cc2989d?w=400&h=400&fit=crop'],
                ['name' => 'Optimum Nutrition Gold Standard Whey', 'price' => 3999, 'stock' => 100, 'description' => '25g protein, 5.5g BCAAs, double rich chocolate, 2.27kg.', 'image' => 'https://images.unsplash.com/photo-1579722820308-d74e571900a9?w=400&h=400&fit=crop'],
                ['name' => 'Nakpro Plant Protein 500g',            'price' => 999,  'stock' => 150, 'description' => 'Pea + Brown Rice protein, vegan, vanilla flavour, 20 servings.', 'image' => 'https://images.unsplash.com/photo-1546483875-ad9014c88eba?w=400&h=400&fit=crop'],
            ],
            'sofas' => [
                ['name' => 'Wakefit L-Shape Sectional Sofa', 'price' => 29999, 'stock' => 10, 'description' => '5-seater L-shaped, premium fabric, wooden legs, grey colour.', 'image' => 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=400&h=400&fit=crop'],
                ['name' => 'Urban Ladder Orwell 3-Seater',   'price' => 42999, 'stock' => 8,  'description' => 'Scandinavian design, solid wood frame, dark grey fabric.', 'image' => 'https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e?w=400&h=400&fit=crop'],
                ['name' => 'Duroflex Duro Sofa 2-Seater',    'price' => 18999, 'stock' => 15, 'description' => 'Leatherette upholstery, pocket spring cushions, espresso brown.', 'image' => 'https://images.unsplash.com/photo-1540574163026-643ea20ade25?w=400&h=400&fit=crop'],
            ],
            'beds' => [
                ['name' => 'Wakefit Queen Bed with Storage', 'price' => 24999, 'stock' => 12, 'description' => 'Solid wood, hydraulic storage lift, wenge finish, queen size.', 'image' => 'https://images.unsplash.com/photo-1505693314120-0d443867891c?w=400&h=400&fit=crop'],
                ['name' => 'Nilkamal Flexi King Size Bed',   'price' => 15999, 'stock' => 20, 'description' => 'Engineered wood, headboard with storage, easy assembly.', 'image' => 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?w=400&h=400&fit=crop'],
                ['name' => 'Durian Solace Single Bed',       'price' => 9999,  'stock' => 30, 'description' => 'Solid sheesham wood, traditional design, brown finish.', 'image' => 'https://images.unsplash.com/photo-1536349788264-1b816db3cc13?w=400&h=400&fit=crop'],
            ],
            'car-accessories' => [
                ['name' => 'Vantrue N4 Dash Cam',        'price' => 12999,  'stock' => 40,  'description' => '4K front + 2.5K cabin + 1080P rear, GPS, parking mode.', 'image' => 'https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?w=400&h=400&fit=crop'],
                ['name' => 'Autofy Seat Cover Set',       'price' => 1699,   'stock' => 200, 'description' => 'Universal fit, leatherette, complete set for front and rear.', 'image' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=400&h=400&fit=crop'],
                ['name' => 'Portronics Car Power Socket', 'price' => 499,    'stock' => 500, 'description' => 'Dual USB + Type-C, 65W fast charge, 12/24V compatibility.', 'image' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=400&h=400&fit=crop'],
            ],
        ];

        $total = 0;

        foreach ($productsMap as $subcategorySlug => $products) {
            $subcategory = Subcategory::where('slug', $subcategorySlug)->first();

            if (! $subcategory) {
                $this->command->warn("⚠️  Subcategory '{$subcategorySlug}' not found, skipping...");
                continue;
            }

            foreach ($products as $productData) {
                Product::create([
                    'subcategory_id' => $subcategory->id,
                    'name'           => $productData['name'],
                    'slug'           => Str::slug($productData['name']) . '-' . $subcategory->id,
                    'description'    => $productData['description'],
                    'image'          => $productData['image'],
                    'price'          => $productData['price'],
                    'stock'          => $productData['stock'],
                    'is_active'      => true,
                ]);
                $total++;
            }
        }

        $this->command->info("✅ Products seeded successfully ({$total} records).");
    }
}
