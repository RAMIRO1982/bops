<?php

namespace Database\Factories;

use App\Models\City;
use App\Models\Continent;
use App\Models\Country;
use App\Models\Coverage;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class CoverageFactory extends Factory
{
    protected $model = Coverage::class;

    public function definition(): array
    {
        $coverageable = $this->faker->randomElement([
            City::class,
            Country::class,
            Continent::class,
        ]);

        return [
            'coverageable_type' => $coverageable,
            'coverageable_id' => $coverageable::factory()->create()->id,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
