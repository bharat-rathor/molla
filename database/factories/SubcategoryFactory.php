<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Subcategory>
 */
class SubcategoryFactory extends Factory
{
    protected $model = Subcategory::class;

    /**
     * Subcategory names mapped per category for realistic data.
     */
    private array $subcategoryNames = [
        'Mobile Phones', 'Laptops', 'Headphones', 'Cameras', 'Televisions',
        'Men\'s Clothing', 'Women\'s Clothing', 'Kids\' Clothing', 'Footwear', 'Accessories',
        'Cookware', 'Bedding', 'Storage & Organisation', 'Lighting', 'Cleaning Supplies',
        'Gym Equipment', 'Cycling', 'Running', 'Yoga & Pilates', 'Outdoor & Camping',
        'Skincare', 'Haircare', 'Fragrances', 'Makeup', 'Oral Care',
        'Fiction', 'Non-Fiction', 'Notebooks', 'Pens & Pencils', 'Art Supplies',
        'Action Figures', 'Board Games', 'Puzzles', 'Remote Control Toys', 'Educational Toys',
        'Car Accessories', 'Tyres & Wheels', 'Tools & Equipment', 'Car Care', 'Bike Parts',
        'Vitamins', 'Protein Supplements', 'Medical Devices', 'First Aid', 'Herbal Products',
        'Sofas', 'Beds', 'Wardrobes', 'Dining Tables', 'Wall Decor',
    ];

    public function definition(): array
    {
        $name = $this->faker->unique()->randomElement($this->subcategoryNames);

        return [
            'category_id' => Category::factory(),
            'name'        => $name,
            'slug'        => Str::slug($name),
            'description' => $this->faker->sentence(10),
            'is_active'   => $this->faker->boolean(90),
        ];
    }

    /**
     * State: active subcategory.
     */
    public function active(): static
    {
        return $this->state(['is_active' => true]);
    }

    /**
     * State: inactive subcategory.
     */
    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }
}
