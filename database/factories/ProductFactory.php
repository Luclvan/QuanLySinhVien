<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Store; // Import Guest để lấy ID

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
public function definition(): array
{
    return [
        'store_id' => Store::query()->inRandomOrder()->value('id') ?? Store::factory(),
        'name'          => $this->faker->name,                 // Tên người (Fullname)
        'description'     => $this->faker->paragraph,            // Đoạn văn dài (Description)
        'price'      => $this->faker->randomFloat(2, 10, 200), 
    ];
}
}
