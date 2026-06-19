<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    protected $model = Category::class;

    /**
     * Sample category names for realistic e-commerce data.
     */
    private array $categoryNames = [
        'Electronics',
        'Clothing & Fashion',
        'Home & Kitchen',
        'Sports & Outdoors',
        'Beauty & Personal Care',
        'Books & Stationery',
        'Toys & Games',
        'Automotive',
        'Health & Wellness',
        'Furniture & Decor',
    ];

    public function definition(): array
    {
        $name = $this->faker->unique()->randomElement($this->categoryNames);

        return [
            'name'        => $name,
            'slug'        => Str::slug($name),
            'description' => $this->faker->sentence(12),
            'is_active'   => $this->faker->boolean(90), // 90% chance active
        ];
    }

    /**
     * State: active category.
     */
    public function active(): static
    {
        return $this->state(['is_active' => true]);
    }

    /**
     * State: inactive category.
     */
    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }
}
