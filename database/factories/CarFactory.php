<?php

namespace Database\Factories;

use App\Models\CarModel;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Car>
 */
class CarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $carModel = CarModel::query()->inRandomOrder()->first();

        return [
            'brand_id' => $carModel->brand->id,
            'model_id' => $carModel->id,
            'user_id' => User::query()->inRandomOrder()->first()->id,
            'release_year' => fake()->numberBetween(2000, 2025),
            'mileage' => fake()->numberBetween(1000, 10000),
            'color' => fake()->colorName(),
        ];
    }
}
