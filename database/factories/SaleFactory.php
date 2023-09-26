<?php

namespace Database\Factories;

use App\Models\Sale;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class SaleFactory extends Factory
{
    protected $model = Sale::class;

    public function definition(): array
    {
        return [
            'detail' => $this->faker->unique()->randomElement(['<10.000', '10.000 - 100.000', '100.000 - 500.000', '500.000 - 1.000.000', '1.000.000 - 5.000.000', '>5M']),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
