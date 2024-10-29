<?php

namespace Database\Factories;

use App\Models\BuyerPublication;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class BuyerPublicationFactory extends Factory
{
    protected $model = BuyerPublication::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'buyer_publication_id' => null,
            'content' => $this->faker->word(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
