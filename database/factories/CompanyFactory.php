<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Country;
use App\Models\Employee;
use App\Models\Experience;
use App\Models\Sale;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class CompanyFactory extends Factory
{
    protected $model = Company::class;

    public function definition(): array
    {
        $employees = Employee::all();
        $sales = Sale::all();
        $experiences = Experience::all();

        return [
            'name' => $this->faker->unique()->randomElement(['Gorilla Logic', 'Grupo Oruss', 'BairesDev', 'CENTRAL DE DOTACIONES S.A.S.', 'JSG dotaciones y uniformes', 'Juan Preciado', 'Promo select', 'CGP Creativos']),
            'description' => $this->faker->text(),
            'public' => $this->faker->boolean(),
            'multinational' => $this->faker->boolean(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
            'employee_id' => $employees[random_int(0, 6)]->id,
            'sale_id' => $sales[random_int(0, 5)]->id,
            'experience_id' => $experiences[random_int(0, 2)]->id,
        ];
    }
}
