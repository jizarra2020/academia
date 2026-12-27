<?php

namespace Database\Factories;

use App\Models\CoursePackage;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CoursePackage>
 */
class CoursePackageFactory extends Factory
{
    protected $model = CoursePackage::class;

    public function definition(): array
    {
        $title = $this->faker->sentence(3);

        return [
            'user_id' => User::factory(),
            'title' => rtrim($title, '.'),
            'slug' => CoursePackage::generateSlug(rtrim($title, '.')),
            'description' => $this->faker->paragraph(),
            'image_path' => null,
            'price' => $this->faker->randomFloat(2, 29, 199),
            'sale_price' => null,
            'status' => 'draft',
            'is_active' => true,
        ];
    }

    public function published(): static
    {
        return $this->state(['status' => 'published']);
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
