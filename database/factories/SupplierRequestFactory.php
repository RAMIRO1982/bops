<?php

namespace Database\Factories;

use App\Enums\SupplierRequestType;
use App\Models\SupplierRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class SupplierRequestFactory extends Factory
{
    protected $model = SupplierRequest::class;

    public function definition(): array
    {
        $bool = $this->faker->boolean();

        return [
            'description' => $this->faker->text(),
            'created_at' => $this->faker->dateTimeBetween('-7 days', 'now'),
            'updated_at' => Carbon::now(),
            'closed_at' => $this->faker->dateTimeBetween('now', '+7 days'),
            'required_product' => $this->faker->words(3, true),
            'purchase_email' => $this->faker->safeEmail(),
            'request_type' => $this->faker->randomElement(SupplierRequestType::cases())->value,
            'network_buyers' => $bool,
            'related_suppliers' => ! $bool,
            'sos' => $this->faker->boolean(),
            'state' => $this->faker->randomElement(SupplierRequest::STATE),
            'rated' => $this->faker->boolean(),
            'user_id' => User::factory(),
        ];
    }

    public function active(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'state' => 'active',
            ];
        });
    }

    public function finished(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'state' => 'finished',
            ];
        });
    }
}
