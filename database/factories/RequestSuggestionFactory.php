<?php

namespace Database\Factories;

use App\Enums\RequestSuggestionType;
use App\Models\Company;
use App\Models\RequestSuggestion;
use App\Models\SupplierRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class RequestSuggestionFactory extends Factory
{
    protected $model = RequestSuggestion::class;

    public function definition(): array
    {
        return [
            'phone' => $this->faker->phoneNumber(),
            'email' => $this->faker->unique()->safeEmail(),
            'website' => $this->faker->url,
            'known' => $this->faker->randomElement(RequestSuggestionType::cases())->value,
            'description' => $this->faker->text(),
            'created_at' => $this->faker->dateTimeBetween('-3 month', 'now'),
            'updated_at' => Carbon::now(),
            'contact_supplier' => $this->faker->boolean(),

            'supplier_request_id' => SupplierRequest::factory(),
            'user_id' => User::factory(),
            'company_id' => Company::factory(),
        ];
    }
}
