<?php

namespace Database\Factories;

use App\Models\SupplierRequest;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class SupplierRequestFactory extends Factory
{
    protected $model = SupplierRequest::class;

    public function definition(): array
    {
        return [
            'user_id' => $this->faker->randomNumber(),
            'segment_id' => $this->faker->randomNumber(),
            'phone' => $this->faker->phoneNumber(),
            'description' => $this->faker->text(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
