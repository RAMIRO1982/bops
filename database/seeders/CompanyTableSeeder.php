<?php

namespace Database\Seeders;

use App\Models\Certification;
use App\Models\City;
use App\Models\Company;
use App\Models\Continent;
use App\Models\Country;
use App\Models\Employee;
use App\Models\Experience;
use App\Models\Keyword;
use App\Models\Need;
use App\Models\Payment;
use App\Models\Rating;
use App\Models\Sale;
use App\Models\Segment;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompanyTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = Company::factory()->has(Rating::factory()->count(3))->count(8)->create();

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

//        Need::factory()->count(3)->create();

        User::factory()->create([
            'name' => 'Ramiro Rimoldi',
            'email' => 'ramirorimoldi@gmail.com',
            'password' => bcrypt('password'),
        ]);
    }
}
