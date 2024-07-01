<?php

namespace Database\Factories;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class CompanyFactory extends Factory
{
    protected $model = Company::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->company,
            'description' => $this->faker->text(),
            'public' => $this->faker->boolean(),
            'multinational' => $this->faker->boolean(),
            'employees' => $this->faker->numberBetween(1, 1000),
            'sales' => $this->faker->numberBetween(50000, 10000000),
            'foundation_year' => $this->faker->year(),
            'tax_id' => $this->faker->unique()->randomNumber(8),
            'website' => $this->faker->url,
            'type_clients' => $this->faker->randomElement(['B2B', 'B2C', 'B2B+B2C']),
            'address' => $this->faker->address,
            'differential' => $this->faker->text(),
            'video_link' => $this->faker->url,
            'catalog' => $this->faker->url,
            'created_at' => $this->faker->dateTimeBetween('-3 month', 'now'),
            'updated_at' => Carbon::now(),
            'confirmed' => $this->faker->boolean(),
            'email' => $this->faker->email,
            'whatsapp' => $this->faker->phoneNumber,
        ];
    }

    public function confirmed(): CompanyFactory
    {
        return $this->state(function (array $attributes) {
            return [
                'confirmed' => true,
            ];
        });
    }

    public function unconfirmed(): CompanyFactory
    {
        return $this->state(function (array $attributes) {
            return [
                'confirmed' => false,
            ];
        });
    }
}
