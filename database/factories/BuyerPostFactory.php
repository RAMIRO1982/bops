<?php

namespace Database\Factories;

use App\Models\BuyerPost;
use App\Models\BuyerPublication;
use App\Models\SupplierRequest;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class BuyerPostFactory extends Factory
{
    protected $model = BuyerPost::class;

    public function definition(): array
    {
        $postable = $this->faker->randomElement([
            BuyerPublication::class,
            SupplierRequest::class,
        ]);

        return [
            'postable_id' => $postable,
            'postable_type' => $postable::factory()->create()->id,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
