<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Subcategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $name = $this->faker->unique()->words($this->faker->numberBetween(2, 4), true);
        $name = ucwords($name);

        return [
            'subcategory_id' => Subcategory::factory(),
            'name'           => $name,
            'slug'           => Str::slug($name) . '-' . $this->faker->unique()->numberBetween(100, 9999),
            'description'    => $this->faker->paragraph(3),
            'price'          => $this->faker->randomFloat(2, 50, 99999),
            'stock'          => $this->faker->numberBetween(0, 500),
            'is_active'      => $this->faker->boolean(85),
        ];
    }

    /**
     * State: in-stock product.
     */
    public function inStock(): static
    {
        return $this->state([
            'stock'     => $this->faker->numberBetween(10, 500),
            'is_active' => true,
        ]);
    }

    /**
     * State: out-of-stock product.
     */
    public function outOfStock(): static
    {
        return $this->state(['stock' => 0]);
    }

    /**
     * State: premium product (higher price range).
     */
    public function premium(): static
    {
        return $this->state([
            'price' => $this->faker->randomFloat(2, 10000, 99999),
        ]);
    }

    /**
     * State: budget product (lower price range).
     */
    public function budget(): static
    {
        return $this->state([
            'price' => $this->faker->randomFloat(2, 50, 999),
        ]);
    }
}
