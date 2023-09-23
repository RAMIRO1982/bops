<?php

namespace Database\Factories;

use App\Models\Continent;
use App\Models\Country;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class CountryFactory extends Factory
{
    protected $model = Country::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->country,
            'continent_id' => Continent::factory()->create()->id,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];
    }
}
