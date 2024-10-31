<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class ReviewFactory extends Factory
{
    protected $model = Review::class;

    public function definition(): array
    {
        return [
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
            'product_service_rating' => $this->faker->numberBetween(0, 5),
            'punctuality' => $this->faker->numberBetween(0, 5),
            'communication' => $this->faker->numberBetween(0, 5),
            'value_for_money' => $this->faker->numberBetween(0, 5),
            'customer_support' => $this->faker->numberBetween(0, 5),
            'product_service_description' => $this->faker->sentence,
            'comments' => $this->faker->text,

            'company_id' => Company::factory(),
            'user_id' => User::factory(),
        ];
    }
}
