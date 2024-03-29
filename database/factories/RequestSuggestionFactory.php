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
            'supplier_request_id' => function () {
                return \App\Models\SupplierRequest::factory()->create()->id;
            },
            'user_id' => function () {
                return \App\Models\User::factory()->create()->id;
            },
            'company' => $this->faker->company(),
            'phone' => $this->faker->phoneNumber(),
            'email' => $this->faker->unique()->safeEmail(),
            'website' => $this->faker->url,
            'known' => $this->faker->randomElement(['supplier', 'colleagues', 'ads']),
            'description' => $this->faker->text(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
