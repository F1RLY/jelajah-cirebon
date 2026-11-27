<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Culture;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Culture>
 */
class CultureFactory extends Factory
{
    protected $model = Culture::class;

    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);

        return [
            'category_id' => Category::factory(),
            'title' => $title,
            'slug' => str()->slug($title),
            'excerpt' => fake()->sentence(),
            'description' => fake()->paragraphs(2, true),
            'image' => null,
            'region' => fake()->randomElement(['Kota Cirebon', 'Kabupaten Cirebon']),
            'status' => 'draft',
        ];
    }
}
