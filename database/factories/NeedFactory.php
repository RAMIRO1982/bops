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
}
