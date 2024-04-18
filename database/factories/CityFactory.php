<?php

namespace Database\Factories;

use App\Models\City;
use App\Models\Country;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class CityFactory extends Factory
{
    protected $model = City::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->city,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),

            'country_id' => function () {
                return Country::factory()->create()->id;
            },
        ];
    }
}
