<?php

namespace Database\Factories;

use App\Models\Segment;
use App\Models\SupplierRequest;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class SupplierRequestFactory extends Factory
{
    protected $model = SupplierRequest::class;

    public function definition(): array
    {
        return [
            'user_id' => $this->faker->randomNumber(),
            'segment_id' => function () {
                return Segment::factory()->create()->id;
            },
            'description' => $this->faker->text(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
            'required_product' => $this->faker->word(),
            'purchase_email' => $this->faker->safeEmail(),
            'request_type' => $this->faker->randomElement(['urgent_purchase', 'priority_purchase', 'regular_purchase', 'supplier_prospecting', 'market_quotation', 'bidding_process']),
            'network_buyers' => $this->faker->boolean(),
            'related_suppliers' => $this->faker->boolean(),
        ];
    }
}
