<?php

namespace Database\Factories;

use App\Models\City;
use App\Models\Company;
use App\Models\Continent;
use App\Models\Country;
use App\Models\Coverage;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Carbon;

class CoverageFactory extends Factory
{
    protected $model = Coverage::class;

    public function definition(): array
    {
        $coverageable = $this->faker->randomElement([
            City::class,
            Country::class,
            Continent::class
        ]);

        return [
            'company_id' => Company::factory()->create()->id,
            'coverageable_type' => array_search($coverageable, Relation::$morphMap),
            'coverageable_id' => $coverageable::factory(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
