<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = $this->faker->sentence(4);

        return [
            'user_id' => User::factory(),
            'category_id' => CourseCategory::factory(),
            'title' => rtrim($title, '.'),
            'slug' => Course::generateSlug(rtrim($title, '.')),
            'subtitle' => $this->faker->sentence(),
            'description' => $this->faker->paragraphs(3, true),
            'duration' => $this->faker->numberBetween(10, 100).' horas',
            'level' => $this->faker->randomElement(['beginner', 'intermediate', 'advanced']),
            'language' => 'es',
            'requirements' => [$this->faker->sentence(), $this->faker->sentence()],
            'learning_points' => [$this->faker->sentence(), $this->faker->sentence()],
            'price' => $this->faker->randomFloat(2, 29, 199),
            'sale_price' => null,
            'pricing_type' => 'one-time',
            'status' => 'draft',
            'is_featured' => false,
            'is_vip' => false,
            'is_free' => false,
            'has_certificate' => true,
            'include_in_vip' => false,
            'rating' => $this->faker->randomFloat(1, 3.5, 5.0),
            'students_count' => $this->faker->numberBetween(0, 1000),
        ];
    }

    public function published(): static
    {
        return $this->state(['status' => 'published']);
    }

    public function free(): static
    {
        return $this->state([
            'is_free' => true,
            'price' => 0,
            'sale_price' => null,
        ]);
    }

    public function withSalePrice(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'sale_price' => $attributes['price'] * 0.7,
            ];
        });
    }
}
