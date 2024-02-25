<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Certification;
use App\Models\City;
use App\Models\Company;
use App\Models\Continent;
use App\Models\Country;
use App\Models\Employee;
use App\Models\Foundation;
use App\Models\Keyword;
use App\Models\Payment;
use App\Models\Sale;
use App\Models\Segment;
use App\Models\User;
use Illuminate\Database\Seeder;

class CompanyTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = Company::factory()
            ->hasRatings(3)
            ->count(8)
            ->create();

        $companies->each(function ($company) {
            $company->certifications()->attach(Certification::factory()->create());
        });

        $companies->each(function ($company) {
            $company->continents()->attach(Continent::factory()->create());
        });

        $companies->each(function ($company) {
            $company->countries()->attach(Country::factory()->create());
        });

        $companies->each(function ($company) {
            $company->cities()->attach(City::factory()->create());
        });

        $companies->each(function ($company) {
            $company->locations()->attach(City::factory()->create());
        });

        $companies->each(function ($company) {
            $company->segments()->attach(Segment::factory()->create());
        });

        $companies->each(function ($company) {
            $company->payments()->attach(Payment::factory()->create());
        });

        $companies->each(function ($company) {
            $company->keywords()->attach(Keyword::factory()->create());
        });

        $foundationOne = Foundation::factory()->create([
            'description' => '0 a 2 años',
            'order' => 0,
        ]);

        $foundationOne->searchConditions()
            ->create([
                'condition' => '<= 2',
            ]);

        $foundationTwo = Foundation::factory()->create([
            'description' => '3 a 5 años',
            'order' => 1,
        ]);

        $foundationTwo->searchConditions()
            ->create([
                'condition' => '>= 3',
            ]);

        $foundationTwo->searchConditions()
            ->create([
                'condition' => '<= 5',
            ]);

        $foundationThree = Foundation::factory()->create([
            'description' => '6 a 10 años',
            'order' => 2,
        ]);

        $foundationThree->searchConditions()
            ->create([
                'condition' => '>= 6',
            ]);

        $foundationThree->searchConditions()
            ->create([
                'condition' => '<= 10',
            ]);

        $foundationFour = Foundation::factory()->create([
            'description' => '11 a 20 años',
            'order' => 3,
        ]);

        $foundationFour->searchConditions()
            ->create([
                'condition' => '>= 11',
            ]);

        $foundationFour->searchConditions()
            ->create([
                'condition' => '<= 20',
            ]);

        $foundationFive = Foundation::factory()->create([
            'description' => 'Más de 20 años',
            'order' => 4,
        ]);

        $foundationFive->searchConditions()
            ->create([
                'condition' => '> 20',
            ]);

        $saleOne = Sale::factory()->create([
            'description' => '50 Mil a 500 Mil',
            'order' => 0,
        ]);

        $saleOne->searchConditions()
            ->create([
                'condition' => '>= 50000',
            ]);

        $saleOne->searchConditions()
            ->create([
                'condition' => '<= 500000',
            ]);

        $saleTwo = Sale::factory()->create([
            'description' => '500 Mil a 1 Millón',
            'order' => 1,
        ]);

        $saleTwo->searchConditions()
            ->create([
                'condition' => '<= 1000000',
            ]);

        $saleTwo->searchConditions()
            ->create([
                'condition' => '>= 500000',
            ]);

        $saleThree = Sale::factory()->create([
            'description' => '1 Millón a 5 Millones',
            'order' => 2,
        ]);

        $saleThree->searchConditions()
            ->create([
                'condition' => '>= 1000000',
            ]);

        $saleThree->searchConditions()
            ->create([
                'condition' => '<= 5000000',
            ]);

        $saleFour = Sale::factory()->create([
            'description' => '5 Millones a 10 Millones',
            'order' => 3,
        ]);

        $saleFour->searchConditions()
            ->create([
                'condition' => '<= 10000000',
            ]);

        $saleFour->searchConditions()
            ->create([
                'condition' => '>= 5000000',
            ]);

        $saleFive = Sale::factory()->create([
            'description' => 'Más de 10 Millones',
            'order' => 4,
        ]);

        $saleFive->searchConditions()
            ->create([
                'condition' => '> 10000000',
            ]);

        $employeeOne = Employee::factory()->create([
            'description' => '1 a 10',
            'order' => 0,
        ]);

        $employeeOne->searchConditions()
            ->create([
                'condition' => '<= 10',
            ]);

        $employeeTwo = Employee::factory()->create([
            'description' => '11 a 50',
            'order' => 1,
        ]);

        $employeeTwo->searchConditions()
            ->create([
                'condition' => '> 10',
            ]);

        $employeeTwo->searchConditions()
            ->create([
                'condition' => '<= 50',
            ]);

        $employeeThree = Employee::factory()->create([
            'description' => '51 a 100',
            'order' => 2,
        ]);

        $employeeThree->searchConditions()
            ->create([
                'condition' => '> 50',
            ]);

        $employeeThree->searchConditions()
            ->create([
                'condition' => '<= 100',
            ]);

        $employeeFour = Employee::factory()->create([
            'description' => '101 a 500',
            'order' => 3,
        ]);

        $employeeFour->searchConditions()
            ->create([
                'condition' => '> 100',
            ]);

        $employeeFour->searchConditions()
            ->create([
                'condition' => '<= 500',
            ]);

        $employeeFive = Employee::factory()->create([
            'description' => '501 a 1000',
            'order' => 4,
        ]);

        $employeeFive->searchConditions()
            ->create([
                'condition' => '> 500',
            ]);

        $employeeFive->searchConditions()
            ->create([
                'condition' => '<= 1000',
            ]);

        $employeeSix = Employee::factory()->create([
            'description' => 'Más de 1000',
            'order' => 4,
        ]);

        $employeeSix->searchConditions()
            ->create([
                'condition' => '> 1000',
            ]);

        $activityFabricante = Activity::factory()->create([
            'description' => 'Fabricante',
            'order' => 0,
        ]);

        Activity::factory()->create([
            'description' => 'Distribuidor',
            'order' => 1,
        ]);

        Activity::factory()->create([
            'description' => 'Mayorista',
            'order' => 2,
        ]);

        Activity::factory()->create([
            'description' => 'Minorista',
            'order' => 3,
        ]);

        Activity::factory()->create([
            'description' => 'Prestación de servicios',
            'order' => 4,
        ]);

        //        Need::factory()->count(3)->create();

        $user = User::factory()->create([
            'name' => 'Ramiro Rimoldi',
            'email' => 'ramirorimoldi@gmail.com',
            'password' => bcrypt('password'),
        ]);

        $user->company->activities()->attach($activityFabricante);
    }
}
