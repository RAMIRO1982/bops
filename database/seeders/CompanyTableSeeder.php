<?php

namespace Database\Seeders;

use App\Models\Certification;
use App\Models\City;
use App\Models\Company;
use App\Models\Continent;
use App\Models\Country;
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
        ]);

        $foundationOne->searchConditions()
            ->create([
                'condition' => '<= 2',
            ]);

        $foundationTwo = Foundation::factory()->create([
            'description' => '3 a 5 años',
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

//        Need::factory()->count(3)->create();

        User::factory()->create([
            'name' => 'Ramiro Rimoldi',
            'email' => 'ramirorimoldi@gmail.com',
            'password' => bcrypt('password'),
        ]);
    }
}
