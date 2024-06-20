<?php

namespace Database\Factories;

use App\Models\Need;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class NeedFactory extends Factory
{
    protected $model = Need::class;

    public function definition(): array
    {
        return [
            'description' => $this->faker->randomElement(['Discover sales leads B2B', 'Search of suppliers B2B']),
            'type' => $this->faker->randomElement(['buyer', 'seller']),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }

    public function buyer(): NeedFactory
    {
        return $this->state(function (array $attributes) {
            return [
                'type' => 'buyer',
                'description' => 'Search of suppliers B2B'
            ];
        });
    }

    public function seller(): NeedFactory
    {
        return $this->state(function (array $attributes) {
            return [
                'type' => 'seller',
                'description' => 'Discover sales leads B2B'
            ];
        });
    }
}
