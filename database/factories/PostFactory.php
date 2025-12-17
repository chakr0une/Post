<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'title' => fake()->sentence(6),
            'flairs' => fake()->randomElement([
                'Discussion',
                'Question',
                'News',
                'Guide',
                'Resource',
                'Opinion',
                'Help',
                'Showcase',
                'Announcement',
                'Feedback'
            ]),
            'body' => fake()->paragraphs(3, true), // generates 3 paragraphs as a single string
        ];
    }
}
