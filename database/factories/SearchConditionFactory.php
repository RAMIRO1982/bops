<?php

namespace Database\Factories;

use App\Models\SearchCondition;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class SearchConditionFactory extends Factory
{
    protected $model = SearchCondition::class;

    public function definition(): array
    {
        return [
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
            'conditionable_id' => $this->faker->randomNumber(),
            'conditionable_type' => $this->faker->word(),
            'condition' => $this->faker->word(),
        ];
    }
}
