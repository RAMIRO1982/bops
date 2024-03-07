<?php

namespace Database\Factories;

use App\Models\Industry;
use App\Models\Segment;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class SegmentFactory extends Factory
{
    protected $model = Segment::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->words(2, true),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
            'industry_id' => function () {
                return Industry::factory()->create()->id;
            }
        ];
    }
}
