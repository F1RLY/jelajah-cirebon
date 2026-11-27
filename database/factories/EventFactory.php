<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    protected $model = Event::class;

    public function definition(): array
    {
        $title = fake()->unique()->sentence(5);

        return [
            'title' => $title,
            'slug' => str()->slug($title),
            'description' => fake()->paragraphs(2, true),
            'image' => null,
            'region' => fake()->randomElement(['Kota Cirebon', 'Kabupaten Cirebon']),
            'location' => fake()->city(),
            'event_date' => fake()->dateTimeBetween('+1 week', '+6 months'),
            'status' => 'draft',
        ];
    }
}
