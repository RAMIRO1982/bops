<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Employee;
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
            'sales_email1' => $this->faker->unique()->safeEmail(),
            'sales_email2' => $this->faker->unique()->safeEmail(),
            'purchase_email1' => $this->faker->unique()->safeEmail(),
            'purchase_email2' => $this->faker->unique()->safeEmail(),
            'whatsapp1' => $this->faker->phoneNumber(),
            'whatsapp2' => $this->faker->phoneNumber(),
            'differential' => $this->faker->text(),
            'video_link' => $this->faker->url,
            'phone1' => $this->faker->phoneNumber(),
            'phone2' => $this->faker->phoneNumber(),
            'catalog' => $this->faker->url,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];
    }
}
