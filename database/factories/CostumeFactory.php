<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Costume;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Costume>
 */
class CostumeFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Costume::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = $this->faker->words(3, true);
        return [
            'category_id' => Category::factory(),
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => $this->faker->paragraph(),
            'rental_price' => $this->faker->randomFloat(2, 50000, 500000),
            'status' => $this->faker->randomElement(['available', 'rented', 'maintenance']),
        ];
    }
}