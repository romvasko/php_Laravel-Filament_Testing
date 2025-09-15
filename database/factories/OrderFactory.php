<?php
namespace Database\Factories;


use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    protected $model = Order::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'phone' => $this->faker->phoneNumber,
            'product_id' => Product::factory(), // Assuming you have a Product factory
            'order_quantity' => $this->faker->numberBetween(1, 10),
            'order_cost' => $this->faker->numberBetween(100, 1000),
            'status' => $this->faker->randomElement(['Обработка', 'Доставка', 'Завершен']),
            'created_at' => $this->faker->dateTimeBetween('-5 year', 'now'),
            'updated_at' => $this->faker->dateTimeBetween('-5 year', 'now'),
        ];
    }
}
