<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected static $categories = [
        'Electronics', 'Clothing', 'Home & Garden', 'Sports & Outdoors',
        'Books', 'Beauty & Health', 'Toys & Games', 'Automotive',
        'Food & Grocery', 'Office Supplies', 'Music', 'Shoes',
        'Jewelry', 'Baby & Kids', 'Pet Supplies', 'Tools & Hardware',
    ];

    public function definition(): array
    {
        $name = fake()->unique()->randomElement(static::$categories);

        return [
            'name' => $name,
            'slug' => str($name)->slug(),
            'image' => "https://picsum.photos/seed/" . str($name)->slug() . "/640/480",
        ];
    }

    public function unsetUnique(): static
    {
        fake()->unique(reset: true);

        return $this;
    }
}
