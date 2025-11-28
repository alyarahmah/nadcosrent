<?php

namespace Database\Factories;

use App\Models\Costume;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Transaction::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $rentalDate = $this->faker->dateTimeBetween('-1 month', 'now');
        $returnDate = (clone $rentalDate)->modify('+'. $this->faker->numberBetween(3, 14) .' days');

        return [
            'user_id' => User::factory(),
            'costume_id' => Costume::factory(),
            'transaction_code' => 'TRX-' . Str::upper(Str::random(10)),
            'rental_date' => $rentalDate,
            'return_date' => $returnDate,
            'total_price' => $this->faker->randomFloat(2, 100000, 1000000),
            'status' => $this->faker->randomElement(['pending', 'paid', 'shipped', 'returned', 'completed', 'cancelled']),
        ];
    }
}