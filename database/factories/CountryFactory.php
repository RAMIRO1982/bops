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
        $continents = Continent::all();
        $continentsCount = $continents->count() -1;

        return [
            'name' => $this->faker->unique()->randomElement(['Colombia', 'Estados Unidos', 'México', 'Costa Rica', 'Italia', 'Portugal']),
            'continent_id' => $continents[random_int(0, $continentsCount)]->id,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];
    }
}
