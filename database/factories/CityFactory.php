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
        $countries = Country::all();
        $countriesCount = $countries->count() -1;

        return [
            'name' => $this->faker->unique()->randomElement(['Bogotá', 'Barranquilla', 'Medellín', 'Cali', 'Ciudad de México', 'Broomfield', 'San José', 'Lisboa', 'Milán', 'San Francisco', 'Duitama']),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
            'country_id' => $countries[random_int(0, $countriesCount)]->id,
        ];
    }
}
