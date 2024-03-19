<?php

namespace Database\Factories;

use App\Models\RequestSuggestion;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class RequestSuggestionFactory extends Factory
{
    protected $model = RequestSuggestion::class;

    public function definition(): array
    {
        return [
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
            'supplier_request_id' => $this->faker->randomNumber(),
            'company' => $this->faker->company(),
            'phone' => $this->faker->phoneNumber(),
            'email' => $this->faker->unique()->safeEmail(),
            'website' => $this->faker->word(),
            'known' => $this->faker->word(),
            'description' => $this->faker->text(),
        ];
    }
}
