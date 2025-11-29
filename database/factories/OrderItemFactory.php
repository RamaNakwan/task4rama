<?php

namespace Database\Factories;
use App\Models\Order_Item;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class OrderItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {   $price =$this->faker->randomFloat(2, 5, 500);
        $quantity= $this->faker->numberBetween(1, 10);
        return [
            'order_id' => \App\Models\Order::factory(),
            'product_name' => $this->faker->word(),
            'quantity' => $this->faker->numberBetween(1, 10),
            'price' => $this->faker->randomFloat(2, 5, 500),

        ];
    }
}
