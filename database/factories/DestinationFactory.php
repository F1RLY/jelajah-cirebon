<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Destination;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Destination>
 */
class DestinationFactory extends Factory
{
    protected $model = Destination::class;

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
            'address' => fake()->streetAddress(),
            'facilities' => 'Area parkir, toilet, ruang informasi',
            'ticket_info' => 'Informasi tiket mengikuti ketentuan pengelola.',
            'opening_hours' => 'Informasi jam operasional mengikuti ketentuan pengelola.',
            'latitude' => null,
            'longitude' => null,
            'status' => 'draft',
        ];
    }
}
