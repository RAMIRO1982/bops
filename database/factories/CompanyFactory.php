<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Country;
use App\Models\Employee;
use App\Models\Experience;
use App\Models\Foundation;
use App\Models\Sale;
use App\Models\Service;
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
            'employee_id' => Employee::factory()->create()->id,
            'sale_id' => Sale::factory()->create()->id,
            'foundation_id' => Foundation::factory()->create()->id,
            'email' => $this->faker->unique()->safeEmail(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];
    }
}
